<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'age', 'nationality'];

     public function getDetail()
    {
        $txt = 'ID:'.$this->id . ' ' . $this->name . '(' . $this->age .  '才'.') '.$this->nationality;
        return $txt;
    }

    public function book(){
        return $this->hasOne('App\Models\Book');
    }

    //booksメソッドを追記：has Many結合
    //今回は複数のレコードと関連づけられているため、booksという名前のメソッド
    public function books(){
        return $this->hasMany('App\Models\Book');
    }

    public function reviews()
    {
        return $this->belongsToMany(Book::class);
    }

    //中間テーブル固有のデータを利用したいときは、withPivotというメソッドを利用
    //実際にレビューした内容であるreviewというカラムのデータも取得したいとき
    //public function reviews()
        //{
            //return $this->belongsToMany(Review::class)->withPivot('review');
        //}
}
