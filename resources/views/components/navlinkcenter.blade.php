@props(['active' => false])

<a {{ $attributes }} class="{{ $active ? 'bg-u_third' : 'hover:bg-u_third' }} flex w-full items-center px-4 sm:px-2.5 py-2.5 lg:py-1 font-normal sm:rounded-xl lg:transition-transform lg:duration-200 lg:hover:scale-110 cursor-pointer">{{ $slot }}</a>
