<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Ad extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'description',
        'image_url',
        'image',
        'link_url',
        'link',
        'button_text',
        'placement',
        'size',
        'is_active',
        'status',
        'display_order',
        'click_count',
        'view_count',
        'views',
        'clicks',
        'cost_per_click',
        'cost_per_view',
        'starts_at',
        'ends_at',
        'start_date',
        'end_date',
        'advertiser_name',
        'advertiser_email',
        'advertiser_phone',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'start_date' => 'date',
        'end_date' => 'date',
        'cost_per_click' => 'decimal:2',
        'cost_per_view' => 'decimal:2',
    ];

    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return Storage::url($this->image);
        } elseif (isset($this->attributes['image_url']) && $this->attributes['image_url']) {
            return $this->attributes['image_url'];
        }
        return null;
    }

    public function isActive()
    {
        if ($this->status) {
            return $this->status === 'active';
        }
        return $this->is_active === true;
    }

    public function isPending()
    {
        if ($this->status) {
            return $this->status === 'pending';
        }
        return $this->is_active === false;
    }

    public function isInactive()
    {
        if ($this->status) {
            return $this->status === 'inactive';
        }
        return $this->is_active === false;
    }

    public function isExpired()
    {
        return $this->end_date && $this->end_date->isPast();
    }

    public function scopeActive($query)
    {
        return $query->where(function($q) {
            $q->where('status', 'active')
              ->orWhere('is_active', true);
        });
    }

    public function scopePending($query)
    {
        return $query->where(function($q) {
            $q->where('status', 'pending')
              ->orWhere('is_active', false);
        });
    }

    public function scopeByPlacement($query, $placement)
    {
        return $query->where('placement', $placement);
    }

    public function scopeBySize($query, $size)
    {
        return $query->where('size', $size);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order', 'asc')->orderBy('created_at', 'desc');
    }
}