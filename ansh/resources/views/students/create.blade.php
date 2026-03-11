<!DOCTYPE html>
<html>
<head>
<title>Add Student</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h2>Add Student</h2>

<form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">

@csrf

<div class="mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control">
</div>

<div class="mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control">
</div>

<div class="mb-3">
<label>Phone</label>
<input type="text" name="phone" class="form-control">
</div>

<div class="mb-3">
<label>Gender</label>
<select name="gender" class="form-control">
<option>Male</option>
<option>Female</option>
</select>
</div>

<div class="mb-3">
<label>Course</label>
<input type="text" name="course" class="form-control">
</div>

<div class="mb-3">
<label>Profile Picture</label>
<input type="file" name="profile_pic" class="form-control">
</div>

<button class="btn btn-success">Save Student</button>

<a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>

</form>

</body>
</html>