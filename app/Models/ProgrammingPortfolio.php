<?php

namespace App\Models;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ProgrammingPortfolio extends Model
{
    use HasFactory, Sluggable;

    protected $fillable = ['title', 'slug', 'pp_project_types_id', 'pp_categories_id', 'thumbnail', 'description', 'user_id'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title',
                'onUpdate' => false
            ]
        ];
    }

    public function ppProjectType()
    {
        return $this->belongsTo(ppProjectType::class, 'pp_project_types_id');
    }

    public function ppCategory()
    {
        return $this->belongsTo(ppCategory::class, 'pp_categories_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected static function booted(): void
    {
        static::deleting(function (ProgrammingPortfolio $programmingPortfolio) {
            if ($programmingPortfolio->thumbnail) {
                Storage::disk('public')->delete($programmingPortfolio->thumbnail);
            }

            $trixContent = $programmingPortfolio->description;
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
