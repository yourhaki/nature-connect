@props(['upcomingActivities' => collect()])

<header class="px-10 py-8 bg-green-300 bg-opacity-75">
    <nav class="flex items-center justify-between">
        <img id="menuToggle" src="{{ asset('./assets/menu.png') }}" alt="Menu Image" width="30"
            class="cursor-pointer z-20 transform duration-200 ease-in-out">

        <div class="flex flex-col items-center gap-2">
            <a href="/dashboard" class="text-green-400 font-black text-5xl">Nature Connect</a>
            <p class="text-light-300 font-medium italic tracking-wider text-sm">Uniting People for a Greener Tomorrow.
            </p>
        </div>

        <div class="flex items-center gap-x-2">
            <a href="{{ route('user.profile') }}"><img src="{{ asset('./assets/profile.png') }}" alt="Profile"
                    width="35"></a>
            <img id="notificationBtn" src="{{ asset('./assets/notification.png') }}" alt="Profile" width="30" class="cursor-pointer">
        </div>
    </nav>
</header>

<section id="notification" class="scale-0 p-5 rounded-lg bg-white w-fit fixed shadow-lg right-5 top-32 duration-200">
    <h1 class="text-sm font-bold text-green-400">Notification</h1>
    <div class="overflow-y-auto max-h-[50dvh] grid gap-5 mt-4 max-w-72">
        @if (!$upcomingActivities->isEmpty())
            @foreach ($upcomingActivities as $activity)
                <div class="border border-black/20 p-3 rounded-xl flex flex-col gap-3">
                    <p class="text-xs text-green-300 self-end">Upcoming Events</p>
                    <article>
                        <p class="font-semibold text-sm whitespace-normal break-words">Title: {{ $activity->activity->title }}</p>
                        <p class="text-xs text-gray-600 ">
                            {{ \Carbon\Carbon::parse($activity->activity->date)->format('F d, Y') }} |
                            {{ $activity->activity->location }}
                        </p>
                    </article>
                </div>
            @endforeach
        @else
            <p class="text-sm text-gray-500">No upcoming events.</p>
        @endif
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const notificationBtn = document.getElementById('notificationBtn');
        const notificationPanel = document.getElementById('notification');

        notificationBtn.addEventListener('click', function () {
            notificationPanel.classList.toggle('scale-0');
        });

        // Optional: click outside to close
        document.addEventListener('click', function (e) {
            if (!notificationPanel.contains(e.target) && e.target !== notificationBtn) {
                notificationPanel.classList.add('scale-0');
            }
        });
    });
</script>