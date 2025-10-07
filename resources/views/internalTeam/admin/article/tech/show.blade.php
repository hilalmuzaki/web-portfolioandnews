@extends('layouts.admin.admin')
@section('title', $techArticle->title . ' - Tech Article - Hilal Muzaki')
@section('content')
    @include('template.internalTeam.show.articleAdmin1', [
        'back' => route('ta.main'),
        'edit' => route('ta.edit', ['techArticle' => $techArticle->slug]),
        'delete' => route('taDestroy', $techArticle->id),
        'title' => $techArticle->title,
        'id' => $techArticle->id,
        'time' => $techArticle->created_at,
        'view' => $techArticle->view_count,
        'admin' => $techArticle->user->username,
        'thumbnail' => $techArticle->thumbnail,
        'srcThumbnail' => $techArticle->srcThumbnail,
        'content1' => $techArticle->content1,
        'content2' => $techArticle->content2,
        'content3' => $techArticle->content3,
    ])
@endsection
