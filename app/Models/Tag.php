// app/Models/Tag.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $primaryKey = 'tag_id';

    protected $fillable = [
        'tag_name',
    ];

    public $timestamps = true;
    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    public function tasks()
    {
        return $this->belongsToMany(
            Task::class,
            'task_tags',
            'tag_id',
            'task_id',
            'tag_id',
            'task_id'
        );
    }
}