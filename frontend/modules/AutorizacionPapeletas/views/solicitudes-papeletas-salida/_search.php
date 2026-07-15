<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model frontend\modules\AutorizacionPapeletas\models\SolicitudesPapeletasSalidaSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="row justify-content-center mt-2">
    <div class="col-md-10">
        <?php $form = ActiveForm::begin([
            'action' => ['index'],
            'method' => 'get',
            'options' => ['class' => 'form-inline d-flex justify-content-center align-items-center flex-wrap'],
        ]); ?>

        <div class="form-group mx-2 mb-2">
            <?= $form->field($model, 'IdPersona')->label('ID Persona')->textInput(['class' => 'form-control']) ?>
        </div>
        <div class="form-group mx-2 mb-2">
            <?= $form->field($model, 'FechaSalida')->label('Fecha de Salida')->textInput(['type' => 'date', 'class' => 'form-control']) ?>
        </div>
        <div class="form-group mx-2 mb-2">
            <?= Html::submitButton('Buscar', ['class' => 'btn btn-primary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
