<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = ['name', 'priority', 'sort_order', 'project_id'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
