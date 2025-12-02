<?php

namespace Kanban\Infrastructure\Boards;

use Illuminate\Database\Eloquent\Model;

class BoardModel extends Model
{
    protected $table = 'boards';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $guarded = [];

    public function columns()
    {
        return $this->hasMany(ColumnModel::class, 'board_id');
    }
}
