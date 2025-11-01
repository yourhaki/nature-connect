<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Nature Connect</title>
</head>

<body>
    <x-landing-header />

    <section class="landing-image-section">

    </section>

    <section class="flex items-center justify-start flex-col py-20 gap-6">
        <form action="{{ url('/') }}">
            <input class="border border-black/10 px-3 py-2 rounded-lg outline-none w-fit text-sm min-w-[30dvw]" type="text"
            name="search_activity_location" placeholder="Search activities or location..."
            value="{{ request()->get('search_activity_location') }}">
        </form>

        <div class="grid grid-cols-4 gap-5 w-[80%]">
            @if (!$activities->isEmpty())
                @foreach ($activities as $activity)
                    <article class="bg-white p-4 rounded-lg shadow-lg max-w-96 flex flex-col items-start gap-2 min-h-80 w-full">
                        <h1 class="text-green-300 font-bold text-xl">{{ $activity->title }}</h1>
                        <p class="text-sm"><strong>Description: </strong>{{ $activity->description }}</p>
                        <p class="text-sm"><strong>Date: </strong>{{ $activity->date }}</p>
                        <p class="text-sm"><strong>Duration:
                            </strong>{{ \Carbon\Carbon::createFromFormat('H:i:s', $activity->start_time)->format('g:i A') }}
                            - {{ \Carbon\Carbon::createFromFormat('H:i:s', $activity->end_time)->format('g:i A') }}</p>
                        <p class="text-sm"><strong>Location: </strong>{{  $activity->location }}</p>
                        <p class="text-sm"><strong>Created by: </strong>{{ $activity->group->name }}</p>
                        <a href="{{ route('auth.register') }}" class="w-full mt-auto"><x-button title="Register" className="mt-3" /></a>
                    </article>
                @endforeach
            @else
                <h1 class="text-lg font-bold text-red-500">No activities found matching your search.</h1>
            @endif
        </div>
    </section>

    <section class="p-10 gap-9 flex flex-col item-center justify-center w-full border-t-4 border-green-400">
        <h1 class="text-3xl font-bold w-full">Testimonials</h1>
        <div class="flex flex-col items-center gap-10">
            <h1 class="text-2xl font-bold tracking-wide text-green-400">What People Are Saying</h1>
            <article class="w-full flex items-stretch justify-center gap-8 flex-wrap">
                @if(!$feedbacks->isEmpty())
                    @foreach ($feedbacks as $feedback)
                        <div class="bg-green-400 p-10 w-[25%] flex flex-col items-center justify-start gap-5 text-white rounded-lg">
                            <img src="{{ $feedback->user->profile_picture ? asset('storage/' . $feedback->user->profile_picture) : asset('./assets/image-placeholder.png') }}" alt="Profile" class="w-32 h-32 rounded-full object-cover border-white border">
                            <div class="w-full rounded-lg bg-white text-black p-3">
                                <h1 class="font-bolt italic text-center">"{{ $feedback->feedback }}"</h1>
                            </div>
                        </div>
                    @endforeach
                @else

                @endif
            </article>
        </div>
    </section>

    <section class="bg-green-200 py-5 h-[40dvh] px-10 flex items-center gap-20 justify-between">
        <article class="mt-5 flex flex-col gap-5">
            <h1 class="text-3xl font-medium tracking-tight text-green-400">Connect with Nature, Create a Greener
                Tomorrow</h1>
            <p class="text-lg leading-8">Looking to make a real impact on the environment and your community? <span
                    class="bg-yellow-300 p-2 rounded-lg shadow-lg">Nature Connect</span> is your gateway to meaningful
                change.</p>
            <p class="text-lg leading-8">At <span class="bg-yellow-300 p-2 rounded-lg shadow-lg">Nature Connect</span>,
                we believe that every small act can grow into something powerful. From tree planting and clean-up drives
                to spreading awareness about the 3R’s (Reduce, Reuse, Recycle), our initiatives are designed to bring
                people together for a cleaner, greener future.</p>
            <p class="text-lg leading-8">Whether you're an individual, school, or organization, there's a place for you
                in our movement.</p>
            <p class="text-lg leading-8">Join us today and be part of something that truly matters. Let’s reconnect with
                nature, one step at a time.</p>
        </article>
        <div class="relative w-[800px] h-full overflow-hidden rounded-xl shadow-lg">
            <div id="slide-container" class="flex transition-transform duration-700 ease-in-out h-full w-full">
                <img src="{{ asset('./assets/slides/slide1.jpg') }}" class="w-[800px] object-cover h-full flex-shrink-0" alt="Slide 1">
                <img src="{{ asset('./assets/slides/slide2.jpg') }}" class="w-[800px] object-cover h-full flex-shrink-0" alt="Slide 2">
                <img src="{{ asset('./assets/slides/slide3.jpg') }}" class="w-[800px] object-cover h-full flex-shrink-0" alt="Slide 3">
                <img src="{{ asset('./assets/slides/slide4.jpg') }}" class="w-[800px] object-cover h-full flex-shrink-0" alt="Slide 3">
                <img src="{{ asset('./assets/slides/slide5.jpg') }}" class="w-[800px] object-cover h-full flex-shrink-0" alt="Slide 3">
                <img src="{{ asset('./assets/slides/slide6.jpg') }}" class="w-[800px] object-cover h-full flex-shrink-0" alt="Slide 3">
                <img src="{{ asset('./assets/slides/slide7.jpg') }}" class="w-[800px] object-cover h-full flex-shrink-0" alt="Slide 3">
                <img src="{{ asset('./assets/slides/slide8.jpg') }}" class="w-[800px] object-cover h-full flex-shrink-0" alt="Slide 3">
                <img src="{{ asset('./assets/slides/slide9.jpg') }}" class="w-[800px] object-cover h-full flex-shrink-0" alt="Slide 3">
                <img src="{{ asset('./assets/slides/slide10.jpg') }}" class="w-[800px] object-cover h-full flex-shrink-0" alt="Slide 3">
            </div>
        </div>
    </section>

    <section class="h-[50dvh] p-10 relative">
        <h1 class="text-3xl font-medium tracking-tight">Our Client</h1>
        <img src="{{ asset('./assets/clients.png') }}" alt="Our Clients" width="420"
            class="absolute top-[50%] left-[50%] translate-x-[-50%] translate-y-[-50%]">
    </section>
    

    <footer class="flex items-start justify-between p-10 gap-16 bg-green-500">
        <article class="flex flex-col gap-5 w-[30%]">
            <h1 class="text-3xl font-medium tracking-tight text-green-300">About Us</h1>
            <p class="text-green-300">At NatureConnect, we make it easy for you to get involved in environmental
                projects that truly matter—whether it’s planting trees, joining beach clean-ups, or helping out in your
                community. Just tell us what you're passionate about, where you are, and when you're free—we’ll take
                care of the rest.</p>
            <p class="text-green-300">Our platform connects everyday people with amazing organizations doing real work
                for the planet. No hassle, just real impact. Find events that inspire you, get reminders, and become
                part of a growing network of nature lovers making a difference.</p>
        </article>

        <article class="flex flex-col gap-5">
            <h1 class="text-3xl font-medium tracking-tight text-green-300">Why Choose Nature Connect?</h1>
            <ul class="space-y-3">
                <li>Easy to Use – Find environmental projects near you in just a few clicks. No complicated steps—just
                    real opportunities to help.</li>
                <li>Personalized for You – Whether you're into tree planting, clean-ups, or sustainability work, we
                    match you with events that fit your passion, location, and schedule.</li>
                <li>Verified & Trusted – Every event is reviewed and approved by our team, so you know you’re joining
                    real efforts with real impact.</li>
                <li>Stay in the Loop – Get updates, reminders, and everything you need to stay involved and never miss a
                    chance to help.</li>
                <li>Stronger Together – Be part of a growing community of people who care about the planet as much as
                    you do.</li>
            </ul>
        </article>

        <article class="flex flex-col gap-5 w-[30%]">
            <div class="space-y-4">
                <h1 class="text-3xl font-medium tracking-tight text-green-300">Contact Us</h1>
                <p class="text-green-300">Telephone: (+63) 2 8123-4567</p>
                <p class="text-green-300">Email: <span class="underline">volunteers@gmail.natureconnect.org</span></p>
            </div>

            <div class="space-y-4">
                <h1 class="text-3xl font-medium tracking-tight text-green-300">Address</h1>
                <p class="text-green-300">Unit 5, Green Earth Bldg., Regalado Ave., Fairview, Quezon City, Metro Manila,
                    Philippines</p>
            </div>
        </article>
    </footer>
    <div class="bg-green-200 flex items-center justify-center py-5">
        <h3 class="font-medium text-green-400">© 2025 NatureConnect. All Rights Reserved.</h3>
    </div>
    <script>
        const container = document.getElementById('slide-container');
        const totalSlides = container.children.length;
        let index = 0;

        setInterval(() => {
            index = (index + 1) % totalSlides;
            container.style.transform = `translateX(-${index * 470}px)`;
        }, 4000);
    </script>
</body>

</html>
