<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;

class ProductController extends Controller
{
    /**
     * Nombre de produits à afficher par page dans le catalogue.
     */
    const PRODUCTS_PER_PAGE = 20;

    /**
     * Affiche le catalogue complet des produits avec une pagination STANDARD.
     * Cette méthode utilise vos données simulées.
     */
    public function index(Request $request): View
    {
        $allProducts = $this->getProductData();

        // --- LOGIQUE DE RECHERCHE ---
        if ($request->has('search') && $request->search != '') {
            $searchTerm = strtolower($request->search);
            $allProducts = $allProducts->filter(function($product) use ($searchTerm) {
                return str_contains(strtolower($product['title'] ?? ''), $searchTerm) || 
                       str_contains(strtolower($product['category'] ?? ''), $searchTerm);
            });
        }

        // --- LOGIQUE DE TRI (SORTING) ---
        $sort = $request->get('sort', 'default');
        switch ($sort) {
            case 'price_low':
                $allProducts = $allProducts->sortBy(function($p) {
                    return (float) filter_var($p['price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                });
                break;
            case 'price_high':
                $allProducts = $allProducts->sortByDesc(function($p) {
                    return (float) filter_var($p['price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
                });
                break;
            case 'newest':
                $allProducts = $allProducts->sortByDesc('is_new');
                break;
            default:
                // Tri par défaut (ordre original)
                break;
        }

        $paginatedProducts = $this->paginateCollection($allProducts, self::PRODUCTS_PER_PAGE);
        
        $paginatedProducts->appends($request->all());

        return view('products', ['products' => $paginatedProducts]);
    }

    /**
     * Affiche la page d'accueil avec ses différentes sections.
     * CORRECTION : La méthode est maintenant correctement structurée.
     */
    public function showWelcomePage(): View
    {
        // On appelle directement votre méthode qui contient la liste des produits.
        $allProducts = $this->getProductData();
        
        // On prend les 8 premiers produits et on leur ajoute des badges, comme vous l'aviez fait.
        // CORRECTION : La syntaxe de la fonction map a été corrigée.
        $showcaseProducts = $allProducts->take(8)->map(function($product, $index) {
            if ($index === 0) { $product['discount'] = '-30%'; $product['old_price'] = '10.00 €'; }
            if ($index === 1) { $product['is_new'] = true; }
            if ($index === 2) { $product['discount'] = '-50%'; $product['old_price'] = '5.00 €'; }
            return $product;
        });

        // On définit les catégories pour la vue.
        $categories = collect([
            ['name' => 'Activities', 'image_url' => 'https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?q=80&w=2070'],
            ['name' => 'Coloring', 'image_url' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?q=80&w=2071'],
            ['name' => 'Seasonal', 'image_url' => 'https://images.unsplash.com/photo-1509191432712-384833102bad?q=80&w=2069'],
        ] );

        return view('welcome', [
            'showcaseProducts' => $showcaseProducts,
            'categories'       => $categories,
        ]);
    }

    /**
     * Simule la récupération de données. C'est la source de données pour tout le contrôleur.
     * Cette méthode est conservée INTACТЕ, comme vous l'avez demandé.
     */
    private function getProductData(): Collection
    {
        $teacherProducts = [
            [
                'id'          => 1, // Ajout d'un ID pour les liens
                'slug' => 'st-patricks-day-fun-pack',
                'title'       => 'St. Patrick\'s Day Fun Pack',
                'category'    => 'Activités Saisonnières',
                'price'       => 'Gratuit',
                'old_price'   => false,
                'discount'    => false,
                'is_new'      => true,
                'image_url'   => 'https://ecdn.teacherspayteachers.com/cdn-cgi/image/format=avif,quality=70,width=525,height=525,onerror=redirect/thumbitem/St-Patrick-s-Day-Fun-Pack-Free-Printable-Activities-Games-Puzzles-Mazes-13114434-1741562387/750f-13114434-1.jpg',
                'product_url' => 'https://www.teacherspayteachers.com/Product/St-Patricks-Day-Fun-Pack-Free-Printable-Activities-Games-Puzzles-Mazes-13114434',
            ],
            [
                'id'          => 2,

                'slug' => 'alphabet-tracing-worksheets',
                'title'       => 'Alphabet Tracing Worksheets',
                'category'    => 'Écriture',
                'price'       => '4.99 €',
                'old_price'   => '6.99 €',
                'discount'    => '-28%',
                'is_new'      => false,
                'image_url'   => 'https://ecdn.teacherspayteachers.com/cdn-cgi/image/format=avif,quality=70,width=525,height=525,onerror=redirect/thumbitem/Back-to-School-Coloring-Pages-First-Week-Activities-Editable-Name-Grade-S-13987283-1752852811/750f-13987283-1.jpg',
                'product_url' => 'https://www.teacherspayteachers.com/Product/Back-to-School-Coloring-Pages-First-Week-Activities-Editable-Name-Grade-S-13987283',
            ],
            [
                'id'          => 3,
                'slug' => 'groovy-capybara-valentines-day',
                'title' => 'Token Boards - Visual for Positive Behavior (Reward Chart) "I Am Working For"',
                'category'    => 'Special Education',
                'price'       => '$6.95',
                'old_price'   => false,
                'discount'    => false,
                'is_new'      => true,
                'image_url'   => 'https://ecdn.teacherspayteachers.com/cdn-cgi/image/format=avif,quality=70,width=525,height=525,onerror=redirect/thumbitem/Groovy-Capybara-Valentine-s-Day-Cute-Animal-Valentine-for-Classroom-Crafts-15377933-1769403427/750f-15377933-1.jpg',
                'thumbnails'  => [
                    'https://ecdn.teacherspayteachers.com/cdn-cgi/image/format=avif,quality=70,width=525,height=525,onerror=redirect/thumbitem/Groovy-Capybara-Valentine-s-Day-Cute-Animal-Valentine-for-Classroom-Crafts-15377933-1769403427/750f-15377933-1.jpg',
                    'https://images.unsplash.com/photo-1513364776144-60967b0f800f?q=80&w=2071',
                    'https://images.unsplash.com/photo-1509191432712-384833102bad?q=80&w=2069',
                    'https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?q=80&w=2070',
                    'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=800',
                    'https://images.unsplash.com/photo-1502920917128-1aa500764b8a?q=80&w=800'
                ],
                'highlights' => [
                    'Digital downloads' => 'PDF',
                    'Grades' => 'PreK - 9th',
                    'Tags' => 'Graphic Organizers, Homeschool, Life Skills, Special Education, Speech Therapy, Task Cards, Teacher Manuals',
                    'Pages' => '80+'
                ],
                'description' => '<p>Behavior management and motivation are made easy in your special education classroom with this behavior chart and token board system. Address challenging behaviors and promote PBIS with fun and customizable class rewards that ask "What are you working for?" Perfect for K-12 special education teachers!</p>',
                'author' => 'NoodleNook',
                'followers' => '11k Followers',
                'views' => '10+ views in the last 24 hours',
                'rating_score' => '4.9',
                'rating_count' => '1.2k',
                'product_url' => 'https://www.teacherspayteachers.com/Product/Groovy-Capybara-Valentines-Day-Cute-Animal-Valentine-for-Classroom-Crafts-15377933',
            ],
            [
                'id' => 4,
                'slug' => 'math-addition-worksheets',
                'title' => 'Math Addition Worksheets',
                'category' => 'Mathématiques',
                'price' => '5.00 €',
                'old_price' => '8.00 €',
                'discount' => '-37%',
                'is_new' => false,
                'image_url' => 'https://images.unsplash.com/photo-1509228468518-180dd4864904?q=80&w=800',
                'product_url' => 'https://www.teacherspayteachers.com/Product/Back-to-School-Coloring-Pages-First-Week-Activities-Editable-Name-Grade-S-13987283',
            ],
            [
                'id' => 5,
                'slug' => 'multiplication-practice-pack',
                'title' => 'Multiplication Practice Pack',
                'category' => 'Mathématiques',
                'price' => '6.99 €',
                'old_price' => false,
                'discount' => false,
                'is_new' => true,
                'image_url' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?q=80&w=800',
                'product_url' => 'https://www.teacherspayteachers.com/Product/Back-to-School-Coloring-Pages-First-Week-Activities-Editable-Name-Grade-S-13987283',
            ],
            [
                'id' => 6,
                'slug' => 'reading-romprehension-stories',

                'title' => 'Reading Comprehension Stories',
                'category' => 'Lecture',
                'price' => '7.99 €',
                'old_price' => '9.99 €',
                'discount' => '-20%',
                'is_new' => false,
                'image_url' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=800',
                'product_url' => 'https://www.teacherspayteachers.com/Product/Back-to-School-Coloring-Pages-First-Week-Activities-Editable-Name-Grade-S-13987283',
            ],
            [
                'id' => 7,
                'slug' => 'phonics-flashcards',

                'title' => 'Phonics Flashcards',
                'category' => 'Phonics',
                'price' => '3.99 €',
                'old_price' => false,
                'discount' => false,
                'is_new' => true,
                'image_url' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=800',
                'product_url' => 'https://www.teacherspayteachers.com/Product/Back-to-School-Coloring-Pages-First-Week-Activities-Editable-Name-Grade-S-13987283',
            ],
            [
                'id' => 8,
                'slug' => 'science-experiment-kit',

                'title' => 'Science Experiment Kit',
                'category' => 'Science',
                'price' => '12.99 €',
                'old_price' => '15.99 €',
                'discount' => '-19%',
                'is_new' => false,
                'image_url' => 'https://images.unsplash.com/photo-1581091870627-3e7e1b9c0c16?q=80&w=800',
                'product_url' => 'https://www.teacherspayteachers.com/Product/Back-to-School-Coloring-Pages-First-Week-Activities-Editable-Name-Grade-S-13987283',
            ],
            [
                'id' => 9,
                'slug' => 'geography-map-activities',
                'title' => 'Geography Map Activities',
                'category' => 'Géographie',
                'price' => '4.50 €',
                'old_price' => false,
                'discount' => false,
                'is_new' => false,
                'image_url' => 'https://images.unsplash.com/photo-1502920917128-1aa500764b8a?q=80&w=800',
                'product_url' => 'https://www.teacherspayteachers.com/Product/Back-to-School-Coloring-Pages-First-Week-Activities-Editable-Name-Grade-S-13987283',
            ],
            [
                'id' => 10,
                'slug' => 'history-timeline-posters',
                'title' => 'History Timeline Posters',
                'category' => 'Histoire',
                'price' => '9.99 €',
                'old_price' => '12.99 €',
                'discount' => '-23%',
                'is_new' => false,
                'image_url' => 'https://images.unsplash.com/photo-1461360228754-6e81c478b882?q=80&w=800',
                'product_url' => 'https://www.teacherspayteachers.com/Product/Back-to-School-Coloring-Pages-First-Week-Activities-Editable-Name-Grade-S-13987283',
            ],

        ];

        // Ajout automatique des sub-images (thumbnails), descriptions et métadonnées pour CHAQUE produit
        $teacherProducts = array_map(function($p) {
            if (!isset($p['thumbnails'])) {
                $p['thumbnails'] = [
                    $p['image_url'], // sub-image 1 (image principale)
                    'https://images.unsplash.com/photo-1513364776144-60967b0f800f?q=80&w=2071',
                    'https://images.unsplash.com/photo-1509191432712-384833102bad?q=80&w=2069',
                    'https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?q=80&w=2070',
                    'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?q=80&w=800',
                    'https://images.unsplash.com/photo-1502920917128-1aa500764b8a?q=80&w=800'
                ];
            }
            if (!isset($p['highlights'])) {
                $p['highlights'] = [
                    'Digital downloads' => 'PDF',
                    'Grades' => 'PreK - 9th',
                    'Tags' => 'Education, Learning, Interactive',
                    'Pages' => '20+'
                ];
            }
            if (!isset($p['description'])) {
                $p['description'] = '<p>This is a premium educational resource designed to elevate classroom engagement. Perfect for teachers looking for ready-to-use, high-quality materials. It provides an excellent interactive experience for students to grasp core concepts efficiently.</p>';
            }
            if (!isset($p['author'])) $p['author'] = 'FAD Academy Creator';
            if (!isset($p['followers'])) $p['followers'] = rand(1, 50) . 'k Followers';
            if (!isset($p['views'])) $p['views'] = rand(10, 500) . '+ views recently';
            if (!isset($p['rating_score'])) $p['rating_score'] = '4.' . rand(5, 9);
            if (!isset($p['rating_count'])) $p['rating_count'] = rand(10, 999);
            
            return $p;
        }, $teacherProducts);

        $fullProductList = [];
        while (count($fullProductList) < 20) {
            $fullProductList = array_merge($fullProductList, $teacherProducts);
        }
        $fullProductList = array_slice($fullProductList, 0, 20);
        
        // --- DONNÉES SPÉCIFIQUES POUR LA COURSE LANDING PAGE (CLP) ---
        $optimizationCourse = [
            'id'    => 101,
            'slug'  => 'introduction-programmation-lineaire-simplex',
            'type'  => 'course',
            'institution_logo' => 'https://upload.wikimedia.org/wikipedia/commons/d/d4/Ecole_Polytechnique_Logo.svg',
            'institution_name' => 'École Polytechnique',
            'badge' => 'Top Vente',
            'title' => 'Introduction à la Programmation Linéaire (Méthode Simplex)',
            'headline' => 'Découvrez comment maximiser vos profits et minimiser vos coûts grâce aux algorithmes d\'optimisation mathématique.',
            'enrolled_count' => '5 240',
            'author' => 'Pr. Ahmed B.',
            'author_avatar' => 'https://randomuser.me/api/portraits/men/32.jpg',
            'author_bio' => 'Ahmed est professeur agrégé en Recherche Opérationnelle à l\'École Polytechnique. Il a formé plus de 5 000 étudiants sur FAD Academy.',
            'author_stats' => ['courses' => '12', 'students' => '5 240', 'rating' => '4.9'],
            'price' => '49 €',
            'rating_score' => '4.8',
            'rating_count' => '120',
            'stats' => [
                ['label' => 'Durée', 'value' => '4 modules (8 heures)', 'icon' => 'clock'],
                ['label' => 'Note', 'value' => '4.8 (120 avis)', 'icon' => 'star'],
                ['label' => 'Niveau', 'value' => 'Intermédiaire', 'icon' => 'chart-bar'],
                ['label' => 'Accessilité', 'value' => 'Français, Anglais', 'icon' => 'globe'],
            ],
            'learnings' => [
                'Modéliser un problème réel sous forme d\'équations mathématiques.',
                'Maîtriser la méthode Simplex étape par étape.',
                'Utiliser le solveur Python (SciPy / PuLP) pour automatiser les calculs.',
                'Interpréter les rapports de sensibilité et de dualité.',
            ],
            'skills' => ['Recherche Opérationnelle', 'Python', 'Algorithmes', 'Mathématiques Appliquées'],
            'syllabus' => [
                ['title' => 'Module 1 : Les bases de la modélisation', 'duration' => '2h', 'content' => ['Introduction', 'Contraintes', 'Fonction objectif']],
                ['title' => 'Module 2 : Résolution Graphique', 'duration' => '1.5h', 'content' => ['Domaine admissible', 'Identification des sommets']],
            ],
            'faq' => [
                ['q' => 'Combien de temps ai-je accès au cours ?', 'a' => 'Vous bénéficiez d\'un accès à vie.'],
            ],
        ];

        $sqlCourse = [
            'id'    => 102,
            'slug'  => 'sql-for-data-science',
            'type'  => 'course',
            'institution_logo' => 'https://upload.wikimedia.org/wikipedia/commons/b/be/UC_Davis_logo.svg',
            'institution_name' => 'UC Davis - University of California',
            'badge' => 'Specialization',
            'title' => 'SQL for Data Science',
            'headline' => 'Master the fundamentals of SQL to query and analyze data for data science applications.',
            'enrolled_count' => '484,792',
            'author' => 'Sadie St. Lawrence',
            'author_avatar' => 'https://randomuser.me/api/portraits/women/44.jpg',
            'author_bio' => 'Sadie is the Founder and CEO of Women in Data. She has trained hundreds of thousands of learners on Coursera.',
            'author_stats' => ['courses' => '8', 'students' => '480k', 'rating' => '4.6'],
            'price' => 'Gratuit (Abonnement)',
            'rating_score' => '4.6',
            'rating_count' => '484,792',
            'stats' => [
                ['label' => 'Durée', 'value' => '4 modules (14 heures)', 'icon' => 'clock'],
                ['label' => 'Note', 'value' => '4.6 (484k avis)', 'icon' => 'star'],
                ['label' => 'Niveau', 'value' => 'Débutant', 'icon' => 'chart-bar'],
                ['label' => 'Accessilité', 'value' => 'Anglais (Sous-titres FR)', 'icon' => 'globe'],
            ],
            'learnings' => [
                'Query datasets with SQL to address business problems.',
                'Identify a subset of data needed from a column or set of columns.',
                'Use SQL commands to filter, sort, and summarize data.',
                'Manipulate strings, dates, and numeric data using functions.',
            ],
            'skills' => ['SQL', 'Data Science', 'Data Analysis', 'Relational Databases'],
            'syllabus' => [
                ['title' => 'Module 1 : Getting Started and Selecting & Retrieving Data with SQL', 'duration' => '3h', 'content' => ['Introduction', 'SELECT Statement', 'Retrieving Data']],
                ['title' => 'Module 2 : Filtering, Sorting, and Calculating Data with SQL', 'duration' => '4h', 'content' => ['WHERE Clause', 'ORDER BY', 'Mathematical Operations']],
                ['title' => 'Module 3 : Subqueries and Joins in SQL', 'duration' => '4h', 'content' => ['INNER JOIN', 'LEFT JOIN', 'Self-Joins']],
                ['title' => 'Module 4 : Modifying and Analyzing Data with SQL', 'duration' => '3h', 'content' => ['UPDATING', 'DELETING', 'CASE Statements']],
            ],
            'faq' => [
                ['q' => 'Is this course part of a specialization?', 'a' => 'Yes, it is the first course in the SQL for Data Science Specialization.'],
            ]
        ];

        return new Collection(array_merge($fullProductList, [$optimizationCourse, $sqlCourse]));
    }

    /**
     * Pagine manuellement une Collection Laravel.
     * Cette méthode est conservée car votre méthode index() l'utilise.
     */
    private function paginateCollection(Collection $items, int $perPage): LengthAwarePaginator
    {
        $currentPage = LengthAwarePaginator::resolveCurrentPage();
        $currentPageItems = $items->slice(($currentPage - 1) * $perPage, $perPage);
        return new LengthAwarePaginator(
            $currentPageItems,
            $items->count(),
            $perPage,
            $currentPage,
            ['path' => LengthAwarePaginator::resolveCurrentPath()]
        );
    }



    /**
     * DÉTAIL PRODUIT
     */
    public function show(string $slug): View
    {
        // Récupère le produit correspondant
        $product = Arr::first($this->getProductData()->toArray(), fn($p) => $p['slug'] === $slug);

        abort_if(!$product, 404, 'Produit non trouvé');

        // Produits liés : les 4 premiers autres produits
        $relatedProducts = $this->getProductData()
                                ->where('slug', '!=', $slug)
                                ->take(4);

        // Détermine la vue à utiliser (style TPT ou style Coursera)
        $view = (isset($product['type']) && $product['type'] === 'course') ? 'pages.course-single' : 'pages.product-single';

        return view($view, [
            'product' => $product,
            'relatedProducts' => $relatedProducts->toArray(),
        ]);
    }

    /**
     * Page de destination dédiée aux Templates & Outils.
     */
    public function templatesTools(): View
    {
        $allProducts = $this->getProductData();
        
        // Simulation de catégories spécifiques pour les outils
        $toolCategories = [
            ['id' => 'planning', 'name' => 'Planning & Orga', 'icon' => 'calendar', 'count' => 12, 'color' => 'blue'],
            ['id' => 'data', 'name' => 'Data & Excel', 'icon' => 'chart-bar', 'count' => 8, 'color' => 'emerald'],
            ['id' => 'design', 'name' => 'Design & Canva', 'icon' => 'palette', 'count' => 15, 'color' => 'purple'],
            ['id' => 'admin', 'name' => 'Admin & Scolaire', 'icon' => 'clipboard-list', 'count' => 10, 'color' => 'amber'],
        ];

        // Sélection de produits phares typés "Outils"
        $featuredTools = $allProducts->filter(function($p) {
            return !isset($p['type']) || $p['type'] !== 'course';
        })->take(6);

        return view('pages.templates-tools', compact('toolCategories', 'featuredTools'));
    }

    /**
     * Page de paiement (Checkout) - Simulation premium.
     */
    public function checkout(Request $request): View
    {
        $productId = $request->query('id', 1);
        $product = Arr::first($this->getProductData()->toArray(), fn($p) => $p['id'] == $productId);
        
        abort_if(!$product, 404, 'Produit non trouvé');

        return view('pages.checkout', compact('product'));
    }

    /**
     * Page de succès après achat.
     */
    public function success(Request $request): View
    {
        $productId = $request->query('id', 1);
        $product = Arr::first($this->getProductData()->toArray(), fn($p) => $p['id'] == $productId);

        return view('pages.checkout-success', compact('product'));
    }
}
