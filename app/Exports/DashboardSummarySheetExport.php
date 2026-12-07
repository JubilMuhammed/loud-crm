<?php

namespace App\Exports;

use App\Models\Lead;
use App\Models\Contact;
use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth; // MUST INCLUDE THIS

class DashboardSummarySheetExport implements FromCollection, WithTitle, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $currentDate;
    protected $requestUser;

    public function __construct($date)
    {
        $this->currentDate = Carbon::parse($date);
        $this->requestUser = Auth::user();
    }

    public function collection()
    {
        $startOfMonth = $this->currentDate->copy()->startOfMonth();
        $startOfDay = $this->currentDate->copy()->startOfDay();
        $endOfDay = $this->currentDate->copy()->endOfDay();

        $statuses = [
            'New', 'Attended', 'Call Later', 'Not Interested', 'Wrong Number', 
            'Quotation Sent', 'Quotation Received', 'Registered', 'Cold', 'Warm', 'Hot'
        ];

        $summaryData = collect();

        // LOGIC: If Admin/SuperAdmin, show all users. If User/TL, show only themselves.
        $userIds = [];
        if (in_array($this->requestUser->role, [1, 2])) {
            // Get all agents
            $userIds = User::whereIn('role', [0, 3, 4])->orderBy('name')->pluck('id', 'name');
        } else {
            // Just the current user
            $userIds = [$this->requestUser->name => $this->requestUser->id];
        }

        foreach ($userIds as $name => $id) {
            // Header for specific Agent
            $summaryData->push(['AGENT NAME:', strtoupper($name), '']);
            $summaryData->push(['REPORT DATE:', $this->currentDate->format('d.m.Y'), '']);
            $summaryData->push(['CONTACTED LEADS & SHARED DETAILS', 'TODAY', 'MTD']);

            $agentTotalToday = 0;
            $agentTotalMtd = 0;

            foreach ($statuses as $status) {
                // Today Count
                $todayLeads = Lead::where('created_by', $id)->whereBetween('created_at', [$startOfDay, $endOfDay])
                    ->whereHas('latestFollowUp', fn($q) => $q->where('status', $status))->count();
                $todayContacts = Contact::where('user_id', $id)->whereBetween('creation_date', [$startOfDay, $endOfDay])
                    ->whereHas('latestFollowUp', fn($q) => $q->where('status', $status))->count();

                // MTD Count
                $mtdLeads = Lead::where('created_by', $id)->whereBetween('created_at', [$startOfMonth, $endOfDay])
                    ->whereHas('latestFollowUp', fn($q) => $q->where('status', $status))->count();
                $mtdContacts = Contact::where('user_id', $id)->whereBetween('creation_date', [$startOfMonth, $endOfDay])
                    ->whereHas('latestFollowUp', fn($q) => $q->where('status', $status))->count();

                $daySum = $todayLeads + $todayContacts;
                $mtdSum = $mtdLeads + $mtdContacts;
                
                $agentTotalToday += $daySum;
                $agentTotalMtd += $mtdSum;

                $summaryData->push([
                    'status' => $status,
                    'today'  => $daySum,
                    'mtd'    => $mtdSum
                ]);
            }

            // Individual Agent Grand Total
            $summaryData->push([
                'status' => 'GRAND TOTAL',
                'today'  => $agentTotalToday,
                'mtd'    => $agentTotalMtd
            ]);
            
            // Add spacing between agents
            $summaryData->push(['', '', '']);
            $summaryData->push(['-----------------------------', '-------', '-------']);
            $summaryData->push(['', '', '']);
        }

        return $summaryData;
    }

    public function headings(): array
    {
        // Headings are handled inside the collection for multi-user layout
        return [];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Bold all "AGENT NAME" and "GRAND TOTAL" rows
            'A:A' => ['font' => ['bold' => true]],
        ];
    }

    public function title(): string { return 'Work Summary Report'; }
}