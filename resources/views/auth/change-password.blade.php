<!DOCTYPE html>
<html>
<head>

    <title>Change Password</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body class="bg-light">

<div class="container">

<div class="row justify-content-center mt-5">

<div class="col-md-5">

<div class="card shadow">

<div class="card-header bg-primary text-white">

<h4>Change Password</h4>

</div>

<div class="card-body">

@if(session('error'))

<div class="alert alert-danger">

{{ session('error') }}

</div>

@endif

@if($errors->any())

<div class="alert alert-danger">

<ul class="mb-0">

@foreach($errors->all() as $error)

<li>{{ $error }}</li>

@endforeach

</ul>

</div>

@endif

<form method="POST" action="{{ route('change-password.update') }}">

@csrf

<div class="mb-3">

<label>Current Password</label>

<input type="password"
       name="current_password"
       class="form-control"
       required>

</div>

<div class="mb-3">

<label>New Password</label>

<input type="password"
       name="password"
       class="form-control"
       required>

</div>

<div class="mb-3">

<label>Confirm Password</label>

<input type="password"
       name="password_confirmation"
       class="form-control"
       required>

</div>

<button class="btn btn-primary w-100">

Update Password

</button>

</form>

</div>

</div>

</div>

</div>

</div>

</body>

</html>