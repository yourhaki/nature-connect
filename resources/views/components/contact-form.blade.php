
<section class="fixed bg-white p-6 rounded-xl top-[50%] left-[50%] translate-x-[-50%] translate-y-[-50%] flex flex-col gap-5 w-72">
    <img src="{{ asset('./assets/close.png') }}" alt="Close Image" width="20" class="self-end cursor-pointer active:scale-95 duration-100">
    <x-button title="Contact Us"/>
    <x-input-text title="Telephone" name="telephone" value="(+63) 2 8123-4567" readonly/>
    <x-input-text title="Email" name="email" value="volunteers@gmail.natureconnect.org" readonly/>
    <x-input-text title="Address" name="address" value="Unit 5, Green Earth Bldg., Regalado Ave., Fairview, Quezon City, Metro Manila, Philippines" readonly/>
    <article class="space-y-2 w-full">
        <label class="text-sm font-medium">Description</label>
        <textarea readonly rows="5" class="border border-black/20 text-sm rounded-lg p-2 outline-none w-full resize-none" name="address">Unit 5, Green Earth Bldg., Regalado Ave., Fairview, Quezon City, Metro Manila, Philippines</textarea>
    </article>
</section>