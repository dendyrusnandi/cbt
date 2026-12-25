<?php

class RedirectResponse
{
    private string $url;

    public function __construct(string $path)
    {
        if (preg_match('#^https?://#i', $path)) {
            $this->url = $path;
        } else {
            $this->url = url($path);
        }
    }

    public function with(string $key, $value): self
    {
        $_SESSION['_flash'][$key] = $value;
        return $this;
    }

    public function withInput(?array $input = null): self
    {
        $_SESSION['_old'] = $input ?? $_POST;
        return $this;
    }

    public function send(): void
    {
        header('Location: ' . $this->url);
        exit;
    }
}

class JsonResponse
{
    private $data;
    private int $status;

    public function __construct($data, int $status = 200)
    {
        $this->data = $data;
        $this->status = $status;
    }

    public function send(): void
    {
        http_response_code($this->status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($this->data);
        exit;
    }
}

class DownloadResponse
{
    private string $filePath;
    private ?string $downloadName;

    public function __construct(string $filePath, ?string $downloadName = null)
    {
        $this->filePath = $filePath;
        $this->downloadName = $downloadName;
    }

    public function send(): void
    {
        if (!file_exists($this->filePath)) {
            abort(404, 'File not found');
        }
        $name = $this->downloadName ?: basename($this->filePath);
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', $name) . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($this->filePath));
        readfile($this->filePath);
        exit;
    }
}
