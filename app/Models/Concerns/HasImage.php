<?php

namespace App\Models\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

trait HasImage
{
    /** URL final da imagem: usado nas views como $model->image_src */
    public function getImageSrcAttribute(): string
    {
        $url = $this->image_url;

        if (! $url) {
            return asset('images/placeholder.svg');
        }

        // Se for um URL absoluto (http://, https://) ou relativo à raiz (/), devolve tal e qual.
        return Str::startsWith($url, ['http://', 'https://', '/']) ? $url : asset($url);
    }

    // Faz upload da imagem para o Cloudinary ou para o storage local, e devolve a URL final.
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
