<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $model common\models\SolicitudesPapeletasSalida */
/* @var $NombreCompleto string */
/* @var $unidad string */

$this->title = 'Finalizar Solicitud y Registrar Hora de Retorno';
$this->params['breadcrumbs'][] = ['label' => 'Solicitudes Aceptadas', 'url' => ['aceptados']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9 col-sm-12"> <!-- Aumenta el ancho visual -->
            <div class="card shadow-sm border-0 mt-4" style="font-size:1.07em;"> <!-- Fuente ligeramente más grande -->
                <div class="card-header bg-gradient-primary text-white text-center" style="font-size:1.22em; font-weight:600; padding: 0.8em 1.2em;">
                    <i class="fas fa-clock mr-2"></i> Finalizar Solicitud
                </div>
                <div class="card-body p-4"> <!-- Padding más amplio -->
                    <div class="solicitudes-papeletas-salida-form">
                        <?php $form = ActiveForm::begin(); ?>
                        <table class="table table-bordered table-sm mb-3" style="font-size:1.05em; background: #fff;">
                            <tbody>
                                <tr>
                                    <th class="text-left align-middle" style="width: 40%;">ID Trámite</th>
                                    <td class="align-middle"><?= Html::textInput('id-tramite', $model->IdTramite, ['class' => 'form-control-plaintext text-dark', 'readonly' => true, 'tabindex' => -1, 'style' => 'background:transparent;']) ?></td>
                                </tr>
                                <tr>
                                    <th class="text-left align-middle" style="width: 40%;">Nombre Completo</th>
                                    <td class="align-middle"><?= Html::textInput('nombre-completo', $NombreCompleto, ['class' => 'form-control-plaintext text-dark', 'readonly' => true, 'tabindex' => -1, 'style' => 'background:transparent;']) ?></td>
                                </tr>
                                <tr>
                                    <th class="text-left align-middle">Unidad</th>
                                    <td class="align-middle"><?= Html::textInput('unidad', $unidad, ['class' => 'form-control-plaintext text-dark', 'readonly' => true, 'tabindex' => -1, 'style' => 'background:transparent;']) ?></td>
                                </tr>
                                <tr>
                                    <th class="text-left align-middle">Tipo de Salida</th>
                                    <td class="align-middle"><?= Html::textInput('tipo-salida', $model->TipoSalida == 'SO' ? 'Salida Oficial' : ($model->TipoSalida == 'SU' ? 'Salida Seguro Universitario' : ($model->TipoSalida == 'SP' ? 'Salida Particular' : $model->TipoSalida)), ['class' => 'form-control-plaintext text-dark', 'readonly' => true, 'tabindex' => -1, 'style' => 'background:transparent;']) ?></td>
                                </tr>
                                <tr>
                                    <th class="text-left align-middle">Fecha de Salida</th>
                                    <td class="align-middle"><?= Html::textInput('fecha-salida', $model->FechaSalida ? date('d/m/Y', strtotime($model->FechaSalida)) : '', ['class' => 'form-control-plaintext text-dark', 'readonly' => true, 'tabindex' => -1, 'style' => 'background:transparent;']) ?></td>
                                </tr>
                                <tr>
                                    <th class="text-left align-middle">Hora de Salida</th>
                                    <td class="align-middle"><?= Html::textInput('hora-salida', $model->HoraSalida, ['class' => 'form-control-plaintext text-dark', 'readonly' => true, 'tabindex' => -1, 'style' => 'background:transparent;']) ?></td>
                                </tr>
                                <tr>
                                    <th class="text-left align-middle">Estado</th>
                                    <td class="align-middle">
                                        <?php
                                        $estados = [
                                            'P' => 'Pendiente',
                                            'A' => 'Aceptado',
                                            'R' => 'Rechazado',
                                            'T' => 'Terminado',
                                            'D' => 'Despachado',
                                        ];
                                        $estadoLabel = isset($estados[$model->CodigoEstado]) ? $estados[$model->CodigoEstado] : Html::encode($model->CodigoEstado);
                                        $estadoColor = [
                                            'P' => 'secondary',
                                            'A' => 'primary',
                                            'R' => 'danger',
                                            'T' => 'success',
                                            'D' => 'info',
                                        ];
                                        $badge = isset($estadoColor[$model->CodigoEstado]) ? $estadoColor[$model->CodigoEstado] : 'dark';
                                        echo '<span class="badge badge-' . $badge . ' px-3 py-2" style="font-size:1em;">' . $estadoLabel . '</span>';
                                        ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th class="text-left align-middle">Observaciones</th>
                                    <td class="align-middle"><?= Html::textarea('observaciones', $model->Observaciones, ['class' => 'form-control-plaintext text-dark', 'readonly' => true, 'rows' => 2, 'tabindex' => -1, 'style' => 'resize:none; background:transparent;']) ?></td>
                                </tr>
                                <tr>
                                    <th class="text-left align-middle">Hora de Retorno</th>
                                    <td class="align-middle text-center">
                                        <?= $form->field($model, 'HoraRetorno')->textInput([
                                            'type' => 'time',
                                            'required' => true,
                                            'id' => 'horaretorno-auto',
                                            'class' => 'form-control text-center',
                                            'autocomplete' => 'off',
                                            'style' => 'max-width:160px; margin:0 auto; display:inline-block;'
                                        ])->label(false) ?>
                                        <div id="hora-feedback" class="invalid-feedback" style="display:none;"></div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                var input = document.getElementById('horaretorno-auto');
                                var horaSalida = "<?= $model->HoraSalida ?>";
                                var feedbackDiv = document.getElementById('hora-feedback');
                                var btnFinalizar = document.getElementById('btn-finalizar');
                                input.classList.add('form-control');
                                if (input && !input.value) {
                                    var now = new Date();
                                    var hours = now.getHours().toString().padStart(2, '0');
                                    var minutes = now.getMinutes().toString().padStart(2, '0');
                                    input.value = hours + ':' + minutes;
                                }

                                function validarHora() {
                                    if (!input.value || !horaSalida) {
                                        feedbackDiv.style.display = 'none';
                                        input.classList.remove('is-invalid');
                                        input.classList.remove('is-valid');
                                        if (btnFinalizar) btnFinalizar.disabled = true;
                                        return true;
                                    }
                                    var hSalida = horaSalida.split(":");
                                    var hRetorno = input.value.split(":");
                                    var minSalida = parseInt(hSalida[0]) * 60 + parseInt(hSalida[1]);
                                    var minRetorno = parseInt(hRetorno[0]) * 60 + parseInt(hRetorno[1]);
                                    if (minRetorno <= minSalida) {
                                        feedbackDiv.textContent = 'La hora de retorno debe ser mayor que la hora de salida.';
                                        feedbackDiv.style.display = 'block';
                                        input.classList.add('is-invalid');
                                        input.classList.remove('is-valid');
                                        if (btnFinalizar) btnFinalizar.disabled = true;
                                        return false;
                                    } else {
                                        feedbackDiv.textContent = '';
                                        feedbackDiv.style.display = 'none';
                                        input.classList.remove('is-invalid');
                                        input.classList.add('is-valid');
                                        if (btnFinalizar) btnFinalizar.disabled = false;
                                        return true;
                                    }
                                }
                                input.addEventListener('input', validarHora);
                                validarHora();
                                var form = input.closest('form');
                                if (form) {
                                    form.addEventListener('submit', function(e) {
                                        if (!validarHora()) {
                                            e.preventDefault();
                                            input.focus();
                                        }
                                    });
                                }
                            });
                        </script>
                        <div class="form-group mt-3 d-flex justify-content-center">
                            <?= Html::submitButton('Finalizar y Registrar Hora de Retorno', [
                                'class' => 'btn btn-primary',
                                'id' => 'btn-finalizar',
                                'disabled' => true
                            ]) ?>
                            <?= Html::a('Cancelar', ['index'], ['class' => 'btn btn-secondary ml-2']) ?>
                        </div>
                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>