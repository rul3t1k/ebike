<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap4\ActiveForm $form */
/** @var app\models\LoginForm $model */

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$this->title = 'Вход';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-login">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">

            <h1 class="section-title"><?= Html::encode($this->title) ?></h1>
            <p class="section-lead mb-4">Войдите, чтобы оформлять заявки на аренду электровелосипедов.</p>

            <div class="form-card">
                <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>

                <?= $form->field($model, 'email')->textInput(['autofocus' => true]) ?>

                <?= $form->field($model, 'password')->passwordInput() ?>

                <div class="form-group mb-0">
                    <?= Html::submitButton('Войти', ['class' => 'btn btn-cta btn-lg btn-block', 'name' => 'login-button']) ?>
                </div>

                <?php ActiveForm::end(); ?>

                <p class="mt-3 mb-0 text-center">
                    Нет аккаунта? <?= Html::a('Зарегистрироваться', ['/site/signup']) ?>
                </p>
            </div>

        </div>
    </div>
</div>