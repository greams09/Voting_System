@extends('layouts.admin')

@section('content')

<div class="card">
	<div class="page-actions">
		<h2>Edit Position</h2>
		<a href="{{ route('admin.positions.index') }}" class="btn">Back</a>
	</div>

	<form method="POST" action="{{ route('admin.positions.update',$position->id) }}">
		@csrf
		@method('PUT')

		<div class="mb-12">
			<label class="form-label">Order</label>
			<input class="form-control" type="number" name="order" min="1" value="{{ $position->sort_order }}">
			<small class="text-muted">Set the numeric order (1 = top). Leave blank to keep current.</small>
		</div>

		<div class="mb-12">
			<label class="form-label">Name</label>
			<input class="form-control" name="name" value="{{ $position->name }}">
		</div>

		<div class="mb-12">
			<label class="form-label">Description</label>
			<textarea class="form-control" name="description">{{ $position->description }}</textarea>
		</div>

		<div class="form-row mb-12">
			<div style="flex:1">
				<label class="form-label">Max Vote</label>
				<input class="form-control" type="number" name="max_vote" value="{{ $position->max_vote }}">
			</div>
			<div style="width:160px">
				<label class="form-label">Status</label>
				<select class="form-control" name="status">
					<option value="1" {{ $position->status ? 'selected' : '' }}>Active</option>
					<option value="0" {{ !$position->status ? 'selected' : '' }}>Inactive</option>
				</select>
			</div>
		</div>



		<div>
			<button class="btn btn-primary" type="submit">Update</button>
		</div>
	</form>

</form>
</div>

@endsection
