<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Lead;

class FacebookWebhookController extends Controller
{
    // Webhook verification
    public function verify(Request $request)
    {
        $hub_verify_token = 'my_crm_fb_token';

        if ($request->input('hub_verify_token') === $hub_verify_token) {
            return response($request->input('hub_challenge'), 200);
        }

        return response('Invalid verification token', 403);
    }

    // Webhook handler
    public function handle(Request $request)
    {
 Log::info('📥 Facebook Webhook Raw Payload:', $request->all());
        foreach ($request->input('entry', []) as $entry) {
            foreach ($entry['changes'] ?? [] as $change) {
                if (($change['field'] ?? '') === 'leadgen') {
                    $leadgen_id = $change['value']['leadgen_id'] ?? null;

                    if ($leadgen_id) {
                        $accessToken = env('FACEBOOK_PAGE_ACCESS_TOKEN');

                        $leadData = $this->fetchLeadData($leadgen_id, $accessToken);

                        if (!$leadData || !isset($leadData['field_data'])) {
                            Log::warning("❌ Failed to fetch lead data for ID {$leadgen_id}");
                            continue;
                        }

                        $fields = collect($leadData['field_data'])->pluck('values', 'name');

                        Lead::create([
                            'name' => $fields['full_name'][0] ?? null,
                            'email' => $fields['email'][0] ?? null,
                            'phone' => $fields['phone_number'][0] ?? null,
                            'source' => 'Facebook',
                            'raw_data' => json_encode($leadData), // optional
                        ]);

                    }
                }
            }
        }

        return response('OK', 200);
    }

    // Helper to fetch full lead details
    private function fetchLeadData($leadId, $accessToken)
    {
        try {
            $response = Http::get("https://graph.facebook.com/v19.0/{$leadId}", [
                'access_token' => $accessToken,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error("⚠️ Facebook API Error:", $response->json());
        } catch (\Exception $e) {
            Log::error("❌ Exception while fetching lead: " . $e->getMessage());
        }

        return null;
    }
    // app/Http/Controllers/FacebookWebhookController.php
public function handleWebhook(Request $request)
{
    \Log::info('Facebook Lead Received:', $request->all());
    // Or save it to database here
    return response()->json(['status' => 'received'], 200);
}

}
