<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\Category;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'category_id',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}