
<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">

    <title>ورود مدیریت | PinoPet</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Vazirmatn', sans-serif;
            background: #f4f6fa;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #233b62;
        }

        .login-card {
            width: 100%;
            max-width: 410px;
            background: white;
            border: 1px solid #e9edf3;
            border-radius: 18px;
            padding: 38px;
            box-shadow: 0 15px 50px rgba(35,59,98,.06);
        }

        .logo {
            width: 58px;
            height: 58px;
            margin: 0 auto 18px;
            border-radius: 17px;
            background: #233b62;
            color: white;
            display: grid;
            place-items: center;
            font-size: 27px;
            font-weight: 800;
        }

        h1 {
            font-size: 21px;
            text-align: center;
            margin: 0 0 8px;
        }

        .subtitle {
            text-align: center;
            color: #8995a8;
            font-size: 12px;
            margin-bottom: 30px;
            line-height: 2;
        }

        label.field-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 9px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            height: 47px;
            border: 1px solid #e5eaf1;
            border-radius: 9px;
            padding: 0 13px;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            margin-bottom: 20px;
            direction: ltr;
            text-align: left;
            transition: .2s;
        }

        input:focus {
            border-color: #233b62;
            box-shadow: 0 0 0 3px rgba(35,59,98,.07);
        }

        button {
            width: 100%;
            height: 48px;
            border: none;
            border-radius: 9px;
            background: #233b62;
            color: white;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: .2s;
        }

        button:hover {
            background: #304e7d;
        }

        button:disabled {
            opacity: .7;
            cursor: wait;
        }

        .error,
        .success {
            padding: 11px 13px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 18px;
            line-height: 1.9;
        }

        .error {
            background: #fff0ef;
            color: #cf4039;
        }

        .success {
            background: #eaf8ef;
            color: #25834d;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            margin: -5px 0 20px;
            color: #64748b;
            cursor: pointer;
        }

        .remember input {
            width: 15px;
            height: 15px;
            margin: 0;
            accent-color: #233b62;
        }

        .login-footer {
            text-align: center;
            color: #a0aaba;
            font-size: 10px;
            margin-top: 24px;
        }

        @media(max-width: 450px) {
            .login-card {
                padding: 27px 22px;
            }
        }
    </style>
</head>

<body>

<div class="login-card">

    <div class="logo">P</div>

    <h1>ورود به پنل مدیریت</h1>

    <div class="subtitle">
        به پنل مدیریت فروشگاه PinoPet خوش آمدید.
        <br>
        برای ادامه، اطلاعات حساب مدیریت را وارد کنید.
    </div>

    @if($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('admin.login.submit') }}">
        @csrf

        <label class="field-label" for="email">آدرس ایمیل</label>

        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="admin@example.com"
            autocomplete="username"
            required
            autofocus
        >

        <label class="field-label" for="password">رمز عبور</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="رمز عبور خود را وارد کنید"
            autocomplete="current-password"
            required
        >

        <label class="remember">
            <input
                type="checkbox"
                name="remember"
                value="1"
                {{ old('remember') ? 'checked' : '' }}
            >
            مرا به خاطر بسپار
        </label>

        <button type="submit">ورود به مدیریت</button>
    </form>

    <div class="login-footer">
        PinoPet · پنل مدیریت فروشگاه
    </div>

</div>

</body>
</html>
