<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Page</title>

    <link rel="stylesheet" href="Auth/css/form.css">

</head>
<body>

    <div class="alert-box">
        <p class="alert"></p>
    </div>
    <div>
            @if(Session::has('error'))
            <div class="alert alert-danger" role="alert">
                {{ Session::get('error') }}
            </div>
        </div>
        @endif
    <form action="{{route('register')}}" method="POST">
    @csrf

        <h1 class="heading">Register</h1>     
        <input type="text" name="name" placeholder="name" autocomplete="off" class="name" required>
        <input type="email" name="email" placeholder="email" autocomplete="off" class="email" required>
        <input type="password" name="password" placeholder="password" autocomplete="off" class="password" required>
        <button class="submit-btn">register</button>
        <a href="{{url('login')}}" class="link">already have an account ? log in here</a>
    </form>
    <script src="Auth/js/form.js"></script>
    
</body>
</html>