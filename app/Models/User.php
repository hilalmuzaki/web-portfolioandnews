<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'username',
        'name',
        'email',
        'role',
        'password',
    ];

    public function programmingPortfolios()
    {
        return $this->hasMany(ProgrammingPortfolio::class);
    }

    public function techArticles()
    {
        return $this->hasMany(TechArticle::class);
    }

    public function services()
    {
        return $this->hasMany(service::class);
    }

    public function ppProjectTypes()
    {
        return $this->hasMany(ppProjectType::class);
    }

    public function ppCategories()
    {
        return $this->hasMany(ppCategory::class);
    }

    public function taTopics()
    {
        return $this->hasMany(taTopic::class);
    }

    public function spProjectTypes()
    {
        return $this->hasMany(spProjectType::class);
    }

    public function spCategories()
    {
        return $this->hasMany(spCategory::class);
    }

    public function spFrame()
    {
        return $this->hasMany(spFrame::class);
    }

    public function saSportsType()
    {
        return $this->hasMany(saSportsType::class);
    }

    public function saFootballCategories()
    {
        return $this->hasMany(saFootballCategory::class);
    }

    public function saBasketballCategories()
    {
        return $this->hasMany(saBasketballCategory::class);
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
