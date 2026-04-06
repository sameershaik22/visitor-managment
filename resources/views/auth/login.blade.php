@extends('dashboard')
@section('content')

    <style>
        .login-container {
            background-color: #001043;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: white;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-card {
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 420px;
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.15);
        }
        .login-title {
            text-align: center;
            margin-bottom: 10px;
            color: white;
            font-size: 28px;
            font-weight: 600;
        }
        .login-subtitle {
            text-align: center;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
        }
        .form-control {
            height: 48px;
            border-radius: 6px;
            margin-bottom: 20px;
            background-color: rgba(255, 255, 255, 0.9);
            border: none;
            padding-left: 15px;
            font-size: 15px;
        }
        .form-label {
            color: white;
            margin-bottom: 8px;
            display: block;
            font-weight: 500;
            font-size: 14px;
        }
        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
        }
        .remember-me input {
            margin-right: 10px;
        }
        .login-btn {
            background-color: white;
            color: #001043;
            border: none;
            height: 48px;
            border-radius: 6px;
            width: 100%;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        .login-btn:hover {
            background-color: #f0f0f0;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .signup-link {
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            margin-bottom: 5px;
        }
        .signup-link a {
            color: white;
            text-decoration: none;
            font-weight: 500;
        }
        .footer-text {
            text-align: center;
            color: rgba(255, 255, 255, 0.6);
            font-size: 13px;
            margin-top: 20px;
            font-style: italic;
        }
        .text-danger {
            color: #ffcccc !important;
            font-size: 13px;
            margin-top: -15px;
            margin-bottom: 15px;
            display: block;
        }
        .alert-danger {
            background-color: rgba(255, 0, 0, 0.2);
            border-color: rgba(255, 0, 0, 0.3);
            color: #ffcccc;
            padding: 10px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>

    <div class="login-container">
        <div class="login-card">
            <h1 class="login-title">Login</h1>
            <p class="login-subtitle">Enter your credentials to access your account</p>
            
            @if (session()->has('error'))
            <div class="alert alert-danger">
                {{ session()->get('error') }}
            </div>
            @endif

            <form method="post" action="{{ route('login.custom') }}">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="aimerpais@gmail.com" />
                    @if ($errors->has('email'))
                    <span class="text-danger">{{ $errors->first('email') }}</span>
                    @endif
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="........" />
                    @if ($errors->has('password'))
                    <span class="text-danger">{{ $errors->first('password') }}</span>
                    @endif
                </div>

                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me</label>
                </div>

                <button type="submit" class="login-btn">Login</button>

                <p class="signup-link">Not a member? <a href="{{ route('register') }}">Create an account</a></p>
                <p class="footer-text">Be a Part of Something Beautiful</p>
            </form>
        </div>
    </div>

@endsection