<?php

use Illuminate\Support\Facades\Route;
/** 3-8 「論理削除」を実行する準備のため追加*/
use App\Models\Person;

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
/*ミドルウェアのルート適用*/
use App\Http\Controllers\MiddlewareController;
/*セッションのルート適用*/
use App\Http\Controllers\SessionController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

/*
Route::get('/add', [AuthorController::class, 'add']);
Route::post('/add', [AuthorController::class, 'create']);
Route::get('/', [AuthorController::class, 'index']);
Route::get('/edit', [AuthorController::class, 'edit']);
Route::post('/edit', [AuthorController::class, 'update']);
Route::get('/delete', [AuthorController::class, 'delete']);
Route::post('/delete', [AuthorController::class, 'remove']);
Route::get('/find', [AuthorController::class, 'find']);
Route::post('/find', [AuthorController::class, 'search']);
Route::get('/author/{author}', [AuthorController::class, 'bind']);
Route::get('/verror', [AuthorController::class, 'verror']);
//bookテーブルに関するブラウザ表示の設定
Route::prefix('book')->group(function () {
    Route::get('/', [BookController::class, 'index']);
    Route::get('/add', [BookController::class, 'add']);
    Route::post('/add', [BookController::class, 'create']);
});

Route::get('/relation', [AuthorController::class, 'relate']);

/*ミドルウェアのルート適用 */
/*
 Route::get('/middleware', [MiddlewareController::class, 'index']);
 Route::post('/middleware', [MiddlewareController::class, 'post']);

 /*セッションのルート適用*/
 /*
Route::get('/session', [SessionController::class, 'getSes']);
Route::post('/session', [SessionController::class, 'postSes']);

// 3-6アクセスのテストによるエラー発生のため routes/web.php に追加
Route::get('/', function () {
    return response('OK', 200);
});
*/

Route::get('/softdelete', function () {
    $person = \App\Models\Person::withTrashed()->find(1);
    if (!$person) {
        return 'Not found!';
    }

    if ($person->trashed()) {
        return 'Already deleted!';
    }

    $person->delete();
    return 'Deleted!';
});

Route::get('/restore', function () {
    $person = \App\Models\Person::withTrashed()->find(1);
    if ($person && $person->trashed()) {
        $person->restore();
        return 'Restored!';
    }
    return 'Not found or already active!';
});