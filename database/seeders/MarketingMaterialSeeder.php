<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MarketingMaterial;

class MarketingMaterialSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $materials = [
            // Banners
            [
                'title' => 'English Booster Main Banner',
                'description' => 'High-quality banner showcasing our main programs and campus location',
                'type' => 'banner',
                'content' => null,
                'dimensions' => '1200x400',
                'tags' => ['general', 'main', 'campus'],
                'is_featured' => true,
                'download_count' => 145,
            ],
            [
                'title' => 'TOEFL Preparation Banner',
                'description' => 'Specialized banner for TOEFL preparation courses',
                'type' => 'banner',
                'content' => null,
                'dimensions' => '800x600',
                'tags' => ['toefl', 'online', 'offline'],
                'is_featured' => true,
                'download_count' => 89,
            ],
            [
                'title' => 'Kids Program Banner',
                'description' => 'Colorful and engaging banner for kids English programs',
                'type' => 'banner',
                'content' => null,
                'dimensions' => '1000x500',
                'tags' => ['kids', 'children', 'fun'],
                'is_featured' => true,
                'download_count' => 67,
            ],

            // Social Media Captions
            [
                'title' => 'Instagram Caption - General Promotion',
                'description' => 'Ready-to-use Instagram caption for general course promotion',
                'type' => 'caption',
                'content' => '🚀 Ready to boost your English skills? Join English Booster today! 
                
📍 Located in Pare, Kediri - the legendary English village
💻 Online & offline classes available
🎯 TOEFL, Kids, Teen, and Adult programs
🏆 Proven track record with thousands of successful students

Don\'t wait! Your English journey starts here! 💪

#EnglishBooster #LearnEnglish #Pare #EnglishCourse #TOEFL #KampungInggris

Contact us:
📱 WhatsApp: 0822-3105-0500
📍 Jl. Asparaga No.100, Pare, Kediri',
                'dimensions' => null,
                'tags' => ['instagram', 'general', 'promotion'],
                'is_featured' => true,
                'download_count' => 234,
            ],
            [
                'title' => 'Instagram Stories Template',
                'description' => 'Engaging Instagram stories template for daily promotions',
                'type' => 'social_media',
                'content' => 'Use this template for daily stories promoting different programs. Include student testimonials and success stories.',
                'dimensions' => '1080x1920',
                'tags' => ['instagram', 'stories', 'daily'],
                'is_featured' => true,
                'download_count' => 156,
            ],
            [
                'title' => 'Facebook Post - TOEFL Success',
                'description' => 'Motivational Facebook post highlighting TOEFL success stories',
                'type' => 'caption',
                'content' => '🎉 CONGRATULATIONS to our TOEFL students! 

Another batch of English Booster students achieved amazing TOEFL scores:
✅ Sarah - Score 580 (Target: University abroad)
✅ Ahmad - Score 550 (Target: Scholarship)
✅ Maria - Score 600 (Target: Job requirement)

Want to be next? Our TOEFL preparation program includes:
📚 Comprehensive materials
👨‍🏫 Expert instructors
🎯 Proven strategies
💻 Online & offline options

Ready to achieve your dream TOEFL score? 

#TOEFLPrep #EnglishBooster #StudyAbroad #Scholarship #EnglishSuccess',
                'dimensions' => null,
                'tags' => ['facebook', 'toefl', 'success'],
                'is_featured' => false,
                'download_count' => 78,
            ],

            // Videos
            [
                'title' => 'Campus Tour Video',
                'description' => 'Short video showcasing our Pare campus facilities',
                'type' => 'video',
                'content' => 'Professional video tour of our main campus in Pare, Kediri. Perfect for social media sharing.',
                'dimensions' => '1920x1080',
                'tags' => ['video', 'campus', 'facilities'],
                'is_featured' => true,
                'download_count' => 45,
            ],
            [
                'title' => 'Student Testimonial Video',
                'description' => 'Compilation of student success stories and testimonials',
                'type' => 'video',
                'content' => '3-minute video featuring real student testimonials from various programs.',
                'dimensions' => '1920x1080',
                'tags' => ['video', 'testimonial', 'students'],
                'is_featured' => false,
                'download_count' => 32,
            ],

            // Posters
            [
                'title' => 'Branch Programs Poster',
                'description' => 'Informative poster about programs available in Malang, Sidoarjo, and Nganjuk',
                'type' => 'poster',
                'content' => null,
                'dimensions' => 'A3',
                'tags' => ['poster', 'branches', 'programs'],
                'is_featured' => true,
                'download_count' => 91,
            ],
            [
                'title' => 'Kids Program Poster',
                'description' => 'Fun and colorful poster specifically for kids programs',
                'type' => 'poster',
                'content' => null,
                'dimensions' => 'A4',
                'tags' => ['poster', 'kids', 'colorful'],
                'is_featured' => false,
                'download_count' => 54,
            ],

            // Brochures
            [
                'title' => 'Complete Program Brochure',
                'description' => 'Comprehensive brochure covering all programs and pricing',
                'type' => 'brochure',
                'content' => null,
                'dimensions' => 'Tri-fold A4',
                'tags' => ['brochure', 'complete', 'pricing'],
                'is_featured' => true,
                'download_count' => 167,
            ],
            [
                'title' => 'Online Programs Brochure',
                'description' => 'Detailed brochure focusing on online learning options',
                'type' => 'brochure',
                'content' => null,
                'dimensions' => 'Bi-fold A4',
                'tags' => ['brochure', 'online', 'digital'],
                'is_featured' => false,
                'download_count' => 83,
            ],
        ];

        foreach ($materials as $material) {
            MarketingMaterial::create($material);
        }
    }
}