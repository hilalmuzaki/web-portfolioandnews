<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ppProjectType extends Model
{
    use HasFactory;
    
    protected $fillable = ['name', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function programmingPortfolios()
    {
        return $this->hasMany(ProgrammingPortfolio::class);
    }
}
