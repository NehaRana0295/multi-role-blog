<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>
<body>

<h1>Admin Dashboard</h1>

<h3>
    Welcome,
    {{ auth()->guard('admin')->user()->name }}
</h3>

<form action="{{ route('admin.logout') }}" method="POST">

    @csrf

    <button type="submit">
        Logout
    </button>

</form>

</body>
</html>