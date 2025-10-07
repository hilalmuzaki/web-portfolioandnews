<div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
    x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 scale-100"
    x-transition:leave-end="opacity-0 scale-90"
    class="fixed top-[2%] lg:top-[3%] place-self-center text-base font-bold p-3 rounded-md bg-u_green_2" role="alert" style="z-index: 9999999999;">
    {{ session('message') }}
</div>
