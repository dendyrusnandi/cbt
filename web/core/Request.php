<?php

class UploadedFile
{
    public string $name;
    public string $type;
    public string $tmpName;
    public int $error;
    public int $size;

    public function __construct(array $file)
    {
        $this->name = $file['name'] ?? '';
        $this->type = $file['type'] ?? '';
        $this->tmpName = $file['tmp_name'] ?? '';
        $this->error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        $this->size = (int) ($file['size'] ?? 0);
    }

    public function isValid(): bool
    {
        return $this->error === UPLOAD_ERR_OK && $this->tmpName !== '' && file_exists($this->tmpName);
    }

    public function getClientOriginalName(): string
    {
        return $this->name;
    }

    public function getClientOriginalExtension(): string
    {
        return strtolower(pathinfo($this->name, PATHINFO_EXTENSION));
    }

    public function getPathname(): string
    {
        return $this->tmpName;
    }

    public function getSize(): int
    {
        return $this->size;
    }

    public function move(string $directory, string $filename): bool
    {
        if (!is_dir($directory)) {
            @mkdir($directory, 0775, true);
        }
        $dest = rtrim($directory, '/') . '/' . $filename;
        if (is_uploaded_file($this->tmpName)) {
            return move_uploaded_file($this->tmpName, $dest);
        }
        return @copy($this->tmpName, $dest);
    }

    public function store(string $relativeDir): string
    {
        $ext = $this->getClientOriginalExtension();
        $fileName = bin2hex(random_bytes(16)) . ($ext ? '.' . $ext : '');
        $targetDir = WEB_ROOT . '/' . trim($relativeDir, '/');
        $this->move($targetDir, $fileName);
        return trim($relativeDir, '/') . '/' . $fileName;
    }
}

class Request implements ArrayAccess
{
    private array $data = [];
    private array $files = [];
    private string $method;
    private string $path;

    public function __construct()
    {
        $this->method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

        $rawBody = file_get_contents('php://input');
        $json = [];
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        if (stripos($contentType, 'application/json') !== false && $rawBody !== '') {
            $decoded = json_decode($rawBody, true);
            if (is_array($decoded)) {
                $json = $decoded;
            }
        }

        $this->data = array_merge($_GET, $_POST, $json);

        if ($this->method === 'POST' && !empty($this->data['_method'])) {
            $spoof = strtoupper((string) $this->data['_method']);
            if (in_array($spoof, ['PUT', 'PATCH', 'DELETE'], true)) {
                $this->method = $spoof;
            }
        }

        $this->files = $this->normalizeFiles($_FILES);

        // Compute path relative to BASE_PATH
        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = BASE_PATH;
        if ($base !== '' && str_starts_with($uri, $base)) {
            $uri = substr($uri, strlen($base));
        }
        $uri = '/' . trim($uri, '/');
        if ($uri === '/index.php') {
            $uri = '/';
        }
        $this->path = $uri;
    }

    private function normalizeFiles(array $rawFiles): array
    {
        $normalized = [];
        foreach ($rawFiles as $key => $info) {
            if (!isset($info['name'])) {
                continue;
            }
            if (is_array($info['name'])) {
                $list = [];
                foreach ($info['name'] as $i => $name) {
                    if ($name === '' || ($info['error'][$i] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                        continue;
                    }
                    $uf = new UploadedFile([
                        'name' => $name,
                        'type' => $info['type'][$i] ?? '',
                        'tmp_name' => $info['tmp_name'][$i] ?? '',
                        'error' => $info['error'][$i] ?? UPLOAD_ERR_NO_FILE,
                        'size' => $info['size'][$i] ?? 0,
                    ]);
                    if ($uf->isValid()) {
                        $list[] = $uf;
                    }
                }
                $normalized[$key] = $list;
            } else {
                if ($info['name'] !== '' && ($info['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                    $uf = new UploadedFile($info);
                    if ($uf->isValid()) {
                        $normalized[$key] = $uf;
                    }
                }
            }
        }
        return $normalized;
    }

    public function method(): string
    {
        return $this->method;
    }

    public function path(): string
    {
        return $this->path;
    }

    public function all(): array
    {
        return $this->data;
    }

    public function input(string $key, $default = null)
    {
        return array_key_exists($key, $this->data) ? $this->data[$key] : $default;
    }

    public function get(string $key, $default = null)
    {
        return $this->input($key, $default);
    }

    public function file(string $key)
    {
        $f = $this->files[$key] ?? null;
        if (is_array($f) && empty($f)) {
            return null;
        }
        return $f;
    }

    public function validate(array $rules): array
    {
        $errors = [];
        $validated = [];

        foreach ($rules as $field => $ruleStr) {
            $ruleList = is_array($ruleStr) ? $ruleStr : explode('|', $ruleStr);
            $fileVal = $this->file($field);
            $val = $this->input($field);

            $isFileField = in_array('file', $ruleList, true) || in_array('image', $ruleList, true);

            foreach ($ruleList as $rule) {
                if ($rule === 'required') {
                    if ($isFileField) {
                        if ($fileVal === null) {
                            $errors[$field] = "Field {$field} wajib diisi.";
                            break;
                        }
                    } elseif ($val === null || (is_string($val) && trim($val) === '')) {
                        $errors[$field] = "Field {$field} wajib diisi.";
                        break;
                    }
                } elseif (str_starts_with($rule, 'email')) {
                    if ($val !== null && $val !== '' && !filter_var($val, FILTER_VALIDATE_EMAIL)) {
                        $errors[$field] = "Format email tidak valid.";
                        break;
                    }
                } elseif (str_starts_with($rule, 'unique:')) {
                    $parts = explode(',', substr($rule, 7));
                    $table = $parts[0];
                    $col = $parts[1] ?? $field;
                    if ($val !== null && $val !== '') {
                        $exists = Database::fetchOne("SELECT 1 FROM `{$table}` WHERE `{$col}` = ? LIMIT 1", [$val]);
                        if ($exists) {
                            $errors[$field] = "Data {$field} sudah terdaftar.";
                            break;
                        }
                    }
                } elseif (str_starts_with($rule, 'max:')) {
                    $max = (int) substr($rule, 4);
                    if ($isFileField && $fileVal instanceof UploadedFile) {
                        if ($fileVal->getSize() > $max * 1024) {
                            $errors[$field] = "Ukuran file {$field} melebihi batas {$max} KB.";
                            break;
                        }
                    } elseif (!$isFileField && is_string($val) && mb_strlen($val) > $max) {
                        $errors[$field] = "Field {$field} maksimal {$max} karakter.";
                        break;
                    }
                } elseif ($rule === 'image' && $fileVal instanceof UploadedFile) {
                    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
                    if (!in_array($fileVal->getClientOriginalExtension(), $allowed, true)) {
                        $errors[$field] = "File {$field} harus berupa gambar.";
                        break;
                    }
                }
            }

            if (!$isFileField && array_key_exists($field, $this->data)) {
                $validated[$field] = $val;
            }
        }

        if (!empty($errors)) {
            $_SESSION['_errors'] = $errors;
            $_SESSION['_old'] = $this->data;
            $back = $_SERVER['HTTP_REFERER'] ?? url('/');
            header('Location: ' . $back);
            exit;
        }

        return $validated;
    }

    public function __get(string $key)
    {
        if (array_key_exists($key, $this->data)) {
            return $this->data[$key];
        }
        if (array_key_exists($key, $this->files)) {
            return $this->files[$key];
        }
        return null;
    }

    public function __isset(string $key): bool
    {
        return array_key_exists($key, $this->data) || array_key_exists($key, $this->files);
    }

    public function offsetExists($offset): bool
    {
        return isset($this->data[$offset]);
    }

    public function offsetGet($offset): mixed
    {
        return $this->data[$offset] ?? null;
    }

    public function offsetSet($offset, $value): void
    {
        $this->data[$offset] = $value;
    }

    public function offsetUnset($offset): void
    {
        unset($this->data[$offset]);
    }
}
