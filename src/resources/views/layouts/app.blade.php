<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/common.css') }}" />
    <link href="https://fonts.googleapis.com/css2?family=Inika&display=swap" rel="stylesheet">

    @yield('css')
</head>

<body>
    <header class="header">
        @php
            $excludedPaths = ['thanks'];
        @endphp

        @if (!in_array(Request::path(), $excludedPaths))
        <div class="header__logo-wrapper">
            <a href="/" class="header__logo">
                FashionablyLate
            </a>
        </div>

        <div class="header__auth">
            @if (Auth::check())
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="header-nav__button logout-button">logout</button>
                </form>
            @else
                @if (Request::is('login'))
                    <a href="{{ route('register') }}" class="register-button">register</a>
                @elseif (Request::is('register'))
                    <a href="{{ route('login') }}" class="login-button">login</a>
                @endif
            @endif  
        </div>
        @endif
    </header>

    <main>
        @yield('content')        
    </main>

    @yield('js')
</body>

</html>