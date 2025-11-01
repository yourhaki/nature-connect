<x-group-page-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>{{ $group->name}}</x-slot:pageTitle>
    <x-slot:groupId>{{ $group->id }}</x-slot:groupId>
    <section class="p-5 w-full">
        <h2 class="text-2xl font-bold text-green-400 mb-5">Group Members</h2>

        @if ($members->isNotEmpty())
            <table class="w-full table-auto border border-gray-300">
                <thead class="bg-green-400">
                    <tr class="text-light-300">
                        <th class="px-4 py-2 text-left">#</th>
                        <th class="px-4 py-2 text-left">Full Name</th>
                        <th class="px-4 py-2 text-left">Email</th>
                        <th class="px-4 py-2 text-left">Join At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($members as $index => $member)
                        <tr class="border-t text-sm">
                            <td class="px-4 py-2">{{ $index + 1 }}</td>
                            <td class="px-4 py-2">
                                {{ $member->user->first_name }} {{ $member->user->last_name }}
                            </td>
                            <td class="px-4 py-2">{{ $member->user->email }}</td>
                            <td class="px-4 py-2 capitalize">{{ \Carbon\Carbon::parse($member->created_at)->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-red-500 font-medium">No members have joined this group yet.</p>
        @endif
    </section>
</x-group-page-layout>