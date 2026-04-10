<!DOCTYPE html>
<html>
<head>
    <title>Thêm lớp học</title>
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
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .back {
            display: block;
            margin-top: 10px;
            text-align: center;
            text-decoration: none;
            color: #333;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Thêm lớp học</h2>

    <form action="{{ route('classrooms.store') }}" method="POST">
        @csrf

        <label>Tên lớp</label>
        <input type="text" name="name">

        <label>Giáo viên</label>
        <input type="text" name="teacher">

        <label>Số sinh viên</label>
        <input type="number" name="students_count">

        <button type="submit">Thêm</button>
    </form>

    <a href="{{ route('classrooms.index') }}" class="back">← Quay lại</a>
</div>

</body>
</html>