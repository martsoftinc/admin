<?php
// app/Models/Campaign.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Campaign extends Model
{
    use HasFactory;

    protected $table = 'campaigns'; // Explicitly set table name
    protected $primaryKey = 'campaign_id'; // If your primary key is 'campaign_id'

    protected $fillable = [
        'campaign_name', 
        'landing_page',
        'final_url',
        'end_date',
        'gender',
        'referrer',
        'daily_budget',
        'age_group',
        'cpc',
        'user_id',
        'adgroup_id',
        'status'
    ];

    /**
     * Define relationship with user (if you have a User model)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Scope for active campaigns
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for paused campaigns
     */
    public function scopePaused($query)
    {
        return $query->where('status', 'paused');
    }

    /**
     * Scope for rejected campaigns
     */
    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    /**
     * Scope for under review campaigns
     */
    public function scopeUnderReview($query)
    {
        return $query->where('status', 'under_review');
    }
}