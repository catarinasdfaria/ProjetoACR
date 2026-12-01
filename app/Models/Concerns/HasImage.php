<?php

namespace App\Models\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Partilhado por Product e Category (ambos têm a coluna image_url).
 */
trait HasImage
{
    /** URL final da imagem: usado nas views como $model->image_src */
    public function getImageSrcAttribute(): string
    {
        $url = $this->image_url;

        if (! $url) {
            return asset('images/placeholder.svg');
        }

        // URL completo (Cloudinary) ou caminho absoluto: usa tal como está.
        // Caminho relativo (imagens do seeder em public/images): passa por asset().
        return Str::startsWith($url, ['http://', 'https://', '/']) ? $url : asset($url);
    }

    /**
     * Envia a imagem para o Cloudinary (se CLOUDINARY_URL estiver definido) ou, em
     * desenvolvimento, guarda em storage/app/public. Devolve o URL a guardar na BD.
     */
    public static function uploadImage(UploadedFile $file, string $folder): string
    {
        $cloudUrl = config('cloudinary.url');

        if ($cloudUrl && class_exists(\Cloudinary\Cloudinary::class)) {
            $cloudinary = new \Cloudinary\Cloudinary($cloudUrl);
            $result = $cloudinary->uploadApi()->upload($file->getRealPath(), [
                'folder' => "rolife/{$folder}",
            ]);

            return $result['secure_url'];
        }

        return '/storage/' . $file->store("rolife/{$folder}", 'public');
    }
}
