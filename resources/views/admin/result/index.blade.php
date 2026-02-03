<h2>Election Results</h2>

<table border="1">

<tr>
<th>Name</th>
<th>Position</th>
<th>Votes</th>
</tr>

@foreach($results as $r)

<tr>
<td>{{ $r->fullname }}</td>
<td>{{ $r->position }}</td>
<td>{{ $r->votes_count }}</td>
</tr>

@endforeach

</table>
