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
        <div class="bg-white p-8 rounded-lg flex gap-16">
            <div class="flex flex-col gap-5">
                <article class="flex flex-col gap-1">
                    <h1 class="text-2xl font-bold tracking-wide">Sign Up</h1>
                    <p class="text-sm">Let's get started</p>
                </article>

                <img src="{{ asset('./assets/signup-image.png') }}" alt="Sign up Image" width="420">

                <article >
                    <div class="flex items-center justify-start gap-x-2">
                        <input type="checkbox" name="terms" id="terms">
                        <label for="terms" class="text-sm font-medium">Terms and Condition</label>
                    </div>
                    <p class="text-sm w-[430px]">By creating an account, you agree to our Terms and have read and acknowledge the Policy of Nature Connect.</p>
                </article>
            </div>

            <form action="{{ route('verify.register') }}" method="POST" class="flex flex-col gap-5 border border-black rounded-xl p-5 shadow-lg">
                @csrf
                <article class="flex items-center gap-x-2">
                    <x-input-text title="First Name" name="firstName" placeholder="Enter your first name." />
                    <x-input-text title="Last Name" name="lastName" placeholder="Enter your last name." />
                </article>

                <article class="flex items-center gap-x-2">
                    <x-input-date title="Birthdate" name="birthdate"/>
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium">Gender</label>
                        <select required name="gender" class="border border-black/20 text-sm rounded-lg p-2 outline-none min-w-80">
                            <option disabled selected >-- Choose your gender --</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                </article>

                <x-input-text title="Email Address" name="email" placeholder="Enter your email address." />
                <article class="flex items-center gap-x-2">
                    <x-input-password title="Password" name="password" placeholder="Enter your password."/>
                    <x-input-password title="Confirm Password" name="confirmPassword" placeholder="Enter your confirm password."/>
                </article>
                <x-button title="Sign up"></x-button>
            </form>
        </div>
    </section>
</body>
</html>