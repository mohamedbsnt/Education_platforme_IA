<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Affiche l'espace d'apprentissage personnel de l'utilisateur.
     */
    public function index(): View
    {
        // Données simulées pour l'espace "Mes Cours"
        $enrolledCourses = [
            [
                'id' => 101,
                'title' => 'Introduction à la Programmation Linéaire',
                'instructor' => 'Pr. Ahmed B.',
                'progress' => 75,
                'image' => 'https://images.unsplash.com/photo-1509228468518-180dd4864904?q=80&w=800',
                'lessons_count' => 12,
                'completed_count' => 9,
                'slug' => 'introduction-programmation-lineaire-simplex'
            ],
            [
                'id' => 202,
                'title' => 'Machine Learning de A à Z',
                'instructor' => 'Sofia M.',
                'progress' => 30,
                'image' => 'https://images.unsplash.com/photo-1527477396000-e2cb862f6fc2?q=80&w=800',
                'lessons_count' => 45,
                'completed_count' => 14,
                'slug' => 'comprendre-random-forests-1h'
            ]
        ];

        // Données simulées pour "Mes Outils & Templates"
        $myTools = [
            [
                'title' => 'Planificateur Excel Académique',
                'type' => 'Excel / Spreadsheet',
                'date' => '02 Avril 2026',
                'icon' => 'chart-bar'
            ],
            [
                'title' => 'Templates Pack : Pitch Deck Étudiant',
                'type' => 'PowerPoint / Canva',
                'date' => '28 Mars 2026',
                'icon' => 'presentation-chart-bar'
            ]
        ];

        // Statistiques globales
        $stats = [
            'hours_learned' => 14.5,
            'courses_completed' => 3,
            'skills_acquired' => 8
        ];

        return view('pages.dashboard', compact('enrolledCourses', 'myTools', 'stats'));
    }
}
