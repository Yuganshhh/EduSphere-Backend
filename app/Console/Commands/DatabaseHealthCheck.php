<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Redis;

class DatabaseHealthCheck extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'school:health';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check database, cache, and system health';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔍 SchoolSavvy System Health Check');
        $this->newLine();

        $this->info('📊 Running diagnostics...');

        // Database Check
        try {
            $dbStatus = DB::connection()->getPdo();
            $dbVersion = DB::select('SELECT VERSION() as version')[0]->version ?? 'Unknown';
            $this->info('✅ Database: Connected (' . $dbVersion . ')');
        } catch (\Exception $e) {
            $this->error('❌ Database: Connection failed - ' . $e->getMessage());
        }

        // Cache Check
        try {
            Cache::put('health_check', 'ok', 10);
            $cacheStatus = Cache::get('health_check') === 'ok' ? '✅ Working' : '❌ Not working';
            $this->info('✅ Cache: ' . $cacheStatus);
        } catch (\Exception $e) {
            $this->warn('⚠️  Cache: Issue detected');
        }

        $this->newLine();
        $this->info('🎉 Health check completed!');
        $this->comment('Tip: Run `php artisan school:health` regularly.');
    }
}
