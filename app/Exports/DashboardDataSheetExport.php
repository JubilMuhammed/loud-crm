<?php

namespace App\Exports;

use App\Models\Lead;
use App\Models\Contact;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Support\Facades\Auth; // ADD THIS LINE TO FIX THE ERROR

class DashboardDataSheetExport implements FromQuery, WithTitle, WithHeadings, WithMapping
{
    protected $category;
    protected $start;
    protected $end;

    public function __construct($category, $start, $end)
    {
        $this->category = $category;
        $this->start = $start . ' 00:00:00';
        $this->end = $end . ' 23:59:59';
    }

    public function query()
    {
        $user = Auth::user();
        $query = $this->category === 'Leads' ? Lead::query() : Contact::query();
        $dateField = $this->category === 'Leads' ? 'created_at' : 'creation_date';

        // Filter by user unless they are Admin (1) or SuperAdmin (2)
        if (!in_array($user->role, [1, 2])) {
            $userField = $this->category === 'Leads' ? 'created_by' : 'user_id';
            $query->where($userField, $user->id);
        }

        return $query->with('latestFollowUp')->whereBetween($dateField, [$this->start, $this->end]);
    }

    public function headings(): array
    {
        return [
            'Owner ID', 'Name', 'Email', 'Phone', 'Alt Phone', 'Notes', 
            'Organization', 'Created At', 'Location', 'Contact Person', 
            'Quotation Date', 'Source', 'Sales Agent', 'Status'
        ];
    }

    public function map($row): array
    {
        return [
            ($this->category === 'Leads' ? $row->created_by : $row->user_id),
            $row->name,
            $row->email,
            $row->phone,
            $row->alt_phone,
            ($this->category === 'Leads' ? $row->questions : $row->notes),
            $row->organization_name,
            $row->creation_date ?? $row->created_at,
            $row->city ?? $row->location,
            $row->contact_person,
            $row->quotation_date,
            $row->source,
            $row->sales_agent,
            $row->latestFollowUp->status ?? 'New'
        ];
    }

    public function title(): string { return $this->category; }
}