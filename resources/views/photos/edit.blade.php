@extends('layouts.app')

@section('title', 'Редактировать запись')

@section('content')
<div class="card" style="max-width: 600px;">
    <h1 style="margin-top: 0;">Редактировать запись</h1>

    @if ($errors->any())
        <div class="errors-box">
            <ul style="margin: 0; padding-left: 18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('photos.update', $photo) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="title">Название</label>
            <input id="title" type="text" name="title" value="{{ old('title', $photo->title) }}" required>
            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="description">Описание</label>
            <textarea id="description" name="description" rows="4" required style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 8px; font-size: 15px; font-family: inherit;">{{ old('description', $photo->description) }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label>Текущая фотография</label>
            <img src="{{ $photo->photo_url }}" alt="{{ $photo->title }}" style="width: 200px; height: 130px; object-fit: cover; border-radius: 8px; display: block;">
        </div>

        <div class="field">
            <label for="photo">Заменить фотографию (необязательно)</label>
            <input id="photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp">
            @error('photo')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit">Сохранить изменения</button>
            <a href="{{ route('photos.show', $photo) }}" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
</div>
@endsection