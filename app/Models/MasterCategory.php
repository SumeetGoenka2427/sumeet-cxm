<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterCategory extends Model
{
    //
    public function subCategories()
    {
        return $this->hasMany(ModelCategory::class, 'parent_id', 'id');
    }
}
