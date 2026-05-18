// app/Http/Controllers/Api/TaskController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Tag;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * @route GET /api/tasks
     * @desc ログインユーザーのタスク一覧取得
     */
    public function index(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $tasks = Task::with('tags')
            ->where('user_id', $user->user_id)
            ->get(['task_id', 'task_name', 'category_id']);

        $result = $tasks->map(function ($task) {
            return [
                'task_id' => $task->task_id,
                'task_name' => $task->task_name,
                'category_id' => $task->category_id,
                'tags' => $task->tags->map(function ($tag) {
                    return ['tag_id' => $tag->tag_id, 'tag_name' => $tag->tag_name];
                }),
            ];
        });

        return response()->json($result);
    }

    /**
     * @route POST /api/tasks
     * @desc タスク登録
     */
    public function store(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $validator = Validator::make($request->all(), [
            'task_name' => 'required|string|max:255',
            'category_id' => 'nullable|integer|exists:categories,category_id',
            'tag_ids' => 'array',
            'tag_ids.*' => 'integer|exists:tags,tag_id',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 400);
        }

        DB::beginTransaction();
        try {
            $task = Task::create([
                'user_id' => $user->user_id,
                'task_name' => $request->task_name,
                'category_id' => $request->category_id ?? null,
            ]);
            if ($request->has('tag_ids')) {
                $task->tags()->sync($request->tag_ids);
            }
            DB::commit();
            return response()->json(['task_id' => $task->task_id, 'message' => '登録成功']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => '登録処理中にエラーが発生しました'], 500);
        }
    }

    /**
     * @route PUT /api/tasks/{task_id}
     * @desc タスク更新
     */
    public function update(Request $request, $task_id)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $task = Task::where('task_id', $task_id)->where('user_id', $user->user_id)->first();
        if (!$task) {
            return response()->json(['error' => 'タスクが見つかりません'], 404);
        }

        $validator = Validator::make($request->all(), [
            'task_name' => 'required|string|max:255',
            'category_id' => 'nullable|integer|exists:categories,category_id',
            'tag_ids' => 'array',
            'tag_ids.*' => 'integer|exists:tags,tag_id',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 400);
        }

        DB::beginTransaction();
        try {
            $task->task_name = $request->task_name;
            $task->category_id = $request->category_id ?? null;
            $task->save();

            if ($request->has('tag_ids')) {
                $task->tags()->sync($request->tag_ids);
            } else {
                $task->tags()->detach();
            }

            DB::commit();
            return response()->json(['message' => '更新成功']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => '更新処理中にエラーが発生しました'], 500);
        }
    }

    /**
     * @route DELETE /api/tasks/{task_id}
     * @desc タスク削除
     */
    public function destroy($task_id)
    {
        /** @var \App\Models\User $user */
        $user = auth()->user();

        $task = Task::where('task_id', $task_id)->where('user_id', $user->user_id)->first();
        if (!$task) {
            return response()->json(['error' => 'タスクが見つかりません'], 404);
        }

        try {
            $task->tags()->detach();
            $task->delete();
            return response()->json(['message' => '削除成功']);
        } catch (\Exception $e) {
            return response()->json(['error' => '削除処理中にエラーが発生しました'], 500);
        }
    }
}