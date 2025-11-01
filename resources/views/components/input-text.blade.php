@props(['title', 'name', 'placeholder' => '', 'className' => '', 'value' => '', 'type' => 'text', 'readonly' => false, 'articleClass' => ''])

<article class="flex flex-col gap-2 w-full {{ $articleClass }}">
    <label for="{{ $name }}" class="text-sm font-medium">{{ $title }}</label>
    <input
        @if ($readonly) readonly @endif
        required
        value="{{ $value }}"
        class="border border-black/20 text-sm rounded-lg p-2 outline-none w-full {{ $className }}"
        type="{{ $type }}" name="{{ $name }}" placeholder="{{ $placeholder }}">
</article>
