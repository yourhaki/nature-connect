@props(['name', 'description', 'createdAt', 'groupId', 'joinedGroupIds'])

<article class="w-96 border border-black/20 p-5 rounded-lg bg-white flex flex-col gap-3">
    <h3 class="text-lg"><strong>Group Name: </strong>{{ $name }}</h3>
    <p class="text-sm text-justify italic whitespace-normal break-words"><strong>Description: </strong>{{ $description }}</p>
    <p class="text-xs">Created {{ $createdAt }}</p>
    @if (in_array($groupId, $joinedGroupIds))
        <a href="{{ route('group.user.home', $groupId) }}" class="mt-auto">
            <x-button title="View Group" />
        </a>
    @else
        <form id="join-form-{{ $groupId }}" action="{{ route('user.group.join') }}" method="POST" class="mt-auto">
            @csrf
            <input type="hidden" name="group_id" value="{{ $groupId }}">
            <x-button title="Join Group" onclick="confirmJoin(event, {{ $groupId }})"/>
        </form>
    @endif
</article>

<script>
    function confirmJoin(event, groupId) {
        event.preventDefault();
        Swal.fire({
            title: 'Are you sure?',
            text: "You are about to join this group.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#10B981',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, join it!'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`join-form-${groupId}`).submit();
            }
        });
    }
</script>