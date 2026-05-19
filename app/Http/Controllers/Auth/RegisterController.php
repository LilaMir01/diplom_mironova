<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'max:25', 'confirmed', 'regex:/\d/u'],
            ],
            [
                'email.unique' => 'Этот email уже зарегистрирован.',
                'email.required' => 'Укажите email.',
                'email.email' => 'Укажите корректный email.',
                'name.required' => 'Укажите имя.',
                'password.required' => 'Укажите пароль.',
                'password.max' => 'Пароль не должен быть длиннее 25 символов.',
                'password.regex' => 'В пароле должна быть хотя бы одна цифра.',
                'password.confirmed' => 'Пароли не совпадают. Проверьте ввод в поле «Повторите пароль».',
            ]
        );

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'customer',
        ]);

        Auth::login($user);

        return redirect()->intended(route('account.index'));
    }
}
