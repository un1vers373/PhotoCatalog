<?php

namespace App\Http\Controllers;

use App\Models\PhotoItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PhotoItemController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $items = PhotoItem::with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', '%' . $search . '%')
                        ->orWhere('description', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('photos.index', compact('items', 'search'));
    }

    public function create(): View
    {
        return view('photos.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $path = $request->file('photo')->store('photos', 'public');

        PhotoItem::create([
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'description' => $validated['description'],
            'photo_path' => $path,
        ]);

        return redirect()->route('photos.index')->with('success', 'Запись успешно добавлена.');
    }

    public function show(PhotoItem $photo): View
    {
        $this->authorizeOwner($photo);

        return view('photos.show', compact('photo'));
    }

    public function edit(PhotoItem $photo): View
    {
        $this->authorizeOwner($photo);

        return view('photos.edit', compact('photo'));
    }

    public function update(Request $request, PhotoItem $photo): RedirectResponse
    {
        $this->authorizeOwner($photo);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'],
        ];

        if ($request->hasFile('photo')) {
            if ($photo->photo_path && Storage::disk('public')->exists($photo->photo_path)) {
                Storage::disk('public')->delete($photo->photo_path);
            }

            $data['photo_path'] = $request->file('photo')->store('photos', 'public');
        }

        $photo->update($data);

        return redirect()->route('photos.show', $photo)->with('success', 'Запись успешно обновлена.');
    }

    public function destroy(PhotoItem $photo): RedirectResponse
    {
        $this->authorizeOwner($photo);

        if ($photo->photo_path && Storage::disk('public')->exists($photo->photo_path)) {
            Storage::disk('public')->delete($photo->photo_path);
        }

        $photo->delete();

        return redirect()->route('photos.index')->with('success', 'Запись и фотография удалены.');
    }

    private function authorizeOwner(PhotoItem $photo): void
    {
        if ($photo->user_id !== auth()->id()) {
            abort(403, 'Доступ запрещён.');
        }
    }
}