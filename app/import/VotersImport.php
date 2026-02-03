<?php

namespace Legacy\Imports;

use App\Models\Voter;

/**
 * Lightweight CSV import helper. The controller now handles CSV import natively.
 * This class is kept for compatibility if other parts of the app reference it.
 */
class VotersImport
{
    /**
     * Import an array of associative rows (e.g. from a CSV parser).
     * Returns number of processed rows.
     */
    public function importRows(array $rows): int
    {
        $count = 0;

        foreach ($rows as $data) {
            if (empty($data['voter_id']) || empty($data['fullname'])) {
                continue;
            }

            $payload = [
                'voter_id' => $data['voter_id'],
                'fullname' => $data['fullname'],
                'email' => $data['email'] ?? null,
                'phone' => $data['phone'] ?? null,
                'course' => $data['course'] ?? null,
                'year_level' => $data['year_level'] ?? null,
                'barcode' => $data['barcode'] ?? ('VOT' . strtoupper(substr(md5(uniqid()), 0, 8))),
                'status' => $data['status'] ?? 'pending',
            ];

            $voter = Voter::where('voter_id', $payload['voter_id'])->first();
            if ($voter) {
                $voter->update($payload);
            } else {
                Voter::create($payload);
            }

            $count++;
        }

        return $count;
    }
}