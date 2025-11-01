<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Forgot Password</title>
</head>

<body>
    <x-landing-header />
    @if (session('status'))
        <div class="bg-green-100 border border-green-300 text-green-800 text-sm rounded p-3 mb-4 w-fit mx-auto text-center absolute mt-5">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-800 text-sm rounded p-3 mb-4 w-fit mx-auto text-center absolute mt-5">
            {{ $errors->first() }}
        </div>
    @endif
    <section class="landing-image-section !h-[85.9dvh] flex items-center justify-center">
        <form method="POST" action="{{ route('password.email') }}"
            class="bg-white p-5 rounded-lg flex flex-col gap-5 w-96">
            @csrf
            <article class="w-full">
                <h1 class="text-lg font-bold tracking-wide">Forgot your Password?</h1>
                <p class="text-sm italic text-black/60">Please enter your email address.</p>
            </article>
            <x-input-text title="Email Address" name="email" placeholder="Enter your email address." />
            <x-button title="Request"></x-button>
        </form>
    </section>
</body>

</html>
