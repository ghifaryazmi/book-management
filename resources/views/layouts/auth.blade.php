<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} - @yield('title')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Inter', sans-serif;
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-card {
            background: #1e293b;
            border: 1px solid #334155;
            border-radius: 16px;
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
        }

        .auth-logo {
            text-align: center;
            font-size: 2rem;
            margin-bottom: .5rem;
        }

        .auth-title {
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: .25rem;
        }

        .auth-subtitle {
            text-align: center;
            color: #64748b;
            font-size: .9rem;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        label {
            display: block;
            font-size: .85rem;
            color: #94a3b8;
            margin-bottom: .4rem;
        }

        input {
            width: 100%;
            background: #0f172a;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: .7rem 1rem;
            color: #e2e8f0;
            font-size: .95rem;
            transition: border .2s;
        }

        input:focus {
            outline: none;
            border-color: #38bdf8;
        }

        .btn {
            width: 100%;
            padding: .75rem;
            border-radius: 8px;
            border: none;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s;
        }

        .btn-primary {
            background: linear-gradient(135deg, #38bdf8, #818cf8);
            color: #0f172a;
        }

        .btn-primary:hover {
            opacity: .9;
            transform: translateY(-1px);
        }

        .error-text {
            color: #f87171;
            font-size: .8rem;
            margin-top: .3rem;
        }

        .auth-link {
            text-align: center;
            margin-top: 1.2rem;
            color: #64748b;
            font-size: .9rem;
        }

        .auth-link a {
            color: #38bdf8;
            text-decoration: none;
        }
    </style>
</head>

<body>
    <div class="auth-card">
        <div class="auth-logo">📚</div>
        <div class="auth-title">{{ config('app.name') }}</div>
        <div class="auth-subtitle">@yield('subtitle')</div>
        @yield('content')
    </div>
</body>

</html>