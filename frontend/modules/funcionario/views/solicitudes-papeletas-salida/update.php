<?php

/* @var $this yii\web\View */
/* @var $model frontend\modules\funcionario\models\SolicitudesPapeletasSalida */

$this->title = 'Update Solicitudes Papeletas Salida: ' . $model->IdTramite;
$this->params['breadcrumbs'][] = ['label' => 'Solicitudes Papeletas Salidas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->IdTramite, 'url' => ['view', 'IdTramite' => $model->IdTramite]];
$this->params['breadcrumbs'][] = 'Update';
?>

<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <?=$this->render('_form', [
                        'model' => $model,
                        'NombreCompleto' => $NombreCompleto,
                        'unidad' => $unidad,
                    ]) ?>
                </div>
            </div>
        </div>
        <!--.card-body-->
    </div>
    <!--.card-->
</div>