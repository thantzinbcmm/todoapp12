// app/Http/Controllers/Api/TaskRecordController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TaskRecord;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class TaskRecordController extends Controller
{
    /**
     * @route GET /api/task_records
     * @desc 指定タスクの記録一覧取得
     * @queryParam task_id required int タスクID
     * @queryParam record_date optional date YYYY-MM-DD形式
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'task_id' => 'required|integer|exists:tasks,task_id',
            'record_date' => 'nullable|date_format:Y-m-d',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 400);
        }

        $task = Task::where('task_id', $request->task_id)->where('user_id', $user->user_id)->first();
        if (!$task) {
            return response()->json(['error' => 'タスクが見つかりません'], 404);
        }

        $query = TaskRecord::where('task_id', $request->task_id);
        if ($request->has('record_date')) {
            $query->where('record_date', $request->record_date);
        }

        $records = $query->orderBy('record_date', 'desc')->get();

        return response()->json($records);
    }

    /**
     * @route POST /api/task_records
     * @desc 新規記録作成
     */
    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'task_id' => 'required|integer|exists:tasks,task_id',
            'record_date' => 'required|date_format:Y-m-d',
            'content' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 400);
        }

        $task = Task::where('task_id', $request->task_id)->where('user_id', $user->user_id)->first();
        if (!$task) {
            return response()->json(['error' => 'タスクが見つかりません'], 404);
        }

        // 同じtask_id + record_dateは一意なので既に存在するとエラー返す
        if (TaskRecord::where('task_id', $request->task_id)->where('record_date', $request->record_date)->exists()) {
            return response()->json(['error' => '同じタスクと日付の記録が既に存在します'], 409);
        }

        $taskRecord = new TaskRecord();
        $taskRecord->task_id = $request->task_id;
        $taskRecord->record_date = $request->record_date;
        $taskRecord->content = $request->content ?? null;
        $taskRecord->save();

        return response()->json(['record_id' => $taskRecord->record_id, 'message' => '登録成功']);
    }

    /**
     * @route PUT /api/task_records/{record_id}
     * @desc 記録更新
     */
    public function update(Request $request, $record_id)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $taskRecord = TaskRecord::find($record_id);
        if (!$taskRecord) {
            return response()->json(['error' => '記録が見つかりません'], 404);
        }

        $task = Task::where('task_id', $taskRecord->task_id)->where('user_id', $user->user_id)->first();
        if (!$task) {
            return response()->json(['error' => '操作権限がありません'], 403);
        }

        $validator = Validator::make($request->all(), [
            'record_date' => 'required|date_format:Y-m-d',
            'content' => 'nullable|string',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 400);
        }

        // 重複チェック（同じtask_idとrecord_dateが他のレコードに存在しないか）
        if (TaskRecord::where('task_id', $taskRecord->task_id)
            ->where('record_date', $request->record_date)
            ->where('record_id', '!=', $record_id)
            ->exists()) {
            return response()->json(['error' => '同じタスクと日付の記録が既に存在します'], 409);
        }

        $taskRecord->record_date = $request->record_date;
        $taskRecord->content = $request->content ?? null;
        $taskRecord->save();

        return response()->json(['message' => '更新成功']);
    }

    /**
     * @route DELETE /api/task_records/{record_id}
     * @desc 記録削除
     */
    public function destroy($record_id)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $taskRecord = TaskRecord::find($record_id);
        if (!$taskRecord) {
            return response()->json(['error' => '記録が見つかりません'], 404);
        }

        $task = Task::where('task_id', $taskRecord->task_id)->where('user_id', $user->user_id)->first();
        if (!$task) {
            return response()->json(['error' => '操作権限がありません'], 403);
        }

        try {
            $taskRecord->delete();
            return response()->json(['message' => '削除成功']);
        } catch (\Exception $e) {
            return response()->json(['error' => '削除処理中にエラーが発生しました'], 500);
        }
    }
}