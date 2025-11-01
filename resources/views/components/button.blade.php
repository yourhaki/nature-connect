@props(['title', 'className' => '', 'onclick' => '', 'type' => 'submit', 'disabled' => false])

<button @if ($onclick) onclick="{{ $onclick }}" @endif type="{{ $type }}"
    @if ($disabled) disabled @endif
    class="text-light-300 bg-green-400 px-4 py-2 rounded-xl text-sm font-medium tracking-wide w-full cursor-pointer active:scale-95 duration-200 {{ $className }}">{{ $title }}</button>
