<?php

/** @var yii\web\View $this */
/** @var yii\bootstrap4\ActiveForm $form */
/** @var app\models\SignupForm $model */

use yii\bootstrap4\ActiveForm;
use yii\bootstrap4\Html;

$this->title = 'Регистрация';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="site-signup">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-5">

            <h1 class="section-title"><?= Html::encode($this->title) ?></h1>
            <p class="section-lead mb-4">Создайте аккаунт, чтобы оформлять заявки на аренду электровелосипедов.</p>

            <div class="form-card">
                <?php $form = ActiveForm::begin(['id' => 'signup-form']); ?>

                <?= $form->field($model, 'email')->textInput(['autofocus' => true]) ?>

                <?= $form->field($model, 'phone')->textInput(['placeholder' => '+7 900 000-00-00']) ?>

                <?= $form->field($model, 'password')->passwordInput() ?>

                <?= $form->field($model, 'password_repeat')->passwordInput() ?>

                <div class="form-group mb-3">
                    <?= Html::submitButton('Зарегистрироваться', ['class' => 'btn btn-cta btn-lg btn-block', 'name' => 'signup-button']) ?>
                </div>

                <?php ActiveForm::end(); ?>

                <p class="mb-0 text-center">
                    Уже есть аккаунт? <?= Html::a('Войти', ['/site/login']) ?>
                </p>
            </div>

        </div>
    </div>
</div>