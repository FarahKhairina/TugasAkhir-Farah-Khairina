<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PasswordResetToken extends Model
{
    protected $table = 'password_reset_tokens';
    
    // Set the primary key to 'email' since the table doesn't have an 'id' column
    protected $primaryKey = 'email';
    
    // Disable auto-incrementing since email is not auto-increment
    public $incrementing = false;
    
    // Set the key type to string since email is a string
    protected $keyType = 'string';

    protected $fillable = [
        'email',
        'token',
        'reset_code',
        'created_at'
    ];

    public $timestamps = false;
}
