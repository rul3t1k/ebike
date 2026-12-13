<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Административная панель';
$this->params['breadcrumbs'][] = $this->title;

$main = [
    ['Заявки на аренду', 'assignment', ['/rental/index'], 'Все заявки клиентов'],
    ['Пользователи', 'group', ['/user/index'], 'Клиенты и администраторы'],
    ['Электровелосипеды', 'electric_bike', ['/bike/admin'], 'Добавление и редактирование'],
];

$dicts = [
    ['Типы велосипедов', 'category', ['/bike-type/index']],
    ['Статусы велосипедов', 'tune', ['/bike-status/index']],
    ['Статусы аренды', 'fact_check', ['/rental-status/index']],
    ['Роли', 'badge', ['/role/index']],
];
?>

<div class="admin-index">

    <h1 class="section-title"><?= Html::encode($this->title) ?></h1>
    <p class="section-lead mb-4">Выберите раздел для управления.</p>

    <div class="row">
        <?php foreach ($main as [$label, $icon, $url, $hint]): ?>
            <div class="col-md-4 mb-4">
                <?= Html::a(
                    '<span class="icon-circle icon-circle--green"><span class="material-symbols-outlined">' . $icon . '</span></span>'
                    . '<span><strong>' . Html::encode($label) . '</strong><small>' . Html::encode($hint) . '</small></span>',
                    $url,
                    ['class' => 'admin-tile']
                ) ?>
            </div>
        <?php endforeach; ?>
    </div>

    <h2 class="h5 mt-2 mb-3">Справочники</h2>

    <div class="row">
        <?php foreach ($dicts as [$label, $icon, $url]): ?>
            <div class="col-md-6 col-lg-3 mb-4">
                <?= Html::a(
                    '<span class="icon-circle icon-circle--sky"><span class="material-symbols-outlined">' . $icon . '</span></span>'
                    . '<span><strong>' . Html::encode($label) . '</strong></span>',
                    $url,
                    ['class' => 'admin-tile']
                ) ?>
            </div>
        <?php endforeach; ?>
    </div>

</div>