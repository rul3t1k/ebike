<?php

/** @var yii\web\View $this */

use yii\bootstrap4\Html;
use yii\helpers\Url;
?>
<footer id="footer" class="eco-footer mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-12 col-md-5">
                <a href="<?= Yii::$app->homeUrl ?>" class="footer-brand">
                    <span class="brand-mark brand-mark--sm"><span class="material-symbols-outlined">electric_bike</span></span>
                    <span class="brand-name">ЭкоВелоТур</span>
                </a>
                <p class="footer-text mt-2">
                    Сервис проката электровелосипедов для спокойных и экологичных прогулок
                    по лесным и парковым эко-тропам.
                </p>
            </div>

            <div class="col-6 col-md-3">
                <h3 class="footer-title">Разделы</h3>
                <ul class="footer-links">
                    <li><?= Html::a('Каталог велосипедов', ['/bike/index']) ?></li>
                    <li><?= Html::a('Маршруты и эко-тропы', Url::to(['/site/index', '#' => 'routes'])) ?></li>
                    <li><?= Html::a('Как арендовать', Url::to(['/site/index', '#' => 'how-to-rent'])) ?></li>
                </ul>
            </div>

            <div class="col-6 col-md-4">
                <h3 class="footer-title">Контакты</h3>
                <ul class="footer-links">
                    <li><a href="tel:+74951234567">+7 (495) 123-45-67</a></li>
                    <li><a href="mailto:hello@ecovelotour.ru">hello@ecovelotour.ru</a></li>
                    <li>ул. Лесная, 14, Эко-парк «Сосновый бор»</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> ЭкоВелоТур. Все права защищены.</span>
            <span>Ежедневно с 09:00 до 21:00</span>
        </div>
    </div>
</footer>