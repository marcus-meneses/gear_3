<?php

#[AllowDynamicProperties]
class View
{
    private $name;
    public $App;
    public $Data;

    private function __construct($viewName, &$parentApp, $dat)
    {
        $this->name = $viewName;
        $this->App  = &$parentApp;
        $this->Data = $dat;

        $this->afterConstruct();
        $this->render();
    }

    public function __destruct()
    {
        $this->afterDestruct();
    }

    public static function create($viewName, $appReference, $dat)
    {
        return new static($viewName, $appReference, $dat);
    }

    public function afterConstruct()
    {
    }

    public function afterDestruct()
    {
    }

    public function render()
    {
    }

    public function greet()
    {
        echo "View <b>" . $this->e($this->name) . "</b> Online <br/>";
    }

    public function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public function loadTemplateComponent(string $templateSection, array $props = []): void
    {
        if ($this->App->configService->get('template') != false) {
            $fileForInclusion = BACKENDTEMPLATES . $templateSection . '.php';

            if (file_exists($fileForInclusion)) {
                $this->includeIsolated($fileForInclusion, $props);
            } else {
                $this->App->exceptionsService->raise('templateComponentNotFound');
            }
        } else {
            $this->App->exceptionsService->raise('templateComponentInvalid');
        }
    }

    public function loadWidget(string $widgetName, array $props = []): void
    {
        $fileForInclusion = $this->resolveWidgetFile($widgetName);

        if ($fileForInclusion !== null) {
            $this->includeIsolated($fileForInclusion, $props);
        } else {
            $this->App->exceptionsService->raise('widgetNotFound');
        }
    }

    public function renderWidget(string $widgetName, array $props = []): string
    {
        ob_start();
        $this->loadWidget($widgetName, $props);
        return (string) ob_get_clean();
    }

    private function resolveWidgetFile(string $widgetName): ?string
    {
        if (str_contains($widgetName, '.')) {
            $pieces = explode('.', $widgetName, 2);
            $file = MODULES . $pieces[0] . '/widgets/' . $pieces[1] . '.php';
        } else {
            $file = BACKENDTEMPLATES . 'widgets/' . $widgetName . '.php';
        }

        return file_exists($file) ? $file : null;
    }

    private function includeIsolated(string $fileForInclusion, array $props = []): void
    {
        if (!empty($props)) {
            extract($props, EXTR_SKIP);
        }

        require($fileForInclusion);
    }
}
