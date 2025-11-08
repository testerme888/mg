<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupportMessage extends Model
{
    use HasFactory;

    protected $table = 'SupportMessage';

    protected $fillable = [
        'user_id',
        'message',
        'file_path',
        'status' => 'pending',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
