<x-user-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Certificate | {{ $certificate->registeredActivity->activity->title }}</x-slot:pageTitle>
    @php
        $proof = $certificate->proof !== null;
        $accomplished = $certificate->time_in !== null && $certificate->date_time_in !== null;
        $registered = $certificate->registeredActivity !== null;

        $canConfirm = $proof && $accomplished && $registered;
    @endphp
    <section class="p-5">
        <a href="{{ route('user.certificates') }}"><x-button title="Back to Certificates"
                className="!w-fit absolute" /></a>

        <div id="verificationComponent"
            class="absolute top-[50%] left-[50%] translate-x-[-50%] translate-y-[-50%] bg-white border border-black/20 p-5 rounded-xl w-1/2 flex items-center justify-center flex-col z-20 duration-200 h-[50dvh]">
            <x-button title="Verifying Requirements" className="active:scale-100 !cursor-default" />
            <article class="mt-10 flex flex-col gap-4">
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="proof" id="proof" disabled @checked($proof)>
                    <label for="proof" class="text-sm font-medium">Uploaded a picture of you in Activity
                        Tracker</label>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="accomplished" id="accomplished" disabled @checked($accomplished)>
                    <label for="accomplished" class="text-sm font-medium">Activity completed within the given
                        time</label>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="registered" id="registered" disabled @checked($registered)>
                    <label for="registered" class="text-sm font-medium">Registered in the said event.</label>
                </div>
                <x-button title="Confirm"
                    className="!bg-white border border-black/20 !text-black {{ $canConfirm ? '' : '!cursor-not-allowed opacity-50' }}"
                    :disabled="!$canConfirm" onclick="confirmation()" />
            </article>
        </div>

        <div
            class="absolute top-[50%] left-[50%] translate-x-[-50%] translate-y-[-40%] bg-white border border-black/20 p-5 rounded-xl w-1/2 flex items-center flex-col">
            <article class="relative">
                <img src="{{ asset('./assets/certification.png') }}" alt="Certification"
                    class="w-full h-[70dvh] object-contain">
                <h1 class="absolute top-[47%] w-full text-5xl font-semibold italic text-center">{{ $user->first_name }} {{ $user->last_name }}</h1>
                <p class="absolute top-[58%] left-[13%] text-sm italic text-center w-[75%]">For their outstanding
                    contribution and dedication to environmental sustainability through active participation in the
                    <strong>{{ $certificate->registeredActivity->activity->title }}</strong> on
                    <strong>{{ \Carbon\Carbon::parse($certificate->registeredActivity->activity->date)->format('F j, Y') }}</strong>.
                    Your efforts have made a significant impact in creating a cleaner and greener planet for future
                    generations.</p>
            </article>
        </div>
        <form action="{{ route('user.certificates.certificate.download', $certificate->id) }}" method="GET" id="downloadCertificateBtn" class="absolute !w-fit bottom-5 right-3 scale-0 duration-200">
            <x-button title="Download Certificate" :disabled="!$canConfirm" />
        </form>
    </section>

    <script>
        function confirmation() {
            const canConfirm = @json($canConfirm);

            if (canConfirm) {
                // Hide the verification component
                document.getElementById('verificationComponent').style.scale = 0;

                // Enable the download button
                document.getElementById('downloadCertificateBtn').disabled = false;
                document.getElementById('downloadCertificateBtn').style.scale = '1';
            }
        }
    </script>
</x-user-layout>
