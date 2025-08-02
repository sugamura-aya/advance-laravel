<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
//モデルのbookを反映
use App\Models\Book;

class BookController extends Controller
{
    //データの一覧表示：index
    public function index(){
        //$itemにbook::allで呼び出したすべてのデータを格納
        $items = Book::with('author')->get();
        return view('book.index', ['items'=>$items]);
    }

    //新規投稿を行うためのフォームのページ表示:add
    public function add(){
        return view('book.add');
    }

    // 追加機能：book/add で表示するフォーム←？？
    public function create(Request $request){
        $this->validate($request, Book::$rules);
        $form = $request->all();
        Book::create($form);
        return redirect('/book');
    }
}
