@extends('layouts.admin.admin')
@section('title', 'Insights of Tech Article - Hilal Muzaki')
@section('content')
    <section class="standard-layout-internal-section-1">
        <div class="space-y-2.5">
            <H1 class="standard-title-page-admin-1 font-bold">Insights of Tech Article</H1>
            <div class="space-y-10">
                <div class="div-before-table-1">
                    <table class="w-full">
                        <thead class="bg-u_primary">
                            <tr class="table-thead-tr-1">
                                <th class="px-5 py-3">No</th>
                                <th class="px-5 py-3">Title</th>
                                <th class="px-5 py-3">Date</th>
                                <th class="px-5 py-3">Views</th>
                                <th class="px-5 py-3">Show</th>
                            </tr>
                        </thead>
                        <tbody class="table-tbody-1">
                            @if ($techArticle->count())
                                @foreach ($techArticle as $ta)
                                    <tr class="table-tbody-tr-1">
                                        <td class="px-5 py-2 text-center">
                                            {{ $loop->iteration }}</td>
                                        <td class="px-5 py-2">
                                            {{ $ta->title }}</td>
                                        <td class="px-5 py-2">
                                            {{ $ta->created_at }}</td>
                                        <td class="px-5 py-2 text-center">
                                            {{ $ta->view_count }}</td>
                                        <td class="px-5 py-2 whitespace-nowrap">
                                            <div class="flex justify-center items-center gap-x-2">
                                                @include('template.button.actionPostAdmin.show1', [
                                                    'show' => route('ta.show', ['techArticle' => $ta->slug]),
                                                ])
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr class="table-tbody-tr-1">
                                    <td class="table-td-empty-1" colspan="5">Empty</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                {{ $techArticle->links() }}
            </div>
        </div>
    </section>
@endsection
