<x-owner-page-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Members</x-slot:pageTitle>
    <x-slot:groupId>{{ $group->id }}</x-slot:groupId>
    <x-slot:groupName>{{ $group->name }}</x-slot:groupName>
    <section class="p-5 w-full flex items-start justify-between gap-15">
        <aside class="w-full">
            <article class="flex items-center justify-between">
                <h1 class="text-xl font-bold text-green-400 mb-4">Members - {{ $group->name }}</h1>
                <p class="text-sm italic">Maximum Member: {{ $group->max_member_count }}</p>
            </article>

            <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                <thead class="bg-green-100 text-green-800">
                    <tr>
                        <th class="px-6 py-3 font-semibold">#</th>
                        <th class="px-6 py-3 font-semibold">Name</th>
                        <th class="px-6 py-3 font-semibold">Email</th>
                        <th class="px-6 py-3 font-semibold">Joined At</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($members as $index => $member)
                        <tr>
                            <td class="px-6 py-4 text-xs">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 text-xs">{{ $member->user->first_name }} {{ $member->user->last_name }}</td>
                            <td class="px-6 py-4 text-xs">{{ $member->user->email }}</td>
                            <td class="px-6 py-4 text-xs">{{ $member->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-red-500 font-medium">No members have
                                joined this group yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </aside>

        <aside class="w-full">
            <h2 class="text-xl font-bold text-yellow-500 mb-4">Pending Member Requests</h2>

            <div class="overflow-x-auto border border-black/10 rounded-lg">
                <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                    <thead class="bg-yellow-100 text-yellow-800">
                        <tr>
                            <th class="px-6 py-3 font-semibold">#</th>
                            <th class="px-6 py-3 font-semibold">Full Name</th>
                            <th class="px-6 py-3 font-semibold">Email</th>
                            <th class="px-6 py-3 font-semibold">Requested</th>
                            <th class="px-6 py-3 font-semibold">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($requesting as $index => $member)
                            <tr>
                                <td class="px-6 py-4 text-xs">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 text-xs">{{ $member->user->first_name }} {{ $member->user->last_name }}</td>
                                <td class="px-6 py-4 text-xs">{{ $member->user->email }}</td>
                                <td class="px-6 py-4 text-xs">{{ $member->created_at->diffForHumans() }}</td>
                                <td class="px-6 py-4 flex gap-2">
                                    <form action="{{ route('user.group.accept') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $member->user_id }}">
                                        <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600 cursor-pointer active:scale-95 text-xs">Accept</button>
                                    </form>
                                    <form action="{{ route('user.group.reject') }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="user_id" value="{{ $member->user_id }}">
                                        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600 cursor-pointer active:scale-95 text-xs">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-red-500 font-medium">No pending requests.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </aside>
    </section>
</x-owner-page-layout>
