@extends('admin.layout')

@section('title', 'Edit Social Link')
@section('heading', 'Edit Social Link')

@section('content')
    <div class="card bg-dark border-secondary-subtle p-4">
        <form method="POST" action="{{ route('admin.social-links.update', $socialLink) }}">
            @csrf
            @method('PUT')
            @include('admin.social-links._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent">Update Social Link</button>
                <a href="{{ route('admin.social-links.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
