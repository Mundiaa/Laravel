@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Analytics Dashboard</h2>
        </div>
        <div class="col-md-4 text-right">
            <a href="/dashboard" class="btn btn-secondary">← Back to Notes</a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <h3>{{ $totalInteractions }}</h3>
                <p>Total Interactions</p>
            </div>
        </div>
    </div>

    <!-- Interaction Types -->
    <div class="card mb-4">
        <div class="card-header">
            <h5>Interactions by Type</h5>
        </div>
        <div class="card-body">
            @if ($interactionStats->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Count</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($interactionStats as $stat)
                            <tr>
                                <td>{{ ucfirst(str_replace('_', ' ', $stat->interaction_type)) }}</td>
                                <td><span class="badge bg-blue">{{ $stat->count }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">No interactions recorded yet.</p>
            @endif
        </div>
    </div>

    <!-- Recent Interactions -->
    <div class="card">
        <div class="card-header">
            <h5>Recent Activity</h5>
        </div>
        <div class="card-body">
            @if ($recentInteractions->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Action</th>
                            <th>Details</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($recentInteractions as $interaction)
                            <tr>
                                <td>
                                    <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $interaction->interaction_type)) }}</span>
                                </td>
                                <td>{{ $interaction->interaction_details }}</td>
                                <td><small class="text-muted">{{ $interaction->created_at->diffForHumans() }}</small></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">No activity recorded yet.</p>
            @endif
        </div>
    </div>
</div>

<style>
    .container { max-width: 1000px; margin: 0 auto; padding: 20px; }
    .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 20px; }
    .card-header { padding: 15px; border-bottom: 1px solid #eee; background: #f9f9f9; }
    .card-header h5 { margin: 0; color: #333; }
    .card-body { padding: 20px; }
    .stat-card { padding: 20px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border-radius: 8px; text-align: center; }
    .stat-card h3 { font-size: 32px; margin: 0; font-weight: bold; }
    .stat-card p { margin: 10px 0 0 0; opacity: 0.9; }
    .table { width: 100%; border-collapse: collapse; }
    .table thead { background: #f9f9f9; }
    .table th, .table td { padding: 12px; text-align: left; border-bottom: 1px solid #eee; }
    .badge { padding: 4px 8px; border-radius: 3px; font-size: 12px; color: white; font-weight: 500; }
    .bg-blue { background: #667eea; }
    .bg-info { background: #29b6f6; }
    .btn { padding: 10px 20px; border-radius: 5px; text-decoration: none; border: none; cursor: pointer; font-size: 14px; }
    .btn-secondary { background: #999; color: white; }
    .btn-secondary:hover { background: #777; }
    .text-right { text-align: right; }
    .text-muted { color: #999; }
</style>
@endsection
