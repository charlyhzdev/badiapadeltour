<?php

namespace App\Console\Commands;

use App\Models\Pista;
use Illuminate\Console\Command;

class UpdatePistasImagePaths extends Command
{
    protected $signature = 'pistas:update-image-paths';
    protected $description = 'Actualizar rutas de imágenes de pistas';

    public function handle()
    {
        $this->info('Actualizando rutas de imágenes de pistas...');
        
        $pistas = Pista::whereNotNull('imagen')
            ->where('imagen', 'NOT LIKE', 'assets/Pistas/%')
            ->get();

        if ($pistas->isEmpty()) {
            $this->info('No hay pistas que actualizar.');
            return 0;
        }

        $count = 0;
        foreach ($pistas as $pista) {
            $oldPath = $pista->imagen;
            $fileName = basename($oldPath);
            $newPath = 'assets/Pistas/' . $fileName;
            
            $pista->imagen = $newPath;
            $pista->save();
            
            $this->line("✓ {$pista->nombre}: {$oldPath} → {$newPath}");
            $count++;
        }

        $this->info("\n✅ Se actualizaron {$count} pistas correctamente.");
        return 0;
    }
}
