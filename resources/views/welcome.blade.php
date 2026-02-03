<!-- This is a Blade template for the voting page in a Laravel application.
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cast Your Vote</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        body{font-family:Inter, system-ui, -apple-system, 'Segoe UI', Roboto, Arial;background:#071422;color:#cfd8dc}
        .container{max-width:1000px;margin:28px auto;padding:18px}
        .card{background:rgba(15,20,25,0.85);padding:18px;border-radius:12px;border:1px solid rgba(76,175,80,0.06);box-shadow:0 10px 30px rgba(2,6,23,0.6);margin-bottom:18px}
        h2{margin-top:0;color:#fff}
        .position{margin-bottom:12px}
        .candidate{display:flex;align-items:center;gap:12px;padding:12px;border-radius:8px}
        .candidate img{width:64px;height:64px;border-radius:8px;object-fit:cover}
        .candidate + .candidate{border-top:1px solid rgba(76,175,80,0.03)}
        .submit-row{text-align:right;margin-top:12px}
        .btn{padding:10px 16px;background:linear-gradient(135deg,#2e7d32,#4caf50);color:#fff;border:none;border-radius:8px;cursor:pointer}
        .note{color:#78909c;font-size:13px}
        .position h3{color:#e0f2f1;margin-bottom:8px}
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <h2>Vote for your candidates</h2>
            <p class="note">Select one candidate per position, then submit your vote.</p>
        </div>

        @if(session('success'))
            <div class="card" style="border-left:4px solid #4caf50;color:#c8e6c9">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('vote.submit') }}">
            @csrf

            <div class="card" style="margin-bottom:14px">
                <strong>Voter:</strong> {{ $voter->fullname }}
            </div>

            @if($candidates->isEmpty())
                <div class="card">No candidates available.</div>
            @else
                @foreach($candidates as $position => $group)
                    <div class="card position">
                        <h3>{{ $position }}</h3>
                        @foreach($group as $candidate)
                            <label class="candidate">
                                <img src="{{ $candidate->photo_url }}" alt="{{ $candidate->fullname }}">
                                <div style="flex:1">
                                    <strong style="color:#fff">{{ $candidate->fullname }}</strong>
                                    <div class="note">{{ $candidate->campaign_slogan ?? '' }}</div>
                                </div>
                                <div>
                                    <input type="radio" name="votes[{{ $position }}]" value="{{ $candidate->id }}" required>
                                </div>
                            </label>
                        @endforeach
                    </div>
                @endforeach

                <div class="submit-row">
                    <button type="submit" class="btn">Submit Vote</button>
                </div>
            @endif
        </form>
    </div>
</body>
</html>
-->

<!-- End of Blade template for the voting page login
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Voter Login</title>
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        /* Minimal admin-like overrides for voter pages */
        body { background: #071422; color: #cfd8dc; font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; }
        .voter-shell { max-width: 880px; margin: 36px auto; padding: 20px; }
        .login-card { background: rgba(15,20,25,0.85); border: 1px solid rgba(76,175,80,0.06); padding: 28px; border-radius: 12px; box-shadow: 0 10px 30px rgba(2,6,23,0.6); }
        .login-card h2 { color: #fff; margin: 0 0 12px 0; }
        .login-note { color: #78909c; margin-bottom: 16px; }
        input[type=text] { width:100%; padding:12px 14px; background: rgba(30,35,40,0.8); border:1px solid rgba(255,255,255,0.03); color:#e6eef1; border-radius:8px; }
        .btn { display:inline-block; padding:10px 16px; background: linear-gradient(135deg,#2e7d32,#4caf50); color:white; border-radius:8px; border:none; cursor:pointer; }
        p.error { color:#ff8a80; }
        .brand { text-align:center; margin-bottom:16px; }
        .brand h1 { color:#81c784; font-size:20px; margin:0; }
    </style>
</head>
<body>
    <div class="voter-shell">
        <div class="brand"><h1><i class="fas fa-vote-yea"></i> Voting System</h1></div>
        <div class="login-card">
            <h2>Voter Login</h2>
            <p class="login-note">Enter your full name to continue to the voting page.</p>

            @if($errors->any())
                <p class="error">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ url()->current() }}">
                @csrf

                <div style="margin-bottom:14px">
                    <input type="text" name="fullname" placeholder="Full name" autocomplete="name">
                </div>

                <div style="text-align:right">
                    <button type="submit" class="btn">Login</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html> 
-->