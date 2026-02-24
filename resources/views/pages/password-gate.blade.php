@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <livewire:page-password-gate :page="$page" />
        </div>
    </div>
</div>
@endsection
