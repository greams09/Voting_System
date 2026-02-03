@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<div class="dashboard-header">
    <h1>Admin Dashboard</h1>
    <p>Welcome back, {{ Auth::user()->name }}. Here's what's happening with your voting system today.</p>
</div>

<div class="stats">
    <div class="card">
        <div class="card-header">
            <h3>Total Voters</h3>
            <div class="card-icon">
                <i class="fas fa-users"></i>
            </div>
        </div>
        <div class="card-value">{{ \App\Models\Voter::count() }}</div>
        <div class="card-footer">
            <i class="fas fa-arrow-up"></i>
            <span>Registered voters in the system</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Total Candidates</h3>
            <div class="card-icon">
                <i class="fas fa-user-tie"></i>
            </div>
        </div>
        <div class="card-value">{{ \App\Models\Candidate::count() }}</div>
        <div class="card-footer">
            <i class="fas fa-users"></i>
            <span>Candidates running for positions</span>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Total Votes Cast</h3>
            <div class="card-icon">
                <i class="fas fa-vote-yea"></i>
            </div>
        </div>
        <div class="card-value">{{ \App\Models\Vote::count() }}</div>
        <div class="card-footer">
            <i class="fas fa-chart-line"></i>
            <span>Votes recorded in the system</span>
        </div>
    </div>
</div>

<div class="dashboard-grid">
    <div class="chart-container">
        <div class="section-header">
            <h3>Voting Activity</h3>
            <a href="#" class="view-all">
                <span>View Details</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <!-- Chart would go here -->
        <div style="height: 300px; display: flex; align-items: center; justify-content: center; background: rgba(0,0,0,0.2); border-radius: 10px;">
            <p style="color: #78909c;">Chart visualization would appear here</p>
        </div>
    </div>
    
    <div class="activity-container">
        <div class="section-header">
            <h3>Recent Activity</h3>
            <a href="#" class="view-all">
                <span>See All</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        <div class="activity-list">
            <!-- Recent activities would go here -->
            <div style="padding: 15px; border-bottom: 1px solid rgba(76, 175, 80, 0.1);">
                <p style="color: #fff; margin-bottom: 5px;">New voter registered</p>
                <small style="color: #78909c;">2 minutes ago</small>
            </div>
            <div style="padding: 15px; border-bottom: 1px solid rgba(76, 175, 80, 0.1);">
                <p style="color: #fff; margin-bottom: 5px;">Vote recorded for Candidate A</p>
                <small style="color: #78909c;">15 minutes ago</small>
            </div>
            <div style="padding: 15px;">
                <p style="color: #fff; margin-bottom: 5px;">System backup completed</p>
                <small style="color: #78909c;">1 hour ago</small>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<h2>Vote Graph</h2>

<canvas id="chart"></canvas>

<script>

let labels = @json($data->pluck('fullname'));
let votes = @json($data->pluck('votes_count'));

new Chart(document.getElementById('chart'),{
 type:'bar',
 data:{labels:labels,datasets:[{data:votes}]}
});

</script>

@endsection