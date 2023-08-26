<?php

namespace App\Models;

use App\Models\User;
use App\Models\ProjectCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;
    
    public function category()
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'user_project');
    }

    public function getFinalYear() {
        if ($this->end_date) {
            return Carbon::parse($this->end_date)->year;
        }
        
        return null;
    }
}
