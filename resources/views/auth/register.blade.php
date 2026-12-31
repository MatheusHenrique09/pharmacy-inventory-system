@extends('layouts.guest')

@section('title', 'Criar conta')

@section('content')
<form action="{{ route('register') }}" method="POST">
    @csrf
    <label class="form-label" for="name">Nome</label>
    <input type="text" id="name" name="name" class="form-control mb-3" value="{{ old('name') }}" required>
    <label class="form-label" for="email">E-mail</label>
    <input type="email" id="email" name="email" class="form-control mb-3" value="{{ old('email') }}" required>
    <label class="form-label" for="password">Senha (mínimo 8 caracteres)</label>
    <input type="password" id="password" name="password" class="form-control mb-3" required>
    <label class="form-label" for="password_confirmation">Confirmar senha</label>
    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control mb-3" required>
    <button type="submit" class="btn btn-primary w-100">Cadastrar</button>
</form>
<p class="text-center mt-3 mb-0"><a href="{{ route('login') }}">Já tenho conta</a></p>
@endsection
