<?php

/** @var yii\web\View $this */

use yii\bootstrap4\Html;
use yii\bootstrap4\Nav;
use yii\bootstrap4\NavBar;
use yii\helpers\Url;
?>
<header id="header">
    <?php
    NavBar::begin([
        'brandLabel' => '<span class="brand-mark"><span class="material-symbols-outlined">electric_bike</span></span>'
            . '<span class="brand-name">ЭкоВелоТур</span>',
        'brandUrl' => Yii::$app->homeUrl,
        'options' => ['class' => 'navbar navbar-expand-lg navbar-dark navbar-eco fixed-top'],
        'innerContainerOptions' => ['class' => 'container'],
    ]);

    $items = [
        ['label' => 'Каталог велосипедов', 'url' => ['/bike/index']],
        ['label' => 'Маршруты и эко-тропы', 'url' => Url::to(['/site/index', '#' => 'routes'])],
        ['label' => 'Как арендовать', 'url' => Url::to(['/site/index', '#' => 'how-to-rent'])],
    ];

    // Клиент видит свои заявки
    if (!Yii::$app->user->isGuest && !Yii::$app->user->identity->isAdmin()) {
        $items[] = ['label' => 'Мои заявки', 'url' => ['/rental/index']];
    }

    // Ссылка на админ-панель — только для администратора
    if (!Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin()) {
        $items[] = ['label' => 'Админ-панель', 'url' => ['/admin/index']];
    }

    echo Nav::widget([
        'options' => ['class' => 'navbar-nav mx-lg-auto'],
        'items' => $items,
    ]);
    ?>
    <div class="navbar-actions">
        <?php if (Yii::$app->user->isGuest): ?>
            <?= Html::a('Регистрация', ['/site/signup'], ['class' => 'nav-link']) ?>
            <?= Html::a('Войти', ['/site/login'], ['class' => 'nav-link']) ?>
        <?php else: ?>
            <?= Html::beginForm(['/site/logout']) ?>
            <?= Html::submitButton('Выйти', ['class' => 'nav-link btn btn-link logout']) ?>
            <?= Html::endForm() ?>
        <?php endif; ?>
        <?= Html::a('Арендовать', ['/rental/create'], ['class' => 'btn btn-cta']) ?>
    </div>
    <?php NavBar::end(); ?>
</header>