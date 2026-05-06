<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class WebController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        $user = DB::table('users')->where('login', $request->login)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            Auth::loginUsingId($user->id);
            return redirect()->route('profile');
        }

        return back()->with('error', 'Неверный логин или пароль');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'surname' => 'required',
            'email' => 'required|email|unique:users',
            'login' => 'required|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        DB::table('users')->insert([
            'name' => $request->name,
            'surname' => $request->surname,
            'email' => $request->email,
            'login' => $request->login,
            'password' => Hash::make($request->password),
            'role_id' => 3,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('login')->with('success', 'Регистрация успешна!');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }

    public function profile()
    {
        $user = DB::table('users')->where('id', Auth::id())->first();

        $class = null;
        if ($user->role_id == 3 && $user->class_id) {
            $class = DB::table('classes')->where('id', $user->class_id)->first();
        }

        return view('profile', compact('user', 'class'));
    }

    public function diary(Request $request)
    {
        $user = DB::table('users')->where('id', Auth::id())->first();
        $subjectId = $request->get('subject_id');
        $classId = $request->get('class_id');

        $subjects = DB::table('subjects')->get();

        // УЧЕНИК
        if ($user->role_id == 3) {
            $query = DB::table('grades')
                ->join('subjects', 'grades.subject_id', '=', 'subjects.id')
                ->where('grades.student_id', Auth::id());

            if ($subjectId) {
                $query->where('grades.subject_id', $subjectId);
            }

            $grades = $query->select('grades.*', 'subjects.name as subject_name')
                ->orderBy('grades.date', 'desc')
                ->get();

            return view('diary', compact('user', 'grades', 'subjects', 'subjectId', 'classId'));
        }

        // УЧИТЕЛЬ
        if ($user->role_id == 2) {
            $classes = DB::table('classes')->get();

            $query = DB::table('grades')
                ->join('users', 'grades.student_id', '=', 'users.id')
                ->join('subjects', 'grades.subject_id', '=', 'subjects.id')
                ->select('grades.*', 'users.name as student_name', 'users.surname', 'users.class_id', 'subjects.name as subject_name');

            if ($subjectId) {
                $query->where('grades.subject_id', $subjectId);
            }

            if ($classId) {
                $query->where('users.class_id', $classId);
            }

            $grades = $query->orderBy('grades.date', 'desc')->limit(100)->get();

            return view('diary', compact('user', 'classes', 'subjects', 'grades', 'subjectId', 'classId'));
        }

        // АДМИН
        $classes = DB::table('classes')->get();
        return view('diary', compact('user', 'subjects', 'subjectId', 'classId', 'classes'));
    }

    public function addGrade(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'subject_id' => 'required',
            'grade' => 'required',
            'date' => 'required|date'
        ]);

        DB::table('grades')->insert([
            'student_id' => $request->student_id,
            'subject_id' => $request->subject_id,
            'teacher_id' => Auth::id(),
            'grade' => $request->grade,
            'date' => $request->date,
            'comment' => $request->comment,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return back()->with('success', 'Оценка добавлена');
    }

    public function getStudents($classId)
    {
        $students = DB::table('users')
            ->where('role_id', 3)
            ->where('class_id', $classId)
            ->select('id', 'name', 'surname')
            ->get();

        return response()->json($students);
    }

    public function adminPanel()
    {
        $user = DB::table('users')->where('id', Auth::id())->first();

        if ($user->role_id != 1) {
            abort(403, 'Доступ запрещен');
        }

        $students = DB::table('users')->where('role_id', 3)->get();
        $teachers = DB::table('users')->where('role_id', 2)->get();
        $subjects = DB::table('subjects')->get();
        $classes = DB::table('classes')->get();

        return view('admin-panel', compact('students', 'teachers', 'subjects', 'classes'));
    }

// Добавить класс
    public function addClass(Request $request)
    {
        $request->validate([
            'grade' => 'required',
            'name' => 'required'
        ]);

        DB::table('classes')->insert([
            'grade' => $request->grade,
            'name' => $request->name,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return back()->with('success', 'Класс добавлен');
    }

    public function deleteClass($id)
    {
        DB::table('classes')->where('id', $id)->delete();
        return back()->with('success', 'Класс удален');
    }

    public function addSubject(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:subjects'
        ]);

        DB::table('subjects')->insert([
            'name' => $request->name,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return back()->with('success', 'Предмет добавлен');
    }

    public function deleteSubject($id)
    {
        DB::table('subjects')->where('id', $id)->delete();
        return back()->with('success', 'Предмет удален');
    }

    public function addStudent(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'surname' => 'required',
            'email' => 'required|email|unique:users',
            'login' => 'required|unique:users',
            'password' => 'required|min:6'
        ]);

        DB::table('users')->insert([
            'name' => $request->name,
            'surname' => $request->surname,
            'email' => $request->email,
            'login' => $request->login,
            'password' => Hash::make($request->password),
            'role_id' => 3,
            'class_id' => $request->class_id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return back()->with('success', 'Ученик добавлен');
    }

    public function deleteStudent($id)
    {
        DB::table('users')->where('id', $id)->where('role_id', 3)->delete();
        return back()->with('success', 'Ученик удален');
    }

    public function updateGrade(Request $request, $id)
    {
        $request->validate([
            'grade' => 'required',
            'comment' => 'nullable|string'
        ]);

        DB::table('grades')
            ->where('id', $id)
            ->update([
                'grade' => $request->grade,
                'comment' => $request->comment,
                'updated_at' => now()
            ]);

        return back()->with('success', 'Оценка обновлена');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        $user = DB::table('users')->where('id', Auth::id())->first();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Текущий пароль неверен');
        }

        DB::table('users')
            ->where('id', Auth::id())
            ->update([
                'password' => Hash::make($request->new_password),
                'updated_at' => now()
            ]);

        return back()->with('success', 'Пароль успешно изменен');
    }
}
