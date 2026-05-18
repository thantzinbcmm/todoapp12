// database/migrations/2024_06_01_000005_create_task_records_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTaskRecordsTable extends Migration
{
    public function up()
    {
        Schema::create('task_records', function (Blueprint $table) {
            $table->increments('record_id');
            $table->unsignedInteger('task_id');
            $table->date('record_date');
            $table->text('content')->nullable();
            $table->timestamps();

            $table->foreign('task_id')->references('task_id')->on('tasks')->onDelete('cascade');
            $table->unique(['task_id', 'record_date']); // enforce unique per task/date
        });
    }

    public function down()
    {
        Schema::dropIfExists('task_records');
    }
}