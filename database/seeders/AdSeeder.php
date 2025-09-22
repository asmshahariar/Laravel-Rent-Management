<?php

namespace Database\Seeders;

use App\Models\Ad;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ads = [
            [
                'title' => 'Premium Property Management Services',
                'content' => 'Get professional property management services for your rental properties. We handle everything from tenant screening to maintenance.',
                'image_url' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=400&h=200&fit=crop',
                'link_url' => 'https://example.com/property-management',
                'placement' => 'banner',
                'size' => 'large',
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'title' => 'Find Your Dream Home',
                'content' => 'Browse thousands of rental properties in Sylhet. From apartments to houses, find your perfect home today.',
                'image_url' => 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=300&h=200&fit=crop',
                'link_url' => 'https://example.com/dream-home',
                'placement' => 'sidebar',
                'size' => 'medium',
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'title' => 'Real Estate Investment Opportunities',
                'content' => 'Invest in Sylhet\'s growing real estate market. High returns guaranteed with our premium properties.',
                'image_url' => 'https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=300&h=150&fit=crop',
                'link_url' => 'https://example.com/investment',
                'placement' => 'in-content',
                'size' => 'medium',
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'title' => 'Home Insurance - Get Protected',
                'content' => 'Protect your rental property with comprehensive insurance coverage. Get a quote today!',
                'image_url' => 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?w=300&h=150&fit=crop',
                'link_url' => 'https://example.com/insurance',
                'placement' => 'footer',
                'size' => 'small',
                'is_active' => true,
                'display_order' => 1,
            ],
            [
                'title' => 'Furniture Rental Services',
                'content' => 'Furnish your rental property with our premium furniture rental service. Flexible plans available.',
                'image_url' => 'https://images.unsplash.com/photo-1586023492125-27b2c045efd7?w=300&h=200&fit=crop',
                'link_url' => 'https://example.com/furniture',
                'placement' => 'sidebar',
                'size' => 'medium',
                'is_active' => true,
                'display_order' => 2,
            ],
            [
                'title' => 'Moving Services - Reliable & Affordable',
                'content' => 'Professional moving services in Sylhet. We make your relocation stress-free and affordable.',
                'image_url' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=300&h=150&fit=crop',
                'link_url' => 'https://example.com/moving',
                'placement' => 'in-content',
                'size' => 'small',
                'is_active' => true,
                'display_order' => 2,
            ],
        ];

        foreach ($ads as $ad) {
            Ad::create($ad);
        }
    }
}
