<?php

namespace App\Services;

class ArchitectureCatalogService
{
    public function getNavLinks(): array
    {
        return [
            ['label' => 'Home', 'href' => '#home', 'section' => 'home'],
            ['label' => 'Projects', 'href' => '#projects', 'section' => 'projects'],
            ['label' => 'News', 'href' => '#news', 'section' => 'news'],
            ['label' => 'Store', 'href' => '#store', 'section' => 'store'],
            ['label' => 'Contact', 'href' => '#contact', 'section' => 'contact'],
        ];
    }

    public function getSocialLinks(): array
    {
        return [
            [
                'name' => 'Facebook',
                'url' => 'https://www.facebook.com/',
                'icon' => 'ri-facebook-circle-line',
            ],
            [
                'name' => 'Instagram',
                'url' => 'https://www.instagram.com/',
                'icon' => 'ri-instagram-line',
            ],
            [
                'name' => 'Twitter',
                'url' => 'https://twitter.com/',
                'icon' => 'ri-twitter-x-line',
            ],
        ];
    }

    public function getStudioStats(): array
    {
        return [
            ['value' => '48+', 'label' => 'Completed Works'],
            ['value' => '14', 'label' => 'Design Awards'],
            ['value' => '12', 'label' => 'Years of Practice'],
            ['value' => '09', 'label' => 'Countries'],
        ];
    }

    public function getProjects(): array
    {
        return [
            [
                'id' => '01',
                'slug' => 'nordic-timber-cliff-villa',
                'featured' => true,
                'category' => 'Residential',
                'subtitle' => 'Architecture',
                'title_lines' => ['Nordic Timber', 'Cliff Villa'],
                'title' => 'Nordic Timber Cliff Villa',
                'image' => 'assets/img/hero-1.jpg',
                'location' => 'Aurland Fjord, Norway',
                'area' => '430 m²',
                'year' => '2026',
                'materials' => 'Charred Cedar, Low-Iron Glass, Slate',
                'description' => 'Cantilevered quietly above a misty Nordic fjord, this residence pairs Shou Sugi Ban charred timber with uninterrupted acoustic glazing to frame shifting twilight water and mountain silhouettes.',
            ],
            [
                'id' => '02',
                'slug' => 'desert-monolith-residence',
                'featured' => true,
                'category' => 'Retreat',
                'subtitle' => 'Architecture',
                'title_lines' => ['Desert Monolith', 'Residence'],
                'title' => 'Desert Monolith Residence',
                'image' => 'assets/img/hero-2.jpg',
                'location' => 'Amangiri Basin, Utah',
                'area' => '560 m²',
                'year' => '2026',
                'materials' => 'Board-Formed Concrete, Sandstone, Bronze',
                'description' => 'Anchored into arid canyon strata, thick thermal sandstone walls shelter a serene desert sanctuary. A mirror-still infinity basin cools the terrace while reflecting the dusk horizon.',
            ],
            [
                'id' => '03',
                'slug' => 'tropical-courtyard-pavilion',
                'featured' => true,
                'category' => 'Pavilion',
                'subtitle' => 'Architecture',
                'title_lines' => ['Tropical Courtyard', 'Pavilion'],
                'title' => 'Tropical Courtyard Pavilion',
                'image' => 'assets/img/hero-3.jpg',
                'location' => 'Ubud Highlands, Bali',
                'area' => '495 m²',
                'year' => '2025',
                'materials' => 'Reclaimed Teak, Basalt Stone, Cast Concrete',
                'description' => 'Floating horizontal roof planes hover gently above volcanic reflection ponds and misty rainforest canopy. Operable teak louvers invite natural cross-ventilation throughout every season.',
            ],
            [
                'id' => '04',
                'slug' => 'alpine-glass-sanctuary',
                'featured' => true,
                'category' => 'Retreat',
                'subtitle' => 'Architecture',
                'title_lines' => ['Alpine Glass', 'Sanctuary'],
                'title' => 'Alpine Glass Sanctuary',
                'image' => 'assets/img/hero-4.jpg',
                'location' => 'Engadin Valley, Switzerland',
                'area' => '390 m²',
                'year' => '2025',
                'materials' => 'Blackened Steel, Triple Glazing, Larch Wood',
                'description' => 'Tucked within a quiet evergreen valley, this precision steel-and-glass refuge balances crisp alpine geometry with a warm hearth-centered interior built for long winter evenings.',
            ],
            [
                'id' => '05',
                'slug' => 'travertine-light-gallery',
                'featured' => false,
                'category' => 'Residential',
                'subtitle' => 'Interior Architecture',
                'title_lines' => ['Travertine Light', 'Gallery'],
                'title' => 'Travertine Light Gallery',
                'image' => 'assets/img/news-1.jpg',
                'location' => 'Kyoto, Japan',
                'area' => '310 m²',
                'year' => '2025',
                'materials' => 'Honed Travertine, White Oak, Microcement',
                'description' => 'A double-height residential gallery choreographed around zenithal daylight. Raw stone surfaces and a sculptural floating oak stair transform subtle sun movement into living ornament.',
            ],
            [
                'id' => '06',
                'slug' => 'atelier-objects-pavilion',
                'featured' => false,
                'category' => 'Pavilion',
                'subtitle' => 'Exhibition Space',
                'title_lines' => ['Atelier Objects', 'Pavilion'],
                'title' => 'Atelier Objects Pavilion',
                'image' => 'assets/img/store-1.jpg',
                'location' => 'Copenhagen, Denmark',
                'area' => '240 m²',
                'year' => '2026',
                'materials' => 'Dark Slate, Brushed Bronze, Lime Plaster',
                'description' => 'An intimate gallery and studio showroom dedicated to architectural craft, material research, and limited-edition spatial objects designed in-house.',
            ],
        ];
    }

    public function getNews(): array
    {
        return [
            [
                'id' => 1,
                'category' => 'Materiality',
                'date' => 'December 12, 2026',
                'read_time' => '4 min read',
                'title' => 'Designing With Silence: How Raw Travertine Shapes Daylight',
                'excerpt' => 'Exploring acoustic calm and soft light diffusion through porous natural stone and restrained spatial proportions.',
                'image' => 'assets/img/news-1.jpg',
                'content' => 'True architectural luxury rarely announces itself loudly. Across our recent residential galleries, we have replaced high-gloss finishes with honed travertine, lime plaster, and untreated white oak. Because porous stone absorbs harsh glare, natural light grazes across walls gradually throughout the afternoon—turning time itself into the primary spatial experience.',
            ],
            [
                'id' => 2,
                'category' => 'Sustainability',
                'date' => 'November 28, 2026',
                'read_time' => '5 min read',
                'title' => 'Passive Tropical Cooling in the Ubud Highlands',
                'excerpt' => 'Deep cantilevered eaves, volcanic reflection ponds, and louvered timber screens reduce cooling loads by over 60%.',
                'image' => 'assets/img/hero-3.jpg',
                'content' => 'In humid equatorial climates, comfort begins with shade and airflow rather than mechanical sealing. By elevating the primary living pavilion over a dark basalt reflection pond and aligning operable teak screens with prevailing valley breezes, indoor temperatures remain naturally balanced even at midday.',
            ],
            [
                'id' => 3,
                'category' => 'Awards',
                'date' => 'November 05, 2026',
                'read_time' => '3 min read',
                'title' => 'Nordic Timber Cliff Villa Shortlisted for Global Residence Prize',
                'excerpt' => 'Our charred-cedar fjord residence has been recognized for sensitive topography integration and low-carbon timber structure.',
                'image' => 'assets/img/hero-1.jpg',
                'content' => 'Set lightly on micro-piled rock anchors to preserve native coastal moss, Nordic Timber Cliff Villa demonstrates how contemporary cantilevered forms can coexist respectfully with fragile Nordic terrain. The jury highlighted its locally milled Shou Sugi Ban facade and triple-glazed thermal envelope.',
            ],
        ];
    }

    public function getStoreItems(): array
    {
        return [
            [
                'id' => 'monograph-01',
                'tag' => 'Publication',
                'name' => 'Architecture Monograph Vol. IV',
                'price' => 85,
                'edition' => 'Hardcover · 280 Pages',
                'image' => 'assets/img/store-1.jpg',
                'description' => 'Linen-bound studio monograph documenting twelve residential and pavilion works with full architectural drawings, material essays, and twilight photography.',
            ],
            [
                'id' => 'lamp-02',
                'tag' => 'Lighting',
                'name' => 'Solis Brushed Bronze Lamp',
                'price' => 340,
                'edition' => 'Numbered Edition · 2700K Warm LED',
                'image' => 'assets/img/news-1.jpg',
                'description' => 'Machined solid bronze table luminaire engineered to cast a calm downward architectural wash across reading desks and bedside stone ledges.',
            ],
            [
                'id' => 'model-03',
                'tag' => 'Object',
                'name' => 'Cliff Villa 1:100 Study Model',
                'price' => 220,
                'edition' => 'Hand-Cast Gypsum & Walnut Base',
                'image' => 'assets/img/hero-1.jpg',
                'description' => 'Collector-grade architectural massing model cast in fine matte white plaster, capturing the cantilevered roof geometry of Nordic Timber Cliff Villa.',
            ],
            [
                'id' => 'material-04',
                'tag' => 'Atelier Box',
                'name' => 'Studio Material Palette Box',
                'price' => 145,
                'edition' => '6 Curated Architectural Samples',
                'image' => 'assets/img/hero-2.jpg',
                'description' => 'A tactile presentation box containing charred cedar, honed travertine, board-formed concrete, blackened steel, and brushed bronze samples used across our projects.',
            ],
        ];
    }
}
