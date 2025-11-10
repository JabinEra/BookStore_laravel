@extends('books.layout')
@section('content')
<div>
    <h3 class="text-center my-4">Edit Book</h3>
</div>
<div>
 <form action="{{route('books.update',$books->id)}}" method="POST"> 
    @csrf
    @method('PUT')
    <div>
        <label>title</label>
        <input type="text" class="form-control" value="{{$books->title}}" name="title"required>
    </div>
    <div>
        <label>Author</label>
        <input type="text" class="form-control" value="{{$books->author}}" name="author"required>
    </div>
    <div>
        <label>ISBN</label>
        <input type="text" class="form-control" value="{{$books->isbn}}" name="isbn"required>
    </div>
    <div>
        <label>Stock</label>
        <input type="text" class="form-control" value="{{$books->stock}}" name="stock"required>
    </div>
    <div>
        <label>Price</label>
        <input type="text" class="form-control" value="{{$books->price}}" name="price"required>
    </div>
    <div class="text-center mt-4">
        <button class="btn btn-success" type="submit">Update</button>

    </div>
 </form>
</div>
@endsection