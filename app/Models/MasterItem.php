<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    public function categoryItems()
    {
        return $this->belongsToMany(
            CategoryItem::class,
            'category_items_master_items',
            'master_item_id',
            'category_item_id'
        );
    }
}
