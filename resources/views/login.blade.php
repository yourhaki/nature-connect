<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Nature Connect</title>
</head>

<body>
    <x-landing-header />
    <section class="landing-image-section !h-[85.9dvh] flex items-center justify-center">
        <form method="POST" action="{{ route('verify.login') }}" class="bg-white p-5 rounded-lg flex flex-col gap-5">
            @csrf
            <h1 class="text-lg font-bold tracking-wide">Login</h1>
            <x-input-text title="Email Address" name="email" placeholder="Enter your email address." />
            <x-input-password title="Password" name="password" placeholder="Enter your password."></x-input-password>
            <a href="{{ route('password.request') }}" class="text-sm font-bold hover:underline self-end">Forgot Password</a>
            <x-button title="Sign in"></x-button>
        </form>
    </section>
</body>

</html>
