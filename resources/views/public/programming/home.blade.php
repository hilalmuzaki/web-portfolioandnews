@extends('layouts.public.programming.web')
@section('title', 'Hilal Muzaki')
@section('content')
    <!-- hero section start -->
    <section class="w-full pt-16 bg-u_primary text-u_light">
        <div class="w-full flex flex-wrap sm:pt-10 lg:pt-0 space-y-5 sm:space-y-0 items-center">
            <div class="sm:w-2/3 px-4 sm:px-0 sm:pl-12 lg:pl-20 sm:pr-2.5 space-y-2.5">
                <div class="flex flex-col">
                    <h1 class="text-xl font-semibold">Hi there, i'm<span
                            class="block text-[32px] font-extrabold my-[5px]">Hilal
                            Muzaki</span></h1>
                    <p class="text-xl font-normal">I help you create a website that reflects your identity, attracts a truly
                        interested audience, and empowers you to own the market with your strategy.</p>
                </div>
                <div class="flex">
                    <a href="https://wa.me/6289612812239?text=Hi%20Hilal" target="_blank" rel="noopener noreferrer"
                        class="text-base font-medium px-3 py-2 rounded-xl bg-u_third hover:bg-u_secondary lg:transition-transform lg:duration-200 lg:hover:scale-110">Contact
                        me</a>
                </div>
            </div>
            <div class="sm:w-1/3 pl-9 sm:pl-2.5 mt-auto ml-auto bottom-0 right-0">
                <img src="{{ asset('img/hilalmuzaki1.png') }}" alt="Hilal Muzaki" title="Hilal Muzaki" class="">
            </div>
        </div>
    </section>
    <!-- hero section end -->

    <!-- idk section start -->
    <section id="about" class="standard-layout-section-1 bg-u_dark_1 text-u_light">

        <!-- about me section start -->
        <section class="flex flex-wrap space-y-5 sm:space-y-0">
            <div class="sm:w-[49%] space-y-5 sm:pr-6">
                <div class="space-y-2.5">
                    <H1 class="standard-title-1 font-bold">About Me</H1>
                    <p class="standard-paragraph-1">I'm a Full Stack Web Developer ready to help you gain complete control
                        over your website's branding. I can build website using Laravel and WordPress.<br><br>For Laravel, I
                        typically use PHP and JavaScript, along with the Breeze framework and TailwindCSS.</p>
                </div>
                <div class="space-y-2.5">
                    <H1 class="standard-title-1 font-bold">Framework</H1>
                    <ol class="standard-paragraph-1">
                        <li>1. Laravel 12 (including Breeze)</li>
                        <li>2. Tailwind CSS</li>
                    </ol>
                </div>
            </div>
            <div class="sm:w-[49%] space-y-5 sm:pl-6">
                <div class="space-y-2.5">
                    <H1 class="standard-title-1 font-bold">Programming Language</H1>
                    <ol class="standard-paragraph-1">
                        <li>1. PHP</li>
                        <li>2. JavaScript</li>
                    </ol>
                </div>
                <div class="space-y-2.5">
                    <H1 class="standard-title-1 font-bold">Software</H1>
                    <ol class="standard-paragraph-1">
                        <li>1. VSCode</li>
                        <li>2. WordPress</li>
                        <li>3. Figma</li>
                    </ol>
                </div>
            </div>
        </section>
        <!-- about me section end -->

        <!-- portfolio section start -->
        <section class="space-y-2.5">
            <div class="flex justify-between items-center">
                <H1 class="standard-title-1 font-bold">Portfolio</H1>
                <a href="{{ route('programming.portfolio') }}" class="link-text-1">view more</a>
            </div>
            <div class="w-full">
                @if ($programmingPortfolio->isEmpty())
                    @include('template.notFound1', [
                        'text' => 'Portfolio not found',
                    ])
                @else
                    @foreach ($programmingPortfolio as $pp)
                        @include('template.public.loop.homePortfolio1', [
                            'show' => route('selfShow.pp', ['programmingPortfolio' => $pp->slug]),
                            'thumbnail' => asset('storage/' . $pp->thumbnail),
                            'title' => $pp->title,
                            'time' => $pp->created_at,
                            'admin' => $pp->user->name ?? 'Team',
                            'view' => $pp->view_count,
                        ])
                    @endforeach
                @endif
            </div>
        </section>
        <!-- portfolio section end -->
    </section>
    <!-- idk section end -->
@endsection
