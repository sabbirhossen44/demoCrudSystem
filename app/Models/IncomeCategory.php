<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomeCategory extends Model
{
    use HasFactory;
    
    protected $primaryKey='in_cate_id';

    //relation between income_categories and users table. here users tabler er primary kew holo id jeta income_categories table re foreign key(in_cate_creator) hisebeb ache. after building relation we get the creator name 

    public function creatorInfo() {
        return $this->belongsTo('App\Models\User','in_cate_creator','id');
    }

    // similary,editor er name taw tule ante hbe

    public function editorInfo() {
        return $this->belongsTo('App\Models\User','in_cate_editor','id');
    }
}
