@extends('layouts.app')


@section('content')
    <h2>Welcome to my comics</h2>
    <p>Take the stress out of managing your comic collection while uncovering new series tailored to your tastes.</p>
    <a href="{{ route('comics.index') }}" class="btn btn-primary"> All Comics</a>
<div class="row mb-4">
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="card-title">{{ $comicCount }}</h3>
                    <p class="card-text text-muted"> Comics in Archive</p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card text-center">
                <div class="card-body">
                    <h3 class="card-title">{{ $genreCount }}</h3>
                    <p class="card-text text-muted">Available Genres</p>
                </div>
            </div>
        </div>
    </div>

    
    <div class="d-flex align-items-center gap-3 p-3 border rounded">
        <img src="{{ asset('img/Profile.jpg') }}" width="96" height="96" class="rounded-circle object-fit-cover" alt="Profile Photo">
        <div>
            <h5 class="mb-1">Lowell T. Gianan</h5>
            <p class="mb-0 text-muted">BS Information Technology · 4th Year · Block 4C</p>
        </div>
    </div>
</div>
@endsection
