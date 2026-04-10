<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    // 📌 Hiển thị danh sách + phân trang
    public function index()
    {
        $classrooms = Classroom::paginate(5);
        return view('classrooms.index', compact('classrooms'));
    }

    // 📌 Form thêm
    public function create()
    {
        return view('classrooms.create');
    }

    // 📌 Lưu dữ liệu
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'teacher' => 'required',
            'students_count' => 'required|integer'
        ]);

        Classroom::create($request->all());

        return redirect()->route('classrooms.index')
                         ->with('success', 'Thêm lớp thành công');
    }

    // 📌 Xem chi tiết
    public function show($id)
    {
        $classroom = Classroom::findOrFail($id);
        return view('classrooms.show', compact('classroom'));
    }

    // 📌 Form sửa
    public function edit($id)
    {
        $classroom = Classroom::findOrFail($id);
        return view('classrooms.edit', compact('classroom'));
    }

    // 📌 Cập nhật
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'teacher' => 'required',
            'students_count' => 'required|integer'
        ]);

        $classroom = Classroom::findOrFail($id);
        $classroom->update($request->all());

        return redirect()->route('classrooms.index')
                         ->with('success', 'Cập nhật thành công');
    }

    // 📌 Xóa
    public function destroy($id)
    {
        $classroom = Classroom::findOrFail($id);
        $classroom->delete();

        return redirect()->route('classrooms.index')
                         ->with('success', 'Xóa thành công');
    }
}