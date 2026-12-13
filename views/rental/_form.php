<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Rental $model */
/** @var yii\widgets\ActiveForm $form */
/** @var array $bikes */
/** @var array $statuses */
/** @var array $users */

// Поля «Пользователь» и «Статус аренды» видит только администратор
$isAdmin = !Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin();

// datetime-local понимает формат 2026-12-12T12:00, а из БД приходит 2026-12-12 12:00:00
$startValue = $model->start_time ? date('Y-m-d\TH:i', strtotime($model->start_time)) : null;
$endValue = $model->end_time ? date('Y-m-d\TH:i', strtotime($model->end_time)) : null;
?>

<div class="rental-form form-card">

    <?php $form = ActiveForm::begin(); ?>

    <div class="row">
        <?php if ($isAdmin): ?>
            <div class="col-sm-6">
                <?= $form->field($model, 'user_id')->dropDownList(
                    $users,
                    ['prompt' => 'Выберите пользователя']
                )->label('Пользователь') ?>
            </div>
        <?php endif; ?>
        <div class="<?= $isAdmin ? 'col-sm-6' : 'col-12' ?>">
            <?= $form->field($model, 'bike_id')->dropDownList(
                $bikes,
                ['prompt' => 'Выберите велосипед']
            )->label('Электровелосипед') ?>
        </div>
    </div>

    <?php if ($isAdmin): ?>
        <?= $form->field($model, 'status_id')->dropDownList(
            $statuses,
            ['prompt' => 'Выберите статус']
        )->label('Статус аренды') ?>
    <?php endif; ?>

    <div class="row">
        <div class="col-sm-6">
            <?= $form->field($model, 'start_time')
                ->input('datetime-local', ['value' => $startValue])
                ->label('Начало аренды') ?>
        </div>
        <div class="col-sm-6">
            <?= $form->field($model, 'end_time')
                ->input('datetime-local', ['value' => $endValue])
                ->label('Окончание аренды') ?>
        </div>
    </div>

    <div class="form-group mt-2 mb-0">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-cta btn-lg']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>