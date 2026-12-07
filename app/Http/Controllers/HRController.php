<?php

namespace App\Http\Controllers;

use App\Models\CVDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class HRController extends Controller
{
    /**
     * HR Dashboard - Show all CVs uploaded by this HR user
     */
  public function dashboard()
{
    $user = Auth::user();
    
    if (!$user->isHR()) {
        abort(403, 'Access denied. HR role required.');
    }

    // ⭐ Check if user can view CVs
    if (!$user->canViewCvs()) {
        abort(403, 'Permission denied: View CV access restricted by SuperAdmin.');
    }

    $userId = $user->id;
    
    // Get statistics
    $totalCVs = CVDocument::where('user_id', $userId)->count();
    $newCVs = CVDocument::where('user_id', $userId)->where('status', 'New')->count();
    $shortlisted = CVDocument::where('user_id', $userId)->where('status', 'Shortlisted')->count();
    $interviewed = CVDocument::where('user_id', $userId)->where('status', 'Interview Scheduled')->count();
    
    // ⭐ FIXED: Get recent CVs ordered by application_date (latest first)
    $recentCVs = CVDocument::where('user_id', $userId)
        ->orderBy('application_date', 'desc')
        ->orderBy('created_at', 'desc') // Secondary sort by created_at
        ->take(10)
        ->get();

    return view('hr.dashboard', compact('totalCVs', 'newCVs', 'shortlisted', 'interviewed', 'recentCVs'));
}

    /**
     * Show all CV documents
     */
  public function index(Request $request)
{
    $user = Auth::user();
    
    if (!$user->isHR()) {
        abort(403, 'Access denied. HR role required.');
    }

    // ⭐ Check if user can view CVs
    if (!$user->canViewCvs()) {
        abort(403, 'Permission denied: View CV access restricted by SuperAdmin.');
    }

    // ⭐ FIXED: Changed from ->latest() to orderBy application_date
    $query = CVDocument::where('user_id', $user->id)
        ->orderBy('application_date', 'desc')
        ->orderBy('created_at', 'desc'); // Secondary sort

    // Search functionality
    if ($request->filled('search')) {
        $searchTerm = $request->search;
        $query->where(function ($q) use ($searchTerm) {
            $q->where('candidate_name', 'like', "%{$searchTerm}%")
              ->orWhere('candidate_email', 'like', "%{$searchTerm}%")
              ->orWhere('candidate_phone', 'like', "%{$searchTerm}%")
              ->orWhere('position_applied', 'like', "%{$searchTerm}%");
        });
    }

    // Filter by status
    if ($request->filled('status') && $request->status !== 'All') {
        $query->where('status', $request->status);
    }

    // ⭐ Filter by company
    if ($request->filled('company') && $request->company !== 'All') {
        $query->where('company', $request->company);
    }

    $perPage = (int) $request->input('perPage', 15);
    $cvs = $query->paginate($perPage)->withQueryString();

    return view('hr.cvs.index', compact('cvs'));
}

    public function create()
{
    $user = Auth::user();
    
    if (!$user->isHR()) {
        abort(403, 'Access denied. HR role required.');
    }

    // ⭐ Check if user can upload CVs
    if (!$user->canUploadCvs()) {
        abort(403, 'Permission denied: Upload CV access restricted by SuperAdmin.');
    }

    return view('hr.cvs.create');
}

  /**
 * Store uploaded CV
 */
public function store(Request $request)
{
    $user = Auth::user();
    
    if (!$user->isHR()) {
        abort(403, 'Access denied. HR role required.');
    }

    // ⭐ Check if user can upload CVs
    if (!$user->canUploadCvs()) {
        abort(403, 'Permission denied: Upload CV access restricted by SuperAdmin.');
    }

    $request->validate([
        'candidate_name' => 'required|string|max:255',
        'candidate_email' => 'nullable|email|max:255',
        'candidate_phone' => 'nullable|string|max:20',
        'position_applied' => 'nullable|string|max:255',
        'company' => 'nullable|in:Loudimc,Dacademy,Bizzatom', // ⭐ NEW VALIDATION
        'application_date' => 'nullable|date',
        'status' => 'required|in:New,Reviewed,Shortlisted,Rejected,Interview Scheduled,Hired',
        'notes' => 'nullable|string',
        'cv_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,gif,webp|max:10240', // ⭐ CHANGED TO NULLABLE
    ]);
     // ⭐ DUPLICATE CHECK ⭐
    $duplicateQuery = CVDocument::where(function($query) use ($request) {
        // Check for exact phone match
        if ($request->filled('candidate_phone')) {
            $query->where('candidate_phone', $request->candidate_phone);
        }
        
        // Check for exact email match
        if ($request->filled('candidate_email')) {
            $query->orWhere('candidate_email', $request->candidate_email);
        }
    });
    
    // Only check within the current HR user's CVs
    $duplicateQuery->where('user_id', $user->id);
    
    $duplicateCV = $duplicateQuery->first();
    
    if ($duplicateCV) {
        $duplicateReason = '';
        if ($request->filled('candidate_phone') && $duplicateCV->candidate_phone === $request->candidate_phone) {
            $duplicateReason = "phone number ({$request->candidate_phone})";
        } elseif ($request->filled('candidate_email') && $duplicateCV->candidate_email === $request->candidate_email) {
            $duplicateReason = "email address ({$request->candidate_email})";
        }
        
        return back()->withErrors([
            'duplicate' => "1 duplicate candidate found. A CV with this {$duplicateReason} already exists: {$duplicateCV->candidate_name}"
        ])->withInput();
    }

    // ⭐ Handle file upload conditionally
    $filePath = null;
    $extension = null;
    $originalName = null;
    $fileSize = null;

    if ($request->hasFile('cv_file')) {
        $file = $request->file('cv_file');
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $fileSize = $file->getSize();
        $filePath = $file->store('cvs', 'public');
    }

    CVDocument::create([
        'user_id' => $user->id,
        'candidate_name' => $request->candidate_name,
        'candidate_email' => $request->candidate_email,
        'candidate_phone' => $request->candidate_phone,
        'position_applied' => $request->position_applied,
        'company' => $request->company, // ⭐ NEW FIELD
        'file_path' => $filePath,
        'file_type' => $extension,
        'original_filename' => $originalName,
        'file_size' => $fileSize,
        'status' => $request->status,
        'notes' => $request->notes,
        'application_date' => $request->application_date ?? now(),
    ]);

    return redirect()->route('hr.cvs.index')->with('success', 'CV uploaded successfully!');
}
    /**
     * Show single CV details
     */
   public function show(CVDocument $cv)
{
    $user = Auth::user();
    
    if (!$user->isHR() || $cv->user_id !== $user->id) {
        abort(403, 'Unauthorized access.');
    }

    // ⭐ Check if user can view CVs
    if (!$user->canViewCvs()) {
        abort(403, 'Permission denied: View CV access restricted by SuperAdmin.');
    }

    return view('hr.cvs.show', compact('cv'));
}

    /**
     * Edit CV details
     */
    public function edit(CVDocument $cv)
{
    $user = Auth::user();
    
    if (!$user->isHR() || $cv->user_id !== $user->id) {
        abort(403, 'Unauthorized access.');
    }

    // ⭐ Check if user can edit CVs
    if (!$user->canEditCvs()) {
        abort(403, 'Permission denied: Edit CV access restricted by SuperAdmin.');
    }

    return view('hr.cvs.edit', compact('cv'));
}

/**
 * Update CV details
 */
public function update(Request $request, CVDocument $cv)
{
    $user = Auth::user();
    
    if (!$user->isHR() || $cv->user_id !== $user->id) {
        abort(403, 'Unauthorized access.');
    }

    // ⭐ Check if user can edit CVs
    if (!$user->canEditCvs()) {
        abort(403, 'Permission denied: Edit CV access restricted by SuperAdmin.');
    }

    $request->validate([
        'candidate_name' => 'required|string|max:255',
        'candidate_email' => 'nullable|email|max:255',
        'candidate_phone' => 'nullable|string|max:20',
        'position_applied' => 'nullable|string|max:255',
        'company' => 'nullable|in:Loudimc,Dacademy,Bizzatom', // ⭐ NEW VALIDATION
        'application_date' => 'nullable|date',
        'status' => 'required|in:New,Reviewed,Shortlisted,Rejected,Interview Scheduled,Hired',
        'notes' => 'nullable|string',
        'cv_file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,gif,webp|max:10240',
    
    ]);
    
// Handle file upload if new file is provided
if ($request->hasFile('cv_file')) {
    // Delete old file if exists
    if ($cv->file_path && Storage::disk('public')->exists($cv->file_path)) {
        Storage::disk('public')->delete($cv->file_path);
    }
    
    $file = $request->file('cv_file');
    $cv->original_filename = $file->getClientOriginalName();
    $cv->file_type = $file->getClientOriginalExtension();
    $cv->file_size = $file->getSize();
    $cv->file_path = $file->store('cvs', 'public');
}

    $cv->update($request->only([
        'candidate_name',
        'candidate_email',
        'candidate_phone',
        'position_applied',
        'company', // ⭐ NEW FIELD
        'application_date',
        'status',
        'notes',
    ]));

    return redirect()->route('hr.cvs.show', $cv)->with('success', 'CV details updated successfully!');
}

/**
 * Delete CV
 */
public function destroy(CVDocument $cv)
{
    $user = Auth::user();
    
    if (!$user->isHR() || $cv->user_id !== $user->id) {
        abort(403, 'Unauthorized access.');
    }

    // ⭐ Check if user can delete CVs
    if (!$user->canDeleteCvs()) {
        abort(403, 'Permission denied: Delete CV access restricted by SuperAdmin.');
    }

    // Delete file from storage
    if ($cv->file_path && Storage::disk('public')->exists($cv->file_path)) {
        Storage::disk('public')->delete($cv->file_path);
    }

    $cv->delete();

    return redirect()->route('hr.cvs.index')->with('success', 'CV deleted successfully!');
}

/**
 * Download CV file
 */
public function download(CVDocument $cv)
{
    $user = Auth::user();

    if (!$user->isHR() || $cv->user_id !== $user->id) {
        abort(403, 'Unauthorized access.');
    }
    
    // ⭐ Check if user can download CVs
    if (!$user->canDownloadCvs()) {
        abort(403, 'Permission denied: Download CV access restricted by SuperAdmin.');
    }

    if (!$cv->file_path || !Storage::disk('public')->exists($cv->file_path)) {
        abort(404, 'File not found.');
    }

    return Storage::disk('public')->download($cv->file_path, $cv->original_filename);
}

/**
 * ⭐ NEW: View CV file inline (for preview)
 */
public function view(CVDocument $cv)
{
    $user = Auth::user();

    if (!$user->isHR() || $cv->user_id !== $user->id) {
        abort(403, 'Unauthorized access.');
    }
    
    // Check if user can view CVs
    if (!$user->canViewCvs()) {
        abort(403, 'Permission denied: View CV access restricted by SuperAdmin.');
    }

    if (!$cv->file_path) {
        abort(404, 'No file uploaded for this CV.');
    }

    $filePath = storage_path('app/public/' . $cv->file_path);
    
    if (!file_exists($filePath)) {
        abort(404, 'File not found on server.');
    }

    // Get file mime type
    $mimeType = mime_content_type($filePath);
    
    // Return file for inline viewing
    return response()->file($filePath, [
        'Content-Type' => $mimeType,
        'Content-Disposition' => 'inline; filename="' . $cv->original_filename . '"'
    ]);
}
}