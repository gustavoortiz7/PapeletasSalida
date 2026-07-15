<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Label\LabelAlignment;
use yii\helpers\Url;


// Obtener la URL pública de ngrok si está definida en params
$ngrokUrl = Yii::$app->params['ngrokUrl'] ?? null;
/* @var $this yii\web\View */
/* @var $model frontend\modules\funcionario\models\SolicitudesPapeletasSalida */

// Detectar si es AJAX
if (Yii::$app->request->isAjax) {
    $this->context->layout = false;
?>
    <div class="d-flex justify-content-center align-items-center w-100" style="min-height: 60vh;">
        <div class="p-3 w-100" style="max-width: 700px;">
            <div class="mb-3 d-flex justify-content-end">
                <?php if ($model->TipoSalida == 'SU' && $model->CodigoEstado == 'A'): ?>
                    <button class="btn btn-secondary" onclick="printModalDetalle()"><i class="fa fa-print"></i> Imprimir</button>
                <?php endif; ?>
            </div>
            <div id="modal-detalle-papeleta">
                <h4 class="text-center mb-4">Detalle de la Papeleta de Salida</h4>
                <table class="table table-bordered table-striped table-hover shadow-sm rounded bg-white" style="font-size:1.08em;">
                    <tbody>
                        <tr class="table-active">
                            <th style="width: 180px;">Trámite N°</th>
                            <td><b><?= Html::encode($model->IdTramite) ?></b></td>
                        </tr>
                        <tr>
                            <th>Funcionario</th>
                            <td><b><?= !empty($nombreCompleto) ? Html::encode($nombreCompleto) : Html::encode($model->IdPersona) ?></b></td>
                        </tr>
                        <tr>
                            <th>Unidad</th>
                            <td><?= !empty($nombreUnidad) ? '<b>' . Html::encode($nombreUnidad) . '</b>' : Html::encode($model->idUnidad) ?></td>
                        </tr>
                        <tr>
                            <th>Usuario</th>
                            <td><?= Html::encode($model->CodigoUsuario) ?></td>
                        </tr>
                        <tr>
                            <th>Tipo de Salida</th>
                            <td><span class="badge badge-info" style="font-size:1em;">
                                <?= $model->TipoSalida == 'SO' ? 'Salida Oficial' : ($model->TipoSalida == 'SU' ? 'Salida Seguro Universitario' : ($model->TipoSalida == 'SP' ? 'Salida Particular' : Html::encode($model->TipoSalida))) ?>
                            </span></td>
                        </tr>
                        <tr>
                            <th>Salida Particular</th>
                            <td>
                                <?php
                                if ($model->SalidaParticular === 'PI') {
                                    echo '<span class="badge badge-secondary">Particular Ingreso</span>';
                                } elseif ($model->SalidaParticular === 'SR') {
                                    echo '<span class="badge badge-warning">Particular Sin Retorno</span>';
                                } elseif ($model->SalidaParticular === '' || $model->SalidaParticular === null) {
                                    echo '<span class="text-muted">(No aplica)</span>';
                                } else {
                                    echo Html::encode($model->SalidaParticular);
                                }
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Fecha de Salida</th>
                            <td><i class="fa fa-calendar mr-1"></i> <?= $model->FechaSalida ? date('d/m/Y', strtotime($model->FechaSalida)) : '' ?></td>
                        </tr>
                        <tr>
                            <th>Hora de Salida</th>
                            <td><i class="fa fa-clock-o mr-1"></i> <?= Html::encode($model->HoraSalida) ?></td>
                        </tr>
                        <tr>
                            <th>Hora de Retorno</th>
                            <td><i class="fa fa-clock-o mr-1"></i> <?= Html::encode($model->HoraRetorno) ?></td>
                        </tr>
                        <tr>
                            <th>Estado</th>
                            <td>
                                <?php
                                $estados = [
                                    'P' => ['Pendiente', 'secondary'],
                                    'A' => ['Aceptado', 'success'],
                                    'R' => ['Rechazado', 'danger'],
                                    'T' => ['Terminado', 'primary'],
                                    'D' => ['Despachado', 'info'],
                                ];
                                $estado = isset($estados[$model->CodigoEstado]) ? $estados[$model->CodigoEstado] : [Html::encode($model->CodigoEstado), 'dark'];
                                echo '<span class="badge badge-' . $estado[1] . '" style="font-size:1em;">' . $estado[0] . '</span>';
                                ?>
                            </td>
                        </tr>
                        <tr>
                            <th>Observaciones</th>
                            <td><?= nl2br(Html::encode($model->Observaciones)) ?></td>
                        </tr>
                    </tbody>
                </table>
                <!-- QRs ...existing code... -->
                <!-- Firma -->
                <div class="mt-5 mb-3 text-center" id="firma-papeleta">
                    <div style="height:60px;"></div>
                    <div style="border-top:1.5px solid #333; width:220px; margin:0 auto;"></div>
                    <div class="mt-1" style="font-size:1.1em; color:#333;">Firma y Sello</div>
                </div>
                <!-- Fin Firma -->
            </div>
        </div>
    </div>
    <script>
        function printModalDetalle() {
            var contenido = document.getElementById('modal-detalle-papeleta').innerHTML;
            var ventana = window.open('', '', 'height=700,width=900');
            ventana.document.write('<html><head><title>Imprimir Detalle</title>');
            ventana.document.write('<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">');
            // Bloque de estilos para controlar el ancho y centrado
            ventana.document.write('<style>\n.print-container { max-width: 900px; margin: 40px auto; padding: 24px; background: #fff; box-shadow: 0 0 8px #eee; }\nbody { background: #fff !important; }\n@media print {\n  body { background: #fff !important; }\n  .print-container { box-shadow: none; }\n}\n</style>');
            ventana.document.write('</head><body style="background:white;">');
            ventana.document.write('<div class="print-container">' + contenido + '</div>');
            ventana.document.write('</body></html>');
            ventana.document.close();
            ventana.focus();
            setTimeout(function() {
                ventana.print();
                ventana.close();
            }, 500);
            return true;
        }
    </script>
<?php
    return;
}

$this->title = 'Detalle de Solicitud de Papeleta de Salida';
$this->params['breadcrumbs'][] = ['label' => 'Solicitudes Papeletas Salidas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card">
                <div class="card-body">
                    <!-- Botón imprimir alineado a la derecha y separado -->
                    <div class="row mb-3 d-print-none">
                        <div class="col-6 d-flex justify-content-start">
                            <?= Html::a('<i class="fa fa-arrow-left"></i> Atrás', ['index'], ['class' => 'btn btn-primary']) ?>
                        </div>
                    </div>
                    <div class="solicitud-impresion p-4 border rounded bg-white">
                        <h4 class="text-center mb-4">Solicitud de Papeleta de Salida</h4>
                        <table class="table table-bordered table-striped table-hover shadow-sm rounded bg-white" style="font-size:1.08em;">
                            <tbody>
                                <tr class="table-active">
                                    <th style="width: 180px;">ID Trámite</th>
                                    <td><b><?= Html::encode($model->IdTramite) ?></b></td>
                                </tr>
                                <tr>
                                    <th>ID Persona (Funcionario)</th>
                                    <td><?= Html::encode($model->IdPersona) ?><?php if (!empty($nombreCompleto)): ?> - <b><?= Html::encode($nombreCompleto) ?></b><?php endif; ?></td>
                                </tr>
                                <tr>
                                    <th>ID Unidad</th>
                                    <td><?= Html::encode($model->idUnidad) ?><?php if (!empty($nombreUnidad)): ?> - <b><?= Html::encode($nombreUnidad) ?></b><?php endif; ?></td>
                                </tr>
                                <tr>
                                    <th>Usuario</th>
                                    <td><?= Html::encode($model->CodigoUsuario) ?></td>
                                </tr>
                                <tr>
                                    <th>Tipo de Salida</th>
                                    <td><span class="badge badge-info" style="font-size:1em;">
                                        <?= $model->TipoSalida == 'SO' ? 'Salida Oficial' : ($model->TipoSalida == 'SU' ? 'Salida Seguro Universitario' : ($model->TipoSalida == 'SP' ? 'Salida Particular' : Html::encode($model->TipoSalida))) ?>
                                    </span></td>
                                </tr>
                                <tr>
                                    <th>Salida Particular</th>
                                    <td>
                                        <?php
                                        if ($model->SalidaParticular === 'PI') {
                                            echo '<span class="badge badge-secondary">Particular Ingreso</span>';
                                        } elseif ($model->SalidaParticular === 'SR') {
                                            echo '<span class="badge badge-warning">Particular Sin Retorno</span>';
                                        } elseif ($model->SalidaParticular === '' || $model->SalidaParticular === null) {
                                            echo '<span class="text-muted">(No aplica)</span>';
                                        } else {
                                            echo Html::encode($model->SalidaParticular);
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Fecha de Salida</th>
                                    <td><i class="fa fa-calendar mr-1"></i> <?= $model->FechaSalida ? date('d/m/Y', strtotime($model->FechaSalida)) : '' ?></td>
                                </tr>
                                <tr>
                                    <th>Hora de Salida</th>
                                    <td><i class="fa fa-clock-o mr-1"></i> <?= Html::encode($model->HoraSalida) ?></td>
                                </tr>
                                <tr>
                                    <th>Hora de Retorno</th>
                                    <td><i class="fa fa-clock-o mr-1"></i> <?= Html::encode($model->HoraRetorno) ?></td>
                                </tr>
                                <tr>
                                    <th>Estado</th>
                                    <td>
                                        <?php
                                        $estados = [
                                            'P' => ['Pendiente', 'secondary'],
                                            'A' => ['Aceptado', 'success'],
                                            'R' => ['Rechazado', 'danger'],
                                            'T' => ['Terminado', 'primary'],
                                            'D' => ['Despachado', 'info'],
                                        ];
                                        $estado = isset($estados[$model->CodigoEstado]) ? $estados[$model->CodigoEstado] : [Html::encode($model->CodigoEstado), 'dark'];
                                        echo '<span class="badge badge-' . $estado[1] . '" style="font-size:1em;">' . $estado[0] . '</span>';
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Observaciones</th>
                                    <td><?= nl2br(Html::encode($model->Observaciones)) ?></td>
                                </tr>

                            </tbody>
                        </table>
                        <!-- Firma -->
                        <div class="mt-5 mb-3 text-center" id="firma-papeleta">
                            <div style="height:60px;"></div>
                            <div style="border-top:1.5px solid #333; width:220px; margin:0 auto;"></div>
                            <div class="mt-1" style="font-size:1.1em; color:#333;">Firma y Sello</div>
                        </div>
                        <!-- Fin Firma -->
                    </div>
                </div>
                <!--.card-body-->
            </div>
            <!--.card-->
        </div>
        <!--.col-lg-8 col-md-10-->
    </div>
    <!--.row-->
</div>