<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use \Hash;
use Illuminate\Validation\Rule;



class StudentController extends Controller
{
    
    public function index()
    {
        // $students = Student::get();
        $students = Student::with('user')->get();
        return view('students.index', compact('students'));
    }

  
    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {

       //User create
       $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
       ]);

       //Student create
    Student::create([
        'user_id'     => $user->id,
        'roll_number' => $request->roll_number,
    ]);

    return redirect()->route('students.index')->with('success', 'Student added successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    /**
     * Update the specified resource in storage.
     */

public function update(Request $request, Student $student)
{
    // Validate inputs
    $request->validate([
        'name'  => 'required|string|max:255',
        'email' => [
            'required',
            'email',
            Rule::unique('users')->ignore($student->user->id), // ignore current user
        ],
        'roll_number' => 'required',
    ]);

    // Update linked User (name, email, password)
    $student->user->update([
        'name'  => $request->name,
        'email' => $request->email,
    ]);

    if ($request->filled('password')) {
        $student->user->update([
            'password' => Hash::make($request->password),
        ]);
    }

    // Update Student roll_number
    $student->update([
        'roll_number' => $request->roll_number,
    ]);

    // Redirect to /students
    return redirect('/students')->with('success', 'Student updated successfully!');
}


    
        /**
         * Remove the specified resource from storage.
         */
     public function destroy(string $id)
{
    $student = Student::with('user')->findOrFail($id);

    // Delete linked user
    $student->user()->delete();

    // Delete student record
    $student->delete();

    return redirect()->route('students.index')
                     ->with('success', 'Student deleted successfully.');
}

    }


