<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\HasSeo;
use App\Traits\HasTranslations;
use App\Traits\LogsActivity;

class Career extends Model
{
    use HasSeo, HasTranslations, LogsActivity;

    protected $translatable = ['title', 'department', 'description'];
    protected $guarded = [];

    protected $casts = [
        'is_active' => 'boolean',
        'responsibilities' => 'array',
        'requirements' => 'array',
        'nice_to_have' => 'array',
        'benefits' => 'array',
        'required_skills' => 'array',
        'closing_date' => 'datetime',
    ];

    public function setIsActiveAttribute($value)
    {
        $this->attributes['is_active'] = filter_var($value, FILTER_VALIDATE_BOOLEAN) ? 'true' : 'false';
    }

    public function jobApplications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }
}
