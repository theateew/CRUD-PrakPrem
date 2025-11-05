<?php

namespace App\Models;

use GuzzleHttp\Psr7\Response;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'body',
        'is_approved',
        'user_id',
    ];

    /**
     * write code on method
     * 
     * @return response()
     */

    function user()
    {
        return $this->belongsTo(User::class);
    }

};
