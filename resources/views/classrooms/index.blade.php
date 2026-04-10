<!DOCTYPE html>
<html>
<head>
    <title>Danh sách lớp</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }
        .container {
            width: 800px;
            margin: 40px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }
        h2 {
            text-align: center;
        }
        a.button {
            display: inline-block;
            padding: 8px 12px;
            margin-bottom: 10px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }
        a.button:hover {
            background: #0056b3;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: center;
        }
        th {
            background: #28a745;
            color: white;
        }
        .edit {
            background: #ffc107;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
            color: black;
        }
        .delete {
            background: #dc3545;
            padding: 5px 10px;
            border-radius: 5px;
            color: white;
            border: none;
            cursor: pointer;
        }
        .delete:hover {
            background: #c82333;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Danh sách lớp học</h2>

    <a href="{{ route('classrooms.create') }}" class="button">+ Thêm lớp</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Tên lớp</th>
            <th>Giáo viên</th>
            <th>Số SV</th>
            <th>Hành động</th>
        </tr>

        @foreach($classrooms as $classroom)
        <tr>
            <td>{{ $classroom->id }}</td>
            <td>{{ $classroom->name }}</td>
            <td>{{ $classroom->teacher }}</td>
            <td>{{ $classroom->students_count }}</td>
            <td>
                <a href="{{ route('classrooms.edit', $classroom->id) }}" class="edit">Sửa</a>

                <form action="{{ route('classrooms.destroy', $classroom->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="delete">Xóa</button>
                </form>
            </td>
        </tr>
        @endforeach

    </table>
</div>

</body>
</html>