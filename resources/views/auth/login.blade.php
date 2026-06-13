<!DOCTYPE html>
<html lang="km">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - LS STORE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Font សម្រាប់ភាសាខ្មែរ -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:ital,wght@0,100..700;1,100..700&display=swap" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Kantumruy Pro', sans-serif;

            background-color: #2c3e50;
            background-image:
                radial-gradient(rgba(255, 255, 255, 0.1) 1.5px, transparent 0);
            background-size: 25px 25px;
        }

        h4,
        .fw-bold {
            font-weight: 700;
        }

        label,
        p,
        button {
            font-weight: 400;
        }

        .login-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }

        .login-header {
            background: #fff;
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid #f0f0f0;
        }

        .btn-login {
            background: #3498db;
            color: white;
            padding: 12px;
            border-radius: 8px;
            font-weight: bold;
            width: 100%;
            transition: 0.3s;
            border: none;
        }

        .btn-login:hover {
            background: #2980b9;
            color: white;
        }

        .input-group-text {
            cursor: pointer;
        }

        .form-check-input:checked {
            background-color: #3498db;
            border-color: #3498db;
        }

        .custom-input-group .form-control:focus {
            border-color: #dee2e6;
        }

        .custom-input-group:focus-within {
            border-radius: 8px;
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
            border: 1px solid #3498db;
        }

        .custom-input-group:focus-within .input-group-text,
        .custom-input-group:focus-within .form-control {
            border-color: transparent;
        }

        .is-invalid-group {
            border: 1px solid #dc3545 !important;
            border-radius: 8px;
        }

        .is-invalid-group:focus-within {
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25) !important;
        }

        .custom-input-group {
            border: 1px solid #dee2e6;
            border-radius: 8px;
            transition: all 0.3s ease;
            overflow: hidden;
        }

        .custom-input-group:focus-within {
            border-color: #3498db !important;
            box-shadow: 0 0 0 0.25rem rgba(52, 152, 219, 0.25);
        }

        .custom-input-group .form-control,
        .custom-input-group .input-group-text {
            border: none !important;
        }

        .is-invalid-group {
            border-color: #dc3545 !important;
        }

        .is-invalid-group:focus-within {
            box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25) !not;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card text-dark">
                    <div class="login-header">
                        <h4 class="fw-bold text-uppercase">LS STORE POS</h4>
                        <p class="text-muted small">សូមបញ្ចូលគណនីដើម្បីចូលប្រើប្រាស់</p>
                    </div>
                    <div class="card-body p-4 bg-white">

                        @if (session('error'))
                        <div class="alert alert-danger py-2 small">
                            {{ session('error') }}
                        </div>
                        @endif

                        @error('email')
                        <div class="alert alert-danger py-2 small">
                            {{ $message }}
                        </div>
                        @enderror
                        <form action="{{ route('login') }}" method="POST">
                            @csrf

                            <!-- Email Field -->
                            <div class="mb-3">
                                <label class="form-label small fw-bold">អ៊ីមែល</label>
                                <div class="input-group custom-input-group @error('email') is-invalid-group @enderror">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-envelope text-muted"></i>
                                    </span>
                                    <input type="email" name="email"
                                        class="form-control border-start-0 bg-light shadow-none @error('email') is-invalid @enderror"
                                        placeholder="អ៊ីមែល"
                                        value="{{ old('email') }}" required autofocus>
                                </div>
                                @error('email')
                                <div class="text-danger mt-1" style="font-size: 0.8rem;">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Password Field -->
                            <div class="mb-3">
                                <div class="d-flex justify-content-between">
                                    <label class="form-label small fw-bold">លេខសម្ងាត់</label>
                                </div>

                                <div class="input-group custom-input-group @error('password') is-invalid-group @enderror" id="show_hide_password">
                                    <span class="input-group-text bg-light border-0">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>

                                    <input type="password" name="password"
                                        class="form-control border-0 bg-light shadow-none"
                                        id="password-input"
                                        placeholder="លេខសម្ងាត់" required>

                                    <span class="input-group-text bg-light border-0" style="cursor: pointer;">
                                        <i class="fas fa-eye-slash text-muted" id="togglePassword"></i>
                                    </span>
                                </div>

                                @error('password')
                                <div class="text-danger mt-1" style="font-size: 0.8rem;">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4 form-check">
                                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                                <label class="form-check-label small text-muted" for="remember">ចងចាំខ្ញុំ</label>
                            </div>

                            <button type="submit" class="btn btn-login shadow-sm">
                                ចូលប្រើប្រាស់
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- កូដ JavaScript សម្រាប់បង្ហាញ & លាក់ពាក្យសម្ងាត់ -->
    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password-input');

        togglePassword.addEventListener('click', function(e) {
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>

</body>

</html>