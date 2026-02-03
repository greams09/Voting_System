@extends('layouts.admin')

@section('content')
    <h1>Election Results</h1>

    @if($results->isEmpty())
        <p>No results available yet.</p>
    @else
        <table style="width:100%; border-collapse: collapse;">
            <thead>
                <tr>
                    <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Position</th>
                    <th style="text-align:left; padding:8px; border-bottom:1px solid #ddd;">Candidate</th>
                    <th style="text-align:right; padding:8px; border-bottom:1px solid #ddd;">Votes</th>
                </tr>
            </thead>
            <tbody>
                @foreach($results as $candidate)
                    <tr>
                        <td style="padding:8px; border-bottom:1px solid #eee;">{{ optional($candidate->position)->name ?? '—' }}</td>
                        <td style="padding:8px; border-bottom:1px solid #eee;">{{ $candidate->fullname }}</td>
                        <td style="padding:8px; border-bottom:1px solid #eee; text-align:right;">{{ $candidate->votes_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

@endsection
