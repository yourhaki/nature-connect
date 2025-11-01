@props(['title', 'name', 'placeholder' => '', 'className' => '', 'required' => true])

<article class="flex flex-col gap-2">
    <label for="{{ $name }}" class="text-sm font-medium">{{ $title }}</label>
    <input @if ($required) required @endif
        class="border border-black/20 text-sm rounded-lg p-2 outline-none min-w-80 {{ $className }}" type="password"
        name="{{ $name }}" placeholder="{{ $placeholder }}">
</article>
