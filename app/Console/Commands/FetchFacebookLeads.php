<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Facebook\Facebook;

class FetchFacebookLeads extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:fetch-facebook-leads';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
{
    $fb = new Facebook([
        'app_id' => env('FB_APP_ID'),
        'app_secret' => env('FB_APP_SECRET'),
        'default_graph_version' => 'v18.0',
    ]);

    try {
        $response = $fb->get('/{PAGE_ID}/leadgen_forms', env('FB_PAGE_ACCESS_TOKEN'));
        $forms = $response->getDecodedBody();

        foreach ($forms['data'] as $form) {
            $formId = $form['id'];

            $leadResponse = $fb->get("/$formId/leads", env('FB_PAGE_ACCESS_TOKEN'));
            $leads = $leadResponse->getDecodedBody();

            foreach ($leads['data'] as $lead) {
                $fields = collect($lead['field_data'])->pluck('values', 'name')->map(fn($v) => $v[0]);

                \App\Models\Lead::firstOrCreate([
                    'email' => $fields['email'] ?? null,
                    'phone' => $fields['phone_number'] ?? null,
                ], [
                    'name' => $fields['full_name'] ?? 'Unknown',
                    'source' => 'Facebook',
                ]);
            }
        }

        $this->info("Leads fetched successfully.");
    } catch (Facebook\Exceptions\FacebookResponseException $e) {
        $this->error('Graph API error: ' . $e->getMessage());
    } catch (Facebook\Exceptions\FacebookSDKException $e) {
        $this->error('SDK error: ' . $e->getMessage());
    }
}
}
