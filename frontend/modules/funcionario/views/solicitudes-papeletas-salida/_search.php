<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model frontend\modules\funcionario\models\SolicitudesPapeletasSalidaSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="row mt-2">
    <div class="col-md-12">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'IdPersona') ?>

    <?= $form->field($model, 'TipoSalida') ?>

    <?= $form->field($model, 'FechaSalida') ?>

    <?= $form->field($model, 'HoraSalida') ?>

    <?= $form->field($model, 'HoraRetorno') ?>

    <?php // echo $form->field($model, 'CodigoEstado') ?>

    <?php // echo $form->field($model, 'CodigoUsuario') ?>

    <?php // echo $form->field($model, 'Observaciones') ?>

    <?php // echo $form->field($model, 'IdTramite') ?>

    <?php // echo $form->field($model, 'idUnidad') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

    </div>
    <!--.col-md-12-->
</div>
