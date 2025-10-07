@extends('layouts.self.self')
@section('title', 'Profile of ' . $user->name)
@section('content')
    <section class="standard-layout-internal-section-1">
        <div class="space-y-5">
            <div class="bg-u_primary text-u_light rounded-3xl p-7">
                <h1 class="standard-title-1">{{ $user->name }}</h1>
                <h2 class="standard-paragraph-1"><span class="font-light">&lpar;{{ $user->id }}&rpar; -
                        {{ '@' . $user->username }} - &lpar;{{ $user->role }}&rpar;</span></h2>
                <p class="standard-extra-1 mt-2"><span class="font-extralight">join from {{ $user->created_at }}</span>
                </p>
            </div>

            <div class="space-y-2.5">
                <h1 class="standard-title-1">Activities</h1>
                <div class="space-y-10">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-5 gap-y-16">

                        {{-- pp - project type --}}
                        <div class="w-full space-y-10">
                            <div class="div-before-table-1">
                                <table class="w-full">
                                    <thead class="bg-u_secondary">
                                        <tr class="table-thead-tr-1">
                                            <th class="px-5 py-3 text-left">PP - Project Type</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-tbody-1">
                                        @if ($ppProjectType->isEmpty())
                                            <tr class="table-tbody-tr-1">
                                                <td class="table-td-empty-1">Empty</td>
                                            </tr>
                                        @else
                                            @foreach ($ppProjectType as $ppPT)
                                                <tr class="table-tbody-tr-1">
                                                    <td class=" flex flex-wrap px-5 py-2 items-center space-x-5">
                                                        <span class="">{{ $ppPT->name }}</span>
                                                        <span class="standard-time-1">{{ $ppPT->created_at }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            {{ $ppProjectType->links() }}
                        </div>

                        {{-- pp - category --}}
                        <div class="w-full space-y-10">
                            <div class="div-before-table-1">
                                <table class="w-full">
                                    <thead class="bg-u_secondary">
                                        <tr class="table-thead-tr-1">
                                            <th class="px-5 py-3 text-left">PP - Category</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-tbody-1">
                                        @if ($ppCategory->isEmpty())
                                            <tr class="table-tbody-tr-1">
                                                <td class="table-td-empty-1">Empty</td>
                                            </tr>
                                        @else
                                            @foreach ($ppCategory as $ppC)
                                                <tr class="table-tbody-tr-1">
                                                    <td class=" flex flex-wrap px-5 py-2 items-center space-x-5">
                                                        <span class="">{{ $ppC->name }}</span>
                                                        <span class="standard-time-1">{{ $ppC->created_at }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            {{ $ppCategory->links() }}
                        </div>

                        {{-- ta - topic --}}
                        <div class="w-full space-y-10">
                            <div class="div-before-table-1">
                                <table class="w-full">
                                    <thead class="bg-u_secondary">
                                        <tr class="table-thead-tr-1">
                                            <th class="px-5 py-3 text-left">TA - Topic</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-tbody-1">
                                        @if ($taTopic->isEmpty())
                                            <tr class="table-tbody-tr-1">
                                                <td class="table-td-empty-1">Empty</td>
                                            </tr>
                                        @else
                                            @foreach ($taTopic as $taT)
                                                <tr class="table-tbody-tr-1">
                                                    <td class=" flex flex-wrap px-5 py-2 items-center space-x-5">
                                                        <span class="">{{ $taT->name }}</span>
                                                        <span class="standard-time-1">{{ $taT->created_at }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            {{ $taTopic->links() }}
                        </div>

                        {{-- sp - project type --}}
                        <div class="w-full space-y-10">
                            <div class="div-before-table-1">
                                <table class="w-full">
                                    <thead class="bg-u_secondary">
                                        <tr class="table-thead-tr-1">
                                            <th class="px-5 py-3 text-left">SP - Project Type</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-tbody-1">
                                        @if ($spProjectType->isEmpty())
                                            <tr class="table-tbody-tr-1">
                                                <td class="table-td-empty-1">Empty</td>
                                            </tr>
                                        @else
                                            @foreach ($spProjectType as $spPT)
                                                <tr class="table-tbody-tr-1">
                                                    <td class=" flex flex-wrap px-5 py-2 items-center space-x-5">
                                                        <span class="">{{ $spPT->name }}</span>
                                                        <span class="standard-time-1">{{ $spPT->created_at }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            {{ $spProjectType->links() }}
                        </div>

                        {{-- sp - category --}}
                        <div class="w-full space-y-10">
                            <div class="div-before-table-1">
                                <table class="w-full">
                                    <thead class="bg-u_secondary">
                                        <tr class="table-thead-tr-1">
                                            <th class="px-5 py-3 text-left">SP - Category</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-tbody-1">
                                        @if ($spCategory->isEmpty())
                                            <tr class="table-tbody-tr-1">
                                                <td class="table-td-empty-1">Empty</td>
                                            </tr>
                                        @else
                                            @foreach ($spCategory as $spC)
                                                <tr class="table-tbody-tr-1">
                                                    <td class=" flex flex-wrap px-5 py-2 items-center space-x-5">
                                                        <span class="">{{ $spC->name }}</span>
                                                        <span class="standard-time-1">{{ $spC->created_at }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            {{ $spCategory->links() }}
                        </div>

                        {{-- sp - frame --}}
                        <div class="w-full space-y-10">
                            <div class="div-before-table-1">
                                <table class="w-full">
                                    <thead class="bg-u_secondary">
                                        <tr class="table-thead-tr-1">
                                            <th class="px-5 py-3 text-left">SP - Frame</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-tbody-1">
                                        @if ($spFrame->isEmpty())
                                            <tr class="table-tbody-tr-1">
                                                <td class="table-td-empty-1">Empty</td>
                                            </tr>
                                        @else
                                            @foreach ($spFrame as $spF)
                                                <tr class="table-tbody-tr-1">
                                                    <td class=" flex flex-wrap px-5 py-2 items-center space-x-5">
                                                        <span class="">{{ $spF->name }}</span>
                                                        <span class="standard-time-1">{{ $spF->created_at }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            {{ $spFrame->links() }}
                        </div>

                        {{-- sa - football category --}}
                        <div class="w-full space-y-10">
                            <div class="div-before-table-1">
                                <table class="w-full">
                                    <thead class="bg-u_secondary">
                                        <tr class="table-thead-tr-1">
                                            <th class="px-5 py-3 text-left">SA - Football Category</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-tbody-1">
                                        @if ($saFootballCategory->isEmpty())
                                            <tr class="table-tbody-tr-1">
                                                <td class="table-td-empty-1">Empty</td>
                                            </tr>
                                        @else
                                            @foreach ($saFootballCategory as $saFC)
                                                <tr class="table-tbody-tr-1">
                                                    <td class=" flex flex-wrap px-5 py-2 items-center space-x-5">
                                                        <span class="">{{ $saFC->name }}</span>
                                                        <span class="standard-time-1">{{ $saFC->created_at }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            {{ $saFootballCategory->links() }}
                        </div>

                        {{-- sa - basketball category --}}
                        <div class="w-full space-y-10">
                            <div class="div-before-table-1">
                                <table class="w-full">
                                    <thead class="bg-u_secondary">
                                        <tr class="table-thead-tr-1">
                                            <th class="px-5 py-3 text-left">SA - Basketball Category</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-tbody-1">
                                        @if ($saBasketballCategory->isEmpty())
                                            <tr class="table-tbody-tr-1">
                                                <td class="table-td-empty-1">Empty</td>
                                            </tr>
                                        @else
                                            @foreach ($saBasketballCategory as $saBC)
                                                <tr class="table-tbody-tr-1">
                                                    <td class=" flex flex-wrap px-5 py-2 items-center space-x-5">
                                                        <span class="">{{ $saBC->name }}</span>
                                                        <span class="standard-time-1">{{ $saBC->created_at }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            {{ $saBasketballCategory->links() }}
                        </div>

                        {{-- sa - sports type --}}
                        <div class="w-full space-y-10">
                            <div class="div-before-table-1">
                                <table class="w-full">
                                    <thead class="bg-u_secondary">
                                        <tr class="table-thead-tr-1">
                                            <th class="px-5 py-3 text-left">SA - Sports Type</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-tbody-1">
                                        @if ($saSportsType->isEmpty())
                                            <tr class="table-tbody-tr-1">
                                                <td class="table-td-empty-1">Empty</td>
                                            </tr>
                                        @else
                                            @foreach ($saSportsType as $saST)
                                                <tr class="table-tbody-tr-1">
                                                    <td class=" flex flex-wrap px-5 py-2 items-center space-x-5">
                                                        <span class="">{{ $saST->name }}</span>
                                                        <span class="standard-time-1">{{ $saST->created_at }}</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                            {{ $saSportsType->links() }}
                        </div>
                    </div>

                    <div class="space-y-10">
                        {{-- service --}}
                        <div class="space-y-2.5">
                            <h2 class="standard-title-1">Service</h2>
                            <div class="space-y-10">
                                @if ($service->isEmpty())
                                    @include('template.notFound1', [
                                        'text' => 'Service not found',
                                    ])
                                @else
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                                        @foreach ($service as $srv)
                                            @include('template.internalTeam.loop.productPostNoAction1', [
                                                'thumbnail' => asset('storage/' . $srv->thumbnail),
                                                'title' => $srv->title,
                                                'price' => $srv->price,
                                                'time' => $srv->created_at,
                                                'admin' => $srv->user->name,
                                                'show' => route('service.show', ['service' => $srv->slug]),
                                            ])
                                        @endforeach
                                    </div>
                                @endif
                                {{ $service->links() }}
                            </div>
                        </div>

                        {{-- programming portfolio --}}
                        <div class="space-y-2.5">
                            <h2 class="standard-title-1">Programming Portfolio</h2>
                            <div class="space-y-10">
                                @if ($programmingPortfolio->isEmpty())
                                    @include('template.notFound1', [
                                        'text' => 'Portfolio not found',
                                    ])
                                @else
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                                        @foreach ($programmingPortfolio as $pp)
                                            @include('template.internalTeam.loop.postAdminNoAction1', [
                                                'title' => $pp->title,
                                                'thumbnail' => asset('storage/' . $pp->thumbnail),
                                                'time' => $pp->created_at,
                                                'admin' => $pp->user->name,
                                                'show' => route('pp.show', ['programmingPortfolio' => $pp->slug]),
                                            ])
                                        @endforeach
                                    </div>
                                @endif
                                {{ $programmingPortfolio->links() }}
                            </div>
                        </div>

                        {{-- tech article --}}
                        <div class="space-y-2.5">
                            <h2 class="standard-title-1">Tech Article</h2>
                            <div class="space-y-10">
                                @if ($techArticle->isEmpty())
                                    @include('template.notFound1', [
                                        'text' => 'Article not found',
                                    ])
                                @else
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                                        @foreach ($techArticle as $ta)
                                            @include('template.internalTeam.loop.postAdminNoAction1', [
                                                'title' => $ta->title,
                                                'thumbnail' => asset('storage/' . $ta->thumbnail),
                                                'time' => $ta->created_at,
                                                'admin' => $ta->user->name,
                                                'show' => route('ta.show', ['techArticle' => $ta->slug]),
                                            ])
                                        @endforeach
                                    </div>
                                @endif
                                {{ $techArticle->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
