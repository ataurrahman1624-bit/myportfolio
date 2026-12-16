@extends('admin.layout')

@section('title', 'Edit Expertise')
@section('heading', 'Edit Expertise')

@section('content')
    <div class="card bg-dark border-secondary-subtle p-4">
        <form method="POST" action="{{ route('admin.expertises.update', $expertise) }}">
            @csrf
            @method('PUT')
            @include('admin.expertises._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent">Update Expertise</button>
                <a href="{{ route('admin.expertises.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
