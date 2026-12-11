@extends('layouts.app')

@section('title', 'Вход в аккаунт')

@section('content')
<div class="card">
    <h1 style="margin-top: 0;">Вход</h1>

    @if ($errors->any())
        <div class="errors-box">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="password">Пароль</label>
            <input id="password" type="password" name="password" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="checkbox-row">
            <input id="remember" type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
            <label for="remember" style="margin: 0; font-weight: 400;">Запомнить меня</label>
        </div>

        <button type="submit" style="width: 100%;">Войти</button>
    </form>

    <p style="margin-top: 16px; font-size: 14px; text-align: center;">
        Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a>
    </p>
</div>
@endsection