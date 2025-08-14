<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageSettings extends Model
{
    protected $fillable = ['show_news_section', 'show_team_members_section'];
}
