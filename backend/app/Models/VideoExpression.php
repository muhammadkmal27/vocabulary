<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class VideoExpression extends Model
{
    use HasUuids;

    protected $fillable = [
        'video_id',
        'category',
        'term',
        'meaning',
        'example',
        'example_highlight',
        'example_translation',
        'example_translation_highlight',
        'order',
    ];

    protected function casts(): array
    {
        return [
            'order' => 'integer',
        ];
    }

    public function video()
    {
        return $this->belongsTo(YoutubeVideo::class, 'video_id');
    }
}
