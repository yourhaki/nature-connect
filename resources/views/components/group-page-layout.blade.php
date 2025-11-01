@props(['pageTitle', 'groupId', 'upcomingActivities'])
<x-user-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Group Page</x-slot:pageTitle>
    <main class="flex items-start gap-5 h-[85.9dvh]">
        <aside class="h-fit rounded-xl p-5 flex flex-col gap-3 border border-black/20 min-w-64 items-start">
            <a href="{{ route('group.user.home', $groupId) }}" class="text-lg font-bold tracking-wide hover:underline flex items-center gap-2">
                <img src="{{ asset('./assets/Clipboard.png') }}" alt="Activities" width="25">
                Activities
            </a>
            <a href="{{ route('group.user.member', $groupId) }}" class="text-lg font-bold tracking-wide hover:underline flex items-center gap-2">
                <img src="{{ asset('./assets/gmail_groups.png') }}" alt="Activities" width="25">
                Members
            </a>
        </aside>
        {{ $slot }}
    </main>
</x-user-layout>