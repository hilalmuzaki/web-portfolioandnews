@props(['active' => false])

<a {{ $attributes }} class="{{ $active ? 'bg-u_third' : 'hover:bg-u_third' }} flex w-full text-sm p-1.5 gap-x-3 items-center font-bold rounded-lg sm:rounded-xl">{{ $slot }}</a>
