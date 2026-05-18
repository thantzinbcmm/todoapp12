// app/Models/Task.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $primaryKey = 'task_id';

    protected $fillable = [
        'user_id',
        'task_name',
        'category_id',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function tags()
    {
        return $this->belongsToMany(
            Tag::class,
            'task_tags',
            'task_id',
            'tag_id',
            'task_id',
            'tag_id'
        );
    }

    public function taskRecords()
    {
        return $this->hasMany(TaskRecord::class, 'task_id', 'task_id');
    }
}