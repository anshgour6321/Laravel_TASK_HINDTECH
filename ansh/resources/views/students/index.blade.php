<!DOCTYPE html>
<html>
<head>
<title>Students List</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2 class="mb-4">Students List</h2>

<a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Add Student</a>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Gender</th>
<th>Course</th>
<th>Image</th>
<th>Action</th>
</tr>

@foreach($students as $student)

<tr>

<td>{{ $student->id }}</td>
<td>{{ $student->name }}</td>
<td>{{ $student->email }}</td>
<td>{{ $student->phone }}</td>
<td>{{ $student->gender }}</td>
<td>{{ $student->course }}</td>

<td>
@if($student->profile_pic)
<img src="{{ asset('storage/'.$student->profile_pic) }}" width="60">
@endif
</td>

<td>

<a href="{{ route('students.edit',$student->id) }}" class="btn btn-warning btn-sm">Edit</a>

<form action="{{ route('students.destroy',$student->id) }}" method="POST" style="display:inline">

@csrf
@method('DELETE')

<button type="submit" class="btn btn-danger btn-sm">Delete</button>

</form>

</td>

</tr>

@endforeach

</table>

</body>
</html>