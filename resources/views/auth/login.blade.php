@extends('layouts.app')

@section('content')
<h2>Log in</h2>

<form method="POST" action="{{ route('login.store') }}">
    @csrf

    <div class="mb-3">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
        @error('email')
            <div class="text-danger">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password">Password</label>
        <input id="password" type="password" name="password" class="form-control" required autocomplete="off">
    </div>

    <button class="btn btn-primary">Log in</button>
</form>
@endsection