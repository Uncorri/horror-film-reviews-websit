<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function showRegistrationForm(): View
    {
        return view('register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', 'min:8'],
        ], [
            'name.required' => 'Вкажіть ім\'я.',
            'email.required' => 'Вкажіть email.',
            'email.email' => 'Введіть коректний email.',
            'email.unique' => 'Користувач із таким email уже існує.',
            'password.required' => 'Вкажіть пароль.',
            'password.confirmed' => 'Підтвердження пароля не збігається.',
            'password.min' => 'Пароль має містити щонайменше 8 символів.',
        ]);

        $memberRoleId = Role::query()->where('slug', 'member')->value('id');

        $user = User::create([
            ...$validated,
            'role_id' => $memberRoleId,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('success', 'Акаунт створено, ви вже в системі.');
    }
}
