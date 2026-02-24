<div>
    @if($unlocked)
        <div class="text-center py-3">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Unlocked! Redirecting...</p>
        </div>
        <script>window.location.href = "{{ route('pages.view', $page->slug) }}";</script>
    @else
        <div class="card shadow-sm">
            <div class="card-body text-center py-5">
                <div class="mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="currentColor" class="text-muted" viewBox="0 0 16 16">
                        <path d="M8 1a2 2 0 0 1 2 2v4H6V3a2 2 0 0 1 2-2m3 6V3a3 3 0 0 0-6 0v4a2 2 0 0 0-2 2v5a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2"/>
                    </svg>
                </div>

                <h4 class="mb-2">{{ $page->title }}</h4>
                <p class="text-muted mb-4">This page is password protected. Enter the password to continue.</p>

                <form wire:submit="submitPassword" class="mx-auto" style="max-width: 300px;">
                    @if($error)
                        <div class="alert alert-danger py-2 small">{{ $error }}</div>
                    @endif

                    <div class="mb-3">
                        <input type="password" wire:model="password" class="form-control text-center"
                               placeholder="Enter password" autofocus required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100" wire:loading.attr="disabled">
                        <span wire:loading.remove>Unlock Page</span>
                        <span wire:loading>
                            <span class="spinner-border spinner-border-sm" role="status"></span>
                            Checking...
                        </span>
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
