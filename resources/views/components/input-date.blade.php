@props(['title', 'name', 'placeholder' => '', 'className' => '', 'value' => '', 'readonly' => false])

<article class="flex flex-col gap-2 w-full">
    <label for="{{ $name }}" class="text-sm font-medium">{{ $title }}</label>
    <input @if ($readonly) readonly @endif value="{{ $value }}" required
        class="border border-black/20 text-sm rounded-lg p-2 outline-none min-w-80 {{ $className }}" type="date"
        name="{{ $name }}">
</article>
