@vite(['resources/css/app.css', 'resources/js/app.js'])
<x-landing-header />
<section class="flex items-center justify-start flex-col gap-10 h-[85.9dvh] py-14 px-52 relative">
    <h1 class="text-3xl font-bold text-green-400 uppercase">About Us</h1>
    <article class="flex flex-col gap-6 z-10">
        <p class="text-green-400 text-justify"><strong><span class="text-5xl">N</span>atureConnect</strong> is an innovative platform dedicated to fostering a deeper connection between environmental organizations and individuals who are eager to make a positive impact on the planet. Our mission is to simplify the process of finding and participating in meaningful environmental projects, allowing volunteers to take part in activities such as conservation initiatives, beach clean-up drives, tree planting, and community sustainability efforts.</p>
        <p class="text-green-400 text-justify">Through our platform, volunteers can explore a variety of verified and well-organized events that match their interests, location, and availability. By providing a user-friendly interface with advanced search and filter options, we ensure that volunteers can easily discover opportunities that align with their passion for environmental protection. Additionally, our system keeps volunteers informed with timely notifications and reminders, ensuring consistent engagement and participation.</p>
        <p class="text-green-400 text-justify">To maintain the quality and reliability of all listed events, <strong>NatureConnect</strong> is managed by a dedicated team of administrators who oversee event verification, security, and platform moderation. Environmental organizations also benefit from increased visibility and a more streamlined process for connecting with motivated volunteers, ultimately leading to greater participation and impact within local communities.</p>
        <p class="text-green-400 text-justify">By empowering volunteers with the tools and opportunities to contribute meaningfully, <strong>NatureConnect</strong> aims to create a thriving network of environmental advocates working together to protect and preserve the planet for future generations.</p>
        <p class="text-green-400 text-center font-bold mt-5">© 2025 NatureConnect. All Rights Reserved.</p>
    </article>
    <img src="{{ asset('./assets/about-image.png')}}" alt="About Image" width="420" class="absolute right-0 bottom-0">
</section>
