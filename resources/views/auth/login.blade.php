<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Mini ERP System</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap');

        :root {
            --bg-main: #0f172a;
            --bg-card: #1e293b;
            --bg-input: #0f172a;
            --border-color: #334155;
            
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            
            --accent-blue: #2563eb;
            --accent-blue-glow: rgba(37, 99, 235, 0.15);
            --transition-speed: 0.3s;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-main);
            color: var(--text-primary);
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        h2 {
            font-family: 'Outfit', sans-serif;
            font-weight: 600;
        }

        .login-container {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: radial-gradient(circle at 10% 20%, rgb(15, 23, 42) 0%, rgb(9, 14, 26) 90.1%);
        }

        .login-card {
            background: rgba(30, 41, 59, 0.75);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 16px;
            padding: 3rem 2.5rem;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        }

        .form-group-custom {
            margin-bottom: 1.5rem;
        }

        .form-label-custom {
            display: block;
            color: var(--text-secondary);
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .form-control-custom {
            width: 100%;
            background-color: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            color: var(--text-primary);
            transition: all var(--transition-speed) ease;
        }

        .form-control-custom:focus {
            outline: none;
            border-color: var(--accent-blue);
            box-shadow: 0 0 0 3px var(--accent-blue-glow);
        }

        .btn-primary-custom {
            background-color: var(--accent-blue);
            color: #ffffff;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            transition: all var(--transition-speed) ease;
            box-shadow: 0 4px 12px var(--accent-blue-glow);
        }

        .btn-primary-custom:hover {
            background-color: #1d4ed8;
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.3);
        }

        .alert-danger-custom {
            background-color: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.9rem;
        }
    </style>
</head>
<body class="login-container">

    <div class="login-card text-center">
        <div class="mb-4">
            <i class="fa-solid fa-server text-primary" style="font-size: 3rem; text-shadow: 0 0 20px rgba(37, 99, 235, 0.4);"></i>
            <h2 class="mt-3 text-white">Mini ERP</h2>
            <p class="text-muted">Enterprise Resource Planning Dashboard</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger-custom text-start mb-4">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf
            <div class="form-group-custom text-start">
                <label for="email" class="form-label-custom">Alamat Email</label>
                <input type="email" class="form-control-custom" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email admin" required autocomplete="off">
            </div>
            
            <div class="form-group-custom text-start">
                <label for="password" class="form-label-custom">Kata Sandi</label>
                <input type="password" class="form-control-custom" id="password" name="password" placeholder="Masukkan password" required>
            </div>

            <div class="d-grid mt-4">
                <button type="submit" class="btn btn-primary-custom py-2">
                    <i class="fa-solid fa-right-to-bracket me-2"></i> Masuk
                </button>
            </div>
        </form>

        <div class="mt-4 text-center">
            <span class="text-muted" style="font-size: 0.85rem;">Login: admin@erp.com / admin</span>
        </div>
    </div>

</body>
</html>
