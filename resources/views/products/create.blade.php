@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Create Product</h2>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <h4>English</h4>
        <div class="mb-3">
            <label>Name (EN)</label>
            <input type="text" name="name[en]" class="form-control">
        </div>

        <div class="mb-3">
            <label>Description (EN)</label>
            <textarea name="description[en]" class="form-control"></textarea>
        </div>

        <h4>Arabic</h4>
        <div class="mb-3">
            <label>Name (AR)</label>
            <input type="text" name="name[ar]" class="form-control">
        </div>

        <div class="mb-3">
            <label>Description (AR)</label>
            <textarea name="description[ar]" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control">
        </div>

        <button class="btn btn-primary">Save</button>
    </form>
</div>
@endsection
