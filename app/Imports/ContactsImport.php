<?php

namespace App\Imports;

use App\Models\Contact;
use App\Models\FollowUp;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\SkipsEmptyRows;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ContactsImport implements ToCollection, WithHeadingRow, SkipsEmptyRows 
{
    protected $duplicatesFound = [];
    protected $importedCount = 0;
    protected $skippedCount = 0;

    const VALID_STATUSES = [
        'New', 'Attended', 'Call Later', 'Not Interested', 'Wrong Number',
        'Quotation Sent', 'Quotation Received', 'Customer', 'Ex Customer', 'Cold', 'Warm', 'Hot'
    ];

    public function collection(Collection $rows)
    {
        $user = Auth::user();
        
        // ⭐ CRITICAL FIX: Determine target user for import (supports Team Leader imports)
        $targetUserId = session('import_for_user_id') ?? $user->id;
        
        // Track seen entries within this import batch
        $seenInBatch = [
            'phones' => [],
            'emails' => [],
            'alt_phones' => []
        ];
        
        foreach ($rows as $rowIndex => $row) {
            $rowArray = $row->toArray();
            
            if ($this->isRowEmpty($rowArray)) {
                continue;
            }

            $knownHeaders = [
                'user_id', 'name', 'email', 'phone', 'notes', 'organization_name',
                'location', 'contact_person', 'quotation_date', 'source', 'sales_agent',
                'creation_date', 'alt_phone', 'mobile', 'telecaller', 'date', 'company',
                'city', 'ward', 'panchayat_or_municipality', 'taluk', 'district', 
                'place', 'pincode', 'age', 'status', 'remark'
            ];
            
            $extraData = [];
            $contactData = [];

            // Map column names to database fields
            foreach ($rowArray as $key => $value) {
                $normalizedKey = strtolower(str_replace([' ', '-', '.'], '_', trim((string)$key)));

                $dbColumn = $normalizedKey;
                if ($normalizedKey === 'mobile' || $normalizedKey === 'alternative_phone_number') {
                    $dbColumn = 'alt_phone';
                } elseif ($normalizedKey === 'telecaller') {
                    $dbColumn = 'sales_agent';
                } elseif ($normalizedKey === 'date') {
                    $dbColumn = 'creation_date';
                } elseif ($normalizedKey === 'panchayat_or_municipality') {
                    $dbColumn = 'panchayat_or_municipality';
                } elseif ($normalizedKey === 'remark') {
                    $dbColumn = 'notes';
                }
                
                if (in_array($dbColumn, $knownHeaders) || in_array($normalizedKey, $knownHeaders)) {
                    $contactData[$dbColumn] = $value;
                } else {
                    if ($this->isValidExtraData($key, $value)) {
                        $extraData[$key] = $value;
                    }
                }
            }
            
            // ⭐ STRICT STATUS VALIDATION (Case-Insensitive)
            $initialStatus = 'New'; 
            $initialRemark = $contactData['notes'] ?? $contactData['remark'] ?? 'Initial contact import.';

            // ⭐ CHECK FOR EMPTY STATUS FIRST
            if (!empty($contactData['status'])) {
                $rawStatus = trim($contactData['status']);
                
                $matchedStatus = null;
                foreach (self::VALID_STATUSES as $validStatus) {
                    if (strcasecmp($rawStatus, $validStatus) === 0) {
                        $matchedStatus = $validStatus;
                        break;
                    }
                }
                
                if ($matchedStatus) {
                    $initialStatus = $matchedStatus;
                } else {
                    Log::warning("Row " . ($rowIndex + 2) . ": Invalid status '{$rawStatus}' - Row skipped");
                    
                    $this->duplicatesFound[] = [
                        'name' => $contactData['name'] ?? 'Unknown',
                        'reason' => "❌ Invalid Status: '{$rawStatus}' is not a valid status",
                        'existing_contact' => 'REJECTED - Invalid status provided',
                        'existing_id' => null,
                        'match_count' => 0,
                        'match_details' => "Valid statuses: " . implode(', ', self::VALID_STATUSES)
                    ];
                    $this->skippedCount++;
                    continue;
                }
            } else {
                // ⭐ EMPTY STATUS - SKIP ROW
                Log::warning("Row " . ($rowIndex + 2) . ": Empty status - Row skipped");
                
                $this->duplicatesFound[] = [
                    'name' => $contactData['name'] ?? 'Unknown',
                    'reason' => "❌ Empty Status: Status field is required",
                    'existing_contact' => 'REJECTED - No status provided',
                    'existing_id' => null,
                    'match_count' => 0,
                    'match_details' => "Please provide a valid status"
                ];
                $this->skippedCount++;
                continue;
            }

            
            // Set user and transform dates
            $contactData['user_id'] = $targetUserId;
            $contactData['creation_date'] = $this->transformDate($contactData['creation_date'] ?? null);
            $contactData['quotation_date'] = $this->transformDate($contactData['quotation_date'] ?? null);
            
            // Consolidate fields
            $contactData['phone'] = $contactData['phone'] ?? $contactData['alt_phone'] ?? null;
            $contactData['notes'] = $contactData['notes'] ?? $contactData['remark'] ?? null;
            $contactData['name'] = $contactData['name'] ?? $contactData['organization_name'] ?? $contactData['contact_person'] ?? null;
            $contactData['organization_name'] = $contactData['organization_name'] ?? ($contactData['company'] ?? null);
            
            unset($contactData['mobile'], $contactData['telecaller'], $contactData['date'], $contactData['remark'], $contactData['status']);
            
            $contactData['extra_data'] = count($extraData) > 0 ? $extraData : null;
            
            // ⭐ Skip rows with no meaningful data
            if (empty(trim($contactData['name'] ?? '')) && 
                empty(trim($contactData['phone'] ?? '')) && 
                empty(trim($contactData['email'] ?? ''))) {
                Log::warning('Row ' . ($rowIndex + 2) . ': No name, phone, or email - Skipped');
                $this->skippedCount++;
                continue;
            }
            
            // ⭐ BATCH DUPLICATE CHECK (within import file) - PHONE & EMAIL ONLY
            $batchDuplicateReasons = [];
            $batchDuplicateRow = null;
            
            if (!empty($contactData['phone'])) {
                $phone = trim($contactData['phone']);
                if (isset($seenInBatch['phones'][$phone])) {
                    $batchDuplicateReasons[] = "📞 Phone: {$phone}";
                    $batchDuplicateRow = $seenInBatch['phones'][$phone];
                }
            }
            
            if (!empty($contactData['email'])) {
                $email = strtolower(trim($contactData['email']));
                if (isset($seenInBatch['emails'][$email])) {
                    $batchDuplicateReasons[] = "📧 Email: {$contactData['email']}";
                    $batchDuplicateRow = $seenInBatch['emails'][$email];
                }
            }
            
            if (!empty($batchDuplicateReasons)) {
                $this->duplicatesFound[] = [
                    'name' => $contactData['name'] ?? 'Unknown',
                    'reason' => implode(' | ', $batchDuplicateReasons),
                    'existing_contact' => "Duplicate of Row " . $batchDuplicateRow . " in this import file",
                    'existing_id' => 'N/A',
                    'match_count' => count($batchDuplicateReasons),
                    'match_details' => 'Found within the same import file'
                ];
                $this->skippedCount++;
                continue;
            }
            
            // ⭐ DATABASE DUPLICATE CHECK - PHONE & EMAIL ONLY
$duplicateReasons = [];
$existingContact = null;

// Build query to check duplicates ONLY by phone and email (not alt_phone)
$duplicateQuery = Contact::where('user_id', $targetUserId)
    ->where(function($q) use ($contactData) {
        $hasCondition = false;
        
        if (!empty($contactData['phone'])) {
            $q->orWhere('phone', $contactData['phone']);
            $hasCondition = true;
        }
        
        if (!empty($contactData['email'])) {
            $q->orWhere('email', $contactData['email']);
            $hasCondition = true;
        }
        
        // Ensure at least one condition exists
        if (!$hasCondition) {
            $q->whereRaw('1 = 0'); // No matches
        }
    });

$existingContact = $duplicateQuery->first();
            
            if ($existingContact) {
                // ⭐ Identify specific duplicate reasons - PHONE & EMAIL ONLY
                if (!empty($contactData['phone']) && $existingContact->phone === $contactData['phone']) {
                    $duplicateReasons[] = "📞 Phone: {$contactData['phone']}";
                }
                
                if (!empty($contactData['email']) && $existingContact->email === $contactData['email']) {
                    $duplicateReasons[] = "📧 Email: {$contactData['email']}";
                }
                
                $duplicateReason = implode(' | ', $duplicateReasons);
                
                // ⭐ UPDATE STATUS IF CHANGED
                $this->updateStatusOnDuplicate($existingContact, $initialStatus, $initialRemark, $contactData, $targetUserId, $duplicateReason);
                $this->skippedCount++;
                
                // ⭐ CRITICAL: Skip to next row - DO NOT create duplicate
                continue;
            }
            
            // ⭐ CREATE NEW CONTACT & FOLLOWUP
            try {
                $finalData = array_intersect_key($contactData, array_flip(app(Contact::class)->getFillable()));
                $contact = Contact::create($finalData);
                
                // Track in batch
                $currentRowNum = $rowIndex + 2;
                if (!empty($contactData['phone'])) {
                    $seenInBatch['phones'][trim($contactData['phone'])] = $currentRowNum;
                }
                if (!empty($contactData['alt_phone'])) {
                    $seenInBatch['alt_phones'][trim($contactData['alt_phone'])] = $currentRowNum;
                }
                if (!empty($contactData['email'])) {
                    $seenInBatch['emails'][strtolower(trim($contactData['email']))] = $currentRowNum;
                }
                
                // Create follow-up
                try {
                    $followUpDate = $contactData['creation_date'] ?? now()->toDateString();
                    if ($followUpDate instanceof \Carbon\Carbon) {
                        $followUpDate = $followUpDate->toDateString();
                    }
                    
                    FollowUp::create([
                        'follow_up_date' => $followUpDate, 
                        'status' => $initialStatus,
                        'remarks' => $initialRemark,
                        'user_id' => $targetUserId,
                        'contact_id' => $contact->id,
                    ]);
                } catch (\Exception $e) {
                    Log::error('Follow-up creation failed: ' . $e->getMessage() . ' | Contact ID: ' . $contact->id);
                }

                $this->importedCount++;
            } catch (\Exception $e) {
                Log::error('Contact import error on row ' . ($rowIndex + 2) . ': ' . $e->getMessage());
                $this->skippedCount++;
            }
        }
        
        session()->flash('import_results', [
            'imported' => $this->importedCount,
            'skipped' => $this->skippedCount,
            'duplicates' => $this->duplicatesFound
        ]);
    }
    
    protected function updateStatusOnDuplicate($existingContact, $newStatus, $remark, $data, $targetUserId, $duplicateReason)
    {
        $latestStatus = $existingContact->latestFollowUp ? $existingContact->latestFollowUp->status : 'New';

        if ($newStatus !== $latestStatus) {
            $newRemark = "Status updated via re-import from '{$latestStatus}' to '{$newStatus}'.";
            if (!empty($remark) && $remark != 'Initial contact import.') {
                $newRemark .= " Original sheet remark: {$remark}";
            }

            $existingContact->followUps()->create([
                'follow_up_date' => $data['creation_date'] ?? now()->toDateString(),
                'status' => $newStatus,
                'remarks' => $newRemark,
                'user_id' => $targetUserId,
                'contact_id' => $existingContact->id,
            ]);
            
            Log::info("Duplicate Contact found (User {$targetUserId}) and status updated to: {$newStatus} (ID: {$existingContact->id})");
            
            $this->duplicatesFound[] = [
                'name' => $data['name'] ?? 'Unknown',
                'reason' => $duplicateReason . ' ✅ Status Updated',
                'existing_contact' => $existingContact->name . ' (ID: ' . $existingContact->id . ')',
                'existing_id' => $existingContact->id,
                'match_count' => substr_count($duplicateReason, '|') + 1,
                'match_details' => "Status updated: {$latestStatus} → {$newStatus}"
            ];
        } else {
            $this->duplicatesFound[] = [
                'name' => $data['name'] ?? 'Unknown',
                'reason' => $duplicateReason . ' ⚠️ Unchanged',
                'existing_contact' => $existingContact->name . ' (ID: ' . $existingContact->id . ')',
                'existing_id' => $existingContact->id,
                'match_count' => substr_count($duplicateReason, '|') + 1,
                'match_details' => "Status remains: {$latestStatus} (no change needed)"
            ];
        }
    }

    private function transformDate($value)
    {
        if (empty($value)) {
            return null;
        }

        try {
            if (is_numeric($value)) {
                return Date::excelToDateTimeObject($value)->format('Y-m-d');
            }
            return \Carbon\Carbon::parse($value)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    private function isRowEmpty(array $row)
    {
        foreach ($row as $value) {
            if (!empty(trim((string)$value))) {
                return false;
            }
        }
        return true;
    }

    public function isEmptyWhen(array $row): bool
    {
        $name = $row['name'] ?? $row['organization_name'] ?? $row['contact_person'] ?? null;
        $phone = $row['phone'] ?? $row['mobile'] ?? null;
        
        return empty(trim((string)$name)) && empty(trim((string)$phone));
    }

    public function headingRow(): int
    {
        return 1;
    }
    
    private function isValidExtraData($key, $value)
    {
        $trimmedValue = trim((string)$value);
        
        if (empty($trimmedValue)) {
            return false;
        }
        
        if (is_numeric($key)) {
            return false;
        }
        
        if (empty(trim((string)$key))) {
            return false;
        }
        
        $excludedKeys = ['__rownum__', '__empty', 'unnamed'];
        $normalizedKey = strtolower(trim((string)$key));
        foreach ($excludedKeys as $excluded) {
            if (strpos($normalizedKey, $excluded) !== false) {
                return false;
            }
        }
        
        return true;
    }
}