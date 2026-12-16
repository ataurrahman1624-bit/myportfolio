@extends('admin.layout')

@section('title', 'Add Project')
@section('heading', 'Add Project')

@section('content')
    <div class="card bg-dark border-secondary-subtle p-4">
        <form method="POST" action="{{ route('admin.projects.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.projects._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent">Create Project</button>
                <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
