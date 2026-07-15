<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model frontend\modules\funcionario\models\SolicitudesPapeletasSalida */
/* @var $form yii\bootstrap4\ActiveForm */
?>

<div class="solicitudes-papeletas-salida-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'IdPersona')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'TipoSalida')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'FechaSalida')->textInput() ?>

    <?= $form->field($model, 'HoraSalida')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'HoraRetorno')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'CodigoEstado')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'CodigoUsuario')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'Observaciones')->textarea(['rows' => 6]) ?>

    <?= $form->field($model, 'IdTramite')->textInput() ?>

    <?= $form->field($model, 'idUnidad')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
