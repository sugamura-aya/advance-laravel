<!--booksテーブルの全データを一覧表示するページのビュー（認識なかった・・）-->
@extends('layouts.default')
<style>
th {
  background-color: #289ADC;
  color: white;
  padding: 5px 40px;
}

/*td すべてに「薄グレー（#EEEEEE）」を背景色としてつける */
/* ただし、tr:nth-child(odd)（奇数行）については td の背景を「白（#FFFFFF）」に上書きする*/
tr:nth-child(odd) td{
  background-color: #FFFFFF;
}
td {
  padding: 25px 40px;
    background-color: #EEEEEE;
  text-align: center;
}
</style>
@section('title', 'book.index.blade.php')

@section('content')
<table>
  <tr>
    <th>Books</th>
  </tr>
<!--$itemから順番にbooksテーブルのデータを取り出していく設定（これは分かる）-->
  @foreach ($items as $item)
  <tr>
    <!--モデルのbook.phpで使用したgetTitle()メソッドを使用（そうなんだ・・・）-->
    <td>
      {{$item->getTitle()}}
    </td>
  </tr>
  @endforeach
</table>
@endsection
