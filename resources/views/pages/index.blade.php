@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>My Pages</h2>
                <a href="{{ route('pages.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> New Page
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @forelse($pages as $page)
                <div class="card mb-3">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title mb-1">{{ $page->title }}</h5>
                            <div class="text-muted small">
                                <span class="badge {{ $page->is_published ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $page->is_published ? 'Published' : 'Draft' }}
                                </span>
                                @if($page->hasPassword())
                                    <span class="badge bg-warning text-dark ms-1">Password Protected</span>
                                @endif
                                <span class="ms-2">{{ $page->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                        <div class="btn-group">
                            <a href="{{ route('pages.view', $page->slug) }}" class="btn btn-sm btn-outline-primary" title="View">
                                View
                            </a>
                            <a href="{{ route('pages.edit', $page) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                Edit
                            </a>
                            <form action="{{ route('pages.destroy', $page) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this page?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5">
                    <p class="text-muted mb-3">You haven't created any pages yet.</p>
                    <a href="{{ route('pages.create') }}" class="btn btn-primary">Create Your First Page</a>
                </div>
            @endforelse

            {{ $pages->links() }}
        </div>
    </div>
</div>
@endsection
