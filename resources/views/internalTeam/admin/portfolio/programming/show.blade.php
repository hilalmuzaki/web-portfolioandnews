@extends('layouts.admin.admin')
@section('title', $programmingPortfolio->title . ' - Programming Portfolio - Hilal Muzaki')
@section('content')
    @include('template.internalTeam.show.portfolioAdmin1', [
        'back' => route('pp.main'),
        'edit' => route('pp.edit', ['programmingPortfolio' => $programmingPortfolio->slug]),
        'delete' => route('ppDestroy', $programmingPortfolio->id),
        'title' => $programmingPortfolio->title,
        'id' => $programmingPortfolio->id,
        'time' => $programmingPortfolio->created_at,
        'view' => $programmingPortfolio->view_count,
        'admin' => $programmingPortfolio->user->username ?? 'Team',
        'thumbnail' => $programmingPortfolio->thumbnail,
        'description' => $programmingPortfolio->description,
    ])
@endsection
