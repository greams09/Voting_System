@extends('layouts.admin')

@section('content')


<div class="card">
      <div class="page-actions">
            <h2>Positions</h2>
            <div>
                  <a href="{{ route('admin.positions.create') }}" class="btn btn-primary">+ Add Position</a>
            </div>
      </div>

      <div class="mb-12">
            <table class="table">
                  <thead>
                        <tr>
                              <th>#</th>
                              <th>Name</th>
                              <th>Max Vote</th>
                              <th>Status</th>
                              <th>Action</th>
                        </tr>
                  </thead>
                  <tbody>
                  @foreach($positions as $p)
                        <tr>
                              <td>{{ $p->sort_order }}</td>
                              <td>{{ $p->name }}</td>
                              <td>{{ $p->max_vote }}</td>
                              <td>{{ $p->status ? 'Active' : 'Inactive' }}</td>
                              <td>
                                    <a href="{{ route('admin.positions.edit',$p->id) }}" class="btn">Edit</a>
                              </td>
                        </tr>
                  @endforeach
                  </tbody>
            </table>
      </div>

      <div>
            {{ $positions->links('pagination::simple-default') }}
      </div>

</div>

@endsection
