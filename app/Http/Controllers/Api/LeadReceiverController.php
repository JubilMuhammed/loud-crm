<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use Illuminate\Support\Facades\Log;

class LeadReceiverController extends Controller
{
    /**
     * Handle incoming lead from Make.com or any webhook
     */
    public function store(Request $request)
    {
        // Log raw incoming request for debugging
        Log::info('📩 Lead received via Make.com:', $request->all());

        // Validate the basic fields (name, email, phone)
        $validated = $request->validate([
            'name'  => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
        ]);

        try {
            // Save lead into database
            $lead = Lead::create([
                'name'      => $validated['name'] ?? null,
                'email'     => $validated['email'] ?? null,
                'phone'     => $validated['phone'] ?? null,
                'source'    => 'Facebook',
                'raw_data'  => json_encode($request->all()), // Optional: keep full raw data for debugging
            ]);

            // Log success
            Log::info('✅ Lead stored in database.', ['lead_id' => $lead->id]);

            // Return JSON response
            return response()->json([
                'success' => true,
                'lead_id' => $lead->id
            ], 201);

        } catch (\Exception $e) {
            // Log any error
            Log::error('❌ Error storing lead.', [
                'error' => $e->getMessage(),
                'data' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error storing lead.',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
