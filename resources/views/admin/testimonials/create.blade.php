@extends('admin.layout')

@section('title', 'Add Testimonial')
@section('heading', 'Add Testimonial')

@section('content')
    <div class="card bg-dark border-secondary-subtle p-4">
        <form method="POST" action="{{ route('admin.testimonials.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.testimonials._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent">Create Testimonial</button>
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
