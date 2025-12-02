<?php

namespace Kanban\Infrastructure\Boards;
use Illuminate\Database\Eloquent\Model;
use Kanban\Infrastructure\Tasks\TaskModel;

class ColumnModel extends Model
{
    protected $table = 'columns';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $guarded = [];

    public function board()
    {
        return $this->belongsTo(BoardModel::class, 'board_id');
    }

    public function tasks()
    {
        return $this->hasMany(TaskModel::class, 'column_id');
    }
}
