@props(['title', 'route' => null])

<a href="{{ $route ? route($route) : url()->previous() }}" class="fixed bottom-5 right-5"><x-button title="{{ $title }}" /></a>


