@extends('layouts.app')

@section('title', 'Кабинет директора — Альта Дизайн')

@section('content')
<section class="analytics-page">
    <h1 class="cabinet-main-title">Личный кабинет директора</h1>

    <h2 class="director-staff-heading">Управление email и паролями сотрудников</h2>
    @include('partials.flash-success', ['extraClass' => 'site-flash-success--mb'])

    @if($staffUsers->isEmpty())
        <p class="analytics-stat">Сотрудники не найдены в базе.</p>
    @else
        <div class="director-staff-credentials-list">
            @foreach($staffUsers as $staff)
                @php
                    $roleLabel = $staff->role === 'content_manager' ? 'Контент-менеджер' : 'Менеджер';
                    $canDelete = ! in_array($staff->id, $protectedStaffIds ?? [], true);
                @endphp
                <div class="director-staff-credentials-row">
                    <form
                        method="POST"
                        action="{{ route('director.users.update', $staff) }}"
                        class="form-inline js-director-credentials-form director-staff-credentials-row__form"
                        data-staff-role-label="{{ $staff->role === 'content_manager' ? 'контент-менеджера' : 'менеджера' }}"
                    >
                        @csrf
                        @method('PUT')
                        <div class="form-group">
                            <label>{{ $roleLabel }}</label>
                            <input type="email" name="email" value="{{ $staff->email }}" required autocomplete="email">
                        </div>
                        <div class="form-group">
                            <label>Новый пароль</label>
                            <input type="password" name="password" required autocomplete="new-password" minlength="8">
                        </div>
                        <button type="submit" class="btn-add">Сохранить</button>
                    </form>
                    @if($canDelete)
                        <form method="POST" action="{{ route('director.staff.destroy', $staff) }}" class="director-staff-credentials-row__delete" onsubmit="return confirm('Удалить этого сотрудника?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-small btn-danger">Удалить</button>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    <h2 class="director-staff-heading">Добавить нового сотрудника</h2>

    @if($errors->has('staff'))
        <ul class="auth-errors">
            @foreach ($errors->get('staff') as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('director.staff.store') }}" class="form-inline director-staff-create-form">
        @csrf
        <div class="form-group">
            <label for="staff-role">Роль</label>
            <select id="staff-role" name="role" required>
                <option value="content_manager" @selected(old('role') === 'content_manager')>Контент-менеджер</option>
                <option value="manager" @selected(old('role') === 'manager')>Менеджер</option>
            </select>
        </div>
        <div class="form-group">
            <label for="staff-email">Email</label>
            <input id="staff-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email">
        </div>
        <div class="form-group">
            <label for="staff-password">Пароль</label>
            <input id="staff-password" type="password" name="password" required autocomplete="new-password" minlength="8">
        </div>
        <button type="submit" class="btn-add">Добавить сотрудника</button>
    </form>
</section>
@endsection
