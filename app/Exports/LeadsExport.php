<?php

namespace App\Exports;

use App\Models\Lead;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Facades\Auth;

class LeadsExport implements FromCollection, WithHeadings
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
        $query = Lead::query()->with(['latestFollowUp', 'followUps']);

        // Apply role-based filtering
        // SuperAdmin (role 2) sees all, others see only their own leads
        if (Auth::user()->role !== 2) {
            $query->where('created_by', Auth::id());
        }

        // ⭐ Apply status filter if not 'All' ⭐
        if ($this->status !== 'All') {
            $statusToFilter = $this->status;
            
            // Filter by the status found in the latest follow-up record
            $query->whereHas('latestFollowUp', function ($q) use ($statusToFilter) {
                $q->where('status', $statusToFilter);
            });
        }
        
        // Execute query and map data for export
        return $query->get()->map(function ($lead) {
            // Safely retrieve the latest status
            $latestStatus = optional($lead->latestFollowUp)->status ?? ($lead->status ?? 'N/A');
            $latestFollowUpDate = optional($lead->latestFollowUp)->follow_up_date ?? 'N/A';
            $latestRemarks = optional($lead->latestFollowUp)->remarks ?? 'N/A';
            
            // Get all follow-up history
            $followUpHistory = $lead->followUps->map(function($fu) {
                return $fu->follow_up_date . ': ' . $fu->status . ' - ' . ($fu->remarks ?? 'No remarks');
            })->implode(' | ');
            
            // Process extra_data if exists
            $extraDataString = '';
            if ($lead->extra_data && is_array($lead->extra_data)) {
                $extraDataString = collect($lead->extra_data)->map(function($value, $key) {
                    return ucwords(str_replace(['_', '-'], ' ', $key)) . ': ' . $value;
                })->implode(' | ');
            }
            
            // Map data to match headings - INCLUDING ALL FIELDS
            return [
                'ID' => $lead->id,
                'Name' => $lead->name ?? 'N/A',
                'Email' => $lead->email ?? 'N/A',
                'Phone' => $lead->phone ?? 'N/A',
                'Alternative Phone' => $lead->alt_phone ?? 'N/A',
                'City' => $lead->city ?? 'N/A',
                'Contact Person' => $lead->contact_person ?? 'N/A',
                'Source' => $lead->source ?? 'N/A',
                'Sales Agent' => $lead->sales_agent ?? 'N/A',
                'Questions' => $lead->questions ?? 'N/A',
                'Answers' => $lead->answers ?? 'N/A',
                'Status' => $lead->status ?? 'N/A',
                'Creation Date' => $lead->creation_date ? \Carbon\Carbon::parse($lead->creation_date)->format('Y-m-d') : 'N/A',
                'Quotation Date' => $lead->quotation_date ? \Carbon\Carbon::parse($lead->quotation_date)->format('Y-m-d') : 'N/A',
                'Latest Status' => $latestStatus,
                'Latest Follow-up Date' => $latestFollowUpDate instanceof \Carbon\Carbon ? $latestFollowUpDate->format('Y-m-d') : $latestFollowUpDate,
                'Latest Remarks' => $latestRemarks,
                'Follow-up History' => $followUpHistory ?: 'No follow-ups',
                'Extra Data' => $extraDataString ?: 'N/A',
                'Image Path' => $lead->image ?? 'N/A',
                'Created By' => $lead->created_by ?? 'N/A',
                'Created At' => $lead->created_at ? $lead->created_at->format('Y-m-d H:i:s') : 'N/A',
                'Updated At' => $lead->updated_at ? $lead->updated_at->format('Y-m-d H:i:s') : 'N/A',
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
            'City',
            'Contact Person',
            'Source',
            'Sales Agent',
            'Questions',
            'Answers',
            'Status',
            'Creation Date',
            'Quotation Date',
            'Latest Status',
            'Latest Follow-up Date',
            'Latest Remarks',
            'Follow-up History',
            'Extra Data',
            'Image Path',
            'Created By',
            'Created At',
            'Updated At',
        ];
    }
}