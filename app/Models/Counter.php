<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Counter extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'address'];

    /**
     * Get users for this counter
     */
    public function users()
    {
        return $this->hasMany(User::class);
    }
}
