@props(['proof', 'accomplished', 'registered'])

@php
    $canConfirm = $proof && $accomplished && $registered;
@endphp

<div id="verificationComponent" class="absolute top-[50%] left-[50%] translate-x-[-50%] translate-y-[-50%] bg-white border border-black/20 p-5 rounded-xl w-1/2 flex items-center justify-center flex-col z-20 duration-200 h-[50dvh]">
    <x-button title="Verifying Requirements" className="active:scale-100 !cursor-default" />
    <article class="mt-10 flex flex-col gap-4">
        <div class="flex items-center gap-2">
            <input type="checkbox" name="proof" id="proof" disabled @checked($proof)>
            <label for="proof" class="text-sm font-medium">Uploaded a picture of you in Activity Tracker</label>
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="accomplished" id="accomplished" disabled @checked($accomplished)>
            <label for="accomplished" class="text-sm font-medium">Activity completed within the given time</label>
        </div>
        <div class="flex items-center gap-2">
            <input type="checkbox" name="registered" id="registered" disabled @checked($registered)>
            <label for="registered" class="text-sm font-medium">Registered in the said event.</label>
        </div>
        <x-button title="Confirm"
            className="!bg-white border border-black/20 !text-black {{ $canConfirm ? '' : '!cursor-not-allowed opacity-50' }}"
            :disabled="!$canConfirm"
            onclick="
                if({{ $canConfirm ? 'true' : 'false' }}) {
                    document.getElementById('verificationComponent').style.scale = 0;
                    document.getElementById('downloadCertificateBtn').disabled = false;
                    document.getElementById('downloadCertificateBtn').style.display = 'none';
                }
            "
        />
    </article>
</div>

