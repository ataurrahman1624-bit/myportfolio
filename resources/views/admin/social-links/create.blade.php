@extends('admin.layout')

@section('title', 'Add Social Link')
@section('heading', 'Add Social Link')

@section('content')
    <div class="card bg-dark border-secondary-subtle p-4">
        <form method="POST" action="{{ route('admin.social-links.store') }}">
            @csrf
            @include('admin.social-links._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent">Create Social Link</button>
                <a href="{{ route('admin.social-links.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
