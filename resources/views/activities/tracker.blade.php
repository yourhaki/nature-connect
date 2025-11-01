<x-user-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Activity Tracker</x-slot:pageTitle>
    @if (session('success'))
        <div
            class="bg-green-100 border border-green-400 text-green-800 px-4 py-3 rounded-lg text-sm mx-auto w-fit text-center mt-5">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div
            class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg text-sm mx-auto w-fit text-center mt-5">
            {{ session('error') }}
        </div>
    @endif
    <article class="px-5 pt-5 space-y-1">
        <h1 class="text-3xl text-green-400 font-bold tracking-tight">Hello, {{ $user->first_name }}!</h1>
        <p class="text-sm italic text-gray-600">Stay informed and up to date about this specific activity’s details and
            your participation status.</p>
    </article>
    @php
        $now = \Carbon\Carbon::now('Asia/Manila');
        $startDateTime = \Carbon\Carbon::parse($activity->activity->date . ' ' . $activity->activity->start_time);
        $endDateTime = \Carbon\Carbon::parse($activity->activity->date . ' ' . $activity->activity->end_time);
        $endPlusThreeHours = $endDateTime->copy()->addHours(3);

        if ($now->lt($startDateTime)) {
            $status = 'Not started';
        } elseif ($now->betweenIncluded($startDateTime, $endDateTime)) {
            $status = 'Ongoing';
        } else {
            $status = 'Done';
        }

        $formDisabled = $now->gt($endPlusThreeHours);
    @endphp
    <section class="p-5 w-full flex items-start gap-5 h-[77dvh]">
        <aside class="w-1/2 flex flex-col justify-center gap-5">
            <article class="border p-4 rounded-xl border-black/20 space-y-4 flex-1">
                <div class="flex items-center gap-5">
                    <x-input-text title="Activity Title" name="title" value="{{ $activity->activity->title }}"
                        readonly />
                    <x-input-date title="Event Date" name="date" value="{{ $activity->activity->date }}" readonly />
                </div>
                <div class="flex items-center gap-5">
                    <x-input-text title="Start Time" name="start_time"
                        value="{{ \Carbon\Carbon::createFromFormat('H:i:s', $activity->activity->start_time)->format('g:i A') }}"
                        readonly />
                    <x-input-text title="End Time" name="end_time"
                        value="{{ \Carbon\Carbon::createFromFormat('H:i:s', $activity->activity->end_time)->format('g:i A') }}"
                        readonly />
                </div>
                <div class="flex items-center gap-5">
                    <x-input-text title="Location" name="location" value="{{ $activity->activity->location }}"
                        readonly />
                    <x-input-text title="Status" name="status" value="{{ $status }}" readonly />
                </div>
            </article>
            <form action="{{ route('user.activity.track.timein') }}" method="POST"
                class="border p-4 rounded-xl border-black/20 w-full space-y-4">
                @csrf
                <input type="hidden" name="registered_activity_id" value="{{ $activity->id }}">
                <x-input-date title="Date" name="date" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}"
                    readonly />
                <x-input-text title="Time" name="time" type="time"
                    value="{{ \Carbon\Carbon::now()->format('H:i') }}" readonly />
                <x-button title="{{ $alreadyTimeIn ? 'Already Timed In' : 'Time in' }}"
                    disabled="{{ $alreadyTimeIn ? true : false }}"
                    className="{{ $alreadyTimeIn ? '!cursor-default active:scale-100' : '' }}" />
            </form>
        </aside>
        <form action="{{ route('user.activity.tracker.proof') }}" class="w-full flex items-end flex-col gap-5"
            method="POST" enctype="multipart/form-data">
            @csrf
            <input type="file" name="proof" hidden id="proof" accept=".jpeg, .jpg, .png"
                onchange="previewProof(event)" @if (optional($certificate)->proof || $status !== 'Done' || $formDisabled) disabled @endif">
            <input type="hidden" name="registered_activity_id" value="{{ $activity->id }}">
            <img src="{{ $certificate && $certificate->proof ? asset('storage/' . $certificate->proof) : asset('./assets/image-placeholder.png') }}"
                id="proofPreview" alt="Proof Preview"
                class="w-full object-contain object-center h-[40dvh] border rounded-lg">
            <article class="flex items-center gap-5 w-full">
                <x-button title="Upload proof" type="button" className="!bg-white border border-black/20 !text-black"
                    onclick="document.getElementById('proof').click()" />

                @php
                    $isAccomplished = $certificate && $certificate->proof;
                    $isEarly = $status !== 'Done';
                    $isTooLate = $formDisabled;

                    $isDisabled = $isAccomplished || $isEarly || $isTooLate;

                    if ($isAccomplished) {
                        $buttonTitle = 'Accomplished';
                        $buttonClass = 'active:scale-100 !cursor-default !bg-yellow-400';
                    } elseif ($isEarly) {
                        $buttonTitle = 'Wait for event to finish';
                        $buttonClass = 'active:scale-100 !cursor-default !bg-black/40';
                    } elseif ($isTooLate) {
                        $buttonTitle = 'Submission closed';
                        $buttonClass = 'active:scale-100 !cursor-default !bg-red-500';
                    } else {
                        $buttonTitle = 'Submit';
                        $buttonClass = '';
                    }
                @endphp
                <x-button title="{{ $buttonTitle }}" disabled="{{ $isDisabled }}"
                    className="{{ $buttonClass }}" />
            </article>
                @if ($buttonTitle == 'Accomplished')
                    <x-button
                    title="{{ $hasFeedback ? 'Feedback Sent' : 'Send Feedback' }}"
                    type="button"
                    onclick="{{ $hasFeedback ? '' : 'openModal()' }}"
                    disabled="{{ $hasFeedback }}"
                    className="{{ $hasFeedback ? 'active:scale-100 !cursor-default !bg-green-300' : '' }}"
                />
                @endif
        </form>
    </section>
    <x-back-dashboard />
    <div id="feedbackModal" class="fixed inset-0 bg-black/30 z-50 scale-0 justify-center items-center duration-200 flex">
        <form action="{{ route('user.activity.feedback.submit') }}" method="POST"
            class="bg-white p-6 rounded-xl shadow-lg w-[90%] max-w-md space-y-4">
            @csrf
            <input type="hidden" name="registered_activity_id" value="{{ $activity->id }}">
            <h2 class="text-xl font-bold text-green-500">Share your experience</h2>
            <textarea name="feedback" rows="5" placeholder="Write your feedback..." required
                class="w-full border border-black/20 p-2 rounded-lg resize-none text-sm"></textarea>
            <div class="flex flex-col gap-3">
                <x-button title="Submit Feedback" />
                <button type="button" onclick="closeModal()" class="text-sm bg-red-700 text-white font-medium p-2 rounded-xl cursor-pointer">Cancel</button>
            </div>
        </form>
    </div>
</x-user-layout>
<script>
    function openModal() {
        document.getElementById('feedbackModal').classList.remove('scale-0');
        document.getElementById('feedbackModal').classList.add('scale-100');
    }

    function closeModal() {
        document.getElementById('feedbackModal').classList.add('scale-0');
        document.getElementById('feedbackModal').classList.remove('scale-100');
    }

    function previewProof(event) {
        const file = event.target.files[0];
        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('proofPreview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }
</script>
