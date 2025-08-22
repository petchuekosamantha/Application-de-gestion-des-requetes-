<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserHistory extends Model
{
    protected $table = "user_history";
    
    protected $fillable = [
        "user_id"
    ];
    public function user(): BelongsTo
    {
        return $this->belongsTo(User:: class);
    }
    public static function getPaginated(int $perPage=10){
        return self::with('user')
        ->orderBy('created_at' , 'desc')
        ->paginate($perPage);
    }
}
