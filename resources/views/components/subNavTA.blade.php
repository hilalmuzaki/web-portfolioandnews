@props(['active' => false])

<a {{ $attributes }}
    class="{{ $active ? 'bg-u_third' : 'hover:bg-u_third' }} flex w-full items-center pl-10 pr-4 sm:pl-10 sm:pr-4 lg:px-4 py-2.5 font-normal sm:rounded-lg lg:rounded-xl lg:transition-transform lg:duration-200 lg:hover:scale-110 cursor-pointer">{{ $slot }}</a>
