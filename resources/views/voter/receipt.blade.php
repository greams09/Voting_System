<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Voting Receipt</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        /* Thermal / official receipt style (text-first, no images) */
        body{
            font-family: 'Courier New', Courier, monospace;
            background: #fff;
            color: #000;
            -webkit-print-color-adjust: exact;
        }

        /* Narrow receipt width (about 72-80mm thermal paper). Adjust if needed. */
        .container{width:300px;margin:6px auto;padding:6px}

        .brand { text-align:center; font-weight:700; font-size:16px; letter-spacing:1px }
        .subtitle { text-align:center; font-size:12px; margin-top:4px }
        .divider { border-top:1px dashed #000; margin:8px 0; }

        .field{display:flex;justify-content:space-between;padding:4px 0;font-size:12px}
        .note{font-size:11px;color:#222}

        .vote-list {margin-top:6px}
        .vote-item {padding:4px 0;font-size:12px}
        .vote-pos {font-weight:700}
        .vote-cand {margin-left:6px}

        .footer { text-align:center; font-size:10px; margin-top:8px }

        @page { size: 80mm auto; margin: 4mm; }
        @media print {
            .btn, a.btn { display: none; }
            body { margin:0 }
            .container { box-shadow:none; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="brand">{{ strtoupper(config('app.name', 'OIC COOPERATIVE')) }}</div>
        <div class="subtitle">OFFICIAL ELECTION RECEIPT</div>
        <div class="divider"></div>

        <div class="field"><span>Date</span><span>{{ now()->format('M d, Y') }}</span></div>
        <div class="field"><span>Time</span><span>{{ now()->format('h:i:s A') }}</span></div>
        <div class="field"><span>Voter</span><span>{{ $voter->fullname }}</span></div>
        <div class="field"><span>Voter ID</span><span>{{ $voter->id }}</span></div>
        <div class="field"><span>Ref</span><span>{{ $receiptRef ?? 'N/A' }}</span></div>

        <div class="divider"></div>
        <div class="vote-list">
            @if(empty($votes) || $votes->isEmpty())
                <div class="vote-item">No votes found.</div>
            @else
                @foreach($votes as $v)
                    <div class="vote-item">
                        <div class="vote-pos">{{ $v['position'] ?? 'Unknown Position' }}</div>
                        <div class="vote-cand">- {{ $v['candidate'] ?? 'Unknown Candidate' }}</div>
                        @if(!empty($v['platform']) && is_array($v['platform']))
                            @foreach($v['platform'] as $pt)
                                @if(trim($pt) !== '')
                                    <div class="note">  • {{ $pt }}</div>
                                @endif
                            @endforeach
                        @endif
                    </div>
                @endforeach
            @endif
        </div>

        <div class="divider"></div>
        <div class="footer">This receipt serves as an official record.</div>
        <div class="footer">{{ strtoupper(config('app.name', 'OIC')) }} Election Committee © {{ now()->year }}</div>

        <div style="display:flex;gap:12px;justify-content:flex-end">
            <button class="btn" onclick="window.print()">Print Receipt</button>
            <a class="btn" href="{{ route('vote.finish') }}">Finish</a>
        </div>
    </div>

    <script>
        // Auto-open print dialog when the receipt page loads
        window.addEventListener('load', function() {
            try { window.print(); } catch (e) {}
        });
    </script>
</body>
</html>
