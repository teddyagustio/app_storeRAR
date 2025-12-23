@extends('layouts.app')

@section('title', 'Diskusi')

@section('content')
<div class="card shadow">
    <div class="card-body">

        <h4>{{ $discussion->title }}</h4>
        <p>{{ $discussion->content }}</p>
        <small class="text-muted">
            oleh {{ $discussion->user->name }} |
            {{ $discussion->created_at->diffForHumans() }}
        </small>

        <hr>

        {{-- SUCCESS --}}
        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        {{-- ERROR --}}
        @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
        @endif

        <h5>Komentar</h5>

        {{-- LIST KOMENTAR --}}
        @forelse ($discussion->comments as $comment)
        <div class="border rounded p-2 mb-2">
            <b>{{ $comment->user->name }}</b><br>
            {{ $comment->content }}

            @if ($comment->user_id == auth()->id() || auth()->user()->role === 'admin')
            <form method="POST" action="{{ route('comment.destroy', $comment->id) }}">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm mt-1">
                    Hapus
                </button>
            </form>
            @endif
        </div>
        @empty
        <p class="text-muted">Belum ada komentar.</p>
        @endforelse

        {{-- FORM KOMENTAR --}}
        <form method="POST" action="{{ route('comment.store', $discussion->id) }}">
            @csrf
            <textarea name="content" class="form-control mb-2"
                placeholder="Tulis komentar..." required></textarea>

            <button class="btn btn-success btn-sm">
                Kirim
            </button>
        </form>

    </div>
</div>
@endsection