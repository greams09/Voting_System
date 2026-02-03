<?php

namespace App\Exports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MembersExport implements FromCollection, WithHeadings, WithMapping, WithStyles
{
    public function collection()
    {
        return Member::all();
    }
    
    public function headings(): array
    {
        return [
            'Member ID',
            'Full Name',
            'Gender',
            'Birth Date',
            'Age',
            'Contact Number',
            'Email',
            'Address',
            'Membership Type',
            'Date Joined',
            'Membership Status',
            'Committee',
            'Position',
            'Emergency Contact',
            'Emergency Number',
            'Remarks'
        ];
    }
    
    public function map($member): array
    {
        return [
            $member->member_id,
            $member->full_name,
            ucfirst($member->gender),
            $member->birth_date->format('Y-m-d'),
            $member->age,
            $member->contact_number,
            $member->email,
            $member->formatted_address,
            $member->membership_type,
            $member->date_joined->format('Y-m-d'),
            ucfirst($member->membership_status),
            $member->committee,
            $member->position,
            $member->emergency_contact_name,
            $member->emergency_contact_number,
            $member->remarks
        ];
    }
    
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
            'A' => ['width' => 15],
            'B' => ['width' => 25],
            'C' => ['width' => 10],
            'D' => ['width' => 12],
            'E' => ['width' => 5],
            'F' => ['width' => 15],
            'G' => ['width' => 25],
            'H' => ['width' => 30],
            'I' => ['width' => 15],
            'J' => ['width' => 12],
            'K' => ['width' => 15],
            'L' => ['width' => 15],
            'M' => ['width' => 15],
            'N' => ['width' => 20],
            'O' => ['width' => 15],
            'P' => ['width' => 30],
        ];
    }
}