<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\SolicitudesPapeletasSalida */
/* @var $unidad string */
/* @var $nombreCompleto string */
/* @var $estadoDesc string */
/* @var $tipoSalidaDesc string */

$this->title = 'Acceder a Solicitud';
$this->params['breadcrumbs'][] = ['label' => 'Solicitudes Papeletas Salidas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8 col-sm-10">
            <div class="card shadow-sm border-0 mt-4" style="font-size:0.97em;">
                <div class="card-header bg-gradient-primary text-white text-center" style="font-size:1.3em; font-weight:600; padding: 0.7em 1em;">
                    <i class="fas fa-id-card-alt mr-2"></i> Detalle de Solicitud de Papeleta
                </div>
                <div class="card-body p-3">
                    <div class="row">
                        <div class="col-12">
                            <h5 class="mb-3 text-primary" style="font-size:1.05em;"><b><i class="fas fa-user mr-1"></i>Datos del Funcionario</b></h5>
                            <table class="table table-bordered table-hover table-sm mb-3 bg-white rounded shadow-sm" style="font-size:0.97em;">
                                <tr>
                                    <th class="bg-light text-left" style="width:35%">Nombre Completo</th>
                                    <td><?= Html::encode($nombreCompleto) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-left">Unidad</th>
                                    <td><?= Html::encode($unidad) ?></td>
                                </tr>
                            </table>
                            <h5 class="mb-3 text-primary" style="font-size:1.05em;"><b><i class="fas fa-file-alt mr-1"></i>Datos de la Solicitud</b></h5>
                            <table class="table table-bordered table-hover table-sm mb-3 bg-white rounded shadow-sm" style="font-size:0.97em;">
                                <tr>
                                    <th class="bg-light text-left" style="width:35%">Tipo de Salida</th>
                                    <td><span class="badge badge-info p-2" style="font-size:1em;"><?= Html::encode($tipoSalidaDesc) ?></span></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-left">Salida Particular</th>
                                    <td>
                                        <?php
                                        if ($model->SalidaParticular === 'PI') {
                                            echo '<span class="badge badge-warning p-2">Particular Ingreso</span>';
                                        } elseif ($model->SalidaParticular === 'SR') {
                                            echo '<span class="badge badge-danger p-2">Particular Sin Retorno</span>';
                                        } elseif ($model->SalidaParticular === '' || $model->SalidaParticular === null) {
                                            echo '<span class="text-muted">(No aplica)</span>';
                                        } else {
                                            echo Html::encode($model->SalidaParticular);
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-left">Fecha de Salida</th>
                                    <td><i class="far fa-calendar-alt mr-1"></i><?= $model->FechaSalida ? date('d/m/Y', strtotime($model->FechaSalida)) : '' ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-left">Hora de Salida</th>
                                    <td><i class="far fa-clock mr-1"></i><?= Html::encode($model->HoraSalida) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-left">Hora de Retorno</th>
                                    <td><i class="far fa-clock mr-1"></i><?= Html::encode($model->HoraRetorno) ?></td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-left">Estado</th>
                                    <td>
                                        <?php
                                        $estados = [
                                            'P' => ['Pendiente', 'secondary'],
                                            'A' => ['Aceptado', 'success'],
                                            'R' => ['Rechazado', 'danger'],
                                            'T' => ['Terminado', 'primary'],
                                            'D' => ['Despachado', 'info'],
                                        ];
                                        $estado = $model->CodigoEstado;
                                        if (isset($estados[$estado])) {
                                            echo '<span class="badge badge-' . $estados[$estado][1] . ' p-2">' . $estados[$estado][0] . '</span>';
                                        } else {
                                            echo Html::encode($estadoDesc);
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="bg-light text-left">Motivo y lugar de salida</th>
                                    <td><span class="text-muted"></span></td>
                                </tr>
                            </table>
                            <hr>
                            <div class="form-group d-flex justify-content-center align-items-center mt-2">
                                <?= Html::a('<i class="fas fa-arrow-left mr-1"></i> Volver', ['index'], ['class' => 'btn btn-secondary btn-sm px-3']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>