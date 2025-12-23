@extends('layouts.app')

@section('title', 'Diskusi Produk')

@section('content')
<div class="row">
    <div class="col-md-8">

        <div class="card shadow mb-3">
            <div class="card-body">
                <h4 class="mb-0">{{ $product->name }}</h4>
                <small class="text-muted">Forum diskusi produk</small>
            </div>
        </div>

        {{-- Alert --}}
        @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        {{-- List Diskusi --}}
        @forelse ($discussions as $discussion)
        <div class="card mb-2">
            <div class="card-body">
                <h5 class="mb-1">
                    <a href="/diskusi/{{ $discussion->id }}" class="text-decoration-none">
                        {{ $discussion->title }}
                    </a>
                </h5>
                <small class="text-muted">
                    oleh <b>{{ $discussion->user->name }}</b> •
                    {{ $discussion->created_at->diffForHumans() }}
                </small>
            </div>
        </div>
        @empty
        <div class="alert alert-secondary">
            Belum ada diskusi untuk produk ini.
        </div>
        @endforelse

    </div>

    {{-- Sidebar --}}
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header">
                <b>Buat Diskusi Baru</b>
            </div>
            <div class="card-body">
                <form method="POST" action="/produk/{{ $product->id }}/diskusi">
                    @csrf

                    <div class="mb-2">
                        <input type="text" name="title" class="form-control"
                            placeholder="Judul diskusi" required>
                    </div>

                    <div class="mb-2">
                        <textarea name="content" class="form-control" rows="3"
                            placeholder="Isi diskusi..." required></textarea>
                    </div>

                    <button class="btn btn-primary w-100 btn-sm">
                        Kirim Diskusi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection