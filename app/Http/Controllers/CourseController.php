<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Affiche l'espace d'apprentissage (liste des leçons du module actuel).
     */
    public function learn($slug)
    {
        // Données statiques de démo pour le cours Random Forest
        $course = [
            'id' => 201,
            'title' => 'Comprendre les Random Forests en 1h',
            'slug' => 'comprendre-random-forests-1h',
            'current_module' => [
                'title' => 'Module 1 : L\'algorithme Random Forest',
                'description' => 'À la fin de ce projet, vous serez capable de construire un modèle Random Forest pour classifier des données complexes. Vous apprendrez à gérer les arbres de décision, optimiser les hyperparamètres et évaluer les performances de votre modèle.',
                'stats' => [
                    'videos' => '45 min de vidéos',
                    'quizzes' => '1 Quiz noté'
                ],
                'lessons' => [
                    [
                        'id' => 1,
                        'title' => 'Aperçu du projet et théorie',
                        'type' => 'reading', // 📄
                        'duration' => '10 min',
                        'status' => 'next', // Indique que c'est l'étape suivante
                    ],
                    [
                        'id' => 2,
                        'title' => 'Introduction aux Random Forests',
                        'type' => 'video', // 🎬
                        'duration' => '15 min',
                        'status' => 'locked',
                    ],
                    [
                        'id' => 3,
                        'title' => 'Implémentation avec Scikit-Learn',
                        'type' => 'video', // 🎬
                        'duration' => '35 min',
                        'status' => 'locked',
                    ],
                    [
                        'id' => 4,
                        'title' => 'Projet pratique : Design Digital',
                        'type' => 'lab', // 🧪
                        'duration' => '1h',
                        'status' => 'locked',
                    ],
                    [
                        'id' => 5,
                        'title' => 'Testez vos connaissances sur l\'algorithme',
                        'type' => 'quiz', // 📝
                        'duration' => '20 min',
                        'status' => 'locked',
                        'deadline' => 'À rendre avant 23:59',
                    ],
                ]
            ],
            'sidebar' => [
                ['label' => 'Matériel de cours', 'active' => true, 'icon' => 'book'],
                ['label' => 'Notes', 'active' => false, 'icon' => 'pencil'],
                ['label' => 'Forums de discussion', 'active' => false, 'icon' => 'chat'],
                ['label' => 'Messages', 'active' => false, 'icon' => 'mail', 'badge' => 2],
            ]
        ];

        return view('pages.course-learn', compact('course'));
    }

    /**
     * Affiche le lecteur vidéo d'une leçon spécifique.
     */
    public function video($courseSlug, $lessonId)
    {
        $course = [
            'title' => 'Comprendre les Random Forests en 1h',
            'slug' => $courseSlug,
            'lesson' => [
                'id' => $lessonId,
                'title' => 'Implémentation avec Scikit-Learn',
                'video_url' => 'https://www.youtube.com/embed/8Uln45_ddMI', // Demo
                'description' => 'Dans cette leçon, nous allons passer à la pratique en utilisant Python et la bibliothèque Scikit-Learn pour entraîner notre premier modèle Random Forest.',
                'resources' => [
                    ['name' => 'Notebook Jupyter (.ipynb)', 'url' => '#'],
                    ['name' => 'Dataset de test (CSV)', 'url' => '#']
                ]
            ],
            'sidebar' => [
                ['id' => 1, 'title' => 'Théorie & Concepts', 'duration' => '10 min', 'type' => 'video', 'completed' => true],
                ['id' => 2, 'title' => 'Implémentation Scikit-Learn', 'duration' => '35 min', 'type' => 'video', 'current' => true],
                ['id' => 3, 'title' => 'Optimisation des hyperparamètres', 'duration' => '20 min', 'type' => 'video'],
                ['id' => 4, 'title' => 'Quiz Final', 'duration' => '15 min', 'type' => 'quiz'],
            ]
        ];

        return view('pages.course-video', compact('course'));
    }
    
    /**
     * Affiche la page de présentation (Landing Page) d'un cours.
     */
    public function show($slug)
    {
        $courses = [
            'sql-for-data-science' => [
                'title' => 'SQL for Data Science',
                'provider' => 'UC DAVIS',
                'instructor' => 'Sadie St. Lawrence',
                'instructor_title' => 'Lecturer at UC Davis',
                'instructor_img' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400',
                'description' => 'Learn the fundamentals of SQL and how to use it to perform data analysis. This course will cover everything from basic queries to complex joins and aggregations.',
                'level' => 'Beginner',
                'duration' => '14 hours',
                'students' => '1.2M+',
                'rating' => '4.8',
                'reviews_count' => '484k',
                'is_certificate_available' => true,
                'skills' => ['Data Analysis', 'SQL Queries', 'Relational Databases', 'Data Management'],
                'theme' => [
                    'primary' => '#0056D2',
                    'primary_light' => '#eef4ff',
                    'primary_dark' => '#0041a3',
                    'accent' => '#0056D2',
                    'culture' => 'professional',
                    'radius' => '0.75rem',
                ],
                'modules' => [
                    ['title' => 'Getting Started with SQL', 'lessons_count' => 5, 'duration' => '4h', 'description' => 'Understand what SQL is and why it\'s important for data science.', 'lessons' => [['title' => 'Intro', 'type' => 'video', 'duration' => '15m'], ['title' => 'Basics', 'type' => 'video', 'duration' => '20m']]],
                    ['title' => 'Filtering & Sorting', 'lessons_count' => 6, 'duration' => '3h', 'description' => 'Learn how to filter and sort your data.', 'lessons' => []],
                ]
            ],
            'kids-creative-arts' => [
                'title' => 'Introduction to Creative Arts',
                'provider' => 'KIDZ ACADEMY',
                'instructor' => 'Miss Emily',
                'instructor_title' => 'Early Childhood Expert',
                'instructor_img' => 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400',
                'description' => 'A fun and interactive course for kids to explore colors, shapes, and their imagination through art!',
                'level' => 'Preschool',
                'duration' => '5 hours',
                'students' => '45k',
                'rating' => '4.9',
                'reviews_count' => '12k',
                'is_certificate_available' => true,
                'skills' => ['Creativity', 'Color Theory', 'Hand-Eye Coordination', 'Storytelling'],
                'theme' => [
                    'primary' => '#FF6B6B',
                    'primary_light' => '#fff5f5',
                    'primary_dark' => '#e03131',
                    'accent' => '#fcc419',
                    'culture' => 'playful',
                    'radius' => '2rem',
                ],
                'modules' => [
                    ['title' => 'The Magic of Colors', 'lessons_count' => 4, 'duration' => '1h 30m', 'description' => 'Let\'s learn about the rainbow and how to mix colors!', 'lessons' => [['title' => 'Rainbow Song', 'type' => 'video', 'duration' => '10m'], ['title' => 'Mixing Reds & Yellows', 'type' => 'video', 'duration' => '15m']]],
                    ['title' => 'Drawing Your Dreams', 'lessons_count' => 3, 'duration' => '2h', 'description' => 'In this module, we draw our favorite animals.', 'lessons' => []],
                ]
            ],
            'algebra-foundations' => [
                'title' => 'Algebra Foundations & Logic',
                'provider' => 'GLOBAL HIGH',
                'instructor' => 'Dr. Alex Rivera',
                'instructor_title' => 'Mathematics Lead',
                'instructor_img' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400',
                'description' => 'Master the core concepts of Algebra. From variables and equations to functions and graphs, prepare for high school success.',
                'level' => 'Secondary',
                'duration' => '25 hours',
                'students' => '120k',
                'rating' => '4.7',
                'reviews_count' => '15k',
                'is_certificate_available' => true,
                'skills' => ['Algebraic Thinking', 'Problem Solving', 'Linear Equations', 'Graphing'],
                'theme' => [
                    'primary' => '#0ca678',
                    'primary_light' => '#ebfbee',
                    'primary_dark' => '#099268',
                    'accent' => '#12b886',
                    'culture' => 'energetic',
                    'radius' => '0.5rem',
                ],
                'modules' => [
                    ['title' => 'Variables & Expressions', 'lessons_count' => 8, 'duration' => '4h', 'description' => 'Understanding the basic language of algebra.', 'lessons' => [['title' => 'Intro to X', 'type' => 'video', 'duration' => '20m'], ['title' => 'Simplifying Expressions', 'type' => 'video', 'duration' => '30m']]],
                    ['title' => 'Linear Equations', 'lessons_count' => 10, 'duration' => '6h', 'description' => 'Solving for the unknown.', 'lessons' => []],
                ]
            ],
            'molecular-biology' => [
                'title' => 'Advanced Molecular Biology',
                'provider' => 'STANFORD UNIV',
                'instructor' => 'Prof. Herbert Chen',
                'instructor_title' => 'Professor of Bioscience',
                'instructor_img' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=400',
                'description' => 'An in-depth exploration of molecular structures and processes. Ideal for medical students and research aspirants.',
                'level' => 'University',
                'duration' => '40 hours',
                'students' => '85k',
                'rating' => '4.9',
                'reviews_count' => '8k',
                'is_certificate_available' => true,
                'skills' => ['DNA Replication', 'Protein Synthesis', 'Genetic Engineering', 'Cellular Signaling'],
                'theme' => [
                    'primary' => '#c92a2a',
                    'primary_light' => '#fff5f5',
                    'primary_dark' => '#a61e1e',
                    'accent' => '#c92a2a',
                    'culture' => 'academic',
                    'radius' => '0rem',
                ],
                'modules' => [
                    ['title' => 'Genetics & DNA', 'lessons_count' => 12, 'duration' => '10h', 'description' => 'The blueprint of life.', 'lessons' => [['title' => 'Double Helix Structure', 'type' => 'video', 'duration' => '45m'], ['title' => 'Replication Mechanisms', 'type' => 'video', 'duration' => '1h']]],
                    ['title' => 'Thermodynamics of Cells', 'lessons_count' => 8, 'duration' => '8h', 'description' => 'Energy exchange at the molecular level.', 'lessons' => []],
                ]
            ],
        ];

        // Compatibilité avec le slug pro précédent
        if ($slug === 'pro-auto-formation') $slug = 'sql-for-data-science';

        if (!isset($courses[$slug])) {
            abort(404);
        }

        $course = $courses[$slug];
        return view('pages.course-landing', compact('course'));
    }

    /**
     * Affiche une page dédiée au chatbot.
     */
    public function chatbot()
    {
        return view('pages.chatbot-dedicated');
    }
}
