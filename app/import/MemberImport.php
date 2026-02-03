<?php

namespace App\Imports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class MembersImport implements ToModel, WithHeadingRow, WithValidation
{
    public function model(array $row)
    {
        return new Member([
            'first_name' => $row['first_name'],
            'middle_name' => $row['middle_name'] ?? null,
            'last_name' => $row['last_name'],
            'suffix' => $row['suffix'] ?? null,
            'gender' => $row['gender'] ?? 'male',
            'birth_date' => isset($row['birth_date']) ? Carbon::parse($row['birth_date']) : null,
            'contact_number' => $row['contact_number'],
            'email' => $row['email'],
            'address' => $row['address'],
            'city' => $row['city'],
            'province' => $row['province'],
            'zip_code' => $row['zip_code'],
            'membership_type' => $row['membership_type'] ?? 'regular',
            'date_joined' => isset($row['date_joined']) ? Carbon::parse($row['date_joined']) : now(),
            'membership_status' => $row['membership_status'] ?? 'active',
            'committee' => $row['committee'] ?? null,
            'position' => $row['position'] ?? null,
            'emergency_contact_name' => $row['emergency_contact_name'] ?? null,
            'emergency_contact_number' => $row['emergency_contact_number'] ?? null,
            'remarks' => $row['remarks'] ?? null,
        ]);
    }
    
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'gender' => 'nullable|in:male,female,other',
            'birth_date' => 'nullable|date',
            'contact_number' => 'required|string|max:20',
            'email' => [
                'required',
                'email',
                Rule::unique('members', 'email')->whereNull('deleted_at')
            ],
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'zip_code' => 'required|string|max:10',
            'membership_type' => 'nullable|string|max:50',
            'date_joined' => 'nullable|date',
            'membership_status' => 'nullable|in:active,inactive,suspended',
        ];
    }
    
    public function customValidationMessages()
    {
        return [
            'email.required' => 'Email is required',
            'email.unique' => 'Email already exists',
            'first_name.required' => 'First name is required',
            'last_name.required' => 'Last name is required',
            'contact_number.required' => 'Contact number is required',
            'address.required' => 'Address is required',
            'city.required' => 'City is required',
            'province.required' => 'Province is required',
            'zip_code.required' => 'ZIP code is required',
        ];
    }
}