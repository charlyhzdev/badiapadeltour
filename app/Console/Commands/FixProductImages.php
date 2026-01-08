<?php

namespace App\Console\Commands;

use App\Models\Tienda\Producto;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class FixProductImages extends Command
{
    protected $signature = 'productos:fix-images';
    protected $description = 'Fix product images by checking filesystem and updating database';

    public function handle()
    {
        $this->info('Buscando imágenes de productos...');
        
        $productosDir = public_path('assets/Productos');
        if (!File::exists($productosDir)) {
            $this->error("Directorio de productos no encontrado: {$productosDir}");
            return;
        }

        $productos = Producto::all();
        $fixed = 0;

        foreach ($productos as $producto) {
            // Buscar carpeta del producto
            $folders = File::directories($productosDir);
            
            foreach ($folders as $folder) {
                $folderName = basename($folder);
                
                // Check if this folder contains images for this product
                $files = File::files($folder);
                
                foreach ($files as $file) {
                    $fileName = $file->getFilename();
                    
                    // Si es la imagen principal, actualizar la base de datos
                    if (strpos($fileName, 'principal') !== false) {
                        $relativePath = "assets/Productos/" . $folderName . "/" . $fileName;
                        
                        // Verificar si el producto ya tiene esta imagen
                        if ($producto->imagen !== $relativePath) {
                            $producto->imagen = $relativePath;
                            $producto->save();
                            $this->info("✓ Actualizado: {$producto->nombre} -> {$fileName}");
                            $fixed++;
                        }
                    }
                }
            }
        }

        // También buscar productos que no tengan imagen pero deberían tenerla
        foreach ($productos as $producto) {
            if (empty($producto->imagen)) {
                $folders = File::directories($productosDir);
                
                foreach ($folders as $folder) {
                    $folderName = basename($folder);
                    $files = File::files($folder);
                    
                    foreach ($files as $file) {
                        if (strpos($file->getFilename(), 'principal') !== false) {
                            // Intentar coincidir por nombre
                            $nombreLimpio = iconv('UTF-8', 'ASCII//TRANSLIT', $producto->nombre);
                            $nombreLimpio = preg_replace('/[^a-zA-Z0-9]/', '', $nombreLimpio);
                            
                            if (strpos($file->getFilename(), $nombreLimpio) !== false) {
                                $relativePath = "assets/Productos/" . $folderName . "/" . $file->getFilename();
                                $producto->imagen = $relativePath;
                                $producto->save();
                                $this->info("✓ Asignada imagen: {$producto->nombre} -> {$file->getFilename()}");
                                $fixed++;
                                break;
                            }
                        }
                    }
                }
            }
        }

        $this->info("\n✓ Proceso completado. {$fixed} productos actualizados.");
    }
}
