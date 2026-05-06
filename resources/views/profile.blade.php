@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Мой профиль</h3>
                    </div>
                    <div class="card-body">
                        <p><strong>ФИО:</strong> {{ $user->surname }} {{ $user->name }}</p>
                        <p><strong>Email:</strong> {{ $user->email }}</p>
                        <p><strong>Логин:</strong> {{ $user->login }}</p>
                        <p><strong>Роль:</strong>
                            @if($user->role_id == 1) Администратор
                            @elseif($user->role_id == 2) Учитель
                            @else Ученик
                            @endif
                        </p>

                        @if($user->role_id == 3)
                            <p><strong>Класс:</strong>
                                @if($class)
                                    {{ $class->grade }}{{ $class->name }}
                                @else
                                    Не назначен
                                @endif
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3>Смена пароля</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('change-password') }}">
                            @csrf
                            <div class="mb-3">
                                <label>Текущий пароль</label>
                                <input type="password" name="current_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Новый пароль</label>
                                <input type="password" name="new_password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Подтверждение нового пароля</label>
                                <input type="password" name="new_password_confirmation" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Сменить пароль</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
