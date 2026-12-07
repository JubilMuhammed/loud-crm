<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DashboardReportExport implements WithMultipleSheets
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function sheets(): array
    {
        return [
            // Sheet 1: The Status Summary matching your image
            new DashboardSummarySheetExport($this->startDate), 
            // Sheet 2 & 3: Raw data details
            new DashboardDataSheetExport('Leads', $this->startDate, $this->endDate),
            new DashboardDataSheetExport('Contacts', $this->startDate, $this->endDate),
        ];
    }
}