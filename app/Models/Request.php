<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class Request extends Model
{
    use HasFactory;

    protected $fillable = [
       'user_id',
        'description',
        'status'
    ];

   public function user()
{
    return $this->belongsTo(User::class);
}
public function application()
{
    return $this->belongsTo(Application::class);
}
public function messages ()
{
     return $this->hasMany(Message::class);
 } 
}
