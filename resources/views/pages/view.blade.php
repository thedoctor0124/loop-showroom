@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <article>
                <h1 class="mb-4">{{ $page->title }}</h1>
                <div class="text-muted mb-4">
                    By {{ $page->user->name }} &middot; {{ $page->created_at->format('M d, Y') }}
                </div>
                <hr>
                <div class="page-content">
                    {!! nl2br(e($page->content)) !!}
                </div>
            </article>
        </div>
    </div>
</div>
@endsection
