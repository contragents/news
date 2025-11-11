<?php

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

    /**
     * @param string $viewName = 'Index'
     * @return string
     */
    protected function render($viewName = 'index'): string
    {
        GLOBAL $controller;
        $contr = str_replace('Controller', '', $controller);
        $res = self::include(static::VIEW_PATH . "$contr/{$viewName}View.php");

        return $res;
    }

    private function include($filename)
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
}
