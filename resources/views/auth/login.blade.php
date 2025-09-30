<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Kompüter və Aksesuar Mağazası - Daxil ol</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f0f2f5;
            font-family: 'Arial', sans-serif;
            position: relative;
        }

        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            z-index: 1;
        }

        .login-card {
            width: 100%;
            max-width: 400px;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
            background-color: #fff;
            text-align: center;
            position: relative;
            z-index: 2;
        }

        .login-card h2 {
            margin-bottom: 1.5rem;
            color: #333;
        }

        .input-group {
            margin-bottom: 1rem;
        }

        .form-control {
            border-radius: 30px;
            padding: 0.75rem;
        }

        .btn-primary {
            border-radius: 30px;
            padding: 0.75rem;
        }

        .icon-random {
            position: absolute;
            font-size: 4rem;
            color: rgba(242, 139, 43, 0.2);
            z-index: 0;
        }

        /* Icon positions and random rotations */
        .icon1 {
            top: 10%;
            left: 5%;
            transform: rotate(15deg);
        }

        .icon2 {
            top: 20%;
            right: 10%;
            transform: rotate(-30deg);
        }

        .icon3 {
            bottom: 25%;
            left: 10%;
            transform: rotate(45deg);
        }

        .icon4 {
            bottom: 15%;
            right: 20%;
            transform: rotate(-60deg);
        }

        .icon5 {
            top: 35%;
            left: 70%;
            transform: rotate(90deg);
        }

        /* Ensure icons don't overlap the form */
        .icon-random i {
            pointer-events: none;
        }

        .custom-checkbox {
            text-align: left;
            margin-bottom: 1rem;
        }

        .links {
            display: flex;
            justify-content: space-between;
            font-size: 0.9rem;
        }

        .links a {
            text-decoration: none;
            color: #6c757d;
        }

        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<!-- Randomly scattered icons with different rotations -->
<div class="icon-random icon1">
    <i class="fas fa-desktop"></i>
</div>
<div class="icon-random icon2">
    <i class="fas fa-keyboard"></i>
</div>
<div class="icon-random icon3">
    <i class="fas fa-mouse"></i>
</div>
<div class="icon-random icon4">
    <i class="fas fa-headphones-alt"></i>
</div>
<div class="icon-random icon5">
    <i class="fas fa-laptop"></i>
</div>

<!-- Login Form -->
<div class="login-container">
    <div class="login-card">
        <h2>Daxil ol</h2>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-envelope"></i>
                    </span>
                <input type="text" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" autocomplete="off">
            </div>
            @error('email')
            <p class="text-danger">{{ $message }}</p>
            @enderror

            <div class="input-group">
                    <span class="input-group-text">
                        <i class="fas fa-lock"></i>
                    </span>
                <input type="password" name="password" class="form-control" placeholder="Şifrə">
            </div>
            @error('password')
            <p class="text-danger">{{ $message }}</p>
            @enderror

            <div class="custom-checkbox">
                <input type="checkbox" name="remember" id="remember-me" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember-me">Məni xatırla</label>
            </div>

            <button type="submit" class="btn btn-primary w-100">Daxil ol</button>

            @if(Route::has('password.request') || Route::has('register'))
                <div class="links mt-3">
                    @if(Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Şifrəni unutmusunuz?</a>
                    @endif
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}">Qeydiyyatdan keç</a>
                    @endif
                </div>
            @endif
        </form>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
