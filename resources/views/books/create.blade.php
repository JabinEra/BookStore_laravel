
@extends('books.layout')
@section('content')

<div class="text-center my-4">
    <h3>Add New Book</h3>
</div>

<form action="{{ route('books.store') }}" method="POST" class="container">
    @csrf
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" class="form-control @error('title') is-invalid @enderror" 
               name="title" value="{{ old('title') }}" placeholder="Enter Book Title">
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Author</label>
        <input type="text" class="form-control @error('author') is-invalid @enderror" 
               name="author" value="{{ old('author') }}" placeholder="Enter Book Author">
        @error('author')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">ISBN</label>
        <input type="text" class="form-control @error('isbn') is-invalid @enderror" 
               name="isbn" value="{{ old('isbn') }}" placeholder="Enter Book ISBN">
        @error('isbn')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Stock</label>
        <input type="number" class="form-control @error('stock') is-invalid @enderror" 
               name="stock" value="{{ old('stock') }}" placeholder="Enter Book Stock">
        @error('stock')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
               name="price" value="{{ old('price') }}" placeholder="Enter Book Price">
        @error('price')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="text-center mt-4">
        <button class="btn btn-primary" type="submit">Create</button>
        <a href="{{ route('books.index') }}" class="btn btn-danger">Cancel</a>
    </div>
</form>
@endsection