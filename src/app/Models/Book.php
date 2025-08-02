<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    //配列idの書き換えを不可（$guarded)にしている←？？？？
    protected $guarded = array('id');
    //バリデーションの記述
    // （バリデーションとは、入力されたデータが、規定された文法に即して、または要求された仕様に沿って適切に記述されているか検証すること）←なぜこれが定期していることになるのか
    public static $rules = array(
        'author_id' => 'required',
        'title' => 'required',
    );

    //getTitleメソッドの設定
    //belongs To」のメソッドを記述
    public function getTitle(){
        return 'ID'.$this->id . ':' . $this->title . ' 著者:' . optional ($this->author)->name;
    }
    public function author(){ //追記
        return $this->belongsTo('App\Models\Author');
    }
}