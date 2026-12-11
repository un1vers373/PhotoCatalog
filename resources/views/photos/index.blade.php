@extends('layouts.app')

@section('title', 'Галерея записей')

@section('content')
<div class="page-header">
    <h1>Записи с фотографиями</h1>
    <a href="{{ route('photos.create') }}" class="btn">+ Добавить запись</a>
</div>

<form action="{{ route('photos.index') }}" method="GET" class="search-bar">
    <input
        type="text"
        name="search"
        value="{{ $search }}"
        placeholder="Поиск по названию или описанию..."
        aria-label="Поиск по названию или описанию"
    >
    <button type="submit">Найти</button>
    @if ($search !== '')
        <a href="{{ route('photos.index') }}" class="btn btn-secondary">Сбросить</a>
    @endif
</form>

@if (session('success'))
    <div class="alert-success">
        {{ session('success') }}
    </div>
@endif

@if ($items->isEmpty())
    <div class="card" style="max-width: 100%; text-align: center;">
        @if ($search !== '')
            <p style="margin-top: 0;">По запросу «{{ $search }}» ничего не найдено.</p>
            <a href="{{ route('photos.index') }}" class="btn btn-secondary">Показать все записи</a>
        @else
            <p style="margin-top: 0;">Пока нет ни одной записи.</p>
            <a href="{{ route('photos.create') }}" class="btn">Создать первую запись</a>
        @endif
    </div>
@else
    <div class="cards-grid">
        @foreach ($items as $item)
            <article class="photo-card">
                <div class="photo-box">
                    <img
                        src="{{ $item->photo_url }}"
                        alt="{{ $item->title }}"
                        loading="lazy"
                        onerror="this.onerror=null;this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22250%22 viewBox=%220 0 400 250%22><rect width=%22400%22 height=%22250%22 fill=%22%2327272a%22/><text x=%2250%25%22 y=%2250%25%22 dominant-baseline=%22middle%22 text-anchor=%22middle%22 fill=%22%23a1a1aa%22 font-family=%22sans-serif%22 font-size=%2216%22>Фото недоступно</text></svg>';"
                    >
                </div>
                <div class="photo-body">
                    <h2 class="photo-title">{{ $item->title }}</h2>
                    <p class="photo-desc">
                        {{ \Illuminate\Support\Str::limit($item->description, 120) }}
                    </p>
                    <div class="photo-actions">
                        <a href="{{ route('photos.show', $item) }}" class="btn btn-secondary">Подробнее</a>
                        @if ($item->user_id === auth()->id())
                            <a href="{{ route('photos.edit', $item) }}" class="btn">Редактировать</a>
                            <form action="{{ route('photos.destroy', $item) }}" method="POST" style="margin:0;" onsubmit="return confirm('Удалить запись?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Удалить</button>
                            </form>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    @if ($items->hasPages())
        <div class="pagination-wrap">
            <div>
                Показано {{ $items->firstItem() }}–{{ $items->lastItem() }} из {{ $items->total() }}
            </div>
            <div class="pagination-links">
                @if ($items->onFirstPage())
                    <span class="page-btn disabled">← Назад</span>
                @else
                    <a href="{{ $items->previousPageUrl() }}" class="page-btn">← Назад</a>
                @endif

                @for ($page = 1; $page <= $items->lastPage(); $page++)
                    <a
                        href="{{ $items->url($page) }}"
                        class="page-btn {{ $page === $items->currentPage() ? 'active' : '' }}"
                    >{{ $page }}</a>
                @endfor

                @if ($items->hasMorePages())
                    <a href="{{ $items->nextPageUrl() }}" class="page-btn">Вперёд →</a>
                @else
                    <span class="page-btn disabled">Вперёд →</span>
                @endif
            </div>
        </div>
    @endif
@endif
@endsection