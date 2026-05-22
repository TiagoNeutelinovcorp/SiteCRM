<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Tenant extends Model
{
    protected $fillable = ['name', 'slug'];

    public static function booted(): void
    {
        static::creating(function (Tenant $tenant): void {
            if (empty($tenant->slug)) {
                $tenant->slug = Str::slug($tenant->name).'-'.Str::random(6);
            }
        });

        static::created(function (Tenant $tenant): void {
            app(\App\Services\DealStageService::class)->seedDefaultsForTenant($tenant);
        });
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
