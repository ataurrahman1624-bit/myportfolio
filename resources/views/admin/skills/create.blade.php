@extends('admin.layout')

@section('title', 'Add Skill')
@section('heading', 'Add Skill')

@section('content')
    <div class="card bg-dark border-secondary-subtle p-4">
        <form method="POST" action="{{ route('admin.skills.store') }}">
            @csrf
            @include('admin.skills._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent">Create Skill</button>
                <a href="{{ route('admin.skills.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
