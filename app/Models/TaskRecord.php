// app/Models/TaskRecord.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskRecord extends Model
{
    protected $primaryKey = 'record_id';

    protected $fillable = [
        'task_id',
        'record_date',
        'content',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    protected $dates = ['record_date'];

    public function task()
    {
        return $this->belongsTo(Task::class, 'task_id', 'task_id');
    }
}