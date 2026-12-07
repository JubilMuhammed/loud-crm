<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function show(Request $request): View
    {
        $user = $request->user();
        
        // Get user statistics
        if ($user->role === 2 || $user->role === 1) {
            // Admin and SuperAdmin see all
            $contactsCount = \App\Models\Contact::count();
            $leadsCount = \App\Models\Lead::count();
        } elseif ($user->role === 3) {
            // Team Leader sees own + team members
            $teamMemberIds = $user->teamMembers->pluck('id')->toArray();
            $teamMemberIds[] = $user->id;
            $contactsCount = \App\Models\Contact::whereIn('user_id', $teamMemberIds)->count();
            $leadsCount = \App\Models\Lead::whereIn('created_by', $teamMemberIds)->count();
        } else {
            // Regular users see only their own
            $contactsCount = \App\Models\Contact::where('user_id', $user->id)->count();
            $leadsCount = \App\Models\Lead::where('created_by', $user->id)->count();
        }
        
        $activitiesCount = $user->notifications()->count();
        
        return view('profile.show', compact('user', 'contactsCount', 'leadsCount', 'activitiesCount'));
    }

    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update([
            'password' => \Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
