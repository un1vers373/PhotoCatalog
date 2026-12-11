@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div class="card">
    <h1 style="margin-top: 0;">Регистрация</h1>

    @if ($errors->any())
        <div class="errors-box">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="field">
            <label for="name">Имя</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="password">Пароль (минимум 8 символов)</label>
            <input id="password" type="password" name="password" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Подтверждение пароля</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required>
        </div>

        <button type="submit" style="width: 100%;">Зарегистрироваться</button>
    </form>

    <p style="margin-top: 16px; font-size: 14px; text-align: center;">
        Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
    </p>
</div>
@endsection