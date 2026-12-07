<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CVDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // <-- ADD THIS LINE
use Illuminate\Support\Facades\Auth;

class SuperAdminHRController extends Controller
{
    /**
     * Display all HR users and their performance metrics
     */
    public function index()
    {
        // Ensure only SuperAdmin can access
        if (Auth::user()->role !== 2) {
            abort(403, 'Unauthorized access.');
        }

        // Fetch all HR users (role 4)
        $hrUsers = User::where('role', 4)
            ->withCount([
                'cvDocuments as total_cvs',
                'cvDocuments as new_cvs' => function($q) {
                    $q->where('status', 'New');
                },
                'cvDocuments as shortlisted' => function($q) {
                    $q->where('status', 'Shortlisted');
                },
                'cvDocuments as interviewed' => function($q) {
                    $q->where('status', 'Interview Scheduled');
                },
                'cvDocuments as hired' => function($q) {
                    $q->where('status', 'Hired');
                },
                'cvDocuments as rejected' => function($q) {
                    $q->where('status', 'Rejected');
                }
            ])
            ->get();

        // Calculate total statistics across all HRs
        $totalStats = [
            'total_cvs' => CVDocument::count(),
            'new_cvs' => CVDocument::where('status', 'New')->count(),
            'shortlisted' => CVDocument::where('status', 'Shortlisted')->count(),
            'interviewed' => CVDocument::where('status', 'Interview Scheduled')->count(),
            'hired' => CVDocument::where('status', 'Hired')->count(),
            'rejected' => CVDocument::where('status', 'Rejected')->count(),
            'total_hr_users' => $hrUsers->count(),
        ];

        return view('superadmin.hr-control.index', compact('hrUsers', 'totalStats'));
    }

    /**
     * Display detailed performance for a specific HR user
     */
    public function showHRPerformance(User $user, Request $request) // <-- MUST INJECT $request
    {
        // Ensure only SuperAdmin can access
        if (Auth::user()->role !== 2) {
            abort(403, 'Unauthorized access.');
        }

        // Ensure the user is actually an HR
        if ($user->role !== 4) {
            abort(404, 'HR user not found.');
        }

        // Get statistics for this HR user (These remain unfiltered)
        $stats = [
            'total_cvs' => $user->cvDocuments()->count(),
            'new_cvs' => $user->cvDocuments()->where('status', 'New')->count(),
            'reviewed' => $user->cvDocuments()->where('status', 'Reviewed')->count(),
            'shortlisted' => $user->cvDocuments()->where('status', 'Shortlisted')->count(),
            'interviewed' => $user->cvDocuments()->where('status', 'Interview Scheduled')->count(),
            'hired' => $user->cvDocuments()->where('status', 'Hired')->count(),
            'rejected' => $user->cvDocuments()->where('status', 'Rejected')->count(),
        ];
        
        // --- Apply Filters to the Main CVs List ---
        $query = $user->cvDocuments()->latest();
        
        // 1. Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('candidate_name', 'like', "%{$searchTerm}%")
                  ->orWhere('candidate_email', 'like', "%{$searchTerm}%")
                  ->orWhere('candidate_phone', 'like', "%{$searchTerm}%")
                  ->orWhere('position_applied', 'like', "%{$searchTerm}%");
            });
        }
        
        // 2. Filter by status
        if ($request->filled('status') && $request->status !== 'All') {
            $query->where('status', $request->status);
        }

        // 3. Pagination
        $perPage = (int) $request->input('perPage', 15);
        
        // Get all CVs with filtering and pagination
        $cvs = $query->paginate($perPage)->withQueryString();

        // Removed $recentCVs as it's not used in the final Blade template
        
        return view('superadmin.hr-control.show', compact('user', 'stats', 'cvs'));
    }

    /**
     * View a specific CV from any HR
     */
    public function viewCV(CVDocument $cv)
    {
        // Ensure only SuperAdmin can access
        if (Auth::user()->role !== 2) {
            abort(403, 'Unauthorized access.');
        }

        // TEMPORARY DEBUGGING LINE
        if (!view()->exists('superadmin.hr-control.cv-details')) {
             dd('View file does not exist at: resources/views/superadmin/hr-control/cv-details.blade.php');
        }
        
        return view('superadmin.hr-control.cv-details', compact('cv'));
    }
    // In App\Http\Controllers\SuperAdminHRController.php

// ... existing code ...

    /**
     * Download a specific CV file.
     */
    // In App\Http\Controllers\SuperAdminHRController.php

public function downloadCV(CVDocument $cv)
{
    if (Auth::user()->role !== 2) {
        abort(403, 'Unauthorized access.');
    }

    $disk = 'public'; 
    $filePath = $cv->file_path; // Get the path from the database

    if (empty($filePath)) {
        dd('ERROR: CV file_path is empty in the database for CV ID: ' . $cv->id);
    }

    // Check if the file exists using the Storage facade
    if (!Storage::disk($disk)->exists($filePath)) {
        // !!! THIS IS WHERE IT IS LIKELY FAILING !!!
        // We'll use dd() to see the exact path and disk being checked.
        dd('FILE NOT FOUND!', [
            'CV ID' => $cv->id,
            'Disk Used' => $disk,
            'Database Path' => $filePath,
            'Expected Absolute Path' => public_path('storage/' . $filePath) // Only accurate if files are saved in storage/app/public
        ]);
    }

    // If we reach here, the file was found.
    return Storage::disk($disk)->download($filePath, $cv->candidate_name . '_CV_' . basename($filePath));
}
public function editCV(CVDocument $cv)
    {
        if (Auth::user()->role !== 2 || !Auth::user()->canEditCvs()) {
            abort(403, 'Unauthorized access.');
        }

        // We use the same view as the HR, but the routes for update will be different
        return view('superadmin.hr-control.edit-cv', compact('cv'));
    }

    /**
     * Update the specified CV in storage.
     */
    public function updateCV(Request $request, CVDocument $cv)
    {
        if (Auth::user()->role !== 2 || !Auth::user()->canEditCvs()) {
            abort(403, 'Unauthorized access.');
        }

        $request->validate([
            'candidate_name' => 'required|string|max:255',
            'candidate_email' => 'nullable|email|max:255',
            'candidate_phone' => 'nullable|string|max:20',
            'position_applied' => 'nullable|string|max:255',
            'application_date' => 'nullable|date',
            'status' => 'required|in:New,Reviewed,Shortlisted,Rejected,Interview Scheduled,Hired',
            'notes' => 'nullable|string',
        ]);
        
        $cv->update($request->only([
            'candidate_name', 'candidate_email', 'candidate_phone', 'position_applied', 
            'application_date', 'status', 'notes',
        ]));

        return redirect()->route('superadmin.hr.cv.view', $cv)->with('success', 'CV details updated by SuperAdmin successfully!');
    }

    /**
     * Remove the specified CV from storage.
     */
    public function destroyCV(CVDocument $cv)
    {
        if (Auth::user()->role !== 2 || !Auth::user()->canDeleteCvs()) {
            abort(403, 'Unauthorized access.');
        }

        // Delete file from storage
        if (Storage::disk('public')->exists($cv->file_path)) {
            Storage::disk('public')->delete($cv->file_path);
        }

        $cv->delete();

        return redirect()->route('superadmin.hr.show', $cv->user_id)->with('success', 'CV deleted by SuperAdmin successfully!');
    }
}