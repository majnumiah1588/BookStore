<?php

namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
   public function index(Request $request)    // automatic injection request
{
    if($request->has('search')) {
        // echo "searching for: " . $request->get('search');
        // return ;

        $books=Book::where('title','like','%'.$request->search.'%')
        ->orWhere('author','like','%'.$request->search.'%')
        ->paginate(10);
    }
    else {
        $books = Book::paginate(10);  // collection of books

    }
    
    // Get books with pagination (10 per page)

    // echo $books->toJson();
  //  echo '<pre>';
   // print_r($books->toArray());
  //  echo '</pre>';

    return view('books.index')  // go to view/books/index.blade.php with parameter
        ->with('name', 'Majnu')   // passing additional variable
        ->with('books', $books);  // passing paginated books
}

    
    public function welcome() {
        return view('welcome');
    }
    public function show($bookId) {
        //echo "book_id= " . $bookId ;
        $book=Book::find($bookId); // single book object fetching
        
        return view('books.show')->with('book',$book);
        
       // dd($book);
    }
    public function create(){
        return view('books.create');
    }
    
    public function store(Request $request){

        $rules = [
            'title' => 'required|max:255',
            'author'=> 'required|max:255',
            'isbn' => 'required|numeric|digits:13',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|integer|min:0'
        ];
        $request->validate($rules);
        // echo '<pre>';
        // print_r($request->all());
        // echo '</pre>';

        $book = new Book();
        $book->title = $request->title ;
        $book->author = $request->author ;
        $book->isbn = $request->isbn ;
        $book->price = $request->price;
        $book->stock=$request->stock;
        $book->save();
        
        return redirect()->route('books.show',$book->id);
    }
    public function edit($bookId){
      //  echo $bookId;
      $book = Book::find($bookId);
      return view('books.edit')
      ->with('book',$book);
        
    }
    public function update(Request $request) {
        $rules = [
            'title' => 'required|max:255',
            'author'=> 'required|max:255',
            'isbn' => 'required|numeric|digits:13',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|integer|min:0'
        ];
        $request->validate($rules);

        $book=Book::find($request->id);
        // echo '<pre>';
        // print_r($request->all());
        // echo '</pre>';

        $book->title = $request->title ;
        $book->author = $request->author ;
        $book->isbn = $request->isbn ;
        $book->price = $request->price;
        $book->stock=$request->stock;
        $book->save();
        
        return redirect()->route('books.show',$book->id);
    }
    
    public function destroy(Request $request) {
        $book = Book::find($request->id);
        $book->delete();

        return redirect()->route('books.index');
    }
}