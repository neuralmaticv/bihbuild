<?php

namespace App\Models;

use App\Models\User;
use App\Models\ProjectCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;
    
    public function categories()
    {
        return $this->belongsToMany(ProjectCategory::class, 'project_category');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_project');
    }
}
