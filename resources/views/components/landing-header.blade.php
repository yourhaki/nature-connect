<header class="px-10 py-8 bg-green-300 bg-opacity-75">
    <nav class="flex items-center justify-between">
        <div class="flex items-center gap-x-5">
            <a href="{{ route('landing.about') }}" class="text-lg font-semibold text-light-300 hover:underline tracking-wide">About Us</a>
            <button id="openContactFormBtn" class="text-lg font-semibold text-light-300 hover:underline tracking-wide cursor-pointer">Contact Us</button>
        </div>

        <div class="flex flex-col items-center gap-2">
            <a href="/" class="text-green-400 font-black text-5xl">Nature Connect</a>
            <p class="text-light-300 font-medium italic tracking-wider text-sm">Uniting People for a Greener Tomorrow.</p>
        </div>

        <div class="flex items-center gap-x-2">
            <a href="{{ route('auth.login') }}" class="text-black bg-light-300 px-8 py-2 rounded-xl text-sm font-medium tracking-wide">Login</a>
            <a href="{{ route('auth.register') }}" class="text-light-300 bg-green-400 px-8 py-2 rounded-xl text-sm font-medium tracking-wide">Sign Up</a>
        </div>
    </nav>

</header>

<section id="contactForm" class="fixed scale-0 bg-white p-6 rounded-xl top-[50%] left-[50%] translate-x-[-50%] translate-y-[-50%] flex flex-col gap-5 w-[40dvw] z-50 shadow-xl duration-200">
    <img id="closeContactFormBtn" src="{{ asset('./assets/close.png') }}" alt="Close Image" width="20" class="self-end cursor-pointer active:scale-95 duration-100">
    <x-button title="Contact Us"/>
    <x-input-text title="Telephone" name="telephone" value="(+63) 2 8123-4567" readonly/>
    <x-input-text title="Email" name="email" value="volunteers@gmail.natureconnect.org" readonly/>
    <x-input-text title="Address" name="address" value="Unit 5, Green Earth Bldg., Regalado Ave., Fairview, Quezon City, Metro Manila, Philippines" readonly/>
    <article class="space-y-2 w-full">
        <label class="text-sm font-medium">Description</label>
        <textarea readonly rows="5" class="border border-black/20 text-sm rounded-lg p-2 outline-none w-full resize-none" name="description">Unit 5, Green Earth Bldg., Regalado Ave., Fairview, Quezon City, Metro Manila, Philippines</textarea>
    </article>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const openBtn = document.getElementById('openContactFormBtn');
        const closeBtn = document.getElementById('closeContactFormBtn');
        const form = document.getElementById('contactForm');

        openBtn.addEventListener('click', () => {
            form.classList.remove('scale-0');
        });

        closeBtn.addEventListener('click', () => {
            form.classList.add('scale-0');
        });
    });
</script>
