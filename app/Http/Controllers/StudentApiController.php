<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Http\Resources\StudentResource;

class StudentApiController extends Controller
{
    // Studentlarni olish, qidirish va filterlash
    public function index(Request $request)
    {
        $students = Student::query()
           ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })           ->when($request->min_age, function ($query, $age) {
                $query->where('age', '>=', $age);
            })           ->when($request->max_age, function ($query, $age) {
                $query->where('age', '<=', $age);
            })           ->latest()
            ->paginate(5);

        return StudentResource::collection($students);
    }

    // Bitta studentni olish
    public function show($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Student topilmadi'
            ], 404);
        }

        return new StudentResource($student);
    }

    // Yangi student qo'shish
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:students,email',
            'age' => 'required|integer|min:1'
        ]);

        $student = Student::create($validated);

        return response()->json([
            'message' => 'Student muvaffaqiyatli qo‘shildi',
            'student' => new StudentResource($student)
        ], 201);
    }

    // Studentni yangilash
    public function update(Request $request, $id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Student topilmadi'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:students,email,' . $id,
            'age' => 'required|integer|min:1'
        ]);

        $student->update($validated);

        return response()->json([
            'message' => 'Student muvaffaqiyatli yangilandi',
            'student' => new StudentResource($student)
        ]);
    }

    // Studentni o'chirish
    public function destroy($id)
    {
        $student = Student::find($id);

        if (!$student) {
            return response()->json([
                'message' => 'Student topilmadi'
            ], 404);
        }

        $student->delete();

        return response()->json([
            'message' => 'Student muvaffaqiyatli o‘chirildi'
        ]);
    }
}
