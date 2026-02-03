@extends('layouts.admin')

@section('content')

<div class="card">
	<div class="page-actions">
		<h2>Add Position</h2>
		<a href="{{ route('admin.positions.index') }}" class="btn">Back</a>
	</div>

	<form method="POST" action="{{ route('admin.positions.store') }}">
		@csrf

		<div class="mb-12">
			<label class="form-label">Name</label>
			<input class="form-control" name="name" placeholder="Position Name">
		</div>

		<div class="mb-12">
			<label class="form-label">Description</label>
			<textarea class="form-control" name="description" placeholder="Description"></textarea>
		</div>

		<div class="form-row mb-12">
			<div style="flex:1">
				<label class="form-label">Max Vote</label>
				<input class="form-control" type="number" name="max_vote" value="1">
			</div>
			<div style="width:160px">
				<label class="form-label">Status</label>
				<select class="form-control" name="status">
					<option value="1">Active</option>
					<option value="0">Inactive</option>
				</select>
			</div>
		</div>



		<div class="mb-12">
			<label class="form-label">Order (optional)</label>
			<input class="form-control" type="number" name="order" min="1" placeholder="e.g. 2 - place at position number">
			<small class="text-muted">If provided, this will place the position at the given order number.</small>
		</div>

		<div>
			<button class="btn btn-primary" type="submit">Save</button>
		</div>
	</form>
</div>

@endsection
