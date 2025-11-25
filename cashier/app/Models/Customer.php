<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'points',
        'total_spent',
        'membership_level',
        'is_active',
    ];

    protected $casts = [
        'points' => 'integer',
        'total_spent' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function getMembershipBadgeAttribute()
    {
        $badges = [
            'regular' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Regular</span>',
            'silver' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-700">Silver</span>',
            'gold' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">Gold</span>',
            'platinum' => '<span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">Platinum</span>',
        ];

        return $badges[$this->membership_level] ?? $badges['regular'];
    }

    public function updateMembershipLevel()
    {
        $spent = $this->total_spent;
        
        if ($spent >= 10000000) {
            $this->membership_level = 'platinum';
        } elseif ($spent >= 5000000) {
            $this->membership_level = 'gold';
        } elseif ($spent >= 1000000) {
            $this->membership_level = 'silver';
        } else {
            $this->membership_level = 'regular';
        }
        
        $this->save();
    }

    public function addPoints($points)
    {
        $this->points += $points;
        $this->save();
    }

    public function redeemPoints($points)
    {
        if ($this->points >= $points) {
            $this->points -= $points;
            $this->save();
            return true;
        }
        return false;
    }
}
