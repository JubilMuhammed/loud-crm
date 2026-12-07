<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\LeadFollowUp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    /**
     * Download a leads report as CSV.
     * Supports: period=daily|weekly|monthly  OR  date_from + date_to for custom range.
     */
    public function download(Request $request)
    {
        $user = Auth::user();

        // ── Date Range ──────────────────────────────────────────────
        $period   = $request->input('period');       // daily|weekly|monthly
        $dateFrom = $request->input('date_from');    // Y-m-d
        $dateTo   = $request->input('date_to');      // Y-m-d

        if ($dateFrom && $dateTo) {
            $start = Carbon::parse($dateFrom)->startOfDay();
            $end   = Carbon::parse($dateTo)->endOfDay();
            $label = 'Custom_' . $start->format('d-M-Y') . '_to_' . $end->format('d-M-Y');
        } else {
            switch ($period) {
                case 'daily':
                    $start = Carbon::today()->startOfDay();
                    $end   = Carbon::today()->endOfDay();
                    $label = 'Daily_' . Carbon::today()->format('d-M-Y');
                    break;
                case 'weekly':
                    $start = Carbon::now()->startOfWeek();
                    $end   = Carbon::now()->endOfWeek();
                    $label = 'Weekly_' . $start->format('d-M-Y') . '_to_' . $end->format('d-M-Y');
                    break;
                case 'monthly':
                    $start = Carbon::now()->startOfMonth();
                    $end   = Carbon::now()->endOfMonth();
                    $label = 'Monthly_' . Carbon::now()->format('M-Y');
                    break;
                default:
                    $start = Carbon::today()->startOfDay();
                    $end   = Carbon::today()->endOfDay();
                    $label = 'Daily_' . Carbon::today()->format('d-M-Y');
            }
        }

        // ── Build lead query based on user role ──────────────────────
        $query = Lead::with(['latestFollowUp', 'creator'])
                     ->whereBetween('created_at', [$start, $end]);

        if ($user->role === 0 || $user->role === 4) {
            // Regular user / HR: own leads only
            $query->where('created_by', $user->id);
        } elseif ($user->role === 3) {
            // Team Leader: own leads + team member leads
            $teamIds   = $user->teamMembers->pluck('id')->toArray();
            $teamIds[] = $user->id;
            $query->whereIn('created_by', $teamIds);
        }
        // Admin (1) & SuperAdmin (2): see ALL leads (no extra filter)

        $leads = $query->latest()->get();

        // ── Build CSV ────────────────────────────────────────────────
        $filename = 'Leads_Report_' . $label . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $columns = [
            'No.',
            'Lead Name',
            'Email',
            'Phone',
            'Alt Phone',
            'City',
            'Source',
            'Contact Person',
            'Sales Agent',
            'Status',
            'Remarks',
            'Follow-up Date',
            'Created By',
            'Created At',
        ];

        // ── Status summary counts ────────────────────────────────────
        $allStatuses = [
            'Hot', 'Warm', 'Cold', 'New', 'Attended', 'Call Later',
            'Not Interested', 'Wrong Number', 'Quotation Sent',
            'Quotation Received', 'Registered', 'Customer', 'Ex Customer', 'N/A',
        ];

        $statusCounts = [];
        foreach ($allStatuses as $status) {
            $statusCounts[$status] = 0;
        }
        foreach ($leads as $lead) {
            $s = $lead->latestFollowUp?->status ?? 'N/A';
            if (!isset($statusCounts[$s])) {
                $statusCounts[$s] = 0;
            }
            $statusCounts[$s]++;
        }

        $callback = function () use ($leads, $columns, $statusCounts) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM for proper Excel rendering
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // ── Header row ───────────────────────────────────────────
            fputcsv($handle, $columns);

            // ── Data rows ────────────────────────────────────────────
            $i = 1;
            foreach ($leads as $lead) {
                $followUp = $lead->latestFollowUp;
                fputcsv($handle, [
                    $i++,
                    $lead->name ?? '',
                    $lead->email ?? '',
                    $lead->phone ?? '',
                    $lead->alt_phone ?? '',
                    $lead->city ?? '',
                    $lead->source ?? '',
                    $lead->contact_person ?? '',
                    $lead->sales_agent ?? '',
                    $followUp?->status ?? 'N/A',
                    $followUp?->remarks ?? '',
                    $followUp?->follow_up_date
                        ? Carbon::parse($followUp->follow_up_date)->format('d/m/Y h:i A')
                        : '',
                    $lead->creator?->name ?? 'N/A',
                    $lead->created_at ? $lead->created_at->format('d/m/Y h:i A') : '',
                ]);
            }

            // ── Blank separator ──────────────────────────────────────
            fputcsv($handle, []);
            fputcsv($handle, []);

            // ── Summary header ───────────────────────────────────────
            fputcsv($handle, ['===== SUMMARY =====']);
            fputcsv($handle, ['TOTAL LEADS', count($leads)]);
            fputcsv($handle, []);

            // ── Status breakdown header ──────────────────────────────
            fputcsv($handle, ['STATUS', 'COUNT']);

            // ── Status counts (only show statuses that exist in report) ──
            foreach ($statusCounts as $status => $count) {
                if ($count > 0) {
                    fputcsv($handle, [$status, $count]);
                }
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
