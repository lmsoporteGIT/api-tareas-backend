<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Task extends Model
{
    protected $fillable = [
        'task',
        'completed',
        'user_id',
        'date',
    ];

    protected $casts = [
        'completed' => 'boolean',
        'date' => 'date',
    ];

    // 🔐 Mutator: encripta automáticamente antes de guardar
    public function setTaskAttribute($value)
    {
        $this->attributes['task'] = Crypt::encryptString($value);
    }

    // 🔓 Accessor: desencripta automáticamente al leer
    public function getTaskAttribute($value)
    {
        try {
            return Crypt::decryptString($value);
        } catch (\Exception $e) {
            return '[error al desencriptar]';
        }
    }

    // Relación con usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}