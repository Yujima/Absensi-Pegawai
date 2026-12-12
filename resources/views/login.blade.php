@extends('layouts.app')

@section('title', 'Masuk admin')

@section('inline_errors', '1')

@section('content')
<div class="auth-wrap">
    <div class="auth-card panel">
        <div class="auth-brand"><span class="brand-mark brand-mark-lg"><svg class="icon"><use href="#i-lock"/></svg></span></div>
        <h1 class="h4 text-center mb-1">Masuk admin</h1>
        <p class="text-center text-muted mb-4">Masuk untuk mencatat dan melihat laporan kehadiran.</p>
        <form action="{{ route('login') }}" method="post">
            @csrf
            <input-component for="username" name="username" id="username" icon="user" autocomplete="username" required
                             value="{{ old('username') }}"
                             error="{{ $errors->first('username') ?: $errors->first('email') }}">Username</input-component>
            <input-component for="password" type="password" name="password" id="password" icon="lock" autocomplete="current-password" required
                             error="{{ $errors->first('password') }}">Password</input-component>
            <btn-component type="submit" block icon="log-in" class="mt-2">Masuk</btn-component>
        </form>
    </div>
</div>
@endsection