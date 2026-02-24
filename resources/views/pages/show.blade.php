@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">{{ $page->title }}</h4>
                    <div class="btn-group">
                        <a href="{{ route('pages.view', $page->slug) }}" class="btn btn-sm btn-outline-primary">View Public Page</a>
                        <a href="{{ route('pages.edit', $page) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <span class="badge {{ $page->is_published ? 'bg-success' : 'bg-secondary' }}">
                            {{ $page->is_published ? 'Published' : 'Draft' }}
                        </span>
                        @if($page->hasPassword())
                            <span class="badge bg-warning text-dark ms-1">Password Protected</span>
                        @endif
                    </div>

                    <div class="mb-3">
                        <strong>Share Link:</strong>
                        <code>{{ route('pages.view', $page->slug) }}</code>
                    </div>

                    <hr>

                    <div class="page-content">
                        {!! nl2br(e($page->content)) !!}
                    </div>
                </div>
                <div class="card-footer text-muted">
                    Created {{ $page->created_at->diffForHumans() }} &middot;
                    Updated {{ $page->updated_at->diffForHumans() }}
                </div>
            </div>

            <a href="{{ route('pages.index') }}" class="btn btn-outline-secondary mt-3">Back to Pages</a>
        </div>
    </div>
</div>
@endsection
