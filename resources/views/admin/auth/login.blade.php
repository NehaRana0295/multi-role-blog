<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <style>
        body{
            font-family: Arial, Helvetica, sans-serif;
            background:#f5f5f5;
        }

        .container{
            width:400px;
            margin:80px auto;
            background:#fff;
            padding:20px;
            border-radius:10px;
            box-shadow:0 0 10px rgba(0,0,0,.2);
        }

        h2{
            text-align:center;
        }

        label{
            display:block;
            margin-top:15px;
            font-weight:bold;
        }

        input{
            width:100%;
            padding:10px;
            margin-top:5px;
            box-sizing:border-box;
        }

        button{
            width:100%;
            margin-top:20px;
            padding:10px;
            background:#0d6efd;
            color:white;
            border:none;
            cursor:pointer;
            font-size:16px;
        }

        button:hover{
            background:#0b5ed7;
        }

        .error{
            color:red;
            font-size:14px;
        }

        .success{
            color:green;
            text-align:center;
        }

        .alert{
            background:#ffe6e6;
            color:red;
            padding:10px;
            margin-bottom:15px;
        }
    </style>

</head>
<body>

<div class="container">

    <h2>Admin Login</h2>

    {{-- Login Failed Message --}}
    @if ($errors->any())
        <div class="alert">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Login Form --}}
    <form action="{{ route('admin.login.submit') }}" method="POST">

        @csrf

        {{-- Email --}}
        <label>Email</label>

        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Enter Email"
        >

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror


        {{-- Password --}}
        <label>Password</label>

        <input
            type="password"
            name="password"
            placeholder="Enter Password"
        >

        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror


        <button type="submit">
            Login
        </button>

    </form>

</div>

</body>
</html>