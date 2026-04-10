<!DOCTYPE html>
<html>
<head>
    <title>Sửa lớp học</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }
        .container {
            width: 400px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }
        h2 {
            text-align: center;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        button {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #218838;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Sửa lớp học</h2>

    <form action="{{ route('classrooms.update', $classroom->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Tên lớp</label>
        <input type="text" name="name" value="{{ $classroom->name }}">

        <label>Giáo viên</label>
        <input type="text" name="teacher" value="{{ $classroom->teacher }}">

        <label>Số sinh viên</label>
        <input type="number" name="students_count" value="{{ $classroom->students_count }}">

        <button type="submit">Cập nhật</button>
    </form>
</div>

</body>
</html>