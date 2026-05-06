@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3>Административная панель</h3>
                    </div>
                    <div class="card-body">

                        <!-- УПРАВЛЕНИЕ КЛАССАМИ -->
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">Управление классами</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('admin.add-class') }}" class="row g-3 mb-4">
                                    @csrf
                                    <div class="col-md-5">
                                        <input type="text" name="grade" class="form-control" placeholder="Номер класса" required>
                                    </div>
                                    <div class="col-md-5">
                                        <input type="text" name="name" class="form-control" placeholder="Буква класса" required>
                                    </div>
                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-success w-100">Добавить</button>
                                    </div>
                                </form>

                                <table class="table table-bordered table-hover">
                                    <thead class="table-dark">
                                    <tr>
                                        <th style="width: 80px">ID</th>
                                        <th>Класс</th>
                                        <th style="width: 120px">Действия</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($classes as $class)
                                        <tr>
                                            <td>{{ $class->id }}</td>
                                            <td><strong>{{ $class->grade }}{{ $class->name }}</strong></td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.delete-class', $class->id) }}" onsubmit="return confirm('Удалить класс {{ $class->grade }}{{ $class->name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- УПРАВЛЕНИЕ ПРЕДМЕТАМИ -->
                        <div class="card mb-4">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0">Управление предметами</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('admin.add-subject') }}" class="row g-3 mb-4">
                                    @csrf
                                    <div class="col-md-8">
                                        <input type="text" name="name" class="form-control" placeholder="Название предмета" required>
                                    </div>
                                    <div class="col-md-4">
                                        <button type="submit" class="btn btn-success w-100">Добавить</button>
                                    </div>
                                </form>

                                <table class="table table-bordered table-hover">
                                    <thead class="table-dark">
                                    <tr>
                                        <th style="width: 80px">ID</th>
                                        <th>Название</th>
                                        <th style="width: 120px">Действия</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($subjects as $subject)
                                        <tr>
                                            <td>{{ $subject->id }}</td>
                                            <td><strong>{{ $subject->name }}</strong></td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.delete-subject', $subject->id) }}" onsubmit="return confirm('Удалить предмет {{ $subject->name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- УПРАВЛЕНИЕ УЧЕНИКАМИ -->
                        <div class="card mb-4">
                            <div class="card-header bg-info text-white">
                                <h5 class="mb-0">Управление учениками</h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" action="{{ route('admin.add-student') }}" class="row g-3 mb-4">
                                    @csrf
                                    <div class="col-md-3">
                                        <input type="text" name="name" class="form-control" placeholder="Имя" required>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="surname" class="form-control" placeholder="Фамилия" required>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="email" name="email" class="form-control" placeholder="Email" required>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" name="login" class="form-control" placeholder="Логин" required>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="password" name="password" class="form-control" placeholder="Пароль" required>
                                    </div>
                                    <div class="col-md-3">
                                        <select name="class_id" class="form-control" required>
                                            <option value="">Выберите класс</option>
                                            @foreach($classes as $class)
                                                <option value="{{ $class->id }}">{{ $class->grade }}{{ $class->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <button type="submit" class="btn btn-success w-100">Добавить</button>
                                    </div>
                                </form>

                                <table class="table table-bordered table-hover">
                                    <thead class="table-dark">
                                    <tr>
                                        <th style="width: 60px">ID</th>
                                        <th>ФИО</th>
                                        <th>Email</th>
                                        <th>Логин</th>
                                        <th>Класс</th>
                                        <th style="width: 100px">Действия</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach($students as $student)
                                        <tr>
                                            <td>{{ $student->id }}</td>
                                            <td><strong>{{ $student->surname }} {{ $student->name }}</strong></td>
                                            <td>{{ $student->email }}</td>
                                            <td>{{ $student->login }}</td>
                                            <td>
                                                @php
                                                    $class = $classes->where('id', $student->class_id)->first();
                                                @endphp
                                                <span class="badge bg-secondary">{{ $class->grade ?? '' }}{{ $class->name ?? 'Не назначен' }}</span>
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.delete-student', $student->id) }}" onsubmit="return confirm('Удалить ученика {{ $student->surname }} {{ $student->name }}?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
