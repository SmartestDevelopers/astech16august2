<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ProjectAggregatorService;
use App\Models\ExternalProject;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SyncExternalProjects extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'projects:sync 
                            {--platform= : Sync projects from specific platform only}
                            {--cleanup : Also cleanup inactive projects}
                            {--force : Force sync even if last sync was recent}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Sync external projects from freelancing platforms';

    /**
     * Project aggregator service
     */
    protected $projectAggregator;

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(ProjectAggregatorService $projectAggregator)
    {
        parent::__construct();
        $this->projectAggregator = $projectAggregator;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $this->info('🚀 Starting external projects synchronization...');
        $startTime = microtime(true);

        try {
            // Check if we should skip sync based on timing
            if (!$this->option('force') && $this->shouldSkipSync()) {
                $this->info('⏭️  Skipping sync - last sync was recent. Use --force to override.');
                return 0;
            }

            $platform = $this->option('platform');
            $totalProjects = 0;

            if ($platform) {
                // Sync specific platform
                $this->info("📡 Syncing projects from {$platform}...");
                $count = $this->syncPlatform($platform);
                $totalProjects += $count;
            } else {
                // Sync all platforms
                $this->info('📡 Syncing projects from all platforms...');
                $totalProjects = $this->syncAllPlatforms();
            }

            // Cleanup if requested
            if ($this->option('cleanup')) {
                $this->info('🧹 Cleaning up inactive projects...');
                $this->cleanupProjects();
            }

            // Update last sync time
            $this->updateLastSyncTime();

            $endTime = microtime(true);
            $duration = round($endTime - $startTime, 2);
            
            $this->info("✅ Sync completed successfully!");
            $this->info("📊 Total projects synced: {$totalProjects}");
            $this->info("⏱️  Duration: {$duration} seconds");
            
            // Log the sync
            Log::info('External projects sync completed', [
                'platform' => $platform,
                'projects_synced' => $totalProjects,
                'duration' => $duration,
                'cleanup' => $this->option('cleanup')
            ]);

            return 0;

        } catch (\Exception $e) {
            $this->error('❌ Sync failed: ' . $e->getMessage());
            Log::error('External projects sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }

    /**
     * Sync projects from all platforms
     */
    private function syncAllPlatforms()
    {
        $platforms = ExternalProject::getAvailablePlatforms();
        $totalProjects = 0;
        
        $progressBar = $this->output->createProgressBar(count($platforms));
        $progressBar->start();

        foreach ($platforms as $platform => $name) {
            try {
                $count = $this->syncPlatform($platform);
                $totalProjects += $count;
                $this->line(" - {$name}: {$count} projects");
            } catch (\Exception $e) {
                $this->error(" - {$name}: Failed - " . $e->getMessage());
            }
            $progressBar->advance();
        }
        
        $progressBar->finish();
        $this->info('');
        
        return $totalProjects;
    }

    /**
     * Sync projects from specific platform
     */
    private function syncPlatform($platform)
    {
        if (!array_key_exists($platform, ExternalProject::getAvailablePlatforms())) {
            throw new \InvalidArgumentException("Unsupported platform: {$platform}");
        }

        $count = $this->projectAggregator->aggregateFromPlatform($platform);
        return $count;
    }

    /**
     * Cleanup inactive projects
     */
    private function cleanupProjects()
    {
        $this->projectAggregator->cleanupInactiveProjects();
        
        // Additional cleanup - remove very old projects
        $oldProjectsCount = ExternalProject::where('posted_at', '<', Carbon::now()->subDays(60))
            ->where('status', '!=', 'open')
            ->delete();
            
        if ($oldProjectsCount > 0) {
            $this->info("🗑️  Removed {$oldProjectsCount} old projects");
        }
    }

    /**
     * Check if we should skip sync based on timing
     */
    private function shouldSkipSync()
    {
        $lastSync = cache('external_projects_last_sync');
        
        if (!$lastSync) {
            return false;
        }
        
        $lastSyncTime = Carbon::parse($lastSync);
        $minInterval = 30; // minutes
        
        return $lastSyncTime->diffInMinutes(now()) < $minInterval;
    }

    /**
     * Update last sync time in cache
     */
    private function updateLastSyncTime()
    {
        cache(['external_projects_last_sync' => now()->toISOString()], now()->addDays(1));
    }

    /**
     * Get sync statistics
     */
    private function showStatistics()
    {
        $stats = $this->projectAggregator->getPlatformStats();
        
        $this->info('📈 Current Statistics:');
        $this->table(
            ['Platform', 'Total', 'Active', 'Recent'],
            collect($stats)->except('overall')->map(function ($data, $platform) {
                return [
                    ucfirst($platform),
                    $data['total'],
                    $data['active'],
                    $data['recent']
                ];
            })->values()->toArray()
        );

        $this->info('🌍 By Country:');
        foreach ($stats['overall']['by_country'] as $country => $count) {
            $this->line(" - {$country}: {$count} projects");
        }
    }

    /**
     * Validate specific project status
     */
    private function validateProjectStatus($externalId)
    {
        $project = ExternalProject::where('external_id', $externalId)->first();
        
        if (!$project) {
            $this->error("Project not found: {$externalId}");
            return;
        }

        $oldStatus = $project->status;
        $newStatus = $this->projectAggregator->checkProjectStatus($project);
        
        if ($oldStatus !== $newStatus) {
            $this->info("Updated project {$externalId}: {$oldStatus} → {$newStatus}");
        } else {
            $this->info("Project {$externalId} status unchanged: {$oldStatus}");
        }
    }
}
