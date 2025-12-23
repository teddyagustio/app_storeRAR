@extends('layouts.app')

@section('title', 'Detail Diskusi')

@section('content')
<div class="row">
    <div class="col-md-8">

        <div class="card shadow mb-3">
            <div class="card-body">
                <h4>{{ $discussion->title }}</h4>
                <p class="mb-1">{{ $discussion->content }}</p>
                <small class="text-muted">
                    oleh <b>{{ $discussion->user->name }}</b> •
                    {{ $discussion->created_at->diffForHumans() }}
                </small>
            </div>
        </div>

        <div class="card shadow">
            <div class="card-header">
                <b>Komentar</b>
            </div>
            <div class="card-body">

                @foreach ($discussion->comments as $comment)
                <div class="border rounded p-2 mb-2">
                    <b>{{ $comment->user->name }}</b>
                    <p class="mb-1">{{ $comment->content }}</p>

                    @if ($comment->user_id == auth()->id())
                    <form method="POST" action="/komentar/{{ $comment->id }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm">
                            Hapus
                        </button>
                    </form>
                    @endif
                </div>
                @endforeach

                <hr>

                <form method="POST" action="/diskusi/{{ $discussion->id }}/komentar">
                    @csrf
                    <textarea name="content" class="form-control mb-2"
                        rows="2" placeholder="Tulis komentar..." required></textarea>
                    <button class="btn btn-success btn-sm">
                        Kirim Komentar
                    </button>
                </form>

            </div>
        </div>

    </div>

    {{-- Sidebar --}}
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-body">
                <a href="/produk/{{ $discussion->product_id }}/diskusi"
                    class="btn btn-secondary w-100">
                    ← Kembali ke Diskusi Produk
                </a>
            </div>
        </div>
    </div>
</div>
@endsection