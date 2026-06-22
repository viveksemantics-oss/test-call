<?php

namespace App\Imports;

use App\Models\Contact;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ContactsImport
{
    protected $importedCount = 0;
    protected $skippedCount = 0;
    protected $errors = [];

    /**
     * Import contacts from a CSV file.
     *
     * @param string $filePath
     * @return bool
     */
    public function import($filePath)
    {
        if (!file_exists($filePath) || !is_readable($filePath)) {
            $this->errors[] = "File is not readable.";
            return false;
        }

        if (($handle = fopen($filePath, 'r')) !== false) {
            // Check for UTF-8 BOM and skip it if present
            $bom = fread($handle, 3);
            if ($bom !== "\xEF\xBB\xBF") {
                rewind($handle);
            }

            // Read the header row
            $header = fgetcsv($handle, 1000, ',');
            if (!$header) {
                $this->errors[] = "CSV file is empty or invalid.";
                fclose($handle);
                return false;
            }

            // Normalize header columns (trim spaces, lowercase, etc.)
            $header = array_map(function($h) {
                return strtolower(trim($h));
            }, $header);

            // Required headers: name, phone
            $nameIdx = array_search('name', $header);
            $phoneIdx = array_search('phone', $header);
            if ($phoneIdx === false) {
                $phoneIdx = array_search('phone_number', $header);
            }
            $emailIdx = array_search('email', $header);
            $companyIdx = array_search('company', $header);
            $designationIdx = array_search('designation', $header);
            $addressIdx = array_search('address', $header);
            $leadSourceIdx = array_search('lead_source', $header);
            $priorityIdx = array_search('priority', $header);

            if ($nameIdx === false || $phoneIdx === false) {
                $this->errors[] = "Missing required columns in CSV header. Required: 'name' and 'phone'";
                fclose($handle);
                return false;
            }

            $rowNumber = 1; // Header is row 1
            while (($row = fgetcsv($handle, 1000, ',')) !== false) {
                $rowNumber++;
                
                // Skip empty rows
                if (empty($row) || (count($row) === 1 && empty($row[0]))) {
                    continue;
                }

                // Map row data
                $name = isset($row[$nameIdx]) ? trim($row[$nameIdx]) : '';
                $phone = isset($row[$phoneIdx]) ? trim($row[$phoneIdx]) : '';
                $email = isset($row[$emailIdx]) ? trim($row[$emailIdx]) : null;
                $company = isset($row[$companyIdx]) ? trim($row[$companyIdx]) : null;
                $designation = isset($row[$designationIdx]) ? trim($row[$designationIdx]) : null;
                $address = isset($row[$addressIdx]) ? trim($row[$addressIdx]) : null;
                $leadSource = isset($row[$leadSourceIdx]) ? trim($row[$leadSourceIdx]) : 'Import';
                $priority = isset($row[$priorityIdx]) ? trim($row[$priorityIdx]) : 'medium';

                // Basic validation
                $rowData = [
                    'name' => $name,
                    'phone' => $phone,
                    'email' => $email,
                    'company' => $company,
                    'designation' => $designation,
                    'address' => $address,
                    'lead_source' => $leadSource,
                    'priority' => strtolower($priority)
                ];

                $validator = Validator::make($rowData, [
                    'name' => 'required|string|max:255',
                    'phone' => 'required|string|max:20',
                    'email' => 'nullable|email|max:255',
                    'priority' => 'nullable|in:low,medium,high'
                ]);

                if ($validator->fails()) {
                    $this->errors[] = "Row {$rowNumber} validation failed: " . implode(', ', $validator->errors()->all());
                    $this->skippedCount++;
                    continue;
                }

                // Check if contact already exists for this user
                $existing = Contact::where('user_id', Auth::id())
                                  ->where('phone_number', $phone)
                                  ->first();

                if ($existing) {
                    $this->skippedCount++;
                    $this->errors[] = "Row {$rowNumber}: Phone number {$phone} already exists";
                    continue;
                }

                try {
                    Contact::create([
                        'user_id' => Auth::id(),
                        'name' => $name,
                        'phone_number' => $phone,
                        'email' => empty($email) ? null : $email,
                        'company' => empty($company) ? null : $company,
                        'designation' => empty($designation) ? null : $designation,
                        'address' => empty($address) ? null : $address,
                        'lead_source' => empty($leadSource) ? 'Import' : $leadSource,
                        'priority' => empty($priority) ? 'medium' : strtolower($priority),
                        'is_active' => true
                    ]);
                    $this->importedCount++;
                } catch (\Exception $e) {
                    $this->errors[] = "Row {$rowNumber} database error: " . $e->getMessage();
                    $this->skippedCount++;
                }
            }
            fclose($handle);
            return true;
        }

        $this->errors[] = "Could not open CSV file.";
        return false;
    }

    public function getImportedCount()
    {
        return $this->importedCount;
    }

    public function getSkippedCount()
    {
        return $this->skippedCount;
    }

    public function getErrors()
    {
        return $this->errors;
    }
}