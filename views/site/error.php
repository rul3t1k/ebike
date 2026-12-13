<?php

/** @var yii\web\View $this */
/** @var string $name */
/** @var string $message */
/** @var Exception $exception */

use yii\helpers\Html;
use yii\web\HttpException;

$code = $exception instanceof HttpException ? $exception->statusCode : 500;

$titles = [
    403 => 'Доступ запрещён',
    404 => 'Страница не найдена',
    500 => 'Внутренняя ошибка сервера',
];
$texts = [
    403 => 'У вас нет прав для этого действия.',
    404 => 'Такой страницы не существует.',
    500 => 'На сервере произошла ошибка.',
];

$this->title = ($titles[$code] ?? 'Ошибка') . ' (#' . $code . ')';

// если сообщение уже на русском (наше собственное) — показываем его, иначе стандартный текст
$text = preg_match('/[А-Яа-яЁё]/u', $message) ? $message : ($texts[$code] ?? 'Произошла ошибка.');
?>
<div class="site-error">

    <h1 class="section-title"><?= Html::encode($this->title) ?></h1>

    <div class="alert alert-danger">
        <?= nl2br(Html::encode($text)) ?>
    </div>

    <p>Если вы считаете, что это ошибка сервера, пожалуйста, свяжитесь с нами.</p>

    <p><?= Html::a('Вернуться на главную', Yii::$app->homeUrl, ['class' => 'btn btn-cta']) ?></p>

</div>