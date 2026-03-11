<!DOCTYPE html>
<html>
<head>
<title>Edit Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Edit Student</h2>

<form action="{{ route('students.update',$student->id) }}" method="POST" enctype="multipart/form-data">

@csrf
@method('PUT')

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" value="{{ $student->name }}" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" value="{{ $student->email }}" class="form-control">
</div>

<div class="mb-3">
<label>Phone</label>
<input type="text" name="phone" value="{{ $student->phone }}" class="form-control">
</div>

<div class="mb-3">
<label>Gender</label>
<select name="gender" class="form-control">

<option {{ $student->gender == 'Male' ? 'selected' : '' }}>Male</option>
<option {{ $student->gender == 'Female' ? 'selected' : '' }}>Female</option>

</select>
</div>

<div class="mb-3">
<label>Course</label>
<input type="text" name="course" value="{{ $student->course }}" class="form-control">
</div>

<div class="mb-3">
<label>Current Image</label><br>

@if($student->profile_pic)
<img src="{{ asset('storage/'.$student->profile_pic) }}" width="80">
@endif

</div>

<div class="mb-3">
<label>Change Image</label>
<input type="file" name="profile_pic" class="form-control">
</div>

<button class="btn btn-primary">Update Student</button>

<a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>

</form>

</body>
</html>