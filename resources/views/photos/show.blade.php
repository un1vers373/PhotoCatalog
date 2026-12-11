@extends('layouts.app')

@section('title', $photo->title)

@section('content')
<div class="card" style="max-width: 760px;">
    <a href="{{ route('photos.index') }}" style="display: inline-block; margin-bottom: 16px;">← Назад к списку</a>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <h1 style="margin-top: 0;">{{ $photo->title }}</h1>

    <div class="photo-box" style="aspect-ratio: auto; max-height: 480px; border-radius: 10px; border: 1px solid #2e2e36; margin-bottom: 18px;">
        <img
            src="{{ $photo->photo_url }}"
            alt="{{ $photo->title }}"
            style="max-height: 480px; width: auto; max-width: 100%; object-fit: contain;"
            onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22320%22 viewBox=%220 0 600 320%22><rect width=%22600%22 height=%22320%22 fill=%22%2327272a%22/><text x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23a1a1aa%22 font-family=%22sans-serif%22 font-size=%2218%22>Фото недоступно</text></svg>';"
        >
    </div>

    <p style="line-height: 1.65; white-space: pre-line; color: #d4d4d8;">{{ $photo->description }}</p>

    <div class="photo-actions" style="margin-top: 24px;">
        <a href="{{ route('photos.edit', $photo) }}" class="btn">Редактировать</a>
        <form action="{{ route('photos.destroy', $photo) }}" method="POST" style="margin:0;" onsubmit="return confirm('Удалить запись?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-danger">Удалить</button>
        </form>
    </div>
</div>
@endsection