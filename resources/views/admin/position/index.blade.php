@extends('layouts.admin')

@section('content')

<h2>Positions</h2>

<a href="{{ route('admin.positions.create') }}" class="btn">+ Add Position</a>

<table border="1" width="100%">

<tr>
<th>Name</th>
<th>Max Vote</th>
<th>Status</th>
<th>Action</th>
</tr>

@foreach($positions as $p)

<tr>
<td>{{ $p->name }}</td>
<td>{{ $p->max_vote }}</td>
<td>{{ $p->status ? 'Active':'Inactive' }}</td>

<td>
<a href="{{ route('admin.positions.edit',$p->id) }}">Edit</a>

<form action="{{ route('admin.positions.destroy',$p->id) }}"
      method="POST"
      style="display:inline">
@csrf
@method('DELETE')
<button>Delete</button>
</form>
</td>
</tr>

@endforeach

</table>

{{ $positions->links() }}

@endsection
