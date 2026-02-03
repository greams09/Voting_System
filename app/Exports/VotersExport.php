<?php

namespace App\Exports;

use App\Models\Voter;

/**
 * Lightweight replacement for the previous Excel export class.
 * This class provides helper methods but does not depend on maatwebsite/excel.
 */
class VotersExport
{
    public function getHeadings(): array
    {
        return [
            'Voter ID',
            'Full Name',
            'Email',
            'Phone',
            'Course',
            'Year Level',
            'Barcode',
            'Status',
            'Registration Date',
            'Has Voted'
        ];
    }

    public function rows()
    {
        return Voter::orderBy('created_at', 'desc')->cursor();
    }

    public function mapRow($voter): array
    {
        return [
            $voter->voter_id,
            $voter->fullname,
            $voter->email,
            $voter->phone,
            $voter->course,
            $voter->year_level,
            $voter->barcode,
            ucfirst($voter->status),
            optional($voter->created_at)->format('Y-m-d H:i:s'),
            $voter->has_voted ? 'Yes' : 'No',
        ];
    }
}
