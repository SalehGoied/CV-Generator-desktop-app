<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CvEducation extends Model
{
    protected $table = 'cv_education';

    protected $fillable = [
        'cv_id',
        'sort_order',
        'degree',
        'school',
        'year',
        'description',
        'links',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'links' => 'array',
        ];
    }

    public function cv(): BelongsTo
    {
        return $this->belongsTo(Cv::class);
    }

    /**
     * @return list<array{label: string, url: string}>
     */
    public function linkList(): array
    {
        $links = $this->links;

        if (! is_array($links)) {
            return [];
        }

        $out = [];

        foreach ($links as $link) {
            if (! is_array($link)) {
                continue;
            }

            $url = trim((string) ($link['url'] ?? ''));
            $label = trim((string) ($link['label'] ?? ''));

            if ($url === '' && $label === '') {
                continue;
            }

            $out[] = [
                'label' => $label !== '' ? $label : $url,
                'url' => $url,
            ];
        }

        return $out;
    }
}
