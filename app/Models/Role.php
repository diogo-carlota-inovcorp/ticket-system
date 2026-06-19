<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /**
     * Get all contacts for this role
     */
    public function contacts(): HasMany
    {
        return $this->hasMany(Contact::class);
    }
}
