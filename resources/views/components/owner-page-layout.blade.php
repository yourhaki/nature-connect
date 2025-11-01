@props(['pageTitle', 'groupId', 'groupName', 'upcomingActivities'])

<x-user-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>{{ $pageTitle }}</x-slot:pageTitle>
    <main class="flex items-stretch gap-5 min-h-[85.9dvh]">
        <aside class="h-[100%] p-5 flex flex-col gap-3 border border-black/20 min-w-64 items-start rounded-xl">
            <x-button title="{{ $groupName }}"/>
            <a href="{{ route('user.group.own', $groupId) }}" class="text-lg font-bold tracking-wide hover:underline flex items-center gap-2">
                <img src="{{ asset('./assets/Clipboard.png') }}" alt="Activities" width="25">
                Activities
            </a>
            <a href="{{ route('user.group.own.members', $groupId) }}" class="text-lg font-bold tracking-wide hover:underline flex items-center gap-2">
                <img src="{{ asset('./assets/gmail_groups.png') }}" alt="Activities" width="25">
                Members
            </a>
        </aside>
        {{ $slot }}
    </main>
</x-user-layout>