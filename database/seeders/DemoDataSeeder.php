<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\EvaluationCriterion;
use App\Models\EvaluationOption;
use App\Models\PadelRacket;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Seeder OPTIONAL pentru date demo (rachete, branduri, categorii, criterii, etc.)
 *
 * Foloseste acest seeder doar daca vrei sa populezi baza de date cu un set complet
 * de date demonstrative pentru prezentare/thesis. Nu e rulat automat de DatabaseSeeder.
 *
 * Rulare: php artisan db:seed --class=DemoDataSeeder
 */
class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // ===== USERS DEMO =====
        // Cream un user de test (admin-ul exista deja din DatabaseSeeder)
        if (!User::where('email', 'ion@test.ro')->exists()) {
            User::create(['name' => 'Ion Popescu', 'email' => 'ion@test.ro', 'password' => bcrypt('password'), 'role' => 'user', 'phone' => '0721234567']);
        }

        // ===== BRANDS =====
        $nox       = Brand::create(['name' => 'Nox', 'slug' => 'nox']);
        $bullpadel = Brand::create(['name' => 'Bullpadel', 'slug' => 'bullpadel']);
        $head      = Brand::create(['name' => 'Head', 'slug' => 'head']);
        $babolat   = Brand::create(['name' => 'Babolat', 'slug' => 'babolat']);
        $siux      = Brand::create(['name' => 'Siux', 'slug' => 'siux']);
        $adidas    = Brand::create(['name' => 'Adidas', 'slug' => 'adidas']);

        // ===== CATEGORIES =====
        $rachete     = Category::create(['name' => 'Rachete', 'slug' => 'rachete', 'description' => 'Rachete de padel']);
        $mingi       = Category::create(['name' => 'Mingi', 'slug' => 'mingi', 'description' => 'Mingi de padel']);
        $accesorii   = Category::create(['name' => 'Accesorii', 'slug' => 'accesorii', 'description' => 'Accesorii padel']);
        $incaltaminte = Category::create(['name' => 'Încălțăminte', 'slug' => 'incaltaminte', 'description' => 'Încălțăminte de padel']);
        $genti       = Category::create(['name' => 'Genți', 'slug' => 'genti', 'description' => 'Genți și rucsacuri padel']);

        // ============================================================
        // ===== NOX - Top 5 rachete (rating 8.7) =====
        // ============================================================
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $nox->id,
            'name' => 'Nox AT10 Genius Attack 18K Alum 2026', 'slug' => 'nox-at10-genius-attack-18k-alum-2026',
            'description' => 'Racheta ofensivă de top Nox cu suprafață 18K Carbon Aluminized. Designul head-heavy oferă putere explozivă la smash-uri. Sistemul Pulse amortizează vibrațiile, iar mânerul prelungit permite backhand cu două mâini.',
            'price' => 1699.99, 'type' => 'new', 'stock' => 6,
            'shape' => 'diamond', 'weight_range' => '360-375', 'balance' => 'high',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '18K Carbon',
            'core_material' => 'MLD Black EVA', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'attack', 'sweet_spot' => 'medium',
            'power_rating' => 10, 'control_rating' => 9, 'spin_rating' => 9, 'comfort_rating' => 6,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $nox->id,
            'name' => 'Nox AT10 Genius 18K 2024', 'slug' => 'nox-at10-genius-18k-2024',
            'description' => 'Racheta versatilă din gama Genius cu formă teardrop și 18K Carbon. Echilibru excelent între putere și control, ideală pentru jucători all-round avansați.',
            'price' => 1529.99, 'type' => 'new', 'stock' => 8,
            'shape' => 'teardrop', 'weight_range' => '360-375', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '18K Carbon',
            'core_material' => 'HR3 EVA', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'medium',
            'power_rating' => 8, 'control_rating' => 9, 'spin_rating' => 8, 'comfort_rating' => 7,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $nox->id,
            'name' => 'Nox AT.2 Genius LTD 2023', 'slug' => 'nox-at2-genius-ltd-2023',
            'description' => 'Ediție limitată din gama Genius cu formă teardrop. Performanță premium cu putere ridicată și control superior. Suprafață texturată pentru spin maxim.',
            'price' => 1269.99, 'type' => 'new', 'stock' => 4,
            'shape' => 'teardrop', 'weight_range' => '360-375', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'HR3 EVA', 'core_hardness' => 'hard', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'medium',
            'power_rating' => 9, 'control_rating' => 9, 'spin_rating' => 9, 'comfort_rating' => 6,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $nox->id,
            'name' => 'Nox AT10 Genius LTD 2025', 'slug' => 'nox-at10-genius-ltd-2025',
            'description' => 'Ediție limitată 2025 din seria Genius Agustín Tapia. Teardrop cu echilibru perfect, nucleu EVA premium și cadru full carbon.',
            'price' => 2099.99, 'type' => 'new', 'stock' => 3,
            'shape' => 'teardrop', 'weight_range' => '360-375', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '18K Carbon',
            'core_material' => 'HR3 EVA', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'medium',
            'power_rating' => 9, 'control_rating' => 8, 'spin_rating' => 9, 'comfort_rating' => 7,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $nox->id,
            'name' => 'Nox AT10 Luxury Genius 18K 2022', 'slug' => 'nox-at10-luxury-genius-18k-2022',
            'description' => 'Versiunea Luxury din gama Genius cu finisaje premium. Teardrop cu control excelent și putere bine echilibrată. Suprafață 18K Carbon texturată.',
            'price' => 799.99, 'type' => 'new', 'stock' => 5,
            'shape' => 'teardrop', 'weight_range' => '360-375', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '18K Carbon',
            'core_material' => 'EVA', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'medium',
            'power_rating' => 9, 'control_rating' => 9, 'spin_rating' => 8, 'comfort_rating' => 7,
        ]);

        // ============================================================
        // ===== BULLPADEL - Top 5 rachete (rating 8.7-8.8) =====
        // ============================================================
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $bullpadel->id,
            'name' => 'Bullpadel Vertex 04 2024', 'slug' => 'bullpadel-vertex-04-2024',
            'description' => 'Diamond cu sweet spot excepțional (9.1/10). Tehnologie MultiEVA și suprafață Xtend Carbon 12K. Echilibru ideal între putere și control pentru jucători avansați.',
            'price' => 749.99, 'type' => 'new', 'stock' => 10,
            'shape' => 'diamond', 'weight_range' => '360-375', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'MultiEVA', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'large',
            'power_rating' => 9, 'control_rating' => 9, 'spin_rating' => 8, 'comfort_rating' => 7,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $bullpadel->id,
            'name' => 'Bullpadel XPLO 2025 Di Nenno', 'slug' => 'bullpadel-xplo-2025-di-nenno',
            'description' => 'Ediția Martin Di Nenno. Diamond ofensiv cu putere maximă (9.7/10). Proiectat pentru jucători agresivi care caută smash-uri decisive.',
            'price' => 1449.99, 'type' => 'new', 'stock' => 5,
            'shape' => 'diamond', 'weight_range' => '365-375', 'balance' => 'high',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'EVA', 'core_hardness' => 'hard', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'attack', 'sweet_spot' => 'medium',
            'power_rating' => 10, 'control_rating' => 9, 'spin_rating' => 8, 'comfort_rating' => 5,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $bullpadel->id,
            'name' => 'Bullpadel Hack 04 2026 Paquito', 'slug' => 'bullpadel-hack-04-2026-paquito',
            'description' => 'Ediția Paquito Navarro. Diamond cu putere absolută (10/10). Creat pentru jucători ofensivi care doresc impact maxim. Manevrabilitate surprinzător de bună.',
            'price' => 1149.99, 'type' => 'new', 'stock' => 7,
            'shape' => 'diamond', 'weight_range' => '360-375', 'balance' => 'high',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'EVA', 'core_hardness' => 'hard', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'attack', 'sweet_spot' => 'small',
            'power_rating' => 10, 'control_rating' => 9, 'spin_rating' => 8, 'comfort_rating' => 5,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $bullpadel->id,
            'name' => 'Bullpadel Vertex 05 2026 Juan Tello', 'slug' => 'bullpadel-vertex-05-2026-tello',
            'description' => 'Ediția Juan Tello. Diamond echilibrat cu sweet spot mare (9.1/10). Putere controlată și manevrabilitate bună. Versatil pentru joc complet.',
            'price' => 1249.99, 'type' => 'new', 'stock' => 6,
            'shape' => 'diamond', 'weight_range' => '365-375', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'MultiEVA', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'large',
            'power_rating' => 9, 'control_rating' => 9, 'spin_rating' => 8, 'comfort_rating' => 7,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $bullpadel->id,
            'name' => 'Bullpadel Vertex 05 Hybrid 2026', 'slug' => 'bullpadel-vertex-05-hybrid-2026',
            'description' => 'Versiunea Hybrid teardrop a Vertex 05. Control excepțional (9.1/10) cu putere suficientă. Ideală pentru jucători care vor versatilitate maximă.',
            'price' => 1249.99, 'type' => 'new', 'stock' => 8,
            'shape' => 'teardrop', 'weight_range' => '360-375', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'MultiEVA', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'large',
            'power_rating' => 8, 'control_rating' => 9, 'spin_rating' => 8, 'comfort_rating' => 8,
        ]);

        // ============================================================
        // ===== HEAD - Top 5 rachete (rating 8.7-8.8) =====
        // ============================================================
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $head->id,
            'name' => 'Head Speed Pro X 2023', 'slug' => 'head-speed-pro-x-2023',
            'description' => 'Teardrop cu control excepțional (9.6/10). Suprafață 12K Carbon fermă și reactivă. Sweet spot generos pentru o rachetă de performanță. Rebound excelent.',
            'price' => 799.99, 'type' => 'new', 'stock' => 5,
            'shape' => 'teardrop', 'weight_range' => '360-370', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'Power Foam', 'core_hardness' => 'hard', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'medium',
            'power_rating' => 9, 'control_rating' => 10, 'spin_rating' => 8, 'comfort_rating' => 6,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $head->id,
            'name' => 'Head Speed Pro X 2025', 'slug' => 'head-speed-pro-x-2025',
            'description' => 'Evoluția Speed Pro X cu control de top (9.6/10) și putere crescută (9.2/10). Teardrop cu suprafață 12K Carbon fermă. Răspuns direct și rapid la impact.',
            'price' => 1399.99, 'type' => 'new', 'stock' => 7,
            'shape' => 'teardrop', 'weight_range' => '360-370', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'Power Foam', 'core_hardness' => 'hard', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'medium',
            'power_rating' => 9, 'control_rating' => 10, 'spin_rating' => 8, 'comfort_rating' => 6,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $head->id,
            'name' => 'Head Graphene 360 Alpha Pro', 'slug' => 'head-graphene-360-alpha-pro',
            'description' => 'Teardrop clasic cu rebound excelent (9.1/10). Tehnologie Graphene 360 pentru rigiditate optimă. Manevrabilitate foarte bună și control superior.',
            'price' => 469.99, 'type' => 'new', 'stock' => 4,
            'shape' => 'teardrop', 'weight_range' => '360-375', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '3K Carbon',
            'core_material' => 'EVA', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'medium',
            'power_rating' => 8, 'control_rating' => 9, 'spin_rating' => 8, 'comfort_rating' => 8,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $head->id,
            'name' => 'Head Coello Pro 2025', 'slug' => 'head-coello-pro-2025',
            'description' => 'Ediția Arturo Coello. Diamond cu putere absolută (10/10) și control excepțional (9.9/10). Racheta profesională ulimă pentru jucători de elită.',
            'price' => 1649.99, 'type' => 'new', 'stock' => 3,
            'shape' => 'diamond', 'weight_range' => '365-375', 'balance' => 'high',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'Power Foam', 'core_hardness' => 'hard', 'finish' => 'rough',
            'playing_level' => 'professional', 'playing_style' => 'attack', 'sweet_spot' => 'small',
            'power_rating' => 10, 'control_rating' => 10, 'spin_rating' => 8, 'comfort_rating' => 5,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $head->id,
            'name' => 'Head Delta Pro 2022', 'slug' => 'head-delta-pro-2022',
            'description' => 'Diamond ofensiv cu putere devastatoare (9.9/10). Rebound excelent și control solid. Ideal pentru jucători experimentați cu joc agresiv.',
            'price' => 829.99, 'type' => 'new', 'stock' => 4,
            'shape' => 'diamond', 'weight_range' => '360-375', 'balance' => 'high',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '3K Carbon',
            'core_material' => 'Power Foam', 'core_hardness' => 'hard', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'attack', 'sweet_spot' => 'small',
            'power_rating' => 10, 'control_rating' => 9, 'spin_rating' => 8, 'comfort_rating' => 5,
        ]);

        // ============================================================
        // ===== BABOLAT - Top 5 rachete (rating 8.7-8.8) =====
        // ============================================================
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $babolat->id,
            'name' => 'Babolat Technical Viper 2024', 'slug' => 'babolat-technical-viper-2024',
            'description' => 'Diamond de top cu putere absolută (10/10). Nucleu X-EVA pe 3 straturi și suprafață 3K Carbon. Rebound excelent (8.7/10). Racheta preferată de Juan Lebrón.',
            'price' => 1049.99, 'type' => 'new', 'stock' => 9,
            'shape' => 'diamond', 'weight_range' => '365-375', 'balance' => 'high',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '3K Carbon',
            'core_material' => 'X-EVA', 'core_hardness' => 'hard', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'attack', 'sweet_spot' => 'medium',
            'power_rating' => 10, 'control_rating' => 9, 'spin_rating' => 9, 'comfort_rating' => 5,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $babolat->id,
            'name' => 'Babolat Viper 3.0 2026 Lebrón', 'slug' => 'babolat-viper-30-2026-lebron',
            'description' => 'Noua generație Viper. Diamond cu putere (9.8/10) și control crescut (9.4/10). Ediția Juan Lebrón 2026 cu tehnologii de ultimă generație.',
            'price' => 1449.99, 'type' => 'new', 'stock' => 5,
            'shape' => 'diamond', 'weight_range' => '365-375', 'balance' => 'high',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '3K Carbon',
            'core_material' => 'X-EVA', 'core_hardness' => 'hard', 'finish' => 'rough',
            'playing_level' => 'professional', 'playing_style' => 'attack', 'sweet_spot' => 'medium',
            'power_rating' => 10, 'control_rating' => 9, 'spin_rating' => 9, 'comfort_rating' => 5,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $babolat->id,
            'name' => 'Babolat Technical Viper 2025', 'slug' => 'babolat-technical-viper-2025',
            'description' => 'Evoluția Technical Viper. Diamond cu putere (9.9/10) și control solid (9.1/10). Rebound bun și sweet spot generos pentru o rachetă ofensivă.',
            'price' => 1049.99, 'type' => 'new', 'stock' => 8,
            'shape' => 'diamond', 'weight_range' => '365-375', 'balance' => 'high',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '3K Carbon',
            'core_material' => 'X-EVA', 'core_hardness' => 'hard', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'attack', 'sweet_spot' => 'medium',
            'power_rating' => 10, 'control_rating' => 9, 'spin_rating' => 9, 'comfort_rating' => 5,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $babolat->id,
            'name' => 'Babolat Technical Viper Lebrón 2025', 'slug' => 'babolat-technical-viper-lebron-2025',
            'description' => 'Ediția signature Juan Lebrón. Diamond cu cel mai bun echilibru putere/control din gama Viper (9.8/9.6). Nucleu X-EVA triplu strat.',
            'price' => 1349.99, 'type' => 'new', 'stock' => 4,
            'shape' => 'diamond', 'weight_range' => '365-375', 'balance' => 'high',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '3K Carbon',
            'core_material' => 'X-EVA', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'professional', 'playing_style' => 'attack', 'sweet_spot' => 'medium',
            'power_rating' => 10, 'control_rating' => 10, 'spin_rating' => 9, 'comfort_rating' => 5,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $babolat->id,
            'name' => 'Babolat Air Viper 2025', 'slug' => 'babolat-air-viper-2025',
            'description' => 'Diamond cu rebound excepțional (9.1/10) și manevrabilitate bună (8.6/10). Putere mare cu o senzație mai aerată și manevrabilă decât Technical Viper.',
            'price' => 1099.99, 'type' => 'new', 'stock' => 6,
            'shape' => 'diamond', 'weight_range' => '360-375', 'balance' => 'high',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '3K Carbon',
            'core_material' => 'EVA', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'attack', 'sweet_spot' => 'medium',
            'power_rating' => 10, 'control_rating' => 8, 'spin_rating' => 8, 'comfort_rating' => 7,
        ]);

        // ============================================================
        // ===== SIUX - Top 5 rachete (rating 8.6-8.7) =====
        // ============================================================
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $siux->id,
            'name' => 'Siux Diablo Pro Night Blue 2026', 'slug' => 'siux-diablo-pro-night-blue-2026',
            'description' => 'Teardrop hibrid ofensiv/defensiv cu suprafață 24K Carbon. Rebound excelent (9.0/10) și sweet spot generos. Nucleu EVA Pro mediu-ferm pentru versatilitate.',
            'price' => 1329.99, 'type' => 'new', 'stock' => 7,
            'shape' => 'teardrop', 'weight_range' => '355-375', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '24K Carbon',
            'core_material' => 'EVA Pro', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'large',
            'power_rating' => 9, 'control_rating' => 8, 'spin_rating' => 9, 'comfort_rating' => 7,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $siux->id,
            'name' => 'Siux Electra Pro Fire Red 2026', 'slug' => 'siux-electra-pro-fire-red-2026',
            'description' => 'Ediția Franco Stupaczuk. Teardrop cu control excelent (9.2/10) și manevrabilitate de top (8.9/10). Versatilă și precisă, perfectă pentru joc tehnic.',
            'price' => 1299.99, 'type' => 'new', 'stock' => 6,
            'shape' => 'teardrop', 'weight_range' => '355-375', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'EVA', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'medium',
            'power_rating' => 9, 'control_rating' => 9, 'spin_rating' => 8, 'comfort_rating' => 8,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $siux->id,
            'name' => 'Siux Electra Pro Shadow Red 2026', 'slug' => 'siux-electra-pro-shadow-red-2026',
            'description' => 'Versiunea Shadow cu putere crescută (9.1/10) față de Fire Red. Control echilibrat (9.1/10) și manevrabilitate excelentă. Teardrop pentru all-round agresiv.',
            'price' => 1299.99, 'type' => 'new', 'stock' => 5,
            'shape' => 'teardrop', 'weight_range' => '355-375', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'EVA', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'medium',
            'power_rating' => 9, 'control_rating' => 9, 'spin_rating' => 8, 'comfort_rating' => 7,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $siux->id,
            'name' => 'Siux Pegasus Pro Storm Grey 2026', 'slug' => 'siux-pegasus-pro-storm-grey-2026',
            'description' => 'Teardrop cu cele mai mari scoruri Siux la putere (9.7/10) și control (9.6/10). Rebound mai scăzut dar compensat de performanță brută excepțională.',
            'price' => 1299.99, 'type' => 'new', 'stock' => 4,
            'shape' => 'teardrop', 'weight_range' => '360-375', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'EVA', 'core_hardness' => 'hard', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'medium',
            'power_rating' => 10, 'control_rating' => 10, 'spin_rating' => 8, 'comfort_rating' => 6,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $siux->id,
            'name' => 'Siux Pegasus Pro Lava Orange 2026', 'slug' => 'siux-pegasus-pro-lava-orange-2026',
            'description' => 'Varianta Lava Orange cu putere ridicată (9.4/10) și control echilibrat (9.4/10). Sweet spot generos (8.6/10) și manevrabilitate bună.',
            'price' => 1299.99, 'type' => 'new', 'stock' => 5,
            'shape' => 'teardrop', 'weight_range' => '360-375', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'EVA', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'allround', 'sweet_spot' => 'medium',
            'power_rating' => 9, 'control_rating' => 9, 'spin_rating' => 8, 'comfort_rating' => 7,
        ]);

        // ============================================================
        // ===== ADIDAS - Top 5 rachete (rating 8.7-8.8) =====
        // ============================================================
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $adidas->id,
            'name' => 'Adidas Adipower CTRL 3.2 2023', 'slug' => 'adidas-adipower-ctrl-32-2023',
            'description' => 'Round cu control absolut (10/10). Nucleu EVA High Memory și suprafață 15K Aluminized Carbon cu textură Spin Blade. Sweet spot mare și manevrabilitate excelentă.',
            'price' => 699.99, 'type' => 'new', 'stock' => 6,
            'shape' => 'round', 'weight_range' => '360-375', 'balance' => 'medium',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '15K Carbon',
            'core_material' => 'EVA High Memory', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'control', 'sweet_spot' => 'large',
            'power_rating' => 9, 'control_rating' => 10, 'spin_rating' => 9, 'comfort_rating' => 8,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $adidas->id,
            'name' => 'Adidas Adipower Multiweight CTRL 3.3 2024', 'slug' => 'adidas-adipower-multiweight-ctrl-33-2024',
            'description' => 'Round cu sistem Multiweight pentru personalizarea greutății. Control de elită (9.2/10) cu sweet spot generos (9.0/10). Manevrabilitate excelentă.',
            'price' => 919.99, 'type' => 'new', 'stock' => 5,
            'shape' => 'round', 'weight_range' => '360-375', 'balance' => 'low',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '15K Carbon',
            'core_material' => 'EVA High Memory', 'core_hardness' => 'medium', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'control', 'sweet_spot' => 'large',
            'power_rating' => 9, 'control_rating' => 9, 'spin_rating' => 9, 'comfort_rating' => 8,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $adidas->id,
            'name' => 'Adidas Metalbone 3.4 HRD+ 2025', 'slug' => 'adidas-metalbone-34-hrd-2025',
            'description' => 'Diamond cu putere absolută (10/10) și control excepțional (9.7/10). Versiunea HRD+ are nucleu extra-tare pentru reactivitate maximă. Racheta de elită Ale Galán.',
            'price' => 1549.99, 'type' => 'new', 'stock' => 3,
            'shape' => 'diamond', 'weight_range' => '365-380', 'balance' => 'high',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '18K Carbon',
            'core_material' => 'EVA HRD+', 'core_hardness' => 'hard', 'finish' => 'rough',
            'playing_level' => 'professional', 'playing_style' => 'attack', 'sweet_spot' => 'small',
            'power_rating' => 10, 'control_rating' => 10, 'spin_rating' => 8, 'comfort_rating' => 4,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $adidas->id,
            'name' => 'Adidas Metalbone 2026 Ale Galán', 'slug' => 'adidas-metalbone-2026-galan',
            'description' => 'Noua generație Metalbone. Diamond cu putere (9.1/10) și control solid (8.7/10). Design Ale Galán cu cadru carbon și nucleu EVA performant.',
            'price' => 1449.99, 'type' => 'new', 'stock' => 5,
            'shape' => 'diamond', 'weight_range' => '365-375', 'balance' => 'high',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'EVA', 'core_hardness' => 'hard', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'attack', 'sweet_spot' => 'small',
            'power_rating' => 9, 'control_rating' => 9, 'spin_rating' => 8, 'comfort_rating' => 5,
        ]);
        Product::create([
            'category_id' => $rachete->id, 'brand_id' => $adidas->id,
            'name' => 'Adidas Adipower 3.2 2023', 'slug' => 'adidas-adipower-32-2023',
            'description' => 'Diamond cu putere mare (9.6/10) și control bun (9.0/10). Sweet spot decent și manevrabilitate solidă. Proiectat pentru atac controlat.',
            'price' => 699.99, 'type' => 'new', 'stock' => 4,
            'shape' => 'diamond', 'weight_range' => '360-375', 'balance' => 'high',
            'thickness_mm' => 38, 'frame_material' => 'Carbon', 'surface_material' => '12K Carbon',
            'core_material' => 'EVA', 'core_hardness' => 'hard', 'finish' => 'rough',
            'playing_level' => 'advanced', 'playing_style' => 'attack', 'sweet_spot' => 'small',
            'power_rating' => 10, 'control_rating' => 9, 'spin_rating' => 8, 'comfort_rating' => 5,
        ]);

        // ===== ALTE PRODUSE (fără spec tehnice) =====
        Product::create([
            'category_id' => $mingi->id, 'brand_id' => $head->id,
            'name' => 'Head Padel Pro S (3 buc)', 'slug' => 'head-padel-pro-s-3',
            'description' => 'Set de 3 mingi Head Padel Pro S, omologate WPT.',
            'price' => 29.99, 'type' => 'new', 'stock' => 50,
        ]);
        Product::create([
            'category_id' => $accesorii->id, 'brand_id' => $bullpadel->id,
            'name' => 'Bullpadel Overgrip Pro Pack (3 buc)', 'slug' => 'bullpadel-overgrip-3',
            'description' => 'Set 3 overgrip-uri Bullpadel, absorbție excelentă.',
            'price' => 19.99, 'type' => 'new', 'stock' => 100,
        ]);

        // ===== PADEL RACKETS (Buyback catalog - toate rachetele de mai sus) =====
        // Nox
        PadelRacket::create(['brand_id' => $nox->id, 'model' => 'AT10 Genius Attack 18K Alum 2026', 'base_buyback_price' => 1050]);
        PadelRacket::create(['brand_id' => $nox->id, 'model' => 'AT10 Genius 18K 2024', 'base_buyback_price' => 950]);
        PadelRacket::create(['brand_id' => $nox->id, 'model' => 'AT.2 Genius LTD 2023', 'base_buyback_price' => 800]);
        PadelRacket::create(['brand_id' => $nox->id, 'model' => 'AT10 Genius LTD 2025', 'base_buyback_price' => 1300]);
        PadelRacket::create(['brand_id' => $nox->id, 'model' => 'AT10 Luxury Genius 18K 2022', 'base_buyback_price' => 500]);
        // Bullpadel
        PadelRacket::create(['brand_id' => $bullpadel->id, 'model' => 'Vertex 04 2024', 'base_buyback_price' => 470]);
        PadelRacket::create(['brand_id' => $bullpadel->id, 'model' => 'XPLO 2025 Di Nenno', 'base_buyback_price' => 900]);
        PadelRacket::create(['brand_id' => $bullpadel->id, 'model' => 'Hack 04 2026 Paquito', 'base_buyback_price' => 720]);
        PadelRacket::create(['brand_id' => $bullpadel->id, 'model' => 'Vertex 05 2026 Juan Tello', 'base_buyback_price' => 780]);
        PadelRacket::create(['brand_id' => $bullpadel->id, 'model' => 'Vertex 05 Hybrid 2026', 'base_buyback_price' => 780]);
        // Head
        PadelRacket::create(['brand_id' => $head->id, 'model' => 'Speed Pro X 2023', 'base_buyback_price' => 500]);
        PadelRacket::create(['brand_id' => $head->id, 'model' => 'Speed Pro X 2025', 'base_buyback_price' => 870]);
        PadelRacket::create(['brand_id' => $head->id, 'model' => 'Graphene 360 Alpha Pro', 'base_buyback_price' => 300]);
        PadelRacket::create(['brand_id' => $head->id, 'model' => 'Coello Pro 2025', 'base_buyback_price' => 1020]);
        PadelRacket::create(['brand_id' => $head->id, 'model' => 'Delta Pro 2022', 'base_buyback_price' => 520]);
        // Babolat
        PadelRacket::create(['brand_id' => $babolat->id, 'model' => 'Technical Viper 2024', 'base_buyback_price' => 650]);
        PadelRacket::create(['brand_id' => $babolat->id, 'model' => 'Viper 3.0 2026 Lebrón', 'base_buyback_price' => 900]);
        PadelRacket::create(['brand_id' => $babolat->id, 'model' => 'Technical Viper 2025', 'base_buyback_price' => 650]);
        PadelRacket::create(['brand_id' => $babolat->id, 'model' => 'Technical Viper Lebrón 2025', 'base_buyback_price' => 840]);
        PadelRacket::create(['brand_id' => $babolat->id, 'model' => 'Air Viper 2025', 'base_buyback_price' => 680]);
        // Siux
        PadelRacket::create(['brand_id' => $siux->id, 'model' => 'Diablo Pro Night Blue 2026', 'base_buyback_price' => 830]);
        PadelRacket::create(['brand_id' => $siux->id, 'model' => 'Electra Pro Fire Red 2026', 'base_buyback_price' => 810]);
        PadelRacket::create(['brand_id' => $siux->id, 'model' => 'Electra Pro Shadow Red 2026', 'base_buyback_price' => 810]);
        PadelRacket::create(['brand_id' => $siux->id, 'model' => 'Pegasus Pro Storm Grey 2026', 'base_buyback_price' => 810]);
        PadelRacket::create(['brand_id' => $siux->id, 'model' => 'Pegasus Pro Lava Orange 2026', 'base_buyback_price' => 810]);
        // Adidas
        PadelRacket::create(['brand_id' => $adidas->id, 'model' => 'Adipower CTRL 3.2 2023', 'base_buyback_price' => 440]);
        PadelRacket::create(['brand_id' => $adidas->id, 'model' => 'Adipower Multiweight CTRL 3.3 2024', 'base_buyback_price' => 570]);
        PadelRacket::create(['brand_id' => $adidas->id, 'model' => 'Metalbone 3.4 HRD+ 2025', 'base_buyback_price' => 960]);
        PadelRacket::create(['brand_id' => $adidas->id, 'model' => 'Metalbone 2026 Ale Galán', 'base_buyback_price' => 900]);
        PadelRacket::create(['brand_id' => $adidas->id, 'model' => 'Adipower 3.2 2023', 'base_buyback_price' => 440]);

        // ===== EVALUATION CRITERIA + OPTIONS =====
        $stareVizuala = EvaluationCriterion::create([
            'name' => 'Care este starea vizuală generală?',
            'description' => 'Evaluează aspectul exterior al rachetei.',
            'sort_order' => 1,
        ]);
        EvaluationOption::create(['criterion_id' => $stareVizuala->id, 'label' => 'Ca nouă (fără zgârieturi)', 'price_modifier_type' => 'percentage', 'price_modifier_value' => 0, 'sort_order' => 1]);
        EvaluationOption::create(['criterion_id' => $stareVizuala->id, 'label' => 'Zgârieturi minore', 'price_modifier_type' => 'percentage', 'price_modifier_value' => -15, 'sort_order' => 2]);
        EvaluationOption::create(['criterion_id' => $stareVizuala->id, 'label' => 'Zgârieturi vizibile', 'price_modifier_type' => 'percentage', 'price_modifier_value' => -30, 'sort_order' => 3]);
        EvaluationOption::create(['criterion_id' => $stareVizuala->id, 'label' => 'Foarte uzată', 'price_modifier_type' => 'percentage', 'price_modifier_value' => -50, 'sort_order' => 4]);

        $defecte = EvaluationCriterion::create([
            'name' => 'Are defecte structurale (fisuri, deformări)?',
            'description' => 'Verifică integritatea structurală a rachetei.',
            'sort_order' => 2,
        ]);
        EvaluationOption::create(['criterion_id' => $defecte->id, 'label' => 'Nu, niciun defect', 'price_modifier_type' => 'percentage', 'price_modifier_value' => 0, 'sort_order' => 1]);
        EvaluationOption::create(['criterion_id' => $defecte->id, 'label' => 'Da, defecte minore', 'price_modifier_type' => 'percentage', 'price_modifier_value' => -25, 'sort_order' => 2]);
        EvaluationOption::create(['criterion_id' => $defecte->id, 'label' => 'Da, defecte majore', 'price_modifier_type' => 'percentage', 'price_modifier_value' => -50, 'sort_order' => 3]);

        $husa = EvaluationCriterion::create(['name' => 'Include husă originală?', 'sort_order' => 3]);
        EvaluationOption::create(['criterion_id' => $husa->id, 'label' => 'Da', 'price_modifier_type' => 'fixed_amount', 'price_modifier_value' => 0, 'sort_order' => 1]);
        EvaluationOption::create(['criterion_id' => $husa->id, 'label' => 'Nu', 'price_modifier_type' => 'fixed_amount', 'price_modifier_value' => -30, 'sort_order' => 2]);

        $grip = EvaluationCriterion::create(['name' => 'Gripul/overgrip-ul este intact?', 'sort_order' => 4]);
        EvaluationOption::create(['criterion_id' => $grip->id, 'label' => 'Da, intact', 'price_modifier_type' => 'fixed_amount', 'price_modifier_value' => 0, 'sort_order' => 1]);
        EvaluationOption::create(['criterion_id' => $grip->id, 'label' => 'Parțial uzat', 'price_modifier_type' => 'fixed_amount', 'price_modifier_value' => -15, 'sort_order' => 2]);
        EvaluationOption::create(['criterion_id' => $grip->id, 'label' => 'Lipsă / foarte uzat', 'price_modifier_type' => 'fixed_amount', 'price_modifier_value' => -25, 'sort_order' => 3]);
    }
}
