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
                        <label>Группа</label>
                        <select class="form-control" id="group_select" required>
                            <option value="">Выберите группу</option>
                            @foreach($groups ?? [] as $group)
                                <option value="{{ $group->id }}">{{ $group->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Ученик</label>
                        <select name="student_id" id="student_select" class="form-control" required>
                            <option value="">Сначала выберите группу</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Предмет</label>
                        <select name="subject_id" class="form-control" required>
                            @foreach($subjects ?? [] as $subject)
                                <option value="{{ $subject->id }}">{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label>Оценка</label>
                        <select name="grade" class="form-control" required>
                            <option value="5">5</option><option value="4">4</option>
                            <option value="3">3</option><option value="2">2</option>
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
                    <button type="submit" class="btn btn-primary">Поставить</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('group_select')?.addEventListener('change', function() {
        var groupId = this.value;
        if (groupId) {
            fetch('/students/' + groupId)
                .then(response => response.json())
                .then(data => {
                    var studentSelect = document.getElementById('student_select');
                    studentSelect.innerHTML = '<option value="">Выберите ученика</option>';
                    data.forEach(student => {
                        studentSelect.innerHTML += '<option value="' + student.id + '">' + student.surname + ' ' + student.name + '</option>';
                    });
                });
        }
    });
</script>
