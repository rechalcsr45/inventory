<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login | Senang Hati Mart</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@700&display=swap" rel="stylesheet">
    <style>
       .login-container {
            display: flex;
            flex-wrap: wrap;
            height: 100vh;
        }
        .container-fluid{
            width: 100%;
            padding: 15px;
            margin-right: auto;
            margin-left: auto;
        }
        .login-image {
            background-image: url('{{asset('admin/assets/img/bg_login.jpg')}}');
            background-size: 130%;
            background-position: center;
            border-radius: 20px 0 0 20px;
            flex: 1;
            min-height: 100%;
        }
        .login-form {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
            background: linear-gradient(135deg, #458c7e, #6dd3b9);
            flex: 0,5;
            flex-direction: column;
            position: relative;
            border-radius: 15px;
        }
        .navbar-logo {
            width: 200px;
            margin-bottom: 10px;

        }
        .login-title {
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: 28px;
            color: #fff;
            margin-bottom: 15px;
            text-align: center;
            letter-spacing: 1px;
        }
        p {
            font-family: 'Poppins', sans-serif;
            color: #fff;
            margin-bottom: 50px;
            text-align: justify;
        }
        .login-form label {
            font-weight: 600;
            color: #fff;
        }
        .login-form input {
            height: 45px;
            font-size: 16px;
            margin-bottom: 15px;
            background: #fff;
            border: none;
            color: #333;
            padding: 10px;
            border-radius: 20px;
        }
        .login-form input::placeholder {
            color: #b1aeae;
        }
        .login-form input:focus {
            outline: none;
            box-shadow: 0 0 5px #356a5d;
        }
        .login-form button {
            font-size: 18px;
            padding: 12px;
            background-color: #3b3b3b;
            border: none;
            color: #fff;
            width: 100%;
            border-radius: 30px;
            margin-top: 50px; 
            transition: background 0.3s;
        }
        .login-form button:hover {
            background-color: #1c1c1c;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #842029;
            border-color: #f5c2c7;
            padding: 5px;
            margin-bottom: 15px;
            border-radius: 20px;
            text-align: center;
        }
        ul{
            padding: 5px;
            margin-bottom: 0;
        }

        /* Responsive: Gambar di atas form pada ukuran HP */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
                height: auto;
            }
            .login-image {
                height: 250px;
                border-radius: 0;
                flex: none;
                width: 100%;
            }
            .login-form {
                padding: 20px;
                width: 100%;
                text-align: left;
            }
            .login-form form {
                width: 100%;
                max-width: 350px;
                margin: auto;
            }
        }
    </style>
    </style>
</head>
<body>
    <div class="container-fluid login-container">
        <!-- Kolom Gambar Kiri -->
        <div class="login-image"></div>

        <!-- Kolom Form Login Kanan -->
        <div class="login-form">
            <a href="#">
                <img src="{{asset('assets/img/senang.png')}}" class="navbar-logo" alt="logo">
            </a>
            <div class="login-title">Senang Hati Mart</div>
            <p>Welcome to our page, Let's you to Sign in !</p>
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            {{ $error }}
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="{{ route('login') }}" style="width: 300px;">
                @csrf
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" name="email" id="email" value="{{ old('email') }}" required placeholder="Enter your email">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" class="form-control" name="password" id="password" required placeholder="Enter your password">
                </div>
                <button type="submit" class=" btn-block">Login</button>
            </form>
        </div>
    </div>
</body>
<script>
    setTimeout(function() {
        let alert = document.querySelector('.alert');
        if (alert) {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500); // Hapus elemen setelah animasi selesai
        }
    }, 3000);
</script>
</html>
