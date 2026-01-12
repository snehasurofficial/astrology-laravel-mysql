<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\User;

class RattiCarat extends Model
{
    public function category_name()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function created_by_name()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updated_by_name()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
