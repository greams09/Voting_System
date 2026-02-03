<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CandidateController extends Controller
{
    public function index(Request $request)
    {
        $query = Candidate::query();
        
        // Search functionality
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('fullname', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Filter by position
        if ($request->has('position') && $request->position !== 'all') {
            $query->where('position', $request->position);
        }
        
        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        $candidates = $query->orderBy('position')->orderBy('fullname')->paginate(12);
        
        // Get positions from positions table for filter (keeps candidates grouped by the position name)
    $positions = Position::ordered()->pluck('name');
        
        // Statistics
        $stats = [
            'total' => Candidate::count(),
            'active' => Candidate::where('status', 'active')->count(),
            'inactive' => Candidate::where('status', 'inactive')->count(),
            'positions' => Candidate::distinct('position')->count(),
        ];
        
        return view('admin.candidates.index', compact('candidates', 'positions', 'stats'));
    }
    
    public function create()
    {
    $positions = Position::where('status', 1)->ordered()->pluck('name');
        return view('admin.candidates.create', compact('positions'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            // position must exist in positions table (by name)
            'position' => 'required|string|exists:positions,name|max:100',
            // allow any common image type; the `image` rule accepts jpeg,png,bmp,gif,svg,webp
            'photo' => 'nullable|image|max:5120',
            'bio' => 'nullable|string|max:1000',
            'department' => 'nullable|string|max:100',
            'year_level' => 'nullable|integer|min:1|max:5',
            'email' => 'nullable|email|unique:candidates,email',
            'phone' => 'nullable|string|max:20',
            'campaign_slogan' => 'nullable|string|max:255',
            'platform' => 'nullable|array',
            'status' => 'required|in:active,inactive'
        ]);
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $filename = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
            $photo->storeAs('public/candidates', $filename);
            $validated['photo'] = $filename;
        }

        // Attach position_id based on selected position name
        $position = Position::where('name', $validated['position'])->first();
        if ($position) {
            $validated['position_id'] = $position->id;
            // keep the position name for backward compatibility
            $validated['position'] = $position->name;
        }

        Candidate::create($validated);

        return redirect()->route('admin.candidates.index')
            ->with('success', 'Candidate created successfully.');
    }
    
    public function show(Candidate $candidate)
    {
        return view('admin.candidates.show', compact('candidate'));
    }
    
    public function edit(Candidate $candidate)
    {
    $positions = Position::where('status', 1)->ordered()->pluck('name');
        return view('admin.candidates.edit', compact('candidate', 'positions'));
    }
    
    public function update(Request $request, Candidate $candidate)
    {
        $validated = $request->validate([
            'fullname' => 'required|string|max:255',
            'position' => 'required|string|exists:positions,name|max:100',
            'photo' => 'nullable|image|max:5120',
            'bio' => 'nullable|string|max:1000',
            'department' => 'nullable|string|max:100',
            'year_level' => 'nullable|integer|min:1|max:5',
            'email' => 'nullable|email|unique:candidates,email,' . $candidate->id,
            'phone' => 'nullable|string|max:20',
            'campaign_slogan' => 'nullable|string|max:255',
            'platform' => 'nullable|array',
            'status' => 'required|in:active,inactive'
        ]);
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($candidate->photo) {
                Storage::delete('public/candidates/' . $candidate->photo);
            }
            
            $photo = $request->file('photo');
            $filename = time() . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
            $photo->storeAs('public/candidates', $filename);
            $validated['photo'] = $filename;
        } elseif ($request->has('remove_photo')) {
            // Remove photo if checkbox is checked
            if ($candidate->photo) {
                Storage::delete('public/candidates/' . $candidate->photo);
                $validated['photo'] = null;
            }
        }
        
        // Update position_id if position changed (selected from positions list)
        if (isset($validated['position'])) {
            $position = Position::where('name', $validated['position'])->first();
            if ($position) {
                $validated['position_id'] = $position->id;
                $validated['position'] = $position->name;
            }
        }

        $candidate->update($validated);

        return redirect()->route('admin.candidates.index')
            ->with('success', 'Candidate updated successfully.');
    }
    
    public function destroy(Candidate $candidate)
    {
        // Delete photo if exists
        if ($candidate->photo) {
            Storage::delete('public/candidates/' . $candidate->photo);
        }
        
        $candidate->delete();

        return redirect()->route('admin.candidates.index')
            ->with('success', 'Candidate deleted successfully.');
    }
    
    public function toggleStatus(Candidate $candidate)
    {
        $candidate->status = $candidate->status === 'active' ? 'inactive' : 'active';
        $candidate->save();
        
        return redirect()->route('admin.candidates.index')
            ->with('success', 'Candidate status updated successfully.');
    }
    
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'candidate_ids' => 'required|array',
            'candidate_ids.*' => 'exists:candidates,id'
        ]);
        
        switch ($request->action) {
            case 'activate':
                Candidate::whereIn('id', $request->candidate_ids)->update(['status' => 'active']);
                $message = 'Selected candidates activated successfully.';
                break;
                
            case 'deactivate':
                Candidate::whereIn('id', $request->candidate_ids)->update(['status' => 'inactive']);
                $message = 'Selected candidates deactivated successfully.';
                break;
                
            case 'delete':
                $candidates = Candidate::whereIn('id', $request->candidate_ids)->get();
                foreach ($candidates as $candidate) {
                    if ($candidate->photo) {
                        Storage::delete('public/candidates/' . $candidate->photo);
                    }
                    $candidate->delete();
                }
                $message = 'Selected candidates deleted successfully.';
                break;
        }
        
    return redirect()->route('admin.candidates.index')->with('success', $message);
    }
}