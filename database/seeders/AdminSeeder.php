<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Actualite;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin Kamed',
            'username' => 'admin',
            'email' => 'admin@kamed.com',
            'password' => Hash::make('password123'),
            'is_admin' => true,
        ]);

        echo "✅ Admin user created: admin@kamed.com / password123\n";

        // Create Categories
        $categories = [
            // Kamed Distribution Categories
            [
                'name' => 'Lubrifiants',
                'slug' => 'lubrifiants',
                'description' => 'Huiles et lubrifiants pour tous types de véhicules',
                'icon' => 'fa-oil-can',
                'color' => '#144586',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'name' => 'Batteries',
                'slug' => 'batteries',
                'description' => 'Batteries automobiles de haute qualité',
                'icon' => 'fa-car-battery',
                'color' => '#f59e0b',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'name' => 'Liquides',
                'slug' => 'liquides',
                'description' => 'Liquides de refroidissement, lave-glace, etc.',
                'icon' => 'fa-droplet',
                'color' => '#10b981',
                'order' => 3,
                'is_active' => true,
            ],
            // Kamed Transport Categories
            [
                'name' => 'Carburant',
                'slug' => 'carburant',
                'description' => 'Transport sécurisé et fiable de carburant',
                'icon' => 'fa-gas-pump',
                'color' => '#ef4444',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'name' => 'Location',
                'slug' => 'location',
                'description' => 'Location de véhicules pour vos besoins logistiques',
                'icon' => 'fa-truck',
                'color' => '#8b5cf6',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'name' => 'Acier',
                'slug' => 'acier',
                'description' => 'Transport spécialisé de matériaux en acier',
                'icon' => 'fa-industry',
                'color' => '#6b7280',
                'order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $categoryData) {
            $category = Category::create($categoryData);
            echo "✅ Category created: {$category->name}\n";
        }

        // Create Sample Products
        $lubrifiantsCategory = Category::where('slug', 'lubrifiants')->first();
        $batteriesCategory = Category::where('slug', 'batteries')->first();
        $liquidesCategory = Category::where('slug', 'liquides')->first();
        $carburantCategory = Category::where('slug', 'carburant')->first();
        $locationCategory = Category::where('slug', 'location')->first();
        $acierCategory = Category::where('slug', 'acier')->first();

        $products = [
            // Lubrifiants
            [
                'category_id' => $lubrifiantsCategory->id,
                'name' => 'Huile Moteur 10W-40',
                'slug' => 'huile-moteur-10w-40',
                'description' => 'Huile moteur semi-synthétique pour tous types de véhicules',
                'price' => 42.00,
                'unit' => '5L',
                'badge' => 'Nouveau',
                'stock' => 50,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $lubrifiantsCategory->id,
                'name' => 'Huile Transmission ATF',
                'slug' => 'huile-transmission-atf',
                'description' => 'Huile pour transmission automatique',
                'price' => 38.00,
                'unit' => 'L',
                'stock' => 30,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $lubrifiantsCategory->id,
                'name' => 'Graisse Multi-Usage',
                'slug' => 'graisse-multi-usage',
                'description' => 'Graisse lithium pour usage général',
                'price' => 28.00,
                'unit' => 'kg',
                'badge' => 'Promo',
                'stock' => 25,
                'is_featured' => true,
                'is_active' => true,
            ],

            // Batteries
            [
                'category_id' => $batteriesCategory->id,
                'name' => 'Batterie 12V 70Ah',
                'slug' => 'batterie-12v-70ah',
                'description' => 'Batterie automobile standard 12V 70Ah',
                'price' => 95.00,
                'unit' => 'pièce',
                'badge' => 'Top',
                'stock' => 20,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $batteriesCategory->id,
                'name' => 'Batterie AGM 12V 95Ah',
                'slug' => 'batterie-agm-12v-95ah',
                'description' => 'Batterie AGM haute performance',
                'price' => 145.00,
                'unit' => 'pièce',
                'badge' => 'Best Seller',
                'stock' => 15,
                'is_featured' => true,
                'is_active' => true,
            ],

            // Liquides
            [
                'category_id' => $liquidesCategory->id,
                'name' => 'Liquide de Refroidissement',
                'slug' => 'liquide-refroidissement',
                'description' => 'Liquide de refroidissement -25°C',
                'price' => 18.00,
                'unit' => '5L',
                'stock' => 40,
                'is_featured' => false,
                'is_active' => true,
            ],
            [
                'category_id' => $liquidesCategory->id,
                'name' => 'Lave-Glace Concentré',
                'slug' => 'lave-glace-concentre',
                'description' => 'Lave-glace concentré toutes saisons',
                'price' => 12.00,
                'unit' => 'L',
                'badge' => 'Eco',
                'stock' => 60,
                'is_featured' => false,
                'is_active' => true,
            ],

            // Carburant (Kamed Transport)
            [
                'category_id' => $carburantCategory->id,
                'name' => 'Transport Diesel',
                'slug' => 'transport-diesel',
                'description' => 'Service de transport de diesel en toute sécurité',
                'price' => 0.00, // Prix sur devis
                'unit' => 'service',
                'badge' => 'Pro',
                'stock' => 100,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $carburantCategory->id,
                'name' => 'Transport Essence',
                'slug' => 'transport-essence',
                'description' => 'Transport sécurisé d\'essence avec certification',
                'price' => 0.00, // Prix sur devis
                'unit' => 'service',
                'badge' => 'Pro',
                'stock' => 100,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $carburantCategory->id,
                'name' => 'Citerne de Carburant',
                'slug' => 'citerne-carburant',
                'description' => 'Location de citernes pour transport de carburant',
                'price' => 0.00, // Prix sur devis
                'unit' => 'jour',
                'stock' => 15,
                'is_featured' => false,
                'is_active' => true,
            ],

            // Location (Kamed Transport)
            [
                'category_id' => $locationCategory->id,
                'name' => 'Camion 3.5T',
                'slug' => 'camion-3-5t',
                'description' => 'Location de camion 3.5 tonnes pour transport léger',
                'price' => 250.00,
                'unit' => 'jour',
                'badge' => 'Populaire',
                'stock' => 10,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $locationCategory->id,
                'name' => 'Semi-Remorque 40T',
                'slug' => 'semi-remorque-40t',
                'description' => 'Location de semi-remorque 40 tonnes pour transport lourd',
                'price' => 450.00,
                'unit' => 'jour',
                'badge' => 'Premium',
                'stock' => 8,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $locationCategory->id,
                'name' => 'Fourgon Frigorifique',
                'slug' => 'fourgon-frigorifique',
                'description' => 'Location de fourgon frigorifique pour transport réfrigéré',
                'price' => 350.00,
                'unit' => 'jour',
                'badge' => 'Nouveau',
                'stock' => 5,
                'is_featured' => false,
                'is_active' => true,
            ],

            // Acier (Kamed Transport)
            [
                'category_id' => $acierCategory->id,
                'name' => 'Transport de Poutrelles',
                'slug' => 'transport-poutrelles',
                'description' => 'Transport spécialisé de poutrelles en acier',
                'price' => 0.00, // Prix sur devis
                'unit' => 'service',
                'badge' => 'Spécialisé',
                'stock' => 100,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $acierCategory->id,
                'name' => 'Transport de Tôles',
                'slug' => 'transport-toles',
                'description' => 'Transport sécurisé de tôles d\'acier',
                'price' => 0.00, // Prix sur devis
                'unit' => 'service',
                'badge' => 'Spécialisé',
                'stock' => 100,
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $acierCategory->id,
                'name' => 'Transport de Structures Métalliques',
                'slug' => 'transport-structures-metalliques',
                'description' => 'Transport de structures métalliques complexes',
                'price' => 0.00, // Prix sur devis
                'unit' => 'service',
                'stock' => 100,
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::create($productData);
            echo "✅ Product created: {$product->name}\n";
        }

        // Create Sample Actualités
        $actualites = [
            [
                'title' => 'Nouvelle gamme de lubrifiants disponible',
                'slug' => 'nouvelle-gamme-lubrifiants',
                'excerpt' => 'Découvrez notre nouvelle gamme de lubrifiants haute performance',
                'content' => "Nous sommes fiers d'annoncer le lancement de notre nouvelle gamme de lubrifiants haute performance. Ces produits ont été spécialement conçus pour répondre aux besoins les plus exigeants de l'industrie automobile moderne.\n\nNotre nouvelle gamme comprend:\n- Des huiles moteur synthétiques de dernière génération\n- Des lubrifiants pour transmission automatique\n- Des graisses multi-usages de haute qualité\n\nTous nos produits sont conformes aux normes les plus strictes et offrent une protection optimale pour vos équipements.",
                'author' => 'Admin Kamed',
                'published_at' => now(),
                'is_published' => true,
                'views' => 125,
            ],
            [
                'title' => 'Batteries AGM: La technologie du futur',
                'slug' => 'batteries-agm-technologie-futur',
                'excerpt' => 'Comprendre les avantages des batteries AGM pour votre véhicule',
                'content' => "Les batteries AGM (Absorbent Glass Mat) représentent une avancée majeure dans la technologie des batteries automobiles. Contrairement aux batteries traditionnelles, les batteries AGM offrent de nombreux avantages.\n\nAvantages clés:\n- Durée de vie supérieure\n- Résistance aux vibrations\n- Charge plus rapide\n- Aucun entretien requis\n- Performance optimale dans toutes les conditions\n\nIdéales pour les véhicules modernes équipés de systèmes start-stop et de nombreux équipements électroniques.",
                'author' => 'Admin Kamed',
                'published_at' => now()->subDays(5),
                'is_published' => true,
                'views' => 89,
            ],
            [
                'title' => 'Conseils d\'entretien pour l\'hiver',
                'slug' => 'conseils-entretien-hiver',
                'excerpt' => 'Préparez votre véhicule pour affronter l\'hiver',
                'content' => "L'hiver approche et il est temps de préparer votre véhicule pour affronter les conditions difficiles.\n\nNos recommandations:\n1. Vérifiez le niveau du liquide de refroidissement\n2. Contrôlez l'état de votre batterie\n3. Utilisez un lave-glace adapté aux températures négatives\n4. Vérifiez la viscosité de votre huile moteur\n\nVisitez nos magasins pour profiter de nos offres spéciales hiver!",
                'author' => 'Admin Kamed',
                'published_at' => now()->subDays(10),
                'is_published' => true,
                'views' => 156,
            ],
        ];

        foreach ($actualites as $actualiteData) {
            $actualite = Actualite::create($actualiteData);
            echo "✅ Actualité created: {$actualite->title}\n";
        }

        echo "\n🎉 Database seeded successfully!\n";
        echo "📧 Admin Login: admin@kamed.com\n";
        echo "🔑 Password: password123\n";
        echo "🔗 Admin URL: /admin/dashboard\n";
    }
}

