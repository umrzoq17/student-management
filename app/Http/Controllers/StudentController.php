<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // Dashboard va student qo'shish sahifasi
    public function index()
    {
        $totalStudents = Student::count();

        $youngestStudent = Student::orderBy('age', 'asc')->first();

        $oldestStudent = Student::orderBy('age', 'desc')->first();

        return view('students', compact(
            'totalStudents',
            'youngestStudent',
            'oldestStudent'
        ));
    }

    // Yangi studentni saqlash
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|unique:students,email',
            'age' => 'required|integer|min:10|max:100'
        ], [
            'name.required' => 'Ism kiritish majburiy!',
            'name.min' => 'Ism kamida 3 ta harfdan iborat bo‘lishi kerak!',
            'name.max' => 'Ism juda uzun!',
            'email.required' => 'Email kiritish majburiy!',
            'email.email' => 'Email manzili noto‘g‘ri!',
            'email.unique' => 'Bu email oldin ro‘yxatdan o‘tgan!',
            'age.required' => 'Yosh kiritish majburiy!',
            'age.integer' => 'Yosh faqat raqam bo‘lishi kerak!',
            'age.min' => 'Yosh kamida 10 bo‘lishi kerak!',
            'age.max' => 'Yosh 100 dan oshmasligi kerak!'
        ]);

        Student::create([
            'name' => $request->name,
            'email' => $request->email,
            'age' => $request->age
        ]);

        return redirect('/student-list');
    }

    // Studentlarni qidirish va sahifalarga bo'lish
    public function list(Request $request)
    {
        $search = $request->search;

        $students = Student::where('name', 'LIKE', "%$search%")
            ->orWhere('email', 'LIKE', "%$search%")
            ->paginate(2)
            ->withQueryString();

        return view('student-list', compact('students'));
    }

    // Student ma'lumotlarini tahrirlash
    public function edit($id)
    {
        $student = Student::findOrFail($id);

        return view('edit-student', compact('student'));
    }

    // Student ma'lumotlarini yangilash
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3|max:255',
            'email' => 'required|email|unique:students,email,' . $id,
            'age' => 'required|integer|min:10|max:100'
        ], [
            'name.required' => 'Ism kiritish majburiy!',
            'name.min' => 'Ism kamida 3 ta harfdan iborat bo‘lishi kerak!',
            'name.max' => 'Ism juda uzun!',
            'email.required' => 'Email kiritish majburiy!',
            'email.email' => 'Email manzili noto‘g‘ri!',
            'email.unique' => 'Bu email boshqa student tomonidan ishlatilmoqda!',
            'age.required' => 'Yosh kiritish majburiy!',
            'age.integer' => 'Yosh faqat raqam bo‘lishi kerak!',
            'age.min' => 'Yosh kamida 10 bo‘lishi kerak!',
            'age.max' => 'Yosh 100 dan oshmasligi kerak!'
        ]);

        $student = Student::findOrFail($id);

        $student->update([
            'name' => $request->name,
            'email' => $request->email,
            'age' => $request->age
        ]);

        return redirect('/student-list');
    }

    // Studentni o'chirish
    public function destroy($id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return redirect('/student-list');
    }
}
