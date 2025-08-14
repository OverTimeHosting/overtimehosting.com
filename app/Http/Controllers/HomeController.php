<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\TeamMember;
use App\Models\HomepageSettings;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch homepage settings or create default values
        $settings = HomepageSettings::firstOrCreate([], [
            'show_team_members_section' => false,
        ]);

        // Only fetch team members if the section is enabled
        $teamMembers = $settings->show_team_members_section ? TeamMember::all() : collect();

        // Fetch news (optional, based on your Livewire setup)
        $news = $settings->show_news_section ? News::latest()->take(5)->get() : collect();

        return view('main', compact('news', 'teamMembers', 'settings'));
    }
}
