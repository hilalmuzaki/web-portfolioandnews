<?php

namespace App\Models;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TechArticle extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = ['title', 'slug', 'ta_topics_id', 'thumbnail', 'srcThumbnail', 'content1', 'content2', 'content3', 'user_id'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

    public function taTopic()
    {
        return $this->belongsTo(taTopic::class, 'ta_topics_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::deleting(function (TechArticle $techArticle) {
            if ($techArticle->thumbnail) {
                Storage::disk('public')->delete($techArticle->thumbnail);
            }

            $trixContent = $techArticle->content1 . $techArticle->content2 . $techArticle->content3;
            preg_match_all('/<action-text-attachment[^>]+url="([^"]+)"/i', $trixContent, $trixMatches);
            preg_match_all('/<img[^>]+src="([^"]+)"/i', $trixContent, $imgMatches);
            $attachments = array_merge($trixMatches[1] ?? [], $imgMatches[1] ?? []);

            foreach ($attachments as $url) {
                if (Str::startsWith($url, asset('storage'))) {
                    $path = parse_url($url, PHP_URL_PATH);
                    $filePath = Str::replaceFirst('/storage/', '', $path);
                    if (Storage::disk('public')->exists($filePath)) {
                        Storage::disk('public')->delete($filePath);
                    }
                }
            }
        });
    }
}
