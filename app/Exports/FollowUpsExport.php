<?php

namespace App\Exports;

use App\Models\FollowUp;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FollowUpsExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return FollowUp::with('contact', 'user')
            ->get()
            ->map(function ($followUp) {
                return [
                    'Contact Name' => $followUp->contact->name ?? 'N/A',
                    'Assigned User' => $followUp->user->name ?? 'N/A',
                    'Follow-Up Date' => $followUp->follow_up_date,
                    'Status' => $followUp->status,
                    'Remarks' => $followUp->remarks,
                    'Created At' => $followUp->created_at->format('Y-m-d H:i:s'),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Contact Name',
            'Assigned User',
            'Follow-Up Date',
            'Status',
            'Remarks',
            'Created At',
        ];
    }
}

