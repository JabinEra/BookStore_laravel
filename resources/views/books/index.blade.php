@extends('books.layout')

@section('content')

        <h2 class="text-center my-4">Book List</h2>
<div class="row">
        <div class="col-lg-12">
            <p class="text-right">
            <a href="{{ route('books.create') }}" class="btn btn-primary">Add Book</a></p>
        </div>
    </div>
    <Table class="table table-striped table-bootsrap">
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Action</th>
        
        </tr>
        @foreach($books as $book)
            <tr>
                <td>{{$book->id}}</td>
                <td>{{$book->title}}</td>
                <td>{{$book->author}}</td>
                <td class="d-flex align-items-center">
                    <a class="btn btn-info me-2" href="{{ route('books.show', $book->id) }}">View</a>
                    <a class="btn btn-warning me-2" href="{{ route('books.edit', $book->id) }}">Edit</a>
                    <form action="{{ route('books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this book?')" class="m-0 p-0">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </Table>
    <div class="mt-5">
        {{$books->links()}}
    </div>
@endsection
