<?php

namespace App\Services;

use App\Models\ExternalProject;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ProjectAggregatorService
{
    private $allowedCountries = ['USA', 'UK', 'Canada', 'Australia'];
    private $platforms = [
        'upwork' => 'https://www.upwork.com/ab/find-work/api/search',
        'freelancer' => 'https://www.freelancer.com/api/projects/active',
        'fiverr' => 'https://api.fiverr.com/v1/gigs/search',
    ];

    /**
     * Aggregate projects from all platforms
     */
    public function aggregateAllProjects()
    {
        $totalProjects = 0;
        
        foreach ($this->platforms as $platform => $apiUrl) {
            try {
                Log::info("Starting project aggregation for platform: {$platform}");
                $count = $this->aggregateFromPlatform($platform);
                $totalProjects += $count;
                Log::info("Aggregated {$count} projects from {$platform}");
            } catch (\Exception $e) {
                Log::error("Failed to aggregate projects from {$platform}: " . $e->getMessage());
            }
        }
        
        // Clean up expired and closed projects
        $this->cleanupInactiveProjects();
        
        Log::info("Total projects aggregated: {$totalProjects}");
        return $totalProjects;
    }

    /**
     * Aggregate projects from a specific platform
     */
    public function aggregateFromPlatform($platform)
    {
        switch ($platform) {
            case 'upwork':
                return $this->aggregateUpworkProjects();
            case 'freelancer':
                return $this->aggregateFreelancerProjects();
            case 'fiverr':
                return $this->aggregateFiverrProjects();
            default:
                throw new \InvalidArgumentException("Unsupported platform: {$platform}");
        }
    }

    /**
     * Simulate Upwork project aggregation
     * Note: This is a mock implementation as direct API access requires authentication
     */
    private function aggregateUpworkProjects()
    {
        // In real implementation, you would need Upwork API credentials
        // For now, we'll create sample data that resembles Upwork projects
        $sampleProjects = $this->generateSampleProjects('upwork', 10);
        
        $count = 0;
        foreach ($sampleProjects as $projectData) {
            $project = $this->createOrUpdateProject($projectData);
            if ($project->wasRecentlyCreated) {
                $count++;
            }
        }
        
        return $count;
    }

    /**
     * Simulate Freelancer.com project aggregation
     */
    private function aggregateFreelancerProjects()
    {
        $sampleProjects = $this->generateSampleProjects('freelancer', 15);
        
        $count = 0;
        foreach ($sampleProjects as $projectData) {
            $project = $this->createOrUpdateProject($projectData);
            if ($project->wasRecentlyCreated) {
                $count++;
            }
        }
        
        return $count;
    }

    /**
     * Simulate Fiverr project aggregation
     */
    private function aggregateFiverrProjects()
    {
        $sampleProjects = $this->generateSampleProjects('fiverr', 8);
        
        $count = 0;
        foreach ($sampleProjects as $projectData) {
            $project = $this->createOrUpdateProject($projectData);
            if ($project->wasRecentlyCreated) {
                $count++;
            }
        }
        
        return $count;
    }

    /**
     * Create or update external project
     */
    private function createOrUpdateProject($projectData)
    {
        return ExternalProject::updateOrCreate(
            ['external_id' => $projectData['external_id']],
            $projectData
        );
    }

    /**
     * Generate sample projects for testing/demo purposes
     */
    private function generateSampleProjects($platform, $count)
    {
        $projects = [];
        $categories = ExternalProject::getPopularCategories();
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

        for ($i = 0; $i < $count; $i++) {
            $budgetMin = rand(100, 2000);
            $budgetMax = $budgetMin + rand(500, 3000);
            
            $projects[] = [
                'external_id' => $platform . '_' . uniqid(),
                'platform' => $platform,
                'title' => $titles[array_rand($titles)],
                'description' => "Detailed project description for " . $titles[array_rand($titles)] . ". This project requires expertise in various technologies and good communication skills.",
                'category' => $categories[array_rand($categories)],
                'skills' => $skillSets[array_rand($skillSets)],
                'budget_min' => $budgetMin,
                'budget_max' => $budgetMax,
                'budget_type' => rand(0, 1) ? 'fixed' : 'hourly',
                'country' => $this->allowedCountries[array_rand($this->allowedCountries)],
                'client_location' => $this->allowedCountries[array_rand($this->allowedCountries)],
                'experience_level' => ['entry', 'intermediate', 'expert'][rand(0, 2)],
                'duration' => ['1-3 days', '1 week', '2-4 weeks', '1-3 months'][rand(0, 3)],
                'external_url' => $this->generateExternalUrl($platform, $platform . '_' . uniqid()),
                'status' => 'open',
                'posted_at' => Carbon::now()->subHours(rand(1, 168)), // Within last week
                'deadline' => Carbon::now()->addDays(rand(7, 60)),
                'proposals_count' => rand(0, 25),
                'is_featured' => rand(0, 10) > 7, // 30% chance of being featured
                'is_active' => true,
                'last_checked_at' => now()
            ];
        }

        return $projects;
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

    /**
     * Check project status from external platform
     */
    public function checkProjectStatus($externalProject)
    {
        // In real implementation, you would make API calls to check status
        // For simulation, we'll randomly update some projects as closed
        $randomChance = rand(1, 100);
        
        if ($randomChance <= 5) { // 5% chance project is closed
            $externalProject->updateStatus('closed');
            return 'closed';
        } elseif ($randomChance <= 10) { // 5% chance project is assigned
            $externalProject->updateStatus('assigned');
            return 'assigned';
        } else {
            $externalProject->markAsChecked();
            return 'open';
        }
    }

    /**
     * Clean up inactive projects
     */
    public function cleanupInactiveProjects()
    {
        // Remove projects that haven't been checked in 7 days
        $staleProjects = ExternalProject::where('last_checked_at', '<', Carbon::now()->subDays(7))
            ->orWhere('status', '!=', 'open')
            ->get();

        foreach ($staleProjects as $project) {
            $status = $this->checkProjectStatus($project);
            Log::info("Updated project {$project->external_id} status to: {$status}");
        }

        // Deactivate expired projects
        ExternalProject::where('deadline', '<', Carbon::now())
            ->where('status', 'open')
            ->update([
                'status' => 'expired',
                'is_active' => false,
                'last_checked_at' => now()
            ]);

        Log::info("Cleanup completed for inactive projects");
    }

    /**
     * Get platform statistics
     */
    public function getPlatformStats()
    {
        $stats = [];
        
        foreach (array_keys($this->platforms) as $platform) {
            $stats[$platform] = [
                'total' => ExternalProject::byPlatform($platform)->count(),
                'active' => ExternalProject::byPlatform($platform)->active()->count(),
                'recent' => ExternalProject::byPlatform($platform)->recent(7)->count(),
            ];
        }

        $stats['overall'] = [
            'total' => ExternalProject::count(),
            'active' => ExternalProject::active()->count(),
            'recent' => ExternalProject::recent(7)->count(),
            'by_country' => []
        ];

        foreach ($this->allowedCountries as $country) {
            $stats['overall']['by_country'][$country] = ExternalProject::byCountry($country)->active()->count();
        }

        return $stats;
    }

    /**
     * Search projects with filters
     */
    public function searchProjects($filters = [])
    {
        $query = ExternalProject::active();

        if (!empty($filters['country'])) {
            $query->byCountry($filters['country']);
        }

        if (!empty($filters['platform'])) {
            $query->byPlatform($filters['platform']);
        }

        if (!empty($filters['category'])) {
            $query->byCategory($filters['category']);
        }

        if (!empty($filters['skills'])) {
            $query->bySkills($filters['skills']);
        }

        if (!empty($filters['budget_min']) || !empty($filters['budget_max'])) {
            $query->byBudgetRange($filters['budget_min'] ?? null, $filters['budget_max'] ?? null);
        }

        if (!empty($filters['experience_level'])) {
            $query->where('experience_level', $filters['experience_level']);
        }

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('posted_at', 'desc');
    }
}
