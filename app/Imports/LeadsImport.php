<?php

namespace App\Imports;

use App\Models\Lead;
use App\Models\Contact;
use App\Models\LeadFollowUp;
use App\Models\FollowUp;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Throwable;

class LeadsImport implements
    ToCollection,
    WithHeadingRow,
    SkipsEmptyRows,
    SkipsOnError
{
    use SkipsErrors;

    protected int $importedCount = 0;
    protected int $skippedCount = 0;
    protected array $duplicatesFound = [];

    const VALID_STATUSES = [
        'New', 'Attended', 'Call Later', 'Not Interested', 'Wrong Number',
        'Quotation Sent', 'Quotation Received', 'Customer', 'Ex Customer', 'Cold', 'Warm', 'Hot'
    ];

    public function collection(Collection $rows)
    {
        $authUser = Auth::user();
        
        // ⭐ CRITICAL FIX: Determine target user for import (supports Team Leader imports)
        $targetUserId = session('import_for_user_id') ?? $authUser->id;

        // Track duplicates within import file
        $seenPhones = [];
        $seenAltPhones = [];
        $seenEmails = [];

        foreach ($rows as $index => $row) {
            try {
                $row = array_change_key_case($row->toArray(), CASE_LOWER);

                $name  = trim($row['name'] ?? '');
                $email = trim($row['email'] ?? '');
                $phone = trim($row['phone'] ?? '');
                $altPhone = trim($row['alt_phone'] ?? '');

                // ❌ Skip rows with no identity
                if ($name === '' && $email === '' && $phone === '') {
                    $this->skippedCount++;
                    continue;
                }

                // ⭐ STRICT STATUS VALIDATION (Case-Insensitive)
                $rawStatus = trim($row['status'] ?? '');
                $status = null;

                // ⭐ CHECK FOR EMPTY STATUS FIRST
                if (empty($rawStatus)) {
                    Log::warning("Row " . ($index + 2) . ": Empty status - Row skipped");
                    
                    $this->duplicatesFound[] = [
                        'row' => $index + 2,
                        'name' => $name ?: 'N/A',
                        'phone' => $phone ?: 'N/A',
                        'email' => $email ?: 'N/A',
                        'reason' => "❌ Empty Status: Status field is required",
                        'existing_lead' => 'REJECTED - No status provided',
                        'existing_id' => null,
                        'match_details' => "Please provide a valid status"
                    ];
                    $this->skippedCount++;
                    continue;
                }

                foreach (self::VALID_STATUSES as $validStatus) {
                    if (strcasecmp($rawStatus, $validStatus) === 0) {
                        $status = $validStatus;
                        break;
                    }
                }

                if (!$status) {
                    Log::warning("Row " . ($index + 2) . ": Invalid status '{$rawStatus}' - Row skipped");
                    
                    $this->duplicatesFound[] = [
                        'row' => $index + 2,
                        'name' => $name ?: 'N/A',
                        'phone' => $phone ?: 'N/A',
                        'email' => $email ?: 'N/A',
                        'reason' => "❌ Invalid Status: '{$rawStatus}' is not a valid status",
                        'existing_lead' => 'REJECTED - Invalid status provided',
                        'existing_id' => null,
                        'match_details' => "Valid statuses: " . implode(', ', self::VALID_STATUSES)
                    ];
                    $this->skippedCount++;
                    continue;
                }

                // 🔁 BATCH DUPLICATE CHECK (within import file) - PHONE & EMAIL ONLY
                $batchDuplicateReasons = [];
                $batchDuplicateRow = null;
                
                if ($phone) {
                    if (isset($seenPhones[$phone])) {
                        $batchDuplicateReasons[] = "📞 Phone: {$phone}";
                        $batchDuplicateRow = $seenPhones[$phone];
                    }
                }

                if ($email && isset($seenEmails[$email])) {
                    $batchDuplicateReasons[] = "📧 Email: {$email}";
                    $batchDuplicateRow = $seenEmails[$email];
                }

                if (!empty($batchDuplicateReasons)) {
                    $this->registerDuplicate(
                        $index, 
                        $name, 
                        $phone, 
                        $email, 
                        implode(' | ', $batchDuplicateReasons),
                        'Row ' . $batchDuplicateRow . ' in this import file',
                        'Found within the same import file'
                    );
                    continue;
                }

                // ⭐ DATABASE DUPLICATE CHECK - PHONE & EMAIL ONLY
$duplicateReasons = [];
$existingLead = null;

$duplicateQuery = Lead::where('created_by', $targetUserId)
    ->where(function ($q) use ($phone, $email) {
        $hasCondition = false;
        
        if ($phone) {
            $q->orWhere('phone', $phone);
            $hasCondition = true;
        }
        
        if ($email) {
            $q->orWhere('email', $email);
            $hasCondition = true;
        }
        
        // Ensure at least one condition exists
        if (!$hasCondition) {
            $q->whereRaw('1 = 0'); // No matches
        }
    });

$existingLead = $duplicateQuery->first();

                if ($existingLead) {
                    // ⭐ Identify specific duplicate reasons - PHONE & EMAIL ONLY
                    if ($phone && $existingLead->phone === $phone) {
                        $duplicateReasons[] = "📞 Phone: {$phone}";
                    }
                    
                    if ($email && $existingLead->email === $email) {
                        $duplicateReasons[] = "📧 Email: {$email}";
                    }
                    
                    $duplicateReason = implode(' | ', $duplicateReasons);
                    
                    // ⭐ UPDATE STATUS IF CHANGED
                    $this->updateStatusOnDuplicate($existingLead, $status, $row['notes'] ?? '', $targetUserId, $duplicateReason, $index, $name, $phone, $email);
                    continue;
                }

                // 📅 Parse dates
                $creationDate = $this->parseDate($row['creation_date'] ?? null);
                $quotationDate = $this->parseDate($row['quotation_date'] ?? null);

                // ✅ Create Lead
                $lead = Lead::create([
                    'name' => $name,
                    'email' => $email ?: null,
                    'phone' => $phone ?: null,
                    'alt_phone' => $altPhone ?: null,
                    'city' => $row['city'] ?? null,
                    'questions' => $row['questions'] ?? null,
                    'answers' => $row['answers'] ?? null,
                    'status' => $status,
                    'creation_date' => $creationDate ?? now(),
                    'quotation_date' => $quotationDate,
                    'contact_person' => $row['contact_person'] ?? null,
                    'source' => $row['source'] ?? null,
                    'sales_agent' => $row['sales_agent'] ?? null,
                    'created_by' => $targetUserId,
                    'extra_data' => null,
                ]);

                // ✅ Create Contact
                $contact = Contact::create([
                    'user_id' => $targetUserId,
                    'lead_id' => $lead->id,
                    'name' => $name,
                    'email' => $email ?: null,
                    'phone' => $phone ?: null,
                    'alt_phone' => $altPhone ?: null,
                    'notes' => ($row['questions'] ?? '') . ' ' . ($row['answers'] ?? ''),
                    'creation_date' => $creationDate ?? now(),
                    'location' => $row['city'] ?? null,
                    'contact_person' => $row['contact_person'] ?? null,
                    'quotation_date' => $quotationDate,
                    'source' => $row['source'] ?? null,
                    'sales_agent' => $row['sales_agent'] ?? null,
                    'extra_data' => null,
                ]);

                // ✅ Create Follow-ups
                $followUpData = [
                    'follow_up_date' => $creationDate ?? now(),
                    'status' => $status,
                    'remarks' => 'Imported from Excel',
                    'user_id' => $targetUserId,
                ];

                LeadFollowUp::create(array_merge($followUpData, ['lead_id' => $lead->id]));
                FollowUp::create(array_merge($followUpData, ['contact_id' => $contact->id]));

                // Track in batch
                if ($phone) $seenPhones[$phone] = $index + 2;
                if ($altPhone) $seenAltPhones[$altPhone] = $index + 2;
                if ($email) $seenEmails[$email] = $index + 2;

                $this->importedCount++;

            } catch (Throwable $e) {
                Log::error('Lead import failed', [
                    'row' => $index + 2,
                    'error' => $e->getMessage()
                ]);
                $this->skippedCount++;
            }
        }

        session()->flash('import_results', [
            'imported' => $this->importedCount,
            'skipped' => $this->skippedCount,
            'duplicates' => $this->duplicatesFound,
        ]);
    }

    /**
     * ⭐ Update status on duplicate if changed
     */
    protected function updateStatusOnDuplicate($existingLead, $newStatus, $notes, $targetUserId, $duplicateReason, $index, $name, $phone, $email)
    {
        $currentStatus = $existingLead->latestFollowUp ? $existingLead->latestFollowUp->status : 'New';
        
        if ($newStatus !== $currentStatus) {
            // Update lead follow-up
            $existingLead->followUps()->create([
                'follow_up_date' => now(),
                'status' => $newStatus,
                'remarks' => "Status updated via re-import from '{$currentStatus}' to '{$newStatus}'",
                'user_id' => $targetUserId,
            ]);
            
            // Update contact follow-up
            $contact = Contact::where('lead_id', $existingLead->id)->first();
            if ($contact) {
                $contact->followUps()->create([
                    'follow_up_date' => now(),
                    'status' => $newStatus,
                    'remarks' => "Status updated via lead re-import from '{$currentStatus}' to '{$newStatus}'",
                    'user_id' => $targetUserId,
                ]);
            }
            
            Log::info("Duplicate Lead found (User {$targetUserId}) and status updated to: {$newStatus} (ID: {$existingLead->id})");
            
            $this->duplicatesFound[] = [
                'row' => $index + 2,
                'name' => $name ?: 'N/A',
                'phone' => $phone ?: 'N/A',
                'email' => $email ?: 'N/A',
                'reason' => $duplicateReason . ' ✅ Status Updated',
                'existing_lead' => $existingLead->name ?? 'N/A',
                'existing_id' => $existingLead->id,
                'match_details' => "Status updated: {$currentStatus} → {$newStatus}"
            ];
        } else {
            $this->duplicatesFound[] = [
                'row' => $index + 2,
                'name' => $name ?: 'N/A',
                'phone' => $phone ?: 'N/A',
                'email' => $email ?: 'N/A',
                'reason' => $duplicateReason . ' ⚠️ Unchanged',
                'existing_lead' => $existingLead->name ?? 'N/A',
                'existing_id' => $existingLead->id,
                'match_details' => "Status remains: {$currentStatus} (no change needed)"
            ];
        }
        
        $this->skippedCount++;
    }

    /**
     * Register duplicate helper
     */
    protected function registerDuplicate($index, $name, $phone, $email, $reason, $existing = null, $matchDetails = '')
    {
        $existingLeadName = null;
        $existingId = null;

        if (is_string($existing)) {
            $existingLeadName = $existing;
        } elseif (is_object($existing)) {
            $existingLeadName = $existing->name ?? null;
            $existingId = $existing->id ?? null;
        }

        $this->duplicatesFound[] = [
            'row' => $index + 2,
            'name' => $name ?: 'N/A',
            'phone' => $phone ?: 'N/A',
            'email' => $email ?: 'N/A',
            'reason' => $reason,
            'existing_lead' => $existingLeadName ?? 'N/A',
            'existing_id' => $existingId,
            'match_details' => $matchDetails
        ];
        $this->skippedCount++;
    }

    protected function parseDate($value)
    {
        try {
            if (is_numeric($value)) {
                return Date::excelToDateTimeObject($value)->format('Y-m-d');
            }
            if ($value) {
                return \Carbon\Carbon::parse($value)->format('Y-m-d');
            }
        } catch (\Exception $e) {
            return null;
        }
        return null;
    }

    public function headingRow(): int
    {
        return 1;
    }
}