<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'ЭкоВелоТур — Аренда электровелосипедов для прогулок по эко-тропам';
$this->params['fullWidth'] = true; // секции на всю ширину экрана

// --- Данные блоков (потом можно заменить на выборку из БД) ---

$advantages = [
    ['icon' => 'eco', 'tone' => 'green', 'title' => 'Экологичный транспорт',
        'text' => 'Бесшумный ход без выхлопных газов бережёт тишину леса.'],
    ['icon' => 'battery_charging_full', 'tone' => 'sky', 'title' => 'Лёгкий ход до 60 км на заряде',
        'text' => 'Электромотор помогает на подъёмах — прогулка даётся без усталости.'],
    ['icon' => 'verified_user', 'tone' => 'green', 'title' => 'Шлем и замок в комплекте',
        'text' => 'Всё необходимое для безопасной и спокойной поездки уже включено.'],
    ['icon' => 'schedule', 'tone' => 'green', 'title' => 'Бронирование за 2 минуты',
        'text' => 'Быстрая онлайн-заявка без залога и бумажных анкет на месте.'],
];

$routes = [
    ['img' => 'forest.jpg', 'title' => 'Лесная тропа', 'level' => 'Лёгкий', 'tone' => 'green',
        'km' => '12 км', 'time' => '1,5 часа',
        'text' => 'Тенистая дорожка через сосновый бор с выходом к смотровой поляне.'],
    ['img' => 'lake.jpg', 'title' => 'Озёрное кольцо', 'level' => 'Средний', 'tone' => 'sky',
        'km' => '18 км', 'time' => '2,5 часа',
        'text' => 'Живописный круговой маршрут вдоль лесных озёр и деревянных настилов.'],
    ['img' => 'park.jpg', 'title' => 'Парк и набережная', 'level' => 'Лёгкий', 'tone' => 'green',
        'km' => '8 км', 'time' => '1 час',
        'text' => 'Ровная прогулочная аллея вдоль реки — идеальна для семейной поездки.'],
];

$bikes = [
    ['img' => 'bike-city.jpg', 'name' => 'EcoCity Comfort', 'type' => 'Городской', 'tone' => 'green', 'price' => '450',
        'text' => 'Удобная низкая рама, широкое седло и корзина для личных вещей. Запас хода до 55 км.'],
    ['img' => 'bike-mountain.jpg', 'name' => 'TrailForest Pro', 'type' => 'Горный', 'tone' => 'sky', 'price' => '550',
        'text' => 'Мягкая передняя вилка и цепкие покрышки для лесных троп. Запас хода до 60 км.'],
    ['img' => 'bike-folding.jpg', 'name' => 'CompactFold Air', 'type' => 'Складной', 'tone' => 'green', 'price' => '400',
        'text' => 'Лёгкий и манёвренный вариант для парков и набережных. Запас хода до 45 км.'],
];

$steps = [
    ['title' => 'Выберите велосипед', 'text' => 'Подберите подходящую модель и удобное время старта прогулки.'],
    ['title' => 'Оставьте заявку', 'text' => 'Укажите контакты за 2 минуты — мы подготовим велосипед к вашему приезду.'],
    ['title' => 'Катайтесь', 'text' => 'Получите шлем, замок и карту маршрута на старте тропы и наслаждайтесь.'],
];
?>

<!-- 1. Баннер -->
<section class="eco-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <h1 class="eco-hero__title">Арендуйте электровелосипед и откройте эко-тропы</h1>
                <p class="eco-hero__lead">Лёгкие прогулки на природе без усилий и вреда для экологии</p>
                <div class="d-flex flex-wrap gap-3">
                    <?= Html::a('Выбрать велосипед', '#bikes', ['class' => 'btn btn-cta btn-lg pulse-button']) ?>
                    <?= Html::a('Смотреть маршруты', '#routes', ['class' => 'btn btn-outline-light btn-lg']) ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 2. Преимущества -->
<section class="eco-section">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">Почему выбирают ЭкоВелоТур</h2>
            <p class="section-lead">Комфортные электровелосипеды для спокойного отдыха на свежем воздухе без специальной подготовки.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($advantages as $item): ?>
                <div class="col-12 col-sm-6 col-lg-3">
                    <article class="eco-card">
                        <div class="eco-card__body">
                            <span class="icon-circle icon-circle--<?= $item['tone'] ?>">
                                <span class="material-symbols-outlined"><?= $item['icon'] ?></span>
                            </span>
                            <h3 class="eco-card__title mt-3"><?= Html::encode($item['title']) ?></h3>
                            <p class="eco-card__text"><?= Html::encode($item['text']) ?></p>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 3. Популярные маршруты -->
<section id="routes" class="eco-section eco-section--white">
    <div class="container">
        <div class="section-head d-flex flex-wrap align-items-end justify-content-between gap-3">
            <div>
                <h2 class="section-title">Популярные маршруты</h2>
                <p class="section-lead mb-0">Проверенные эко-тропы с ровным покрытием, указателями и зонами отдыха.</p>
            </div>
            <?= Html::a('Все маршруты', '#routes', ['class' => 'link-more']) ?>
        </div>
        <div class="row g-4">
            <?php foreach ($routes as $route): ?>
                <div class="col-12 col-md-4">
                    <article class="eco-card eco-card--surface">
                        <?= Html::img('@web/images/' . $route['img'], ['alt' => $route['title'], 'class' => 'eco-card__img']) ?>
                        <div class="eco-card__body">
                            <div class="d-flex align-items-center justify-content-between gap-2">
                                <h3 class="eco-card__title mb-0"><?= Html::encode($route['title']) ?></h3>
                                <span class="badge-soft badge-soft--<?= $route['tone'] ?>"><?= Html::encode($route['level']) ?></span>
                            </div>
                            <p class="route-meta">
                                <span><span class="material-symbols-outlined">route</span> <?= $route['km'] ?></span>
                                <span><span class="material-symbols-outlined">schedule</span> <?= $route['time'] ?></span>
                            </p>
                            <p class="eco-card__text"><?= Html::encode($route['text']) ?></p>
                        </div>
                        <div class="eco-card__footer">
                            <a href="#routes" class="link-more">Подробнее <span class="material-symbols-outlined">arrow_forward</span></a>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. Популярные велосипеды -->
<section id="bikes" class="eco-section">
    <div class="container">
        <div class="section-head d-flex flex-wrap align-items-end justify-content-between gap-3">
            <div>
                <h2 class="section-title">Популярные электровелосипеды</h2>
                <p class="section-lead mb-0">Каждый велосипед проходит проверку перед выдачей и заряжен на 100%.</p>
            </div>
            <?= Html::a('Весь каталог', ['/bike/index'], ['class' => 'link-more']) ?>
        </div>
        <div class="row g-4">
            <?php foreach ($bikes as $bike): ?>
                <div class="col-12 col-md-4">
                    <article class="eco-card">
                        <?= Html::img('@web/images/' . $bike['img'], ['alt' => $bike['name'], 'class' => 'eco-card__img']) ?>
                        <div class="eco-card__body">
                            <div class="d-flex align-items-start justify-content-between gap-2">
                                <h3 class="eco-card__title mb-0"><?= Html::encode($bike['name']) ?></h3>
                                <span class="badge-soft badge-soft--<?= $bike['tone'] ?>"><?= Html::encode($bike['type']) ?></span>
                            </div>
                            <p class="eco-card__text mt-2"><?= Html::encode($bike['text']) ?></p>
                        </div>
                        <div class="eco-card__footer eco-card__footer--line">
                            <span class="price"><?= $bike['price'] ?> ₽/час</span>
                            <?= Html::a('Забронировать', ['/rental/create'], ['class' => 'btn btn-cta btn-sm']) ?>
                        </div>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 5. Как арендовать -->
<section id="how-to-rent" class="eco-section eco-section--white">
    <div class="container">
        <div class="section-head">
            <h2 class="section-title">Как арендовать</h2>
            <p class="section-lead">Три простых шага отделяют вас от спокойной прогулки на природе.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($steps as $i => $step): ?>
                <div class="col-12 col-md-4">
                    <div class="eco-card eco-card--surface">
                        <div class="eco-card__body">
                            <span class="step-number"><?= $i + 1 ?></span>
                            <h3 class="eco-card__title mt-3"><?= Html::encode($step['title']) ?></h3>
                            <p class="eco-card__text"><?= Html::encode($step['text']) ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 6. Призыв к действию -->
<section class="eco-cta">
    <div class="container">
        <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-4">
            <div>
                <h2 class="section-title">Готовы к прогулке?</h2>
                <p class="section-lead mb-0">Забронируйте электровелосипед онлайн — без залога и лишних формальностей.</p>
            </div>
            <?= Html::a('Оставить заявку', ['/rental/create'], ['class' => 'btn btn-cta btn-lg']) ?>
        </div>
    </div>
</section>