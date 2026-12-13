<?php

namespace app\assets;

use yii\web\AssetBundle;

/**
 * Подключение стилей и шрифтов для проекта «ЭкоВелоТур».
 */
class AppAsset extends AssetBundle
{
    public $basePath = '@webroot';
    public $baseUrl = '@web';

    public $css = [
        // Шрифты: Montserrat (заголовки), Inter (текст)
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700&display=swap',
        // Иконки Material Symbols
        'https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block',
        // Наши стили (подключаются после Bootstrap, поэтому переопределяют его)
        'css/site.css',
    ];

    public $js = [
    ];

    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap4\BootstrapAsset',
    ];
}
