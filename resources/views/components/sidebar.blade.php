<aside id="sidebar" class="fixed z-10 top-0 bg-white h-screen shadow-xl w-74 py-5 transform -translate-x-full transition-transform duration-300 ease-in-out">
    <nav class="flex flex-col items-start gap-5 pl-5">
        <a href="{{ route('user.dashboard') }}" class="flex items-center justify-center gap-x-2">
            <img src="{{ asset('./assets/Home.png') }}" alt="Home" width="25">
            <h3 class="text-lg font-bold text-green-400">Home</h3>
        </a>

        <a href="{{ route('user.calendar') }}" class="flex items-center justify-center gap-x-2">
            <img src="{{ asset('./assets/Calendar.png') }}" alt="Calendar" width="25">
            <h3 class="text-lg font-bold text-green-400">Calendar</h3>
        </a>

        <a href="{{ route('user.activities') }}" class="flex items-center justify-center gap-x-2">
            <img src="{{ asset('./assets/Clipboard.png') }}" alt="Home" width="25">
            <h3 class="text-lg font-bold text-green-400">Activities</h3>
        </a>

        <a href="{{ route('user.group') }}" class="flex items-center justify-center gap-x-2">
            <img src="{{ asset('./assets/gmail_groups.png') }}" alt="Home" width="25">
            <h3 class="text-lg font-bold text-green-400">Groups</h3>
        </a>
        
        <form action="{{ route('auth.logout') }}" method="POST">
            @csrf
            <div class="flex items-center justify-center gap-x-2">
                <img src="{{ asset('./assets/logout.png') }}" alt="Home" width="25">
                <button class="text-lg font-bold text-green-400 cursor-pointer">Logout</button>
            </div>
        </form>

    </nav>
</aside>