@extends('layouts.app')

@section('title', 'Comic Recommendations')

@section('content')

    <h1>List of Recommendations</h1>

    <!-- Add Comic Button (admin only via policy) -->
    @can('create', App\Models\Comic::class)
        <div class="mb-3">
            <a href="{{ route('comics.create') }}" class="btn btn-primary">
                + Add Comic
            </a>
        </div>
    @endcan

    <!-- Read-only notice for visitors who cannot create comics -->
    @cannot('create', App\Models\Comic::class)
        <p class="text-muted small">You are viewing this list in read-only mode.</p>
    @endcannot

    <!-- Part H & I: Search, Filter & Sort Form -->
    <form method="GET" action="{{ route('comics.index') }}" class="row g-2 mb-4">
        <!-- Text Search -->
        <div class="col-md-3">
            <input type="text" name="search" class="form-control" placeholder="Search title..." value="{{ request('search') }}">
        </div>

        <!-- Lookup Table Dropdown (Genre) -->
        <div class="col-md-3">
            <select name="genre_id" class="form-select">
                <option value="">All Genres</option>
                @foreach ($genres as $genre)
                    <option value="{{ $genre->id }}" @selected(request('genre_id') == $genre->id)>
                        {{ $genre->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Boolean Filter (Featured) -->
        <div class="col-md-2">
            <select name="is_featured" class="form-select">
                <option value="">Featured: Any</option>
                <option value="1" @selected(request('is_featured') === '1')>Featured Only</option>
                <option value="0" @selected(request('is_featured') === '0')>Not Featured</option>
            </select>
        </div>

        <!-- Sort Control -->
        <div class="col-md-2">
            <select name="sort" class="form-select">
                <option value="title" @selected(request('sort', 'title') === 'title')>Sort: Title</option>
                <option value="year" @selected(request('sort') === 'year')>Sort: Year</option>
                <option value="price" @selected(request('sort') === 'price')>Sort: Price</option>
            </select>
        </div>

        <!-- Apply & Clear Buttons -->
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary w-100">Apply</button>
            <a href="{{ route('comics.index') }}" class="btn btn-outline-secondary">Clear</a>
        </div>
    </form>

    <!-- Comics Table -->
    <table class="table table-striped table-bordered align-middle">
        <thead>
            <tr>
                <th>Title</th>
                <th>Author</th>
                <th>Year</th>
                <th>Genre</th>
                <th>Price</th>
                @if ($comics->contains(fn ($c) => auth()->user()?->can('update', $c) || auth()->user()?->can('delete', $c)))
                    <th style="width: 150px;">Actions</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($comics as $comic)
                <tr>
                    <td>
                        <a href="{{ route('comics.show', $comic->id) }}">
                            {{ $comic->title }}
                        </a>
                    </td>
                    <td>{{ $comic->author }}</td>
                    <td>{{ $comic->year }}</td>
                    <td>{{ $comic->genre->name ?? 'N/A' }}</td>
                    <td>${{ number_format($comic->price, 2) }}</td>

                    <!-- Actions: Edit & Delete (allowed via policy) -->
                    @if (auth()->user()?->can('update', $comic) || auth()->user()?->can('delete', $comic))
                        <td>
                            <div class="d-flex gap-1">
                                @can('update', $comic)
                                    <a href="{{ route('comics.edit', $comic) }}" class="btn btn-warning btn-sm">Edit</a>
                                @endcan

                                @can('delete', $comic)
                                    <form action="{{ route('comics.destroy', $comic) }}" method="POST"
                                          onsubmit="return confirm('Delete this record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $comics->contains(fn ($c) => auth()->user()?->can('update', $c) || auth()->user()?->can('delete', $c)) ? 6 : 5 }}" class="text-center">No Comics Available</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-between align-items-center mt-3">
        <div>
            @if ($comics->total() > 0)
                <p class="text-muted mb-0">
                    Showing <strong>{{ $comics->firstItem() }}</strong> to <strong>{{ $comics->lastItem() }}</strong> of <strong>{{ $comics->total() }}</strong> results
                </p>
            @endif
        </div>
        <div>
            {{ $comics->links() }}
        </div>
    </div>

    <p class="mt-3">Queries: {{ count(\Illuminate\Support\Facades\DB::getQueryLog()) }}</p>

@endsection