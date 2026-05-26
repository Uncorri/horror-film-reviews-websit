<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user()->load([
            'role',
            'reviews' => fn ($query) => $query->latest()->with('film'),
        ]);

        return view('profile', [
            'user' => $user,
            'publishedReviewsCount' => $user->reviews->where('status', 'published')->count(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'birth_year' => ['nullable', 'integer', 'min:1900', 'max:' . now()->year],
            'avatar' => ['nullable', 'image', 'max:4096'],
        ], [
            'name.required' => 'Вкажіть ім\'я.',
            'birth_year.integer' => 'Рік народження має бути числом.',
            'birth_year.min' => 'Рік народження виглядає некоректним.',
            'birth_year.max' => 'Рік народження не може бути в майбутньому.',
            'avatar.image' => 'Фото профілю має бути зображенням.',
            'avatar.max' => 'Фото профілю не повинно перевищувати 4 МБ.',
        ]);

        $avatarPath = $user->avatar_path;

        if ($request->hasFile('avatar')) {
            $directory = public_path('images/avatars');
            if (! is_dir($directory)) {
                mkdir($directory, 0755, true);
            }

            $file = $request->file('avatar');
            $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $filename = ($filename !== '' ? $filename : 'avatar') . '-' . Str::random(6) . '.' . $file->getClientOriginalExtension();
            $file->move($directory, $filename);
            $avatarPath = 'images/avatars/' . $filename;
        }

        $user->update([
            'name' => $validated['name'],
            'birth_year' => $validated['birth_year'] ?? null,
            'avatar_path' => $avatarPath,
        ]);

        $user->reviews()->update([
            'author_name' => $user->fresh()->name,
        ]);

        return redirect()->route('profile.show')->with('success', 'Профіль оновлено.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'string'],
        ], [
            'password.required' => 'Підтвердьте пароль для видалення акаунта.',
        ]);

        $user = $request->user();

        if (! Hash::check($request->string('password')->toString(), $user->password)) {
            return redirect()->route('profile.show')
                ->withErrors(['password' => 'Невірний пароль.'])
                ->withInput();
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Акаунт видалено.');
    }
}
