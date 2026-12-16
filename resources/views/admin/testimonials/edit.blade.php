@extends('admin.layout')

@section('title', 'Edit Testimonial')
@section('heading', 'Edit Testimonial')

@section('content')
    <div class="card bg-dark border-secondary-subtle p-4">
        <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.testimonials._form')
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent">Update Testimonial</button>
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
