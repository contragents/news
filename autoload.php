<?php

use classes\Config;

include __DIR__ . '/vendor/autoload.php';

Config::$config = [];

// Парсим параметры из .env
Config::parseEnv();

// Создаем окружение (ДЕВ/ПРОД)
Config::makeEnvironment();
