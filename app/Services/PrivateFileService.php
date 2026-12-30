<?php

namespace App\Services;

use DomainException;
use finfo;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class PrivateFileService
{
    public function storePhoto(UploadedFile $file): array
    {
        return $this->storeUploaded($file, [
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ], 2 * 1024 * 1024, 'Foto harus JPG, PNG, atau WebP maksimal 2 MB.', true);
    }

    public function storeSubmissionPdf(UploadedFile $file): array
    {
        return $this->storeUploaded($file, [
            'application/pdf' => 'pdf',
        ], 2 * 1024 * 1024, 'Dokumen harus berupa PDF maksimal 2 MB.');
    }

    public function storeCertificatePdf(UploadedFile|string $source): string
    {
        if ($source instanceof UploadedFile) {
            return $this->storeUploaded($source, [
                'application/pdf' => 'pdf',
            ], 10 * 1024 * 1024, 'Sertifikat wajib PDF resmi maksimal 10 MB.')['path'];
        }

        if (! is_file($source) || filesize($source) > 10 * 1024 * 1024) {
            throw new DomainException('Sertifikat wajib PDF resmi maksimal 10 MB.');
        }

        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($source);
        if ($mime !== 'application/pdf') {
            throw new DomainException('Sertifikat wajib berformat PDF resmi.');
        }

        $filename = bin2hex(random_bytes(24)).'.pdf';
        Storage::disk('local')->put($filename, (string) file_get_contents($source));

        return $filename;
    }

    public function storeLessonMaterial(UploadedFile $file): array
    {
        return $this->storeUploaded($file, [
            'application/pdf' => 'pdf',
            'video/mp4' => 'mp4',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
        ], 200 * 1024 * 1024, 'Materi harus berupa PDF, MP4, atau PPTX maksimal 200 MB.');
    }

    /**
     * @param  array<string, string>  $allowedMimes
     * @return array{path: string, name: string}
     */
    private function storeUploaded(
        UploadedFile $file,
        array $allowedMimes,
        int $maxBytes,
        string $errorMessage,
        bool $checkImageDimensions = false,
    ): array {
        if (! $file->isValid() || $file->getSize() > $maxBytes) {
            throw new DomainException($errorMessage);
        }

        $realPath = $file->getRealPath();
        $mime = $realPath ? (new finfo(FILEINFO_MIME_TYPE))->file($realPath) : null;

        if (! $mime || ! isset($allowedMimes[$mime])) {
            throw new DomainException($errorMessage);
        }

        if ($checkImageDimensions) {
            $dimensions = getimagesize($realPath);
            if (! $dimensions || $dimensions[0] > 6000 || $dimensions[1] > 6000) {
                throw new DomainException('Ukuran foto maksimal 6000 × 6000 piksel.');
            }
        }

        $storedName = bin2hex(random_bytes(24)).'.'.$allowedMimes[$mime];
        Storage::disk('local')->putFileAs('', $file, $storedName);

        return [
            'path' => $storedName,
            'name' => mb_substr(basename($file->getClientOriginalName()), 0, 180),
        ];
    }
}
