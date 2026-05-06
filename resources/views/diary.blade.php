@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <!-- САЙДБАР ДЛЯ ВСЕХ -->
            <div class="col-md-3">
                <!-- Блок с предметами -->
                <div class="card mb-3">
                    <div class="card-header">
                        <h5>Предметы</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <a href="{{ route('diary', array_filter(['class_id' => $classId ?? null])) }}"
                               class="list-group-item list-group-item-action {{ !$subjectId ? 'active' : '' }}">
                                Все предметы
                            </a>
                            @foreach($subjects as $subject)
                                <a href="{{ route('diary', array_filter(['subject_id' => $subject->id, 'class_id' => $classId ?? null])) }}"
                                   class="list-group-item list-group-item-action {{ $subjectId == $subject->id ? 'active' : '' }}">
                                    {{ $subject->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Блок с классами (ТОЛЬКО ДЛЯ УЧИТЕЛЯ) -->
                @if(Auth::user()->role_id == 2)
                    <div class="card">
                        <div class="card-header">
                            <h5>Классы</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                <a href="{{ route('diary', array_filter(['subject_id' => $subjectId ?? null])) }}"
                                   class="list-group-item list-group-item-action {{ !$classId ? 'active' : '' }}">
                                    Все классы
                                </a>
                                @foreach($classes as $class)
                                    <a href="{{ route('diary', array_filter(['class_id' => $class->id, 'subject_id' => $subjectId ?? null])) }}"
                                       class="list-group-item list-group-item-action {{ $classId == $class->id ? 'active' : '' }}">
                                        {{ $class->grade }}{{ $class->name }} класс
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- ОСНОВНОЙ КОНТЕНТ -->
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h3>Мой дневник</h3>
                        @if($subjectId || $classId)
                            <small>
                                @if($subjectId)
                                    @php $selectedSubject = $subjects->where('id', $subjectId)->first(); @endphp
                                    Предмет: <strong>{{ $selectedSubject->name ?? 'Выбранный' }}</strong>
                                @endif
                                @if($classId)
                                    @php $selectedClass = $classes->where('id', $classId)->first(); @endphp
                                    @if($subjectId) | @endif
                                    Класс: <strong>{{ $selectedClass->grade ?? '' }}{{ $selectedClass->name ?? 'Выбранный' }}</strong>
                                @endif
                            </small>
                        @endif
                    </div>
                    <div class="card-body">

                        {{-- ========== УЧЕНИК ========== --}}
                        @if(Auth::user()->role_id == 3)
                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>Предмет</th>
                                    <th>Оценка</th>
                                    <th>Дата</th>
                                    <th>Комментарий</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($grades ?? [] as $grade)
                                    <tr>
                                        <td>{{ $grade->subject_name }}</td>
                                        <td class="text-center">
                                            @if($grade->grade == 'н')
                                                <span class="badge bg-secondary" style="font-size: 16px;">н</span>
                                            @else
                                                <span class="badge bg-{{ $grade->grade >= 4 ? 'success' : ($grade->grade == 3 ? 'warning' : 'danger') }}" style="font-size: 16px;">
                                                    {{ $grade->grade }}
                                                </span>
                                            @endif
                                        </td>
                                        <td>{{ $grade->date }}</td>
                                        <td>{{ $grade->comment ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center">Нет оценок</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        @endif

                        {{-- ========== УЧИТЕЛЬ ========== --}}
                        @if(Auth::user()->role_id == 2)
                            <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addGradeModal">
                                Поставить оценку
                            </button>

                            <table class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>Ученик</th>
                                    <th>Класс</th>
                                    <th>Предмет</th>
                                    <th>Оценка</th>
                                    <th>Дата</th>
                                    <th>Комментарий</th>
                                    <th>Действия</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($grades ?? [] as $grade)
                                    <tr>
                                        <td>{{ $grade->surname }} {{ $grade->student_name }}</td>
                                        <td>
                                            @php
                                                $class = $classes->where('id', $grade->class_id)->first();
                                            @endphp
                                            {{ $class->grade ?? '' }}{{ $class->name ?? '-' }}
                                        </td>
                                        <td>{{ $grade->subject_name }}</td>
                                        <td class="text-center">
                                            @if($grade->grade == 'н')
                                                <span class="badge bg-secondary" style="font-size: 16px;">н</span>
                                            @else
                                                <span class="badge bg-primary" style="font-size: 16px;">{{ $grade->grade }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $grade->date }}</td>
                                        <td>{{ $grade->comment ?? '-' }}</td>
                                        <td>
                                            <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editGradeModal{{ $grade->id }}">
                                                Редактировать
                                            </button>
                                        </td>
                                    </tr>

                                    <!-- МОДАЛЬНОЕ ОКНО РЕДАКТИРОВАНИЯ -->
                                    <div class="modal fade" id="editGradeModal{{ $grade->id }}" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST" action="{{ route('admin.update-grade', $grade->id) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Редактировать оценку</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p><strong>Ученик:</strong> {{ $grade->surname }} {{ $grade->student_name }}</p>
                                                        <p><strong>Предмет:</strong> {{ $grade->subject_name }}</p>

                                                        <div class="mb-3">
                                                            <label>Оценка</label>
                                                            <select name="grade" class="form-control" required>
                                                                <option value="5" {{ $grade->grade == 5 ? 'selected' : '' }}>5</option>
                                                                <option value="4" {{ $grade->grade == 4 ? 'selected' : '' }}>4</option>
                                                                <option value="3" {{ $grade->grade == 3 ? 'selected' : '' }}>3</option>
                                                                <option value="2" {{ $grade->grade == 2 ? 'selected' : '' }}>2</option>
                                                                <option value="н" {{ $grade->grade == 'н' ? 'selected' : '' }}>н - отсутствие</option>
                                                            </select>
                                                        </div>

                                                        <div class="mb-3">
                                                            <label>Комментарий</label>
                                                            <textarea name="comment" class="form-control" rows="3">{{ $grade->comment }}</textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                                                        <button type="submit" class="btn btn-primary">Сохранить</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">Нет оценок</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        @endif

                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- МОДАЛЬНОЕ ОКНО ДЛЯ ДОБАВЛЕНИЯ ОЦЕНКИ --}}
    @if(Auth::user()->role_id == 2)
        <div class="modal fade" id="addGradeModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form method="POST" action="{{ route('add-grade') }}">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title">Поставить оценку</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label>Класс</label>
                                <select class="form-control" id="class_select" required>
                                    <option value="">Выберите класс</option>
                                    @foreach($classes ?? [] as $class)
                                        <option value="{{ $class->id }}" {{ $classId == $class->id ? 'selected' : '' }}>
                                            {{ $class->grade }}{{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Ученик</label>
                                <select name="student_id" id="student_select" class="form-control" required>
                                    <option value="">Сначала выберите класс</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Предмет</label>
                                <select name="subject_id" class="form-control" required>
                                    @foreach($subjects ?? [] as $subject)
                                        <option value="{{ $subject->id }}" {{ $subjectId == $subject->id ? 'selected' : '' }}>
                                            {{ $subject->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Оценка</label>
                                <select name="grade" class="form-control" required>
                                    <option value="5">5</option>
                                    <option value="4">4</option>
                                    <option value="3">3</option>
                                    <option value="2">2</option>
                                    <option value="н">н - отсутствие</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>Дата</label>
                                <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                            </div>

                            <div class="mb-3">
                                <label>Комментарий</label>
                                <textarea name="comment" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                            <button type="submit" class="btn btn-primary">Поставить</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <script>
            const classSelect = document.getElementById('class_select');
            if (classSelect) {
                if (classSelect.value) {
                    fetch('/students/' + classSelect.value)
                        .then(response => response.json())
                        .then(data => {
                            let studentSelect = document.getElementById('student_select');
                            studentSelect.innerHTML = '<option value="">Выберите ученика</option>';
                            data.forEach(student => {
                                studentSelect.innerHTML += `<option value="${student.id}">${student.surname} ${student.name}</option>`;
                            });
                        });
                }

                classSelect.addEventListener('change', function() {
                    let classId = this.value;
                    if (classId) {
                        fetch('/students/' + classId)
                            .then(response => response.json())
                            .then(data => {
                                let studentSelect = document.getElementById('student_select');
                                studentSelect.innerHTML = '<option value="">Выберите ученика</option>';
                                data.forEach(student => {
                                    studentSelect.innerHTML += `<option value="${student.id}">${student.surname} ${student.name}</option>`;
                                });
                            });
                    } else {
                        document.getElementById('student_select').innerHTML = '<option value="">Сначала выберите класс</option>';
                    }
                });
            }
        </script>
    @endif

@endsection
