@extends('layouts.guest')

@section('title', 'Entrar')

@section('content')
<form action="{{ route('login') }}" method="POST">
    @csrf
    <label class="form-label" for="email">E-mail</label>
    <input type="email" id="email" name="email" class="form-control mb-3" value="{{ old('email') }}" autofocus required>
    <label class="form-label" for="password">Senha</label>
    <input type="password" id="password" name="password" class="form-control mb-3" required>
    <div class="form-check mb-3">
        <input type="checkbox" class="form-check-input" id="remember" name="remember">
        <label class="form-check-label" for="remember">Manter conectado</label>
    </div>
    <button type="submit" class="btn btn-primary w-100">Entrar</button>
</form>
@if(config('auth.allow_registration'))
<p class="text-center mt-3 mb-0"><a href="{{ route('register') }}">Criar conta</a></p>
@endif
@endsection
