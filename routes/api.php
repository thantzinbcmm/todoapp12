// routes/api.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\TaskRecordController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// 認証不要API
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// 認証必須API
Route::middleware('auth:api')->group(function () {
    // タスク一覧取得・登録
    Route::get('/tasks', [TaskController::class, 'index']);
    Route::post('/tasks', [TaskController::class, 'store']);

    // タスク詳細更新・削除
    Route::put('/tasks/{task_id}', [TaskController::class, 'update']);
    Route::delete('/tasks/{task_id}', [TaskController::class, 'destroy']);

    // タスク記録一覧取得・登録
    Route::get('/task_records', [TaskRecordController::class, 'index']);
    Route::post('/task_records', [TaskRecordController::class, 'store']);

    // タスク記録更新・削除
    Route::put('/task_records/{record_id}', [TaskRecordController::class, 'update']);
    Route::delete('/task_records/{record_id}', [TaskRecordController::class, 'destroy']);
});