@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>{{ $note->title }}</h2>
        </div>
        <div class="col-md-4 text-right">
            <a href="/notes/{{ $note->id }}/edit" class="btn btn-warning">Edit</a>
            <a href="/dashboard" class="btn btn-secondary">← Back</a>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            @if ($note->category)
                <span class="badge bg-secondary">{{ $note->category }}</span>
            @endif
            <p class="text-muted mt-3">
                <small>Created {{ $note->created_at->diffForHumans() }} | Last updated {{ $note->updated_at->diffForHumans() }}</small>
            </p>
            <hr>
            <div class="note-content">
                {!! nl2br(e($note->content)) !!}
            </div>
            <hr>
            <div class="mt-4">
                <form method="POST" action="/notes/{{ $note->id }}" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Delete this note? This action cannot be undone.')">Delete Note</button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .container { max-width: 800px; margin: 0 auto; padding: 20px; }
    .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    .note-content { font-size: 16px; line-height: 1.6; color: #333; }
    .btn { padding: 10px 20px; border-radius: 5px; text-decoration: none; border: none; cursor: pointer; font-size: 14px; }
    .btn-warning { background: #ffa726; color: white; }
    .btn-warning:hover { background: #fb8c00; }
    .btn-secondary { background: #999; color: white; }
    .btn-secondary:hover { background: #777; }
    .btn-danger { background: #ef5350; color: white; }
    .btn-danger:hover { background: #e53935; }
    .text-right { text-align: right; }
    .badge { padding: 4px 8px; border-radius: 3px; font-size: 12px; background: #999; color: white; }
    hr { margin: 20px 0; border: none; border-top: 1px solid #ddd; }
</style>
@endsection
