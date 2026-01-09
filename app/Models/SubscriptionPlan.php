<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class SubscriptionPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'duration_months',
        'price',
        'discount_percentage',
        'features',
        'is_popular',
        'is_active'
    ];

    protected $casts = [
        'is_popular' => 'boolean',
        'is_active' => 'boolean',
        'price' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'features' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $plan): void {
            if (!filled($plan->slug) && filled($plan->name)) {
                $plan->slug = static::generateUniqueSlug($plan->name);
            }
        });

        static::updating(function (self $plan): void {
            if (!filled($plan->slug) && filled($plan->name)) {
                $plan->slug = static::generateUniqueSlug($plan->name, $plan->id);
            }
        });
    }

    protected static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        if ($base === '') {
            $base = 'plan';
        }

        $slug = $base;
        $suffix = 1;

        while (static::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $suffix++;
            $slug = $base . '-' . $suffix;
        }

        return $slug;
    }

    public function getDescriptionAttribute(): string
    {
        return '';
    }

    // Calculate final price
    public function getFinalPriceAttribute()
    {
        $discount = $this->price * ($this->discount_percentage / 100);
        return $this->price - $discount;
    }

    // Get duration in days
    public function getDurationDaysAttribute()
    {
        return $this->duration_months * 30;
    }

    // Relationships
    public function memberships()
    {
        return $this->hasMany(Membership::class);
    }

    public function activeMemberships()
    {
        return $this->memberships()->where('status', 'active');
    }

    // Check if plan has active memberships
    public function hasActiveMemberships()
    {
        return $this->activeMemberships()->count() > 0;
    }
}
