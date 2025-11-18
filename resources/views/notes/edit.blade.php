@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2>Edit Note</h2>
        </div>
        <div class="col-md-4 text-right">
            <a href="/dashboard" class="btn btn-secondary">← Back to Notes</a>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            <form method="POST" action="/notes/{{ $note->id }}">
                @csrf
                @method('PUT')
                <div class="form-group mb-3">
                    <label for="title">Note Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ $note->title }}" required>
                </div>
                <div class="form-group mb-3">
                    <label for="category">Category</label>
                    <input type="text" class="form-control" id="category" name="category" value="{{ $note->category }}" placeholder="e.g., Work, Personal, Ideas">
                </div>
                <div class="form-group mb-3">
                    <label for="content">Content</label>
                    <textarea class="form-control" id="content" name="content" rows="10" required>{{ $note->content }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary">Update Note</button>
                <a href="/dashboard" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>

<style>
    .container { max-width: 800px; margin: 0 auto; padding: 20px; }
    .card { border: none; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
    .form-control { padding: 10px; border: 1px solid #ddd; border-radius: 5px; font-size: 14px; }
    .form-control:focus { outline: none; border-color: #667eea; box-shadow: 0 0 5px rgba(102, 126, 234, 0.3); }
    .form-group label { margin-bottom: 5px; color: #333; font-weight: 500; }
    .btn { padding: 10px 20px; border-radius: 5px; text-decoration: none; border: none; cursor: pointer; font-size: 14px; }
    .btn-primary { background: #667eea; color: white; }
    .btn-primary:hover { background: #5568d3; }
    .btn-secondary { background: #999; color: white; }
    .btn-secondary:hover { background: #777; }
    .alert-danger { background: #ffebee; color: #c62828; padding: 15px; border-radius: 5px; border: 1px solid #ef9a9a; margin-bottom: 20px; }
    .text-right { text-align: right; }
</style>
@endsection
