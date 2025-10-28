<?php

namespace App\Console\Commands;

use App\Models\MatchLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CleanupMatches extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'matches:cleanup {--days=30 : Number of days to keep}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Limpia logs de matches antiguos (>30 días)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');

        if ($days < 1) {
            $this->error('❌ El número de días debe ser mayor a 0');
            return Command::FAILURE;
        }

        $this->info("🧹 Iniciando limpieza de logs de matches...");
        $this->info("📅 Eliminando registros con más de {$days} días de antigüedad");
        $this->newLine();

        // Calculate cutoff date
        $cutoffDate = now()->subDays($days);

        try {
            // Count records to delete
            $countToDelete = MatchLog::where('created_at', '<', $cutoffDate)->count();

            if ($countToDelete === 0) {
                $this->info('✓ No hay registros antiguos para eliminar');
                return Command::SUCCESS;
            }

            // Confirm deletion if running interactively
            if (!$this->option('no-interaction')) {
                $confirmed = $this->confirm(
                    "¿Estás seguro de eliminar {$countToDelete} registros creados antes del {$cutoffDate->format('Y-m-d H:i:s')}?",
                    true
                );

                if (!$confirmed) {
                    $this->warn('⚠️  Operación cancelada por el usuario');
                    return Command::SUCCESS;
                }
            }

            // Delete old records
            $deleted = MatchLog::where('created_at', '<', $cutoffDate)->delete();

            $this->newLine();
            $this->info("✅ Limpieza completada exitosamente");
            $this->table(
                ['Métrica', 'Valor'],
                [
                    ['Registros eliminados', number_format($deleted)],
                    ['Fecha límite', $cutoffDate->format('Y-m-d H:i:s')],
                    ['Días de retención', $days],
                ]
            );

            // Log the cleanup action
            Log::info('MatchLog cleanup completed', [
                'deleted_count' => $deleted,
                'cutoff_date' => $cutoffDate->toDateTimeString(),
                'retention_days' => $days,
            ]);

            return Command::SUCCESS;

        } catch (\Exception $e) {
            $this->error('❌ Error durante la limpieza: ' . $e->getMessage());
            
            Log::error('MatchLog cleanup failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return Command::FAILURE;
        }
    }
}
