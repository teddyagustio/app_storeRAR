@extends('layouts.app')

@section('title', 'Forum Diskusi')

@section('content')
<div class="card shadow">
    <div class="card-body">

        <h4>Forum Diskusi Produk: {{ $product->name }}</h4>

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

        {{-- FORM BUAT DISKUSI --}}
        <form method="POST" action="{{ route('forum.store', $product->id) }}">
            @csrf

            <div class="mb-2">
                <input type="text" name="title" class="form-control"
                    placeholder="Judul diskusi" required>
            </div>

            <div class="mb-2">
                <textarea name="content" class="form-control"
                    placeholder="Isi diskusi" required></textarea>
            </div>

            <button class="btn btn-primary btn-sm">
                Buat Diskusi
            </button>
        </form>

        <hr>

        {{-- LIST DISKUSI --}}
        @forelse ($discussions as $discussion)
        <div class="mb-3">
            <h5>
                <a href="{{ route('forum.show', $discussion->id) }}">
                    {{ $discussion->title }}
                </a>
            </h5>
            <small class="text-muted">
                oleh {{ $discussion->user->name }} |
                {{ $discussion->created_at->diffForHumans() }}
            </small>
        </div>
        @empty
        <p class="text-muted">Belum ada diskusi.</p>
        @endforelse

    </div>
</div>
@endsection