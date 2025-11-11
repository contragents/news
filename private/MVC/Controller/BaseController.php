<?php

use classes\Config;
use JetBrains\PhpStorm\NoReturn;

class BaseController
{
    public static $Request;
    public $Action;

    const VIEW_PATH = __DIR__ . '/../View/';

    const DEFAULT_ACTION = 'index';

    public function __construct(string $action = '', array $request = [])
    {
        static::$Request = $request;

        $this->Action = ($action ?: static::DEFAULT_ACTION) . 'Action';
    }

    public function Run()
    {
        if (is_callable([$this, $this->Action])) {
            return $this->{$this->Action}();
        } else {
            return $this->forbiddenAction();
        }
    }

    public function indexAction(): string
    {
        return $this->render();
    }

    public function testAction(): string
    {
        return include __DIR__ . '/../../command/MigrationWorker.php';
    }

    /**
     * @param string $viewName = 'index'
     * @return string
     */
    protected function render(string $viewName = 'index'): string
    {
        $contr = str_replace('Controller', '', get_called_class());

        return self::include(static::VIEW_PATH . "$contr/{$viewName}View.php") ?: $this->renderCommon('404');
    }

    private function include($filename): string
    {
        if (is_file($filename)) {
            ob_start();
            include $filename;

            return ob_get_clean();
        }

        return '';
    }

    #[NoReturn]
    public function forbiddenAction(): string
    {
        header('HTTP/1.0 403 Forbidden');
        echo 'Forbidden';

        exit;
    }

    public static function forbidden()
    {
        (new self())->forbiddenAction();
    }

    private function renderCommon(string $string): string
    {
        header('HTTP/1.0 404 Not found');
        echo 'Not found';

        exit;
    }
}
