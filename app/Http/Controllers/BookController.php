<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $books = Book::when($search, function ($query, $search) {
            $query->where('title', 'like', "%{$search}%")
                  ->orWhere('author', 'like', "%{$search}%");
        })->paginate(10);

        return view('books.index')->with('books', $books)->with('search', $search);
    }
    public function show($id){
        $books=Book::find($id);
        return view('books.show')->with('books',$books);
    }
    public function edit($id){
        $books=Book::find($id);
        return view('books.edit')->with('books',$books);
    }
    public function update($id, Request $request){
        $rules = [
            'title'=>'required',
            'author'=>'required',
            'isbn'=>'required|size:13',
            'stock'=>'required|numeric|integer',
            'price'=>'required|numeric'
        ];
        $request->validate($rules);
        $data=$request->only(['title','author','isbn','stock','price']);
        $books=Book::find($id);
        $books->update($data);
        
        return redirect()->route('books.index');
    }
    public function create(){
        return view('books.create');
    }
    public function store(Request $request){
        $rules =[
            'title'=>'required',
            'author'=>'required',
            'isbn'=>'required|size:13',
            'stock'=>'required|numeric|integer',
            'price'=>'required|numeric',
        ];
        $request->validate($rules);
        $data=$request->only(['title','author','isbn','stock','price']);
        $books=Book::create($data);
        return redirect()->route('books.index');
    }    
    //delete book
    public function destroy($id){
        $books = Book::find($id);
        $books->delete();
        return redirect()->route('books.index');
    }
}
