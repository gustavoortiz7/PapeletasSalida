<?php

use yii\helpers\Html;
use Endroid\QrCode\Builder\Builder;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\ErrorCorrectionLevel;
use yii\helpers\Url;

// Obtener la URL pública de ngrok si está definida en params
$ngrokUrl = Yii::$app->params['ngrokUrl'] ?? null;

/* @var $this yii\web\View */
/* @var $searchModel frontend\modules\funcionario\models\SolicitudesPapeletasSalidaSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $nombreCompleto string */
/* @var $idPersona string */
/* @var $unidad string */
/* @var $papeletaActual frontend\modules\funcionario\models\SolicitudesPapeletasSalida */

$this->title = 'Solicitudes Papeletas Salidas';
$this->params['breadcrumbs'][] = $this->title;
?>

<?php if ($nombreCompleto): ?>
    <div class="alert mb-3 text-center" style="background: linear-gradient(90deg, #fceabb 0%, #f8b500 100%); color: #6d4c00; border: 1px solid #f8b500; font-weight: 500; box-shadow: 0 2px 8px rgba(248,181,0,0.08); font-size:1.25rem;">
        <i class="fas fa-user-circle mr-2" style="font-size:1.7em;"></i>
        <b>Funcionario:</b> <?= Html::encode($nombreCompleto) ?><br>
        <b>ID Persona:</b> <?= Html::encode($idPersona) ?><br>
        <b>Unidad:</b> <?= Html::encode($unidad) ?>
    </div>
<?php endif; ?>

<div class="container-fluid d-flex justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="row w-100 justify-content-center">
        <div class="col-md-10 col-lg-8 col-xl-6"> <!-- Cambia el ancho aquí -->
            <div class="card shadow">
                <div class="card-body">
                    <div class="row mb-2">
                        <div class="col-md-6">
                            <?= Html::a('<i class="fas fa-plus mr-1"></i> Nueva Solicitud', ['create'], ['class' => 'btn btn-success']) ?>
                        </div>
                        <div class="col-md-6 text-right">
                            <?= Html::a('<i class="fas fa-list mr-1"></i> Mis Papeletas de Salida', ['mis-papeletas'], ['class' => 'btn btn-info']) ?>
                        </div>
                    </div>
                    <div class="solicitud-impresion p-4 border rounded bg-white">
                        <h4 class="text-center mb-4">Solicitud en ejecución</h4>
                        <table class="table table-bordered table-striped table-hover shadow-sm rounded bg-white" style="font-size:0.5em;">
                            <tbody>
                                <tr style="background: #f8f9fa;">
                                    <th class="align-middle text-nowrap" style="width: 40%; color: #6c757d;">Nombre Completo</th>
                                    <td class="align-middle text-left font-weight-bold"><?= !empty($nombreCompleto) ? Html::encode($nombreCompleto) : '' ?></td>
                                </tr>
                                <tr>
                                    <th class="align-middle text-nowrap">Unidad</th>
                                    <td class="align-middle text-left"><?= Html::encode($papeletaActual->idUnidad) ?><?php if (!empty($unidad)): ?> - <b><?= Html::encode($unidad) ?></b><?php endif; ?></td>
                                </tr>
                                <tr>
                                    <th class="align-middle text-nowrap">Usuario</th>
                                    <td class="align-middle text-left"><?= Html::encode($papeletaActual->CodigoUsuario) ?></td>
                                </tr>
                                <tr>
                                    <th class="align-middle text-nowrap">Trámite N°</th>
                                    <td class="align-middle text-left"><?= Html::encode($papeletaActual->IdTramite) ?></td>
                                </tr>
                                <tr>
                                    <th class="align-middle text-nowrap">Tipo de Salida</th>
                                    <td class="align-middle text-left"><?= $papeletaActual->TipoSalida == 'SO' ? '<span class="badge badge-primary">Salida Oficial</span>' : ($papeletaActual->TipoSalida == 'SU' ? '<span class="badge badge-info">Salida Seguro Universitario</span>' : ($papeletaActual->TipoSalida == 'SP' ? '<span class="badge badge-warning text-dark">Salida Particular</span>' : Html::encode($papeletaActual->TipoSalida))) ?></td>
                                </tr>
                                <tr>
                                    <th class="align-middle text-nowrap">Salida Particular</th>
                                    <td class="align-middle text-left">
                                        <?php
                                        if ($papeletaActual->SalidaParticular === 'PI') {
                                            echo '<span class="badge badge-secondary">Particular Ingreso</span>';
                                        } elseif ($papeletaActual->SalidaParticular === 'SR') {
                                            echo '<span class="badge badge-danger">Particular Sin Retorno</span>';
                                        } elseif ($papeletaActual->SalidaParticular === '' || $papeletaActual->SalidaParticular === null) {
                                            echo '<span class="text-muted">(No aplica)</span>';
                                        } else {
                                            echo Html::encode($papeletaActual->SalidaParticular);
                                        }
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="align-middle text-nowrap">Fecha de Salida</th>
                                    <td class="align-middle text-left"><?= $papeletaActual->FechaSalida ? date('d/m/Y', strtotime($papeletaActual->FechaSalida)) : '' ?></td>
                                </tr>
                                <tr>
                                    <th class="align-middle text-nowrap">Hora de Salida</th>
                                    <td class="align-middle text-left"><?= Html::encode($papeletaActual->HoraSalida) ?></td>
                                </tr>
                                <tr>
                                    <th class="align-middle text-nowrap">Hora de Retorno</th>
                                    <td class="align-middle text-left"><?= Html::encode($papeletaActual->HoraRetorno) ?></td>
                                </tr>
                                <tr>
                                    <th class="align-middle text-nowrap">Estado</th>
                                    <td class="align-middle text-left">
                                        <?php
                                        $estados = [
                                            'P' => ['Pendiente', 'secondary'],
                                            'A' => ['Aceptado', 'success'],
                                            'R' => ['Rechazado', 'danger'],
                                            'T' => ['Terminado', 'primary'],
                                            'D' => ['Despachado', 'info'],
                                        ];
                                        $estado = isset($estados[$papeletaActual->CodigoEstado]) ? $estados[$papeletaActual->CodigoEstado] : [Html::encode($papeletaActual->CodigoEstado), 'dark'];
                                        echo '<span class="badge badge-' . $estado[1] . '" style="font-size:1em;">' . $estado[0] . '</span>';
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="align-middle text-nowrap">Observaciones</th>
                                    <td class="align-middle text-left"><?= nl2br(Html::encode($papeletaActual->Observaciones)) ?></td>
                                </tr>
                                <?php if ($papeletaActual): ?>
                                    <tr>
                                        <th class="align-middle text-nowrap">QRs</th>
                                        <td colspan="2">
                                            <div class="d-flex flex-row gap-4">
                                                <?php if ($papeletaActual->CodigoEstado === 'A' && !empty($papeletaActual->token_qr)): ?>
                                                    <div class="text-center" style="min-width:120px;">
                                                        <div class="small text-muted mb-1">Finalización</div>
                                                        <?php
                                                        $urlDescarga = Url::to(['descargar-qr', 'IdTramite' => $papeletaActual->IdTramite, 'tipo' => 'finalizacion']);
                                                        // Aquí podrías mostrar la imagen QR si lo deseas
                                                        // echo Html::img($urlDescarga, ['alt' => 'QR Finalización', 'style' => 'width:100px;display:block;margin:auto;']);
                                                        ?>
                                                        <a href="<?= $urlDescarga ?>" class="btn btn-outline-secondary btn-sm mt-2" target="_blank">
                                                            <i class="fas fa-download mr-1"></i>Descargar
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if (!empty($papeletaActual->token_qr)): ?>
                                                    <div class="text-center" style="min-width:120px;">
                                                        <div class="small text-muted mb-1">Visualización</div>
                                                        <?php
                                                        $urlDescargaView = Url::to(['descargar-qr', 'IdTramite' => $papeletaActual->IdTramite, 'tipo' => 'visualizacion']);
                                                        // echo Html::img($urlDescargaView, ['alt' => 'QR Visualización', 'style' => 'width:100px;display:block;margin:auto;']);
                                                        ?>
                                                        <a href="<?= $urlDescargaView ?>" class="btn btn-outline-secondary btn-sm mt-2" target="_blank">
                                                            <i class="fas fa-download mr-1"></i>Descargar
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!--.card-body-->
            </div>
            <!--.card-->
        </div>
        <!--.col-md-8 col-lg-6 col-xl-5-->
    </div>
    <!--.row-->
</div>