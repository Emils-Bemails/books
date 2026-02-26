<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function create() 
    {
        return view("books.create");  
    }
    public function store(Request $request) 
    {
        Book::create([
            "title" => $request->input("title"),
            "author" => $request->input("author"),
            "date" => $request->input("date"),
            "desc" => $request->input("desc"),
        ]);
        return "sucess";
    }

    public function getbooks() 
    {
        $bookInfo = Book::all();
        return view("books.index", ["bookinfo" => $bookInfo]);
    }
    






























    
