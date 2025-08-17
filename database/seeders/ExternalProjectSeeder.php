<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ExternalProject;
use Carbon\Carbon;

class ExternalProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Clear existing data
        ExternalProject::truncate();

        $platforms = ['upwork', 'freelancer', 'fiverr'];
        $categories = [
            'web-development',
            'mobile-development',
            'design',
            'writing',
            'marketing',
            'data-entry',
            'virtual-assistant',
            'translation',
            'video-editing',
            'seo'
        ];
        
        $skillSets = [
            ['PHP', 'Laravel', 'MySQL'],
            ['JavaScript', 'React', 'Node.js'],
            ['Python', 'Django', 'PostgreSQL'],
            ['Java', 'Spring', 'MongoDB'],
            ['WordPress', 'HTML', 'CSS'],
            ['Mobile App', 'Flutter', 'Firebase'],
            ['UI/UX Design', 'Figma', 'Adobe XD'],
            ['Content Writing', 'SEO', 'Copywriting'],
            ['Digital Marketing', 'Google Ads', 'Facebook Ads'],
            ['Data Analysis', 'Excel', 'Python'],
            ['Vue.js', 'Nuxt.js', 'TypeScript'],
            ['Angular', 'Material Design', 'RxJS'],
            ['React Native', 'iOS', 'Android'],
            ['Shopify', 'WooCommerce', 'E-commerce'],
            ['GraphQL', 'Apollo', 'REST API']
        ];

        $titles = [
            'Build a Modern E-commerce Website',
            'Develop Mobile App for Restaurant',
            'Create Responsive Landing Page',
            'Fix WordPress Website Issues',
            'Design Logo and Brand Identity',
            'Write Technical Blog Articles',
            'Develop REST API Backend',
            'Create Social Media Graphics',
            'Build Customer Management System',
            'Optimize Website for SEO',
            'Develop Flutter Mobile App',
            'Create Database Design',
            'Write Product Descriptions',
            'Build Real Estate Website',
            'Design User Interface Mockups',
            'Develop Online Learning Platform',
            'Create Marketing Automation',
            'Build Inventory Management System',
            'Design Mobile App UI/UX',
            'Develop Booking System',
            'Create Content Management System',
            'Build Social Media Dashboard',
            'Develop Payment Gateway Integration',
            'Create Data Analytics Dashboard',
            'Build Chat Application',
            'Develop API Documentation',
            'Create Video Streaming Platform',
            'Build Project Management Tool',
            'Develop Multi-vendor Marketplace',
            'Create Business Intelligence Dashboard'
        ];

        $descriptions = [
            'Looking for an experienced developer to build a professional website with modern design and functionality.',
            'Need a skilled developer to create a mobile application with user-friendly interface and robust backend.',
            'Seeking a creative designer to develop brand identity and visual elements for our growing business.',
            'Require technical writing services for documentation and blog content in the technology sector.',
            'Need digital marketing expertise to improve online presence and drive customer engagement.',
            'Looking for data entry specialist to manage and organize large datasets efficiently.',
            'Seeking virtual assistant services for administrative tasks and customer support operations.',
            'Need professional translation services for technical documentation in multiple languages.',
            'Looking for video editing services to create engaging content for marketing campaigns.',
            'Require SEO optimization services to improve search engine rankings and visibility.',
            'Need database design and optimization for high-performance web applications.',
            'Looking for API development services to integrate third-party systems seamlessly.',
            'Seeking UI/UX design services to improve user experience and interface design.',
            'Need e-commerce development services for online store with payment integration.',
            'Looking for mobile app development with cross-platform compatibility.'
        ];

        $countries = ['USA', 'UK', 'Canada', 'Australia'];
        $experienceLevels = ['entry', 'intermediate', 'expert'];
        $durations = ['1-3 days', '1 week', '2-4 weeks', '1-3 months', '3-6 months'];
        $budgetTypes = ['fixed', 'hourly'];

        // Generate 100 sample projects
        $projects = [];
        for ($i = 1; $i <= 100; $i++) {
            $platform = $platforms[array_rand($platforms)];
            $budgetMin = rand(100, 2500);
            $budgetMax = $budgetMin + rand(200, 2000);
            $postedAt = Carbon::now()->subHours(rand(1, 720)); // Within last 30 days
            $isActive = rand(0, 10) > 1; // 90% chance of being active
            $status = $isActive ? 'open' : ['closed', 'assigned', 'expired'][rand(0, 2)];

            $projects[] = [
                'external_id' => $platform . '_project_' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'platform' => $platform,
                'title' => $titles[array_rand($titles)],
                'description' => $descriptions[array_rand($descriptions)],
                'category' => $categories[array_rand($categories)],
                'skills' => json_encode($skillSets[array_rand($skillSets)]),
                'budget_min' => $budgetMin,
                'budget_max' => $budgetMax,
                'budget_type' => $budgetTypes[array_rand($budgetTypes)],
                'country' => $countries[array_rand($countries)],
                'client_location' => $countries[array_rand($countries)],
                'experience_level' => $experienceLevels[array_rand($experienceLevels)],
                'duration' => $durations[array_rand($durations)],
                'external_url' => $this->generateExternalUrl($platform, $platform . '_project_' . str_pad($i, 4, '0', STR_PAD_LEFT)),
                'status' => $status,
                'posted_at' => $postedAt,
                'deadline' => $postedAt->copy()->addDays(rand(7, 90)),
                'proposals_count' => rand(0, 35),
                'is_featured' => rand(0, 10) > 7, // 30% chance of being featured
                'is_active' => $isActive,
                'last_checked_at' => now()->subMinutes(rand(0, 1440)), // Within last 24 hours
                'created_at' => $postedAt,
                'updated_at' => now()
            ];
        }

        // Insert in batches for better performance
        $chunks = array_chunk($projects, 20);
        foreach ($chunks as $chunk) {
            ExternalProject::insert($chunk);
        }

        $this->command->info('✅ Created 100 external project records');
        $this->command->info('📊 Active projects: ' . ExternalProject::active()->count());
        $this->command->info('🌟 Featured projects: ' . ExternalProject::featured()->count());
        
        // Show breakdown by platform
        foreach ($platforms as $platform) {
            $count = ExternalProject::byPlatform($platform)->count();
            $this->command->info("📱 {$platform}: {$count} projects");
        }
    }

    /**
     * Generate external URL for project
     */
    private function generateExternalUrl($platform, $projectId)
    {
        $urls = [
            'upwork' => 'https://www.upwork.com/freelance-jobs/' . $projectId,
            'freelancer' => 'https://www.freelancer.com/projects/' . $projectId,
            'fiverr' => 'https://www.fiverr.com/gigs/' . $projectId,
        ];

        return $urls[$platform] ?? '#';
    }
}
