<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reward extends Model
{
    protected $fillable = [
        'name',
        'description',
        'points_required',
        'stock',
        'image',
    ];

    public function redemptions(): HasMany
    {
        return $this->hasMany(Redemption::class);
    }
}
