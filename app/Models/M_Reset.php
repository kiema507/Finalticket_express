<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class M_Reset extends Model
{
    protected $table = 'password_reset_tokens';
    
    protected $primaryKey = 'email'; // ✅ On précise que la clé primaire est "email"
    public $incrementing = false;    // ✅ Car "email" n’est pas un entier auto-incrémenté
    protected $keyType = 'string';   // ✅ Et c’est une chaîne (email)

    protected $fillable = ['email', 'token', 'expires_at', 'created_at', 'updated_at'];
    public $timestamps = true;
}
