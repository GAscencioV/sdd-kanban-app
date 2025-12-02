<?php

namespace Kanban\Infrastructure\Tasks;

use Illuminate\Database\Eloquent\Model;
use Kanban\Infrastructure\Boards\ColumnModel;

class TaskModel extends Model
{
    protected $table = 'tasks';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $guarded = [];

    public function column()
    {
        return $this->belongsTo(ColumnModel::class, 'column_id');
    }
}
