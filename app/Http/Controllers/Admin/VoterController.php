<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voter;
use Illuminate\Http\Request;
// Using native CSV handling to avoid external package requirements

class VoterController extends Controller
{
    public function index(Request $request)
    {
        $query = Voter::query();
        
        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                  ->orWhere('voter_id', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        // Filter by voting status
        if ($request->has('has_voted') && $request->has_voted !== 'all') {
            $query->where('has_voted', $request->has_voted == 'yes');
        }
        
        $voters = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Statistics
        $stats = [
            'total' => Voter::count(),
            'active' => Voter::where('status', 'active')->count(),
            'pending' => Voter::where('status', 'pending')->count(),
            'inactive' => Voter::where('status', 'inactive')->count(),
            'voted' => Voter::where('has_voted', true)->count(),
        ];
        
        return view('admin.voters.index', compact('voters', 'stats'));
    }
    
    public function create()
    {
        return view('admin.voters.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'voter_id' => 'required|string|max:50|unique:voters,voter_id',
            'fullname' => 'required|string|max:255',
            'email' => 'nullable|email|unique:voters,email',
            'phone' => 'nullable|string|max:20',
            'course' => 'nullable|string|max:100',
            'year_level' => 'nullable|integer|min:1|max:5',
            'status' => 'required|in:active,pending,inactive',
        ]);
        
        // Generate barcode automatically if not provided
        if (empty($validated['barcode'])) {
            $validated['barcode'] = 'VOT' . strtoupper(substr(md5(uniqid()), 0, 8));
        }
        
        Voter::create($validated);
        
        return redirect()->route('admin.voters.index')
            ->with('success', 'Voter created successfully.');
    }
    
    public function show(Voter $voter)
    {
        return view('admin.voters.show', compact('voter'));
    }
    
    public function edit(Voter $voter)
    {
        return view('admin.voters.edit', compact('voter'));
    }
    
    public function update(Request $request, Voter $voter)
    {
        $validated = $request->validate([
            'voter_id' => 'required|string|max:50|unique:voters,voter_id,' . $voter->id,
            'fullname' => 'required|string|max:255',
            'email' => 'nullable|email|unique:voters,email,' . $voter->id,
            'phone' => 'nullable|string|max:20',
            'course' => 'nullable|string|max:100',
            'year_level' => 'nullable|integer|min:1|max:5',
            'status' => 'required|in:active,pending,inactive',
        ]);
        
        $voter->update($validated);
        
        return redirect()->route('admin.voters.index')
            ->with('success', 'Voter updated successfully.');
    }
    
    public function destroy(Voter $voter)
    {
        $voter->delete();
        
        return redirect()->route('admin.voters.index')
            ->with('success', 'Voter deleted successfully.');
    }
    
    public function import(Request $request)
    {
        // For now we support CSV import using native PHP to avoid requiring
        // maatwebsite/excel and extra PHP extensions on the host.
        $request->validate([
            'file' => 'required|mimes:csv,txt'
        ]);

        $file = $request->file('file');

        if (!$file || !$file->isValid()) {
            return redirect()->route('admin.voters.index')
                ->with('error', 'Uploaded file is not valid.');
        }

        $path = $file->getRealPath();

        try {
            $handle = fopen($path, 'r');
            if ($handle === false) {
                throw new \Exception('Unable to open uploaded file.');
            }

            $header = null;
            $rowCount = 0;

            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                // Skip empty rows
                if ($header === null) {
                    $header = $row;
                    continue;
                }

                if (count($row) === 0) {
                    continue;
                }

                $data = array_combine($header, $row);
                if ($data === false) {
                    // header/row mismatch, skip
                    continue;
                }

                // Minimal mapping: only map known columns
                $payload = [];
                foreach (['voter_id','fullname','email','phone','course','year_level','status'] as $col) {
                    if (isset($data[$col])) {
                        $payload[$col] = trim($data[$col]);
                    }
                }

                // Require voter_id and fullname at minimum
                if (empty($payload['voter_id']) || empty($payload['fullname'])) {
                    continue;
                }

                // Attempt update if voter_id exists, otherwise create
                $voter = \App\Models\Voter::where('voter_id', $payload['voter_id'])->first();

                if ($voter) {
                    $voter->update($payload);
                } else {
                    // Set default values where applicable
                    $payload = array_merge([
                        'email' => null,
                        'phone' => null,
                        'course' => null,
                        'year_level' => null,
                        'status' => 'active'
                    ], $payload);

                    \App\Models\Voter::create($payload);
                }

                $rowCount++;
            }

            fclose($handle);

            return redirect()->route('admin.voters.index')
                ->with('success', "Imported {$rowCount} rows successfully.");
        } catch (\Exception $e) {
            return redirect()->route('admin.voters.index')
                ->with('error', 'Error importing voters: ' . $e->getMessage());
        }
    }
    
    public function export(Request $request)
    {
        // Stream CSV export to avoid dependency on external Excel packages.
        $query = Voter::query();

        // Apply filters similar to index
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                  ->orWhere('voter_id', 'like', "%{$search}%")
                  ->orWhere('barcode', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->has('has_voted') && $request->has_voted !== 'all') {
            $query->where('has_voted', $request->has_voted == 'yes');
        }

        $fileName = 'voters-' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
        ];

        $columns = ['voter_id', 'fullname', 'email', 'phone', 'course', 'year_level', 'status', 'has_voted'];

        $callback = function() use ($query, $columns) {
            $handle = fopen('php://output', 'w');
            // Write header
            fputcsv($handle, $columns);

            // Stream rows
            $query->orderBy('created_at', 'desc')->chunk(200, function($voters) use ($handle) {
                foreach ($voters as $voter) {
                    $row = [
                        $voter->voter_id,
                        $voter->fullname,
                        $voter->email,
                        $voter->phone,
                        $voter->course,
                        $voter->year_level,
                        $voter->status,
                        $voter->has_voted ? '1' : '0'
                    ];
                    fputcsv($handle, $row);
                }
            });

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
    
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'voter_ids' => 'required|array',
            'voter_ids.*' => 'exists:voters,id'
        ]);
        
        switch ($request->action) {
            case 'activate':
                Voter::whereIn('id', $request->voter_ids)->update(['status' => 'active']);
                $message = 'Selected voters activated successfully.';
                break;
                
            case 'deactivate':
                Voter::whereIn('id', $request->voter_ids)->update(['status' => 'inactive']);
                $message = 'Selected voters deactivated successfully.';
                break;
                
            case 'delete':
                Voter::whereIn('id', $request->voter_ids)->delete();
                $message = 'Selected voters deleted successfully.';
                break;
        }
        
        return redirect()->route('admin.voters.index')->with('success', $message);
    }
    
    // Export template for import
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="voters-template.csv"',
        ];
        
        $columns = ['voter_id', 'fullname', 'email', 'phone', 'course', 'year_level', 'status'];
        
        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            
            // Add example data
            $example = [
                '2024-001',
                'John Doe',
                'john@example.com',
                '09123456789',
                'Computer Science',
                '3',
                'active'
            ];
            fputcsv($file, $example);
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}