<?php

class View
{
    private ?string $layout = null;
    private array $sections = [];
    private ?string $currentSection = null;
    private array $data = [];

    public static function render(string $viewName, array $data = []): string
    {
        $engine = new self();
        return $engine->renderView($viewName, $data);
    }

    private function resolvePath(string $viewName): string
    {
        $rel = str_replace('.', '/', $viewName) . '.php';
        $path = WEB_ROOT . '/views/' . $rel;
        if (!file_exists($path)) {
            throw new RuntimeException("View not found: {$viewName} ({$path})");
        }
        return $path;
    }

    public function renderView(string $viewName, array $data = []): string
    {
        $this->data = $data;
        $output = $this->evaluate($this->resolvePath($viewName), $data);

        if ($this->layout !== null) {
            $layoutName = $this->layout;
            $this->layout = null;
            return $this->evaluate($this->resolvePath($layoutName), $data);
        }

        return $output;
    }

    private function evaluate(string $__path, array $__data): string
    {
        extract($__data, EXTR_SKIP);
        ob_start();
        include $__path;
        return ob_get_clean();
    }

    public function extend(string $layout): void
    {
        $this->layout = $layout;
    }

    public function section(string $name): void
    {
        $this->currentSection = $name;
        ob_start();
    }

    public function endSection(): void
    {
        if ($this->currentSection !== null) {
            $this->sections[$this->currentSection] = ob_get_clean();
            $this->currentSection = null;
        }
    }

    public function yieldSection(string $name): string
    {
        return $this->sections[$name] ?? '';
    }

    public function includeView(string $viewName, array $extraData = []): void
    {
        echo $this->evaluate($this->resolvePath($viewName), array_merge($this->data, $extraData));
    }
}
