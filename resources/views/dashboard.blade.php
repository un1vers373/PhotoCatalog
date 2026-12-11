@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')
<div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 10px; padding: 24px;">
    <h1 style="margin-top: 0;">Добро пожаловать, {{ auth()->user()->name }}!</h1>
    <p>Вы вошли как <strong>{{ auth()->user()->email }}</strong>.</p>
    <p>Эта страница защищена middleware <code>auth</code> — незарегистрированные гости сюда попасть не могут.</p>
</div>
@endsection