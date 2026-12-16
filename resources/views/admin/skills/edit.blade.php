@extends('admin.layout')

@section('title', 'Edit Skill')
@section('heading', 'Edit Skill')

@section('content')
    <div class="card bg-dark border-secondary-subtle p-4">
        <form method="POST" action="{{ route('admin.skills.update', $skill) }}">
            @csrf
            @method('PUT')
            @include('admin.skills._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent">Update Skill</button>
                <a href="{{ route('admin.skills.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
