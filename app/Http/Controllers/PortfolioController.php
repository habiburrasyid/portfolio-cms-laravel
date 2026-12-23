<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Profile;
use App\Models\Project;
use App\Models\Skill;

class PortfolioController extends Controller
{
    public function index()
    {
        $profile = Profile::first();

        $projects = Project::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $experiences = Experience::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $skills = Skill::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        // Kelompokkan skills per kategori agar mudah di-loop di Blade
        $skillCategories = $skills->groupBy('category')->map(function ($items, $category) {
            return [
                'category' => $category,
                'items' => $items->values(),
            ];
        })->values();

        // Hitung statistik otomatis dari data di database
        $totalProjects = $projects->count();
        $totalExperiences = $experiences->count();
        $totalSkills = $skills->count();

        return view('portfolio', [
            'profile' => $profile,
            'projects' => $projects,
            'experiences' => $experiences,
            'skillCategories' => $skillCategories,
            'totalProjects' => $totalProjects,
            'totalExperiences' => $totalExperiences,
            'totalSkills' => $totalSkills,
        ]);
    }
}