<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\MembersImport;
use Barryvdh\DomPDF\Facade\Pdf;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $query = Member::query();
        
        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('middle_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('member_id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('contact_number', 'like', "%{$search}%");
            });
        }
        
        // Filter by status
        if ($request->has('membership_status') && $request->membership_status !== 'all') {
            $query->where('membership_status', $request->membership_status);
        }
        
        // Filter by membership type
        if ($request->has('membership_type') && $request->membership_type !== 'all') {
            $query->where('membership_type', $request->membership_type);
        }
        
        // Filter by committee
        if ($request->has('committee') && $request->committee !== 'all') {
            $query->where('committee', $request->committee);
        }
        
        // Filter by gender
        if ($request->has('gender') && $request->gender !== 'all') {
            $query->where('gender', $request->gender);
        }
        
        $members = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Get unique values for filters
        $committees = Member::distinct()->whereNotNull('committee')->pluck('committee')->sort();
        $membershipTypes = Member::distinct()->whereNotNull('membership_type')->pluck('membership_type')->sort();
        
        // Statistics
        $stats = [
            'total' => Member::count(),
            'active' => Member::where('membership_status', 'active')->count(),
            'inactive' => Member::where('membership_status', 'inactive')->count(),
            'suspended' => Member::where('membership_status', 'suspended')->count(),
            'male' => Member::where('gender', 'male')->count(),
            'female' => Member::where('gender', 'female')->count(),
        ];
        
        return view('admin.members.index', compact('members', 'stats', 'committees', 'membershipTypes'));
    }
    
    public function create()
    {
        return view('admin.members.create');
    }
    
    public function store(Request $request)
    {
    $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'suffix' => 'nullable|string|max:10',
            'gender' => 'required|in:male,female,other',
            'birth_date' => 'required|date',
            'contact_number' => 'required|string|max:20',
            'email' => 'required|email|unique:members,email',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'zip_code' => 'required|string|max:10',
            'membership_type' => 'required|string|max:50',
            'date_joined' => 'required|date',
            'membership_status' => 'required|in:active,inactive,suspended',
            'committee' => 'nullable|string|max:100',
            'position' => 'nullable|string|max:100',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_number' => 'nullable|string|max:20',
            // Allow comma-separated strings from the form and parse them below
            'skills' => 'nullable|string',
            'interests' => 'nullable|string',
            'remarks' => 'nullable|string|max:500',
        ]);
        
        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            $image = $request->file('profile_image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/members', $filename);
            $validated['profile_image'] = $filename;
        }
        
        // Convert comma-separated strings into JSON arrays
        if (!empty($validated['skills'])) {
            if (is_string($validated['skills'])) {
                $skillsArr = array_filter(array_map('trim', explode(',', $validated['skills'])));
            } elseif (is_array($validated['skills'])) {
                $skillsArr = $validated['skills'];
            } else {
                $skillsArr = [];
            }
            $validated['skills'] = !empty($skillsArr) ? json_encode(array_values($skillsArr)) : null;
        } else {
            $validated['skills'] = null;
        }

        if (!empty($validated['interests'])) {
            if (is_string($validated['interests'])) {
                $interestsArr = array_filter(array_map('trim', explode(',', $validated['interests'])));
            } elseif (is_array($validated['interests'])) {
                $interestsArr = $validated['interests'];
            } else {
                $interestsArr = [];
            }
            $validated['interests'] = !empty($interestsArr) ? json_encode(array_values($interestsArr)) : null;
        } else {
            $validated['interests'] = null;
        }
        
        $member = Member::create($validated);

        // Generate member ID after creation
        $member->generateMemberId();

        // Also create a corresponding Voter record so members are voters by default
        try {
            // Prepare voter payload
            $voterPayload = [
                'voter_id' => $member->member_id,
                'fullname' => $member->full_name,
                'email' => $member->email ?? null,
                'phone' => $member->contact_number ?? null,
                'status' => $member->membership_status === 'active' ? 'active' : 'inactive',
                // Ensure barcode is generated because the DB requires a unique, non-null barcode
                'barcode' => 'VOT' . strtoupper(substr(md5(uniqid()), 0, 8)),
                // Map member fields to voter display columns
                'birth_date' => $member->birth_date ?? null,
                'sex' => $member->gender ?? null,
                // Use committee as branch, membership_type as reg_type, and course/year_level join for class
                'branch' => $member->committee ?? null,
                'reg_type' => $member->membership_type ?? null,
                'course' => $member->position ?? null,
                'year_level' => null,
            ];

            // If a voter with same voter_id exists, update it; otherwise create new
            $existing = \App\Models\Voter::where('voter_id', $voterPayload['voter_id'])->first();
            if ($existing) {
                $existing->update($voterPayload);
            } else {
                \App\Models\Voter::create($voterPayload);
            }
        } catch (\Exception $e) {
            // Don't block member creation on voter errors; log and continue
            \Log::error('Failed to create linked voter for member ' . $member->id . ': ' . $e->getMessage());
        }

        // Redirect to voters list so the newly-created voter is visible immediately
        return redirect()->route('admin.voters.index')
            ->with('success', 'Member created and linked voter created successfully.');
    }
    
    public function show(Member $member)
    {
        return view('admin.members.show', compact('member'));
    }
    
    public function edit(Member $member)
    {
        return view('admin.members.edit', compact('member'));
    }
    
    public function update(Request $request, Member $member)
    {
    $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'middle_name' => 'nullable|string|max:100',
            'last_name' => 'required|string|max:100',
            'suffix' => 'nullable|string|max:10',
            'gender' => 'required|in:male,female,other',
            'birth_date' => 'required|date',
            'contact_number' => 'required|string|max:20',
            'email' => 'required|email|unique:members,email,' . $member->id,
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'province' => 'required|string|max:100',
            'zip_code' => 'required|string|max:10',
            'membership_type' => 'required|string|max:50',
            'date_joined' => 'required|date',
            'membership_status' => 'required|in:active,inactive,suspended',
            'committee' => 'nullable|string|max:100',
            'position' => 'nullable|string|max:100',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'emergency_contact_name' => 'nullable|string|max:100',
            'emergency_contact_number' => 'nullable|string|max:20',
            // Accept skills and interests as comma-separated strings when updating
            'skills' => 'nullable|string',
            'interests' => 'nullable|string',
            'remarks' => 'nullable|string|max:500',
        ]);
        
        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($member->profile_image) {
                Storage::delete('public/members/' . $member->profile_image);
            }
            
            $image = $request->file('profile_image');
            $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('public/members', $filename);
            $validated['profile_image'] = $filename;
        } elseif ($request->has('remove_profile_image')) {
            // Remove profile image if checkbox is checked
            if ($member->profile_image) {
                Storage::delete('public/members/' . $member->profile_image);
                $validated['profile_image'] = null;
            }
        }
        
        // Convert comma-separated strings into JSON arrays for update
        if (!empty($validated['skills'])) {
            if (is_string($validated['skills'])) {
                $skillsArr = array_filter(array_map('trim', explode(',', $validated['skills'])));
            } elseif (is_array($validated['skills'])) {
                $skillsArr = $validated['skills'];
            } else {
                $skillsArr = [];
            }
            $validated['skills'] = !empty($skillsArr) ? json_encode(array_values($skillsArr)) : null;
        } else {
            $validated['skills'] = null;
        }

        if (!empty($validated['interests'])) {
            if (is_string($validated['interests'])) {
                $interestsArr = array_filter(array_map('trim', explode(',', $validated['interests'])));
            } elseif (is_array($validated['interests'])) {
                $interestsArr = $validated['interests'];
            } else {
                $interestsArr = [];
            }
            $validated['interests'] = !empty($interestsArr) ? json_encode(array_values($interestsArr)) : null;
        } else {
            $validated['interests'] = null;
        }
        
        $member->update($validated);

        // Sync changes to the linked voter record if it exists
        try {
            $voter = \App\Models\Voter::where('voter_id', $member->member_id)->first();
            if ($voter) {
                $voterPayload = [
                    'fullname' => $member->full_name,
                    'email' => $member->email ?? null,
                    'phone' => $member->contact_number ?? null,
                    'status' => $member->membership_status === 'active' ? 'active' : 'inactive',
                    'birth_date' => $member->birth_date ?? null,
                    'sex' => $member->gender ?? null,
                    'branch' => $member->committee ?? null,
                    'reg_type' => $member->membership_type ?? null,
                    'course' => $member->position ?? null,
                ];
                // If barcode was previously empty (legacy rows), generate one to satisfy DB unique constraint
                if (empty($voter->barcode)) {
                    $voter->barcode = 'VOT' . strtoupper(substr(md5(uniqid()), 0, 8));
                }
                $voter->update($voterPayload);
            }
        } catch (\Exception $e) {
            \Log::error('Failed to sync voter for member update ' . $member->id . ': ' . $e->getMessage());
        }

        return redirect()->route('admin.voters.index')
            ->with('success', 'Member updated and linked voter synced successfully.');
    }
    
    public function destroy(Member $member)
    {
        // Delete profile image if exists
        if ($member->profile_image) {
            Storage::delete('public/members/' . $member->profile_image);
        }
        // Delete linked voter if exists
        try {
            $voter = \App\Models\Voter::where('voter_id', $member->member_id)->first();
            if ($voter) {
                $voter->delete();
            }
        } catch (\Exception $e) {
            \Log::error('Failed to delete linked voter for member ' . $member->id . ': ' . $e->getMessage());
        }

        $member->delete();

        return redirect()->route('admin.voters.index')
            ->with('success', 'Member and linked voter deleted successfully.');
    }
    
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv'
        ]);
        
        try {
            Excel::import(new MembersImport, $request->file('file'));
            
            return redirect()->route('admin.members.index')
                ->with('success', 'Members imported successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.members.index')
                ->with('error', 'Error importing members: ' . $e->getMessage());
        }
    }
    
    public function export(Request $request)
    {
        // Stream a CSV export to avoid depending on maatwebsite/excel in environments
        // where the package or required PHP extensions are not available.
        $filename = 'members-' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $columns = [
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
            'Remarks',
        ];

        $callback = function () use ($columns) {
            $out = fopen('php://output', 'w');
            // Write header
            fputcsv($out, $columns);

            // Stream members to avoid memory spikes for large datasets
            foreach (\App\Models\Member::cursor() as $member) {
                $row = [
                    $member->member_id,
                    $member->full_name,
                    ucfirst(optional($member)->gender),
                    optional($member->birth_date) ? $member->birth_date->format('Y-m-d') : '',
                    method_exists($member, 'age') ? $member->age : (optional($member->birth_date) ? $member->birth_date->age : ''),
                    $member->contact_number,
                    $member->email,
                    isset($member->address) ? $member->address : '',
                    $member->membership_type,
                    optional($member->date_joined) ? $member->date_joined->format('Y-m-d') : '',
                    ucfirst($member->membership_status),
                    $member->committee,
                    $member->position,
                    $member->emergency_contact_name,
                    $member->emergency_contact_number,
                    $member->remarks,
                ];

                fputcsv($out, $row);
            }

            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
    
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,suspend,delete',
            'member_ids' => 'required|array',
            'member_ids.*' => 'exists:members,id'
        ]);
        
        $members = Member::whereIn('id', $request->member_ids)->get();
        
        switch ($request->action) {
            case 'activate':
                $members->each->activate();
                $message = 'Selected members activated successfully.';
                break;
                
            case 'deactivate':
                $members->each->deactivate();
                $message = 'Selected members deactivated successfully.';
                break;
                
            case 'suspend':
                $members->each->suspend();
                $message = 'Selected members suspended successfully.';
                break;
                
            case 'delete':
                foreach ($members as $member) {
                    if ($member->profile_image) {
                        Storage::delete('public/members/' . $member->profile_image);
                    }
                    $member->delete();
                }
                $message = 'Selected members deleted successfully.';
                break;
        }
        
        return redirect()->route('admin.members.index')->with('success', $message);
    }
    
    public function toggleStatus(Member $member)
    {
        if ($member->membership_status === 'active') {
            $member->deactivate();
            $message = 'Member deactivated successfully.';
        } else {
            $member->activate();
            $message = 'Member activated successfully.';
        }
        
        return redirect()->route('admin.members.index')
            ->with('success', $message);
    }
    
    public function generateID(Member $member)
    {
        $member->generateMemberId();
        
        return redirect()->route('admin.members.show', $member)
            ->with('success', 'Member ID generated successfully.');
    }
    
    public function downloadTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="members-template.csv"',
        ];
        
        $columns = [
            'first_name',
            'middle_name',
            'last_name',
            'suffix',
            'gender',
            'birth_date',
            'contact_number',
            'email',
            'address',
            'city',
            'province',
            'zip_code',
            'membership_type',
            'date_joined',
            'membership_status',
            'committee',
            'position',
            'emergency_contact_name',
            'emergency_contact_number',
            'remarks'
        ];
        
        $callback = function() use ($columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            
            // Add example data
            $example = [
                'John',
                'Michael',
                'Doe',
                'Jr.',
                'male',
                '1990-05-15',
                '09123456789',
                'john@example.com',
                '123 Main Street',
                'Cebu City',
                'Cebu',
                '6000',
                'regular',
                '2024-01-15',
                'active',
                'Membership',
                'Member',
                'Jane Doe',
                '09123456788',
                'New member'
            ];
            fputcsv($file, $example);
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
    
    public function exportPDF(Member $member)
    {
        $pdf = Pdf::loadView('admin.members.pdf', compact('member'));
        
        return $pdf->download('member-' . $member->member_id . '.pdf');
    }
}