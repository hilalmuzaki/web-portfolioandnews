@props(['active' => false])

<a {{ $attributes }}
    class="{{ $active ? 'bg-u_secondary' : 'bg-u_third hover:bg-u_secondary' }}
        flex w-fit px-1.5 sm:px-2 py-1 items-center rounded-xl lg:transition-transform lg:duration-200 lg:hover:scale-110 cursor-pointer">{{ $slot }}</a>
