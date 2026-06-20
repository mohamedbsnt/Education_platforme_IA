<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CourseHubController extends Controller
{
    /**
     * Données de chaque hub de formation.
     * À terme, ces données viendront de la base de données.
     */
    private array $hubs = [

        'machine-learning' => [
            'title'       => 'Machine Learning',
            'headline'    => 'Maîtrisez le Machine Learning',
            'description' => 'Des fondements mathématiques aux réseaux de neurones avancés. Apprenez à construire des modèles prédictifs et propulsez votre carrière dans la Data Science.',
            'color_from'  => '#0284c7',
            'color_to'    => '#0ea5e9',
            'hero_image'  => 'https://images.unsplash.com/photo-1677442135703-1787eea5ce01?q=80&w=1200',
            'skills'      => ['Python', 'Scikit-Learn', 'Régression Linéaire', 'Random Forest', 'PyTorch', 'TensorFlow'],
            'rating'      => '4.8',
            'reviews'     => '1 240',
            'stats'       => ['learners' => '12K+', 'courses' => '38', 'hours' => '120h'],
            'paths' => [
                [
                    'title'       => 'Machine Learning avec Python : De Zéro à Héros',
                    'description' => 'Compétences visées : Python, Scikit-Learn, Data Nettoyage, Algorithmes supervisés et non supervisés. Projet final inclus.',
                    'author'      => 'Amine Data',
                    'rating'      => 4.8,
                    'reviews'     => '1 200',
                    'duration'    => '15h de vidéo',
                    'price'       => '49 €',
                    'badge'       => 'Bestseller',
                    'badge_icon'  => '🏅',
                    'level'       => '🟢 Débutant',
                    'level_key'   => 'beginner',
                    'modules' => [
                        ['title' => 'Introduction & Data Prep', 'duration' => '2h 20m', 'thumb' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=400'],
                        ['title' => 'Régression & Classification', 'duration' => '3h 15m', 'thumb' => 'https://images.unsplash.com/photo-1504868584819-f8e8b4b6d7e3?w=400'],
                        ['title' => 'Clustering & PCA', 'duration' => '2h 30m', 'thumb' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=400'],
                        ['title' => 'Évaluation des Modèles', 'duration' => '1h 45m', 'thumb' => 'https://images.unsplash.com/photo-1542621334-a254cf47733d?w=400'],
                        ['title' => 'Projet Final : Prédiction Immobilière', 'duration' => '3h 00m', 'thumb' => 'https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?w=400'],
                    ],
                ],
                [
                    'title'       => 'Deep Learning & Réseaux de Neurones avec PyTorch',
                    'description' => 'De la rétropropagation aux Transformers. Implémentation de CNN, RNN et architectures modernes sur des cas réels (NLP, Vision par Ordinateur).',
                    'author'      => 'Dr. Sara Benali',
                    'rating'      => 4.9,
                    'reviews'     => '860',
                    'duration'    => '22h de vidéo',
                    'price'       => '79 €',
                    'badge'       => 'Top Recommandé',
                    'badge_icon'  => '🔥',
                    'level'       => '🔴 Avancé',
                    'level_key'   => 'advanced',
                    'modules' => [
                        ['title' => 'Perceptrons & Backpropagation', 'duration' => '3h 00m', 'thumb' => 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=400'],
                        ['title' => 'CNN – Vision par Ordinateur', 'duration' => '4h 30m', 'thumb' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=400'],
                        ['title' => 'RNN & LSTM pour les séries temporelles', 'duration' => '4h 00m', 'thumb' => 'https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?w=400'],
                        ['title' => 'NLP & Transformers (BERT, GPT)', 'duration' => '5h 00m', 'thumb' => 'https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=400'],
                        ['title' => 'Déploiement de Modèles (FastAPI + Docker)', 'duration' => '3h 30m', 'thumb' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=400'],
                    ],
                ],
            ],
            'courses' => [
                ['title' => 'Comprendre les Random Forests en 1h', 'author' => 'Karim ML', 'thumb' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=400', 'duration' => '1h 10m', 'rating' => '4.7', 'reviews' => '340', 'price' => '15 €', 'level' => '🟡 Inter.', 'level_key' => 'intermediate'],
                ['title' => 'NumPy & Pandas pour la Data Science', 'author' => 'Sofia Analytics', 'thumb' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=400', 'duration' => '2h 30m', 'rating' => '4.9', 'reviews' => '980', 'price' => 'Gratuit', 'level' => '🟢 Débutant', 'level_key' => 'beginner'],
                ['title' => 'Support Vector Machines (SVM) Expliqué', 'author' => 'Amine Data', 'thumb' => 'https://images.unsplash.com/photo-1504868584819-f8e8b4b6d7e3?w=400', 'duration' => '1h 45m', 'rating' => '4.6', 'reviews' => '210', 'price' => '12 €', 'level' => '🟡 Inter.', 'level_key' => 'intermediate'],
                ['title' => 'Introduction aux Réseaux de Neurones', 'author' => 'Dr. Sara Benali', 'thumb' => 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=400', 'duration' => '3h 00m', 'rating' => '4.8', 'reviews' => '567', 'price' => '22 €', 'level' => '🔴 Avancé', 'level_key' => 'advanced'],
                ['title' => 'Régression Logistique pas à pas', 'author' => 'Yassine Stats', 'thumb' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=400', 'duration' => '55m', 'rating' => '4.5', 'reviews' => '190', 'price' => 'Gratuit', 'level' => '🟢 Débutant', 'level_key' => 'beginner'],
                ['title' => 'Feature Engineering & Sélection de Variables', 'author' => 'Data Pro Team', 'thumb' => 'https://images.unsplash.com/photo-1542621334-a254cf47733d?w=400', 'duration' => '2h 15m', 'rating' => '4.7', 'reviews' => '445', 'price' => '18 €', 'level' => '🟡 Inter.', 'level_key' => 'intermediate'],
                ['title' => 'Hyperparamètre Tuning avec Optuna', 'author' => 'MLOps Expert', 'thumb' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=400', 'duration' => '1h 30m', 'rating' => '4.9', 'reviews' => '280', 'price' => '25 €', 'level' => '🔴 Avancé', 'level_key' => 'advanced'],
                ['title' => 'Mathématiques pour le ML : Algèbre Linéaire', 'author' => 'Prof. Dupont', 'thumb' => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=400', 'duration' => '4h 00m', 'rating' => '4.8', 'reviews' => '730', 'price' => '19 €', 'level' => '🟢 Débutant', 'level_key' => 'beginner'],
            ],
            'resources' => [
                ['icon' => '📄', 'type' => 'PDF / Cheat Sheet', 'title' => 'Les 50 commandes Sklearn & Pandas essentielles', 'price' => '3 €'],
                ['icon' => '💻', 'type' => 'Template Colab', 'title' => 'Carnet Jupyter prêt à coder — Régression & Classification', 'price' => 'Gratuit'],
                ['icon' => '📚', 'type' => 'E-book',         'title' => 'Les Mathématiques derrière les algorithmes ML', 'price' => '9 €'],
            ],
            'testimonials' => [
                ['quote' => 'Grâce au parcours de Amine Data, j\'ai décroché mon premier poste de ML Engineer en moins de 6 mois. La structure est parfaite : progressive et concrète.', 'name' => 'Mehdi R.', 'role' => 'ML Engineer @ Startup Paris', 'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100'],
                ['quote' => 'Le cours PyTorch de Dr. Benali est une référence. Aucun autre cours ne couvre les Transformers avec autant de clarté. Je le recommande à tous mes collègues.', 'name' => 'Lina K.', 'role' => 'Data Scientist @ ESN Lyon', 'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100'],
                ['quote' => 'Les ressources annexes (Cheat Sheets, Notebooks) m\'ont fait gagner des heures de travail en entretien technique. La boîte à outils vaut son pesant d\'or !', 'name' => 'Yanis B.', 'role' => 'Étudiant M2 Data Science', 'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100'],
            ],
        ],

        'data-science' => [
            'title'       => 'Data Science',
            'headline'    => 'Devenez Data Scientist',
            'description' => 'Maîtrisez l\'analyse de données, la visualisation et les statistiques appliquées. Transformez des données brutes en insights décisionnels.',
            'color_from'  => '#7c3aed',
            'color_to'    => '#a78bfa',
            'hero_image'  => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=1200',
            'skills'      => ['Python', 'R', 'Pandas', 'Tableau', 'SQL', 'Matplotlib'],
            'rating'      => '4.7',
            'reviews'     => '890',
            'stats'       => ['learners' => '8K+', 'courses' => '28', 'hours' => '90h'],
            'paths' => [
                [
                    'title'       => 'Data Science avec Python et R : Parcours Complet',
                    'description' => 'De l\'analyse exploratoire (EDA) à la modélisation statistique avancée. Tableau de bord interactif inclus.',
                    'author'      => 'Sofia Analytics',
                    'rating'      => 4.7,
                    'reviews'     => '750',
                    'duration'    => '18h de vidéo',
                    'price'       => '59 €',
                    'badge'       => 'Nouveau',
                    'badge_icon'  => '✨',
                    'level'       => '🟢 Débutant',
                    'level_key'   => 'beginner',
                    'modules' => [
                        ['title' => 'Python pour la Data Science', 'duration' => '3h 00m', 'thumb' => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=400'],
                        ['title' => 'Statistiques descriptives & inférentielles', 'duration' => '4h 00m', 'thumb' => 'https://images.unsplash.com/photo-1504868584819-f8e8b4b6d7e3?w=400'],
                        ['title' => 'Visualisation avec Matplotlib & Seaborn', 'duration' => '3h 30m', 'thumb' => 'https://images.unsplash.com/photo-1542621334-a254cf47733d?w=400'],
                        ['title' => 'Tableau & Power BI pour le reporting', 'duration' => '4h 00m', 'thumb' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=400'],
                    ],
                ],
            ],
            'courses' => [
                ['title' => 'SQL for Data Science', 'author' => 'Sadie St. Lawrence', 'thumb' => 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=400', 'duration' => '14h 00m', 'rating' => '4.6', 'reviews' => '484k', 'price' => 'Gratuit', 'level' => '🟢 Débutant', 'level_key' => 'beginner', 'link' => 'sql-for-data-science'],
                ['title' => 'Analyse Exploratoire (EDA) avec Pandas', 'author' => 'Sofia Analytics', 'thumb' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=400', 'duration' => '1h 30m', 'rating' => '4.9', 'reviews' => '890', 'price' => 'Gratuit', 'level' => '🟢 Débutant', 'level_key' => 'beginner'],
                ['title' => 'Tests statistiques avec Python (scipy)', 'author' => 'Prof. Dupont', 'thumb' => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=400', 'duration' => '2h 30m', 'rating' => '4.6', 'reviews' => '320', 'price' => '16 €', 'level' => '🟡 Inter.', 'level_key' => 'intermediate'],
                ['title' => 'Tableau Desktop : Maîtriser les Dashboards', 'author' => 'Dataviz Studio', 'thumb' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=400', 'duration' => '3h 00m', 'rating' => '4.7', 'reviews' => '445', 'price' => '22 €', 'level' => '🔴 Avancé', 'level_key' => 'advanced'],
            ],
            'resources' => [
                ['icon' => '📊', 'type' => 'Template', 'title' => 'Dashboard Power BI prêt à l\'emploi (5 pages)', 'price' => '8 €'],
                ['icon' => '📄', 'type' => 'Cheat Sheet', 'title' => 'Les 40 fonctions SQL les plus utiles en Data', 'price' => 'Gratuit'],
                ['icon' => '📚', 'type' => 'E-book', 'title' => 'Guide complet de l\'Analyse Statistique pour les Pros', 'price' => '12 €'],
            ],
            'testimonials' => [
                ['quote' => 'Le parcours Data Science est structuré de façon exceptionnelle. En 3 mois, je suis passé d\'Excel à des dashboards Tableau professionnels.', 'name' => 'Thomas L.', 'role' => 'Data Analyst @ Banque', 'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100'],
                ['quote' => 'La qualité des cours est remarquable. Les explications sur les tests statistiques sont enfin claires et applicables directement en entreprise.', 'name' => 'Camille D.', 'role' => 'Business Intelligence', 'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100'],
                ['quote' => 'Meilleur investissement de ma reconversion. Le cours SQL seul m\'a permis de décrocher un entretien chez une scale-up parisienne.', 'name' => 'Rayan M.', 'role' => 'En reconversion Data', 'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100'],
            ],
        ],

        'deep-learning' => [
            'title'       => 'Deep Learning',
            'headline'    => 'Maîtrisez le Deep Learning',
            'description' => 'Des réseaux de neurones classiques aux architectures Transformer. Construisez des modèles de vision, de NLP et d\'IA générative.',
            'color_from'  => '#dc2626',
            'color_to'    => '#f87171',
            'hero_image'  => 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?q=80&w=1200',
            'skills'      => ['PyTorch', 'TensorFlow', 'CNN', 'Transformers', 'BERT', 'GPT'],
            'rating'      => '4.9',
            'reviews'     => '620',
            'stats'       => ['learners' => '5K+', 'courses' => '22', 'hours' => '80h'],
            'paths' => [
                [
                    'title'       => 'Deep Learning Avancé : Vision et NLP',
                    'description' => 'Architecture CNN pour la détection d\'objets (YOLO), Transformers pour l\'analyse de sentiments et génération de texte. Déploiement GPU inclus.',
                    'author'      => 'Dr. Sara Benali',
                    'rating'      => 4.9,
                    'reviews'     => '580',
                    'duration'    => '26h de vidéo',
                    'price'       => '89 €',
                    'badge'       => 'Top Recommandé',
                    'badge_icon'  => '🔥',
                    'level'       => '🔴 Avancé',
                    'level_key'   => 'advanced',
                    'modules' => [
                        ['title' => 'Réseaux Convolutifs (CNN)', 'duration' => '5h 00m', 'thumb' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=400'],
                        ['title' => 'Transfer Learning (ResNet, VGG)', 'duration' => '4h 00m', 'thumb' => 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=400'],
                        ['title' => 'Détection d\'Objets (YOLO v8)', 'duration' => '5h 30m', 'thumb' => 'https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?w=400'],
                        ['title' => 'NLP avec Transformers (BERT/GPT)', 'duration' => '6h 00m', 'thumb' => 'https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=400'],
                    ],
                ],
            ],
            'courses' => [
                ['title' => 'Implémentation d\'un GAN from scratch', 'author' => 'MLOps Expert', 'thumb' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=400', 'duration' => '3h 20m', 'rating' => '4.8', 'reviews' => '290', 'price' => '29 €', 'level' => '🔴 Avancé', 'level_key' => 'advanced'],
                ['title' => 'Fine-tuning de LLMs avec Hugging Face', 'author' => 'Dr. Sara Benali', 'thumb' => 'https://images.unsplash.com/photo-1677442135703-1787eea5ce01?w=400', 'duration' => '4h 00m', 'rating' => '4.9', 'reviews' => '415', 'price' => '35 €', 'level' => '🔴 Avancé', 'level_key' => 'advanced'],
                ['title' => 'PyTorch : Les Fondamentaux', 'author' => 'Amine Data', 'thumb' => 'https://images.unsplash.com/photo-1620712943543-bcc4688e7485?w=400', 'duration' => '2h 45m', 'rating' => '4.7', 'reviews' => '520', 'price' => 'Gratuit', 'level' => '🟢 Débutant', 'level_key' => 'beginner'],
                ['title' => 'Autoencodeurs & Réduction de Dimensionnalité', 'author' => 'Data Pro Team', 'thumb' => 'https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=400', 'duration' => '2h 15m', 'rating' => '4.6', 'reviews' => '180', 'price' => '20 €', 'level' => '🟡 Inter.', 'level_key' => 'intermediate'],
            ],
            'resources' => [
                ['icon' => '🧬', 'type' => 'Notebook', 'title' => 'Implémentation CNN — Kaggle Image Classification (prêt à l\'emploi)', 'price' => 'Gratuit'],
                ['icon' => '📄', 'type' => 'Cheat Sheet', 'title' => 'Architecture des 20 modèles Deep Learning incontournables', 'price' => '5 €'],
                ['icon' => '📚', 'type' => 'E-book', 'title' => 'Maths de l\'IA : Calcul Tensoriel et Algèbre Linéaire Avancée', 'price' => '14 €'],
            ],
            'testimonials' => [
                ['quote' => 'Le cours sur YOLO v8 était exactement ce que je cherchais. En sortie, j\'ai construit un système de surveillance en temps réel pour mon projet de fin d\'études.', 'name' => 'Ilyes N.', 'role' => 'Ingénieur Vision — Master IA', 'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100'],
                ['quote' => 'Dr. Benali explique les Transformers avec une pédagogie incroyable. C\'est le seul cours francophone qui traite BERT et GPT avec autant de rigueur.', 'name' => 'Nora S.', 'role' => 'NLP Engineer @ Tech Company', 'avatar' => 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?w=100'],
                ['quote' => 'Le notebook GAN inclus m\'a évité des semaines de débogage. Une vraie ressource professionnelle, niveau recherche académique.', 'name' => 'Zakaria T.', 'role' => 'Doctorant IA — Université', 'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100'],
            ],
        ],

        'data-load' => [
            'title'       => 'Data Load & ETL',
            'headline'    => 'Maîtrisez la Data Engineering',
            'description' => 'Pipelines ETL (Airflow), Big Data (Hadoop & Spark), Cloud Data Warehouses. Construisez des architectures de données robustes et scalables.',
            'color_from'  => '#059669',
            'color_to'    => '#34d399',
            'hero_image'  => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?q=80&w=1200',
            'skills'      => ['Apache Airflow', 'Spark', 'Hadoop', 'Snowflake', 'dbt', 'Kafka'],
            'rating'      => '4.7',
            'reviews'     => '480',
            'stats'       => ['learners' => '4K+', 'courses' => '18', 'hours' => '65h'],
            'paths' => [
                [
                    'title'       => 'Data Engineering : Pipelines ETL avec Airflow & Spark',
                    'description' => 'Construisez des pipelines de données production-ready. Architecture Lambda, orchestration Airflow, traitement distribué Spark.',
                    'author'      => 'DataOps Masters',
                    'rating'      => 4.7,
                    'reviews'     => '420',
                    'duration'    => '20h de vidéo',
                    'price'       => '69 €',
                    'badge'       => 'Bestseller',
                    'badge_icon'  => '🏅',
                    'level'       => '🟡 Intermédiaire',
                    'level_key'   => 'intermediate',
                    'modules' => [
                        ['title' => 'Architecture Data Pipeline', 'duration' => '3h 00m', 'thumb' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=400'],
                        ['title' => 'Apache Airflow — DAGs & Orchestration', 'duration' => '5h 00m', 'thumb' => 'https://images.unsplash.com/photo-1573804633927-bfcbcd909acd?w=400'],
                        ['title' => 'Spark — Traitement Distribué', 'duration' => '6h 00m', 'thumb' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=400'],
                        ['title' => 'Cloud DWH : Snowflake & BigQuery', 'duration' => '4h 00m', 'thumb' => 'https://images.unsplash.com/photo-1480694313141-fce5e697ee25?w=400'],
                    ],
                ],
            ],
            'courses' => [
                ['title' => 'Kafka pour les débutants : Streaming en temps réel', 'author' => 'DataOps Masters', 'thumb' => 'https://images.unsplash.com/photo-1504384308090-c894fdcc538d?w=400', 'duration' => '2h 30m', 'rating' => '4.8', 'reviews' => '310', 'price' => '20 €', 'level' => '🟡 Inter.', 'level_key' => 'intermediate'],
                ['title' => 'Introduction à dbt (Data Build Tool)', 'author' => 'Cloud Data Pro', 'thumb' => 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=400', 'duration' => '1h 45m', 'rating' => '4.7', 'reviews' => '240', 'price' => 'Gratuit', 'level' => '🟢 Débutant', 'level_key' => 'beginner'],
                ['title' => 'Snowflake : Architecture et Optimisation', 'author' => 'DataOps Masters', 'thumb' => 'https://images.unsplash.com/photo-1480694313141-fce5e697ee25?w=400', 'duration' => '3h 00m', 'rating' => '4.9', 'reviews' => '195', 'price' => '28 €', 'level' => '🔴 Avancé', 'level_key' => 'advanced'],
                ['title' => 'Docker & Kubernetes pour Data Engineers', 'author' => 'Cloud Data Pro', 'thumb' => 'https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=400', 'duration' => '4h 00m', 'rating' => '4.8', 'reviews' => '380', 'price' => '35 €', 'level' => '🔴 Avancé', 'level_key' => 'advanced'],
            ],
            'resources' => [
                ['icon' => '⚙️', 'type' => 'Template', 'title' => 'Template Airflow DAG complet — Pipeline ETL prêt à déployer', 'price' => '7 €'],
                ['icon' => '📄', 'type' => 'Cheat Sheet', 'title' => 'Commandes Spark & SQL BigQuery indispensables', 'price' => 'Gratuit'],
                ['icon' => '📚', 'type' => 'E-book', 'title' => 'Architectures Data Modernes : Lambda, Kappa, Medallion', 'price' => '11 €'],
            ],
            'testimonials' => [
                ['quote' => 'Le cours Airflow est le plus complet que j\'ai trouvé en français. Des DAGs réels, des cas d\'usage concrets, pas de théorie creuse.', 'name' => 'Adil B.', 'role' => 'Data Engineer @ FinTech', 'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100'],
                ['quote' => 'En 2 semaines de formation, j\'ai migré notre pipeline ETL legacy vers Airflow + Spark. ROI immédiat pour mon entreprise.', 'name' => 'Julie C.', 'role' => 'Senior Data Engineer', 'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100'],
                ['quote' => 'Le template Airflow seul valait le double du prix. J\'ai économisé une semaine de développement sur notre projet de migration cloud.', 'name' => 'Sami R.', 'role' => 'Cloud Architect', 'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100'],
            ],
        ],

        'optimization' => [
            'title'       => 'Optimization & Recherche Opérationnelle',
            'headline'    => 'Maîtrisez l\'Optimisation Mathématique',
            'description' => 'Programmation linéaire, métaheuristiques, algorithmes génétiques et recherche opérationnelle pour résoudre des problèmes complexes du monde réel.',
            'color_from'  => '#d97706',
            'color_to'    => '#fbbf24',
            'hero_image'  => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?q=80&w=1200',
            'skills'      => ['PuLP / OR-Tools', 'Algorithmes Génétiques', 'Simulated Annealing', 'CPLEX', 'Gurobi', 'Python'],
            'rating'      => '4.8',
            'reviews'     => '310',
            'stats'       => ['learners' => '2.5K+', 'courses' => '14', 'hours' => '50h'],
            'paths' => [
                [
                    'title'       => 'Optimisation Combinatoire & Métaheuristiques avec Python',
                    'description' => 'Voyageur de Commerce, Sac à Dos, Ordonnancement. Implémentation complète des algorithmes de recherche locale et évolutionnaires.',
                    'author'      => 'Prof. Algos',
                    'rating'      => 4.8,
                    'reviews'     => '280',
                    'duration'    => '16h de vidéo',
                    'price'       => '55 €',
                    'badge'       => 'Nouveau',
                    'badge_icon'  => '✨',
                    'level'       => '🟡 Intermédiaire',
                    'level_key'   => 'intermediate',
                    'modules' => [
                        ['title' => 'Programmation Linéaire (PuLP)', 'duration' => '3h 00m', 'thumb' => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=400'],
                        ['title' => 'Algorithmes Génétiques', 'duration' => '4h 00m', 'thumb' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=400'],
                        ['title' => 'Recuit Simulé & Tabou Search', 'duration' => '3h 30m', 'thumb' => 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=400'],
                        ['title' => 'Problème du Voyageur de Commerce (TSP)', 'duration' => '4h 00m', 'thumb' => 'https://images.unsplash.com/photo-1527430253228-e93688616381?w=400'],
                    ],
                ],
            ],
            'courses' => [
                ['title' => 'OR-Tools par Google : Résolution de Problèmes Réels', 'author' => 'Prof. Algos', 'thumb' => 'https://images.unsplash.com/photo-1635070041078-e363dbe005cb?w=400', 'duration' => '2h 30m', 'rating' => '4.9', 'reviews' => '180', 'price' => '22 €', 'level' => '🟡 Inter.', 'level_key' => 'intermediate'],
                ['title' => 'Introduction à la Programmation Linéaire', 'author' => 'Prof. Algos', 'thumb' => 'https://images.unsplash.com/photo-1461749280684-dccba630e2f6?w=400', 'duration' => '1h 45m', 'rating' => '4.7', 'reviews' => '310', 'price' => 'Gratuit', 'level' => '🟢 Débutant', 'level_key' => 'beginner', 'link' => 'introduction-programmation-lineaire-simplex'],
                ['title' => 'Optimisation de la Chaîne Logistique (Supply Chain)', 'author' => 'Operations Expert', 'thumb' => 'https://images.unsplash.com/photo-1542621334-a254cf47733d?w=400', 'duration' => '3h 00m', 'rating' => '4.8', 'reviews' => '220', 'price' => '30 €', 'level' => '🔴 Avancé', 'level_key' => 'advanced'],
                ['title' => 'Algorithmes de Planification (Scheduling)', 'author' => 'Operations Expert', 'thumb' => 'https://images.unsplash.com/photo-1527430253228-e93688616381?w=400', 'duration' => '2h 45m', 'rating' => '4.6', 'reviews' => '155', 'price' => '18 €', 'level' => '🟡 Inter.', 'level_key' => 'intermediate'],
            ],
            'resources' => [
                ['icon' => '⚙️', 'type' => 'Code Python', 'title' => 'Implémentation complète Algorithme Génétique — Prêt à adapter', 'price' => '6 €'],
                ['icon' => '📄', 'type' => 'Cheat Sheet', 'title' => 'Tableau comparatif des 15 métaheuristiques essentielles', 'price' => 'Gratuit'],
                ['icon' => '📚', 'type' => 'E-book', 'title' => 'Recherche Opérationnelle pour les Ingénieurs : Théorie & Pratique', 'price' => '13 €'],
            ],
            'testimonials' => [
                ['quote' => 'Le cours sur les algorithmes génétiques est tout simplement excellent. Utilisé directement pour mon mémoire de recherche opérationnelle.', 'name' => 'Khalil A.', 'role' => 'Doctorant en OR — École des Mines', 'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100'],
                ['quote' => 'Enfin un cours francophone qui traite OR-Tools sérieusement ! J\'ai résolu un problème de tournées de livraison qui traînait depuis 2 ans.', 'name' => 'Élise F.', 'role' => 'Ingénieure Supply Chain', 'avatar' => 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100'],
                ['quote' => 'L\'e-book sur la programmation linéaire est une référence. Dense, rigoureux, avec des exemples industriels réels. Rare quality.', 'name' => 'Mehdi K.', 'role' => 'Consultant Logistique', 'avatar' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100'],
            ],
        ],
    ];

    /**
     * Affiche la page Hub pour une catégorie de cours.
     */
    public function show(string $slug)
    {
        if (!array_key_exists($slug, $this->hubs)) {
            abort(404, "Catégorie de cours introuvable.");
        }

        return view('pages.course-hub', [
            'hub' => $this->hubs[$slug],
        ]);
    }
}
