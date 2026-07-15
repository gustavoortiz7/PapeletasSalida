<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model frontend\modules\funcionario\models\SolicitudesPapeletasSalida */

$this->title = 'Create Solicitudes Papeletas Salida';
$this->params['breadcrumbs'][] = ['label' => 'Solicitudes Papeletas Salidas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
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
                        'datosTurnos' => $datosTurnos,
                        'horasAcumuladas' => $horasAcumuladas,
                        'horasAcumuladasTexto' => $horasAcumuladasTexto,
                        'tieneSR' => $tieneSR,
                        'tienePI' => $tienePI,
                        'cantidadParticulares' => $cantidadParticulares,
                    ]) ?>
                </div>
            </div>
        </div>
        <!--.card-body-->
    </div>
    <!--.card-->
</div>