<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Spp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['schoolClass', 'spp'])->paginate(10);
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        $classes = SchoolClass::all();
        $spps = Spp::all();
        return view('admin.students.create', compact('classes', 'spps'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nisn' => 'required|string|size:10|unique:students',
            'nis' => 'required|string|size:8|unique:students',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'class_id' => 'required|exists:classes,id',
            'spp_id' => 'required|exists:spps,id',
            'address' => 'required|string',
            'phone_number' => 'required|string|max:15',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'student',
            ]);

            Student::create([
                'nisn' => $validated['nisn'],
                'nis' => $validated['nis'],
                'user_id' => $user->id,
                'name' => $validated['name'],
                'class_id' => $validated['class_id'],
                'spp_id' => $validated['spp_id'],
                'address' => $validated['address'],
                'phone_number' => $validated['phone_number'],
            ]);
        });

        return redirect()->route('admin.students.index')->with('success', 'Student account created successfully.');
    }

    public function edit(Student $student)
    {
        $classes = SchoolClass::all();
        $spps = Spp::all();
        return view('admin.students.edit', compact('student', 'classes', 'spps'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'size:8', Rule::unique('students')->ignore($student->nisn, 'nisn')],
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($student->user_id)],
            'password' => 'nullable|string|min:8',
            'class_id' => 'required|exists:classes,id',
            'spp_id' => 'required|exists:spps,id',
            'address' => 'required|string',
            'phone_number' => 'required|string|max:15',
        ]);

        DB::transaction(function () use ($validated, $student) {
            $user = $student->user;
            $user->name = $validated['name'];
            $user->email = $validated['email'];
            
            if (!empty($validated['password'])) {
                $user->password = Hash::make($validated['password']);
            }
            $user->save();

            $student->update([
                'nis' => $validated['nis'],
                'name' => $validated['name'],
                'class_id' => $validated['class_id'],
                'spp_id' => $validated['spp_id'],
                'address' => $validated['address'],
                'phone_number' => $validated['phone_number'],
            ]);
        });

        return redirect()->route('admin.students.index')->with('success', 'Student account updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->user()->delete();
        return redirect()->route('admin.students.index')->with('success', 'Student account deleted successfully.');
    }
}
