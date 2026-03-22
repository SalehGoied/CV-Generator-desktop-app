<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Cv extends Model
{
    protected $fillable = [
        'uuid',
        'title',
        'template',
        'full_name',
        'email',
        'phone',
        'address',
        'summary',
        'linkedin',
        'github',
        'website',
        'skills',
    ];

    protected static function booted(): void
    {
        static::creating(function (Cv $cv): void {
            if ($cv->uuid === null || $cv->uuid === '') {
                $cv->uuid = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'uuid';
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'skills' => 'array',
        ];
    }

    public function experiences(): HasMany
    {
        return $this->hasMany(CvExperience::class)->orderBy('sort_order');
    }

    public function educationRows(): HasMany
    {
        return $this->hasMany(CvEducation::class)->orderBy('sort_order');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(CvProject::class)->orderBy('sort_order');
    }

    public function otherSections(): HasMany
    {
        return $this->hasMany(CvOtherSection::class)->orderBy('sort_order');
    }

    /**
     * @return list<string>
     */
    public function skillList(): array
    {
        $skills = $this->skills;

        return is_array($skills) ? array_values(array_filter($skills, fn ($s) => is_string($s) && trim($s) !== '')) : [];
    }
}
