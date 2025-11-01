<x-user-layout :upcomingActivities="$upcomingActivities">
    <x-slot:pageTitle>Certificates</x-slot:pageTitle>
    <section class="p-5 space-y-5">
        <article>
            <h1 class="text-3xl text-green-400 font-black">Hey {{ $user->first_name }}! See what you’ve achieved.</h1>
            <p class="text-sm italic">Your hard work deserves recognition — download your certificates here!</p>
        </article>
        <div class="w-full flex flex-wrap gap-5">
            @if (!$certificates->isEmpty())
                @foreach ($certificates as $certificate)
                    <article class="border border-black/20 bg-white rounded-lg p-5 flex flex-col gap-2">
                        <h1 class="text-lg font-black text-green-400 text-center">{{  $certificate->registeredActivity->activity->title }}</h1>
                        <p class="text-sm"><strong>Event Date: </strong>{{ \Carbon\Carbon::parse($certificate->registeredActivity->activity->date )->format('F j, Y')}}</p>
                        <p class="text-sm whitepsace-none break-words"><strong>Located At: </strong>{{ $certificate->registeredActivity->activity->location }}</p>
                        <p class="text-sm"><strong>Date Accomplished: </strong>{{ \Carbon\Carbon::parse($certificate->created_at )->format('F j, Y')}}</p>
                        <p class="text-sm"><strong>Awarded By: </strong>Nature Connect</p>
                        <a href="{{ route('user.certificates.certificate', $certificate->id) }}" class="text-sm font-bold tracking-tight bg-green-400 text-white p-2 px-4 rounded-lg w-full mt-5 text-center">Print Certificate</a>
                    </article>
                @endforeach
            @else
                <h1 class="text-red-500 text-lg font-bold">No certificates yet.</h1>
            @endif
        </div>
    </section>
    <x-back-dashboard/>
</x-user-layout>

{{-- {{ \Carbon\Carbon::parse($certificate->created_at)->format('F j, Y') }} --}}