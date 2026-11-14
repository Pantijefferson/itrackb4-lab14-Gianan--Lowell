@php
    $isFeature = request()->is('comics/feature');
    $isFilter  = request()->is('comics/filter*');
    $isComics  = request()->is('comics', 'comics/*') && !$isFeature && !$isFilter;
@endphp

<nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
    <div class="container-fluid">
        <!-- Pinalitan ang route('home') ng route('comics.index') -->
        <a class="navbar-brand" href="{{ route('comics.index') }}">ComicVault</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <!-- Pinalitan din dito para maging active kapag nasa comics index -->
                    <a class="nav-link {{ request()->routeIs('comics.index') ? 'active' : '' }}"
                       href="{{ route('comics.index') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('comics.*') ? 'active' : '' }}"
                       href="{{ route('comics.index') }}">Comics</a>
                </li>
            </ul>
        </div>
    </div>
</nav>