@extends('books.layout')

@section('content')

<h3 class="text-center my-4">Book Details</h3>

<table class="table table-striped table-bootstrap">
        <tr>
            <th>Id</th>
            <td>{{$books->id}}</td>
        </tr>
        <tr>
            <th>Title</th>
            <td>{{$books->title}}</td>
        </tr>
         <tr>
            <th>Author</th>
            <td>{{$books->author}}</td>
        </tr>
        <tr>
            <th>ISBN</th>
            <td>{{$books->isbn}}</td>
        </tr>
        <tr>
            <th>Stock</th>
            <td>{{$books->stock}}</td>
        </tr>
        <tr>
            <th>Price</th>
            <td>{{$books->price}}</td>
        </tr>
    </table>
<a class="btn btn-secondary" href="{{route('books.index')}}"> Go Back</a>
@endsection