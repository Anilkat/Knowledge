@extends('layouts.app')
@section('title', 'My Favorites')

@section('content')
<div class="row">
    <div class="col-12 animate-in">
        <div class="glass-card">
            <div class="card-body text-center py-5">
                <i class="bi bi-heart text-danger mb-3 d-block" style="font-size: 3rem;"></i>
                <h4 style="font-weight: 800; color: var(--text-primary);">Favorites Feature Coming Soon!</h4>
                <p class="text-muted mt-2">You will soon be able to bookmark books, research papers, and study resources to your personal collections.</p>
                
                <a href="{{ route('books.index') }}" class="btn-primary-glow mt-3" style="text-decoration: none; display: inline-block;">
                    <i class="bi bi-search me-1"></i> Browse Library
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
