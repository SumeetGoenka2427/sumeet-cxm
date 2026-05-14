<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterCategory extends Model
{
    //
    protected $fillable = ['name', 'is_active'];
    public function subCategories()
    {
        return $this->hasMany(ModelCategory::class, 'parent_id', 'id');
    }
}
