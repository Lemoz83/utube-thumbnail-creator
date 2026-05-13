<?php

namespace App\Controllers;

use App\Models\GenerationLogModel;
use App\Services\GeminiImageService;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;

class FaceSwapController extends BaseController
{
    public function index(): string
    {
        return view('faceswap/index');
    }

    public function generate(): ResponseInterface
    {
        $rules = [
            'thumbnail'    => 'uploaded[thumbnail]|is_image[thumbnail]|mime_in[thumbnail,image/jpg,image/jpeg,image/png,image/webp]|max_size[thumbnail,10240]',
            'portrait'     => 'uploaded[portrait]|is_image[portrait]|mime_in[portrait,image/jpg,image/jpeg,image/png,image/webp]|max_size[portrait,10240]',
            'instructions' => 'permit_empty|max_length[1000]',
        ];

        if (! $this->validate($rules)) {
            return $this->response->setStatusCode(422)->setJSON(['status' => false, 'errors' => $this->validator->getErrors()]);
        }

        $thumbnail    = $this->request->getFile('thumbnail');
        $portrait     = $this->request->getFile('portrait');
        $instructions = (string) $this->request->getPost('instructions');

        $thumbnailName = $thumbnail->getRandomName();
        $portraitName  = $portrait->getRandomName();
        $thumbnail->move(WRITEPATH . 'uploads', $thumbnailName, true);
        $portrait->move(WRITEPATH . 'uploads', $portraitName, true);

        $thumbnailUpload = new \CodeIgniter\HTTP\Files\UploadedFile(
            WRITEPATH . 'uploads/' . $thumbnailName,
            $thumbnailName,
            mime_content_type(WRITEPATH . 'uploads/' . $thumbnailName),
            filesize(WRITEPATH . 'uploads/' . $thumbnailName),
            UPLOAD_ERR_OK
        );
        $portraitUpload = new \CodeIgniter\HTTP\Files\UploadedFile(
            WRITEPATH . 'uploads/' . $portraitName,
            $portraitName,
            mime_content_type(WRITEPATH . 'uploads/' . $portraitName),
            filesize(WRITEPATH . 'uploads/' . $portraitName),
            UPLOAD_ERR_OK
        );

        try {
            $service = new GeminiImageService();
            $prompt = $service->buildPrompt($instructions);
            $generatedBase64 = $service->generateFaceSwap($thumbnailUpload, $portraitUpload, $prompt);

            $binary = base64_decode($generatedBase64, true);
            if ($binary === false) {
                throw new \RuntimeException('Invalid image payload returned by AI service.');
            }

            $resultName = pathinfo($thumbnailName, PATHINFO_FILENAME) . '-faceswap.webp';
            file_put_contents(WRITEPATH . 'generated/' . $resultName, $binary);

            (new GenerationLogModel())->insert([
                'thumbnail_path' => 'uploads/' . $thumbnailName,
                'portrait_path'  => 'uploads/' . $portraitName,
                'prompt'         => $prompt,
                'result_path'    => 'generated/' . $resultName,
                'created_at'     => date('Y-m-d H:i:s'),
            ]);

            return $this->response->setJSON([
                'status'        => true,
                'image_url'     => site_url('generated/' . $resultName),
                'download_url'  => site_url('download/' . $resultName),
                'thumbnail_url' => site_url('uploads/' . $thumbnailName),
                'portrait_url'  => site_url('uploads/' . $portraitName),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Face swap failed: {message}', ['message' => $e->getMessage()]);
            return $this->response->setStatusCode(500)->setJSON(['status' => false, 'message' => $e->getMessage()]);
        }
    }

    public function serveGenerated(string $filename): ResponseInterface
    {
        return $this->serveFile(WRITEPATH . 'generated/' . basename($filename), $filename, true);
    }

    public function serveUpload(string $filename): ResponseInterface
    {
        return $this->serveFile(WRITEPATH . 'uploads/' . basename($filename), $filename, true);
    }

    public function download(string $filename): ResponseInterface
    {
        return $this->serveFile(WRITEPATH . 'generated/' . basename($filename), $filename, false);
    }

    private function serveFile(string $path, string $filename, bool $inline): ResponseInterface
    {
        if (! is_file($path)) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (! $inline) {
            return $this->response->download($path, null)->setFileName($filename);
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
            ->setBody((string) file_get_contents($path));
    }
}
