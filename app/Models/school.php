<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class school extends Model
{
    protected $fillable = [

    ];
    public function user(){
       return $this->belongsTo(User::class,'school_user');
    }
    public function deparments(){
       return $this->hasMany(department::class);
    }
    public function destnation(){
        return $this->through('deparments')->has('desicnation');
    }
}
