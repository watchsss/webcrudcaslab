<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $course = Course::latest()->paginate(10);
        return view('course.index', compact('course'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('course.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'subjudul' => 'required',
            'kategori' => 'required',
            'deadline' => 'required',
            'deskripsi' => 'required',
        ]);

        Course::create([
            'judul' => $request->judul,
            'subjudul' => $request->subjudul,
            'kategori' => $request->kategori,
            'deadline' => $request->deadline,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('course.index')
            ->with('success','TP Berhasil Dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        return view('course.show',compact('course'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        return view('course.edit',compact('course'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        $request->validate([
            'judul' => 'required',
            'subjudul' => 'required',
            'kategori' => 'required',
            'deadline' => 'required',
            'deskripsi' => 'required',
        ]);
        $course->update([
            'judul' => $request->judul,
            'subjudul' => $request->subjudul,
            'kategori' => $request->kategori,
            'deadline' => $request->deadline,
            'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->route('course.index')
            ->with('success','TP Berhasil di Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $course->delete();
        return redirect()->route('course.index')
            ->with('success','TP Berhasil Dihapus');
    }
}
