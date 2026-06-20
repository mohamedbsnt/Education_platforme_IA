<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class VideoAudioController extends Controller
{
    public function index(Request $request): View
    {
        // Données mockées pour les Crash Courses (16:9)
        $crashCourses = [
            [
                'title' => 'Maîtriser Excel en 45 min',
                'author' => 'Jean-Luc D.',
                'image' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=800',
                'preview_video' => 'https://assets.mixkit.co/videos/preview/mixkit-software-developer-working-on-his-laptop-34440-large.mp4',
                'price' => '14.99 €',
                'duration' => '45 min',
                'profile' => 'pros'
            ],
            [
                'title' => 'Introduction rapide à Flutter',
                'author' => 'Sarah M.',
                'image' => 'https://images.unsplash.com/photo-1551650975-87deedd944c3?q=80&w=800',
                'preview_video' => 'https://assets.mixkit.co/videos/preview/mixkit-hands-of-a-man-working-on-a-computer-4352-large.mp4',
                'price' => '19.99 €',
                'duration' => '1h 15',
                'profile' => 'pros'
            ],
            [
                'title' => 'Python pour les Débutants',
                'author' => 'Alan T.',
                'image' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?q=80&w=800',
                'preview_video' => 'https://assets.mixkit.co/videos/preview/mixkit-close-up-of-a-computer-screen-with-code-22849-large.mp4',
                'price' => 'Gratuit',
                'duration' => '30 min',
                'profile' => 'students'
            ],
            [
                'title' => 'Apprendre l\'alphabet en chanson',
                'author' => 'Marie P.',
                'image' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?q=80&w=800',
                'preview_video' => 'https://assets.mixkit.co/videos/preview/mixkit-children-playing-together-in-a-classroom-34433-large.mp4',
                'price' => '4.99 €',
                'duration' => '15 min',
                'profile' => 'kids'
            ],
        ];

        // Données mockées pour les Podcasts (1:1)
        $podcasts = [
            [
                'title' => 'L\'Art du Management',
                'author' => 'Jean Dupont',
                'image' => 'https://images.unsplash.com/photo-1478737270239-2fccd2c7fd14?q=80&w=800',
                'preview_audio' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3',
                'price' => '12.99 €',
                'duration' => '3h 15',
                'profile' => 'pros'
            ],
            [
                'title' => 'Histoire de l\'Empire Romain',
                'author' => 'Pr. Marc L.',
                'image' => 'https://images.unsplash.com/photo-1552823861-12ec828a2a88?q=80&w=800',
                'preview_audio' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-2.mp3',
                'price' => '15.00 €',
                'duration' => '5h 00',
                'profile' => 'students'
            ],
            [
                'title' => 'Les bases de la Data Science',
                'author' => 'Dr. Sophie K.',
                'image' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=800',
                'preview_audio' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-3.mp3',
                'price' => '9.99 €',
                'duration' => '2h 20',
                'profile' => 'pros'
            ],
            [
                'title' => 'Comptines du soir',
                'author' => 'Lullaby Studio',
                'image' => 'https://images.unsplash.com/photo-1519340241574-2e293309a4d8?q=80&w=800',
                'preview_audio' => 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-4.mp3',
                'price' => 'Gratuit',
                'duration' => '1h 10',
                'profile' => 'kids'
            ],
        ];

        // Masterclasses (Portrait)
        $masterclasses = [
            [
                'title' => 'Le Futur de l\'IA',
                'author' => 'Elon & Crew',
                'image' => 'https://images.unsplash.com/photo-1591453089816-0fbb971b454c?q=80&w=800',
                'price' => '59 €',
                'duration' => '4h',
                'profile' => 'pros'
            ],
            [
                'title' => 'Deep Learning Avancé',
                'author' => 'Dr. Yann L.',
                'image' => 'https://images.unsplash.com/photo-1507146426996-ef05306b995a?q=80&w=800',
                'price' => '89 €',
                'duration' => '12h',
                'profile' => 'pros'
            ],
            [
                'title' => 'Réussir son Grand Oral',
                'author' => 'Jean-Michel B.',
                'image' => 'https://images.unsplash.com/photo-1523240715632-d984bb4b9749?q=80&w=800',
                'price' => '19 €',
                'duration' => '2h',
                'profile' => 'students'
            ],
        ];

        // --- NOUVELLES DONNÉES ---
        $trending = [
            [
                'title' => 'Prompt Engineering 101',
                'type' => 'vidéo',
                'views' => '12k',
                'image' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?q=80&w=800',
                'price' => 'Gratuit',
                'profile' => 'pros'
            ],
            [
                'title' => 'Méditation pour Étudiants',
                'type' => 'audio',
                'views' => '8.5k',
                'image' => 'https://images.unsplash.com/photo-1506126613408-eca07ce68773?q=80&w=800',
                'price' => 'Gratuit',
                'profile' => 'students'
            ],
            [
                'title' => 'Dessiner ses héros',
                'type' => 'vidéo',
                'views' => '25k',
                'image' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?q=80&w=800',
                'price' => '9.99 €',
                'profile' => 'kids'
            ],
        ];

        $replays = [
            [
                'title' => 'Webinaire : Automatisation No-Code 2026',
                'date' => 'Hier',
                'duration' => '1h 45',
                'image' => 'https://images.unsplash.com/photo-1588196749597-9ff075ee6b5b?q=80&w=800',
                'profile' => 'pros'
            ],
            [
                'title' => 'Q&A : Préparer les concours prépa',
                'date' => '3 jours ago',
                'duration' => '2h 10',
                'image' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=800',
                'profile' => 'students'
            ],
        ];

        $topCreators = [
            [
                'name' => 'Jean-Luc D.',
                'specialty' => 'Expert Excel & Data',
                'avatar' => 'https://randomuser.me/api/portraits/men/32.jpg',
                'sales' => '1.2k ventes'
            ],
            [
                'name' => 'Marie P.',
                'specialty' => 'Éveil Créatif',
                'avatar' => 'https://randomuser.me/api/portraits/women/44.jpg',
                'sales' => '850 ventes'
            ],
            [
                'name' => 'Alan T.',
                'specialty' => 'Fullstack Dev',
                'avatar' => 'https://randomuser.me/api/portraits/men/45.jpg',
                'sales' => '3.1k ventes'
            ],
        ];

        return view('pages.video-audio-hub', compact(
            'crashCourses', 
            'podcasts', 
            'masterclasses', 
            'trending', 
            'replays', 
            'topCreators'
        ));
    }
}
