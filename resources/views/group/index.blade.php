<x-user-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Groups</x-slot:pageTitle>
    @if (session('success'))
        <div
            class=" p-4 rounded-lg bg-green-100 text-green-800 text-sm font-medium border border-green-300 text-center mt-3 w-fit mx-auto">
            {{ session('success') }}
        </div>
    @endif
    @if ($errors->has('message'))
        <div
            class=" p-4 mb-4 rounded-lg bg-red-100 text-red-800 text-sm font-medium border border-red-300 text-center mt-3 w-fit mx-auto">
            {{ $errors->first('message') }}
        </div>
    @endif
    <header class="p-5 flex items-center justify-between">
        <form method="GET">
            <input type="text" name="search_group" value="{{ request('search_group') }}" class="border border-black/20 text-sm rounded-lg p-2 outline-none min-w-80" placeholder="Search group name...">
        </form>
        @if ($hasGroup)
            <a href="{{ route('user.group.own', $hasGroup->id) }}" class="self-end"><x-button title="View your Page" className="!w-fit" /></a>
        @else
            <a href="{{ route('user.group.create') }}" class="self-end"><x-button title="Create Group" className="!w-fit" /></a>
        @endif
    </header>
    <section class="p-5 flex items-stretch gap-5 flex-wrap">
        @if (!$groups->isEmpty())
            @foreach ($groups as $group)
                <x-group-card groupId="{{ $group->id }}" :joinedGroupIds="$joinedGroupIds" >
                    <x-slot:name>{{ $group->name }}</x-slot:name>
                    <x-slot:description>{{ $group->description }}</x-slot:description>
                    <x-slot:createdAt>{{ $group->created_at->diffForHumans() }}</x-slot:createdAt>
                </x-group-card>
            @endforeach
        @else
            <h1 class="text-lg font-bold text-red-600">No groups have been created yet.</h1>
        @endif
    </section>
    <x-back-dashboard/>
</x-user-layout>
