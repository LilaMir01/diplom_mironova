<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DirectorController extends Controller
{
    public function dashboard()
    {
        $staffUsers = User::query()
            ->whereIn('role', ['content_manager', 'manager'])
            ->orderBy('role')
            ->orderBy('id')
            ->get();

        $protectedStaffIds = array_values(array_filter([
            User::query()->where('role', 'content_manager')->orderBy('id')->value('id'),
            User::query()->where('role', 'manager')->orderBy('id')->value('id'),
        ]));

        return view('director.dashboard', compact('staffUsers', 'protectedStaffIds'));
    }

    public function storeEmployee(Request $request)
    {
        $data = $request->validate([
            'role' => 'required|in:content_manager,manager',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
        ], [
            'email.unique' => 'Этот email уже используется.',
        ]);

        $roleLabel = $data['role'] === 'content_manager' ? 'Контент-менеджер' : 'Менеджер';

        User::create([
            'name' => $roleLabel,
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        return back()->with('success', 'Сотрудник добавлен.');
    }

    public function destroyEmployee(User $user)
    {
        abort_unless(in_array($user->role, ['content_manager', 'manager'], true), 403);

        $primaryContentManager = User::query()->where('role', 'content_manager')->orderBy('id')->first();
        $primaryManager = User::query()->where('role', 'manager')->orderBy('id')->first();

        if ($user->role === 'content_manager' && $primaryContentManager?->id === $user->id) {
            return back()->withErrors(['staff' => 'Нельзя удалить основного контент-менеджера.']);
        }

        if ($user->role === 'manager' && $primaryManager?->id === $user->id) {
            return back()->withErrors(['staff' => 'Нельзя удалить основного менеджера.']);
        }

        $roleCount = User::query()->where('role', $user->role)->count();
        if ($roleCount <= 1) {
            return back()->withErrors(['staff' => 'Должен остаться хотя бы один сотрудник с этой ролью.']);
        }

        $user->delete();

        return back()->with('success', 'Сотрудник удалён.');
    }

    public function updateCredentials(Request $request, User $user)
    {
        abort_unless(in_array($user->role, ['content_manager', 'manager'], true), 403);

        $data = $request->validate([
            'email' => 'required|email|max:255|unique:users,email,'.$user->id,
            'password' => 'required|string|min:8',
        ]);

        $user->update([
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Данные сотрудника обновлены.');
    }
}
