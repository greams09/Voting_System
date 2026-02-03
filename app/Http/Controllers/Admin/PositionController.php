<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Position;
use Illuminate\Http\Request;

class PositionController extends Controller
{
    public function index()
    {
        $positions = Position::ordered()->paginate(20);
        return view('admin.positions.index', compact('positions'));
    }

    public function create()
    {
        return view('admin.positions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|unique:positions',
            'max_vote'=>'required|integer|min:1'
        ]);

        $data = $request->all();
        // default to appending to end
        $max = Position::max('sort_order');
        $data['sort_order'] = $max ? $max + 1 : 1;

        $position = Position::create($data);

        // If explicit order is requested, use it (overrides place)
        if ($request->filled('order')) {
            $order = max(1, (int)$request->input('order'));
            $position->sort_order = $order;
            $position->save();
            $this->reindex();
        } else {
            // handle place option if no explicit order
            if (isset($data['place'])) {
                if ($data['place'] === 'first') {
                    $min = Position::min('sort_order');
                    $position->sort_order = $min ? $min - 1 : 1;
                    $position->save();
                    $this->reindex();
                } elseif ($data['place'] === 'last') {
                    // already appended to end, nothing to do
                }
            }
        }

        return redirect()->route('admin.positions.index')
            ->with('success','Position created');
    }

    public function edit(Position $position)
    {
        return view('admin.positions.edit', compact('position'));
    }

    public function update(Request $request, Position $position)
    {
        $request->validate([
            'name'=>'required|unique:positions,name,'.$position->id,
            'max_vote'=>'required|integer|min:1'
        ]);

        $data = $request->all();
        $position->update($data);

        // If explicit order provided, set and reindex
        if ($request->filled('order')) {
            $order = max(1, (int)$request->input('order'));
            $position->sort_order = $order;
            $position->save();
            $this->reindex();
        } else {
            // handle place option on update
            if (isset($data['place'])) {
                if ($data['place'] === 'first') {
                    $min = Position::min('sort_order');
                    $position->sort_order = $min ? $min - 1 : 1;
                    $position->save();
                    $this->reindex();
                } elseif ($data['place'] === 'last') {
                    $max = Position::max('sort_order');
                    $position->sort_order = $max ? $max + 1 : 1;
                    $position->save();
                    $this->reindex();
                }
            }
        }

        return redirect()->route('admin.positions.index')
            ->with('success','Position updated');
    }

    public function destroy(Position $position)
    {
        $position->delete();

        return back()->with('success','Position deleted');
    }

    public function toggleStatus(Position $position)
    {
        // Positions use boolean status (1 = active, 0 = inactive)
        $position->status = $position->status ? 0 : 1;
        $position->save();

        return redirect()->route('admin.positions.index')
            ->with('success', 'Position status updated successfully.');
    }

    /**
     * Move position up (earlier) in sort order by swapping with previous
     */
    public function moveUp(Position $position)
    {
        $this->ensureOrder();

        $prev = Position::where('sort_order', '<', $position->sort_order)
            ->orderBy('sort_order', 'desc')
            ->first();

        if ($prev) {
            $tmp = $prev->sort_order;
            $prev->sort_order = $position->sort_order;
            $position->sort_order = $tmp;
            $prev->save();
            $position->save();
        }

        return redirect()->route('admin.positions.index')->with('success', 'Position moved up');
    }

    /**
     * Move position down (later) in sort order by swapping with next
     */
    public function moveDown(Position $position)
    {
        $this->ensureOrder();

        $next = Position::where('sort_order', '>', $position->sort_order)
            ->orderBy('sort_order', 'asc')
            ->first();

        if ($next) {
            $tmp = $next->sort_order;
            $next->sort_order = $position->sort_order;
            $position->sort_order = $tmp;
            $next->save();
            $position->save();
        }

        return redirect()->route('admin.positions.index')->with('success', 'Position moved down');
    }

    public function moveFirst(Position $position)
    {
        $this->ensureOrder();

        $min = Position::min('sort_order');
        $position->sort_order = $min - 1;
        $position->save();
        $this->reindex();

        return redirect()->route('admin.positions.index')->with('success', 'Position moved to first');
    }

    public function moveLast(Position $position)
    {
        $this->ensureOrder();

        $max = Position::max('sort_order');
        $position->sort_order = $max + 1;
        $position->save();
        $this->reindex();

        return redirect()->route('admin.positions.index')->with('success', 'Position moved to last');
    }

    protected function ensureOrder()
    {
        // If any position has null sort_order, reindex everything
        if (Position::whereNull('sort_order')->exists()) {
            $this->reindex();
        }
    }

    protected function reindex()
    {
        $positions = Position::orderBy('sort_order')->orderBy('id')->get();
        $i = 1;
        foreach ($positions as $p) {
            $p->sort_order = $i;
            $p->save();
            $i++;
        }
    }
}

