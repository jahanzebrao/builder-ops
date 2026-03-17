<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditRequest extends Model
{
    protected $fillable = [
        'website_url', 'email', 'name', 'phone',
        'status', 'health_score', 'issues_found', 'notes'
    ];

    protected $casts = [
        'issues_found' => 'array',
    ];
}