<?php

namespace App\Exports;

use App\Models\Contact;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\Auth;

class ContactsExport implements FromCollection, WithHeadings
{
    protected $status;

    /**
     * Constructor to accept the status filter from the controller.
     */
    public function __construct($status)
    {
        $this->status = $status;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // 1. Build the base query with the latest follow-up relationship
        $query = Contact::query()->with(['latestFollowUp', 'followUps']);

        // 2. Apply general user filtering (SuperAdmin/Role 2 sees all; others see only theirs)
        if (Auth::user()->role !== 2) {
            $query->where('user_id', Auth::id());
        }

        // 3. Apply status filter if not 'All'
        if ($this->status !== 'All') {
            $statusToFilter = $this->status;
            
            // Filter by the status found in the latest follow-up record
            $query->whereHas('latestFollowUp', function ($q) use ($statusToFilter) {
                $q->where('status', $statusToFilter);
            });
        }
        
        // 4. Execute query and map data for export
        return $query->get()->map(function ($contact) {
            // Safely retrieve the latest status
            $latestStatus = optional($contact->latestFollowUp)->status ?? 'N/A';
            $latestFollowUpDate = optional($contact->latestFollowUp)->follow_up_date ?? 'N/A';
            $latestRemarks = optional($contact->latestFollowUp)->remarks ?? 'N/A';
            
            // Get all follow-up history
            $followUpHistory = $contact->followUps->map(function($fu) {
                return $fu->follow_up_date . ': ' . $fu->status . ' - ' . ($fu->remarks ?? 'No remarks');
            })->implode(' | ');
            
            // Process extra_data if exists
            $extraDataString = '';
            if ($contact->extra_data && is_array($contact->extra_data)) {
                $extraDataString = collect($contact->extra_data)->map(function($value, $key) {
                    return ucwords(str_replace(['_', '-'], ' ', $key)) . ': ' . $value;
                })->implode(' | ');
            }
            
            // Map data to match headings - INCLUDING ALL FIELDS
            return [
                'ID' => $contact->id,
                'Name' => $contact->name ?? 'N/A',
                'Email' => $contact->email ?? 'N/A',
                'Phone' => $contact->phone ?? 'N/A',
                'Alternative Phone' => $contact->alt_phone ?? 'N/A',
                'Organization Name' => $contact->organization_name ?? 'N/A',
                'Location' => $contact->location ?? 'N/A',
                'Contact Person' => $contact->contact_person ?? 'N/A',
                'Source' => $contact->source ?? 'N/A',
                'Sales Agent' => $contact->sales_agent ?? 'N/A',
                'Notes' => $contact->notes ?? 'N/A',
                'Creation Date' => $contact->creation_date ? \Carbon\Carbon::parse($contact->creation_date)->format('Y-m-d') : 'N/A',
                'Quotation Date' => $contact->quotation_date ? \Carbon\Carbon::parse($contact->quotation_date)->format('Y-m-d') : 'N/A',
                'Latest Status' => $latestStatus,
                'Latest Follow-up Date' => $latestFollowUpDate instanceof \Carbon\Carbon ? $latestFollowUpDate->format('Y-m-d') : $latestFollowUpDate,
                'Latest Remarks' => $latestRemarks,
                'Follow-up History' => $followUpHistory ?: 'No follow-ups',
                'Extra Data' => $extraDataString ?: 'N/A',
                'Image Path' => $contact->image ?? 'N/A',
                'Lead ID' => $contact->lead_id ?? 'N/A',
                'User ID' => $contact->user_id ?? 'N/A',
                'Created At' => $contact->created_at ? $contact->created_at->format('Y-m-d H:i:s') : 'N/A',
                'Updated At' => $contact->updated_at ? $contact->updated_at->format('Y-m-d H:i:s') : 'N/A',
            ];
        });
    }

    /**
     * Defines the column headings for the spreadsheet.
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Name',
            'Email',
            'Phone',
            'Alternative Phone',
            'Organization Name',
            'Location',
            'Contact Person',
            'Source',
            'Sales Agent',
            'Notes',
            'Creation Date',
            'Quotation Date',
            'Latest Status',
            'Latest Follow-up Date',
            'Latest Remarks',
            'Follow-up History',
            'Extra Data',
            'Image Path',
            'Lead ID',
            'User ID',
            'Created At',
            'Updated At',
        ];
    }
}