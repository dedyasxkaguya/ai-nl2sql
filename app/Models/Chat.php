<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Chat extends Model
{
    /** @use HasFactory<\Database\Factories\ChatFactory> */
    use HasFactory;

    protected $appends = ['data','status'];

    protected $casts = ['data'=>'array'];

    public function chatgroup(){
        return $this->belongsTo(chatgroup::class);
    }

    public function getDataAttribute(){
        return DB::select($this->query);
    }
    public function getStatusAttribute(){
        return true;
    }
    // public function users(){
    //     return $this->belongsTo(User::class);
    // }
}
