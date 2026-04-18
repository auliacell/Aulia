<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'unique_code',
        'name',
        'email',
        'phone',
        'total_points',
    ];

    public static function generateCode()
    {
        $date = now()->format('dmY');
        $count = self::whereDate('created_at', now()->toDateString())->count() + 1;
        return $date . str_pad($count, 3, '0', STR_PAD_LEFT);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }

    public function redemptions(): HasMany
    {
        return $this->hasMany(Redemption::class);
    }
}
