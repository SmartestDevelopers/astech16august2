<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ExternalProject;
use Carbon\Carbon;

class PopulateExternalProjects extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'external-projects:populate {--count=50}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Populate external projects table with sample data';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $count = $this->option('count');
        
        $this->info('🗑️  Clearing existing external projects...');
        ExternalProject::truncate();
        
        $platforms = ['upwork', 'freelancer', 'fiverr'];
        $categories = [
            'web-development', 'mobile-development', 'design', 'writing', 'marketing',
            'data-entry', 'virtual-assistant', 'translation', 'video-editing', 'seo'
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
            ['Data Analysis', 'Excel', 'Python']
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
            'Design User Interface Mockups'
        ];

        $descriptions = [
            'Looking for an experienced developer to build a professional website with modern design and functionality.',
            'Need a skilled developer to create a mobile application with user-friendly interface and robust backend.',
            'Seeking a creative designer to develop brand identity and visual elements for our growing business.',
            'Require technical writing services for documentation and blog content in the technology sector.',
            'Need digital marketing expertise to improve online presence and drive customer engagement.'
        ];

        $countries = ['USA', 'UK', 'Canada', 'Australia'];
        $experienceLevels = ['entry', 'intermediate', 'expert'];
        $durations = ['1-3 days', '1 week', '2-4 weeks', '1-3 months', '3-6 months'];
        $budgetTypes = ['fixed', 'hourly'];

        $this->info("📝 Creating {$count} external project records...");
        
        $progressBar = $this->output->createProgressBar($count);
        $progressBar->start();

        for ($i = 1; $i <= $count; $i++) {
            $platform = $platforms[array_rand($platforms)];
            $budgetMin = rand(100, 2500);
            $budgetMax = $budgetMin + rand(200, 2000);
            $postedAt = Carbon::now()->subHours(rand(1, 720)); // Within last 30 days
            $isActive = rand(0, 10) > 1; // 90% chance of being active
            $status = $isActive ? 'open' : ['closed', 'assigned', 'expired'][rand(0, 2)];
            
            ExternalProject::create([
                'external_id' => $platform . '_project_' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'platform' => $platform,
                'title' => $titles[array_rand($titles)],
                'description' => $descriptions[array_rand($descriptions)],
                'category' => $categories[array_rand($categories)],
                'skills' => $skillSets[array_rand($skillSets)],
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
                'last_checked_at' => now()->subMinutes(rand(0, 1440))
            ]);
            
            $progressBar->advance();
        }
        
        $progressBar->finish();
        $this->info('');

        $this->info("✅ Created {$count} external project records");
        $this->info('📊 Active projects: ' . ExternalProject::active()->count());
        $this->info('🌟 Featured projects: ' . ExternalProject::featured()->count());
        
        // Show breakdown by platform
        foreach ($platforms as $platform) {
            $count = ExternalProject::byPlatform($platform)->count();
            $this->info("📱 {$platform}: {$count} projects");
        }
        
        $this->info('');
        $this->info('🎉 External Projects data populated successfully!');
        
        return 0;
    }
    
    private function generateExternalUrl($platform, $projectId) {
        $urls = [
            'upwork' => 'https://www.upwork.com/freelance-jobs/' . $projectId,
            'freelancer' => 'https://www.freelancer.com/projects/' . $projectId,
            'fiverr' => 'https://www.fiverr.com/gigs/' . $projectId,
        ];
        
        return $urls[$platform] ?? '#';
    }
}
