<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tasks extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'projects_id',
        'priority',
    ];

    //Default Values for form
    protected $attributes = [
        'name' => '',
        'projects_id' => '',
        'priority' => 1,
    ];

    public function projects(): BelongsTo
    {
        return $this->belongsTo(Projects::class);
    }

}
