<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;
use frontend\modules\funcionario\models\VFuncionarios;

/* @var $this yii\web\View */
/* @var $model frontend\modules\funcionario\models\SolicitudesPapeletasSalida */
/* @var $form yii\bootstrap4\ActiveForm */
/* @var $NombreCompleto string */
/* @var $unidad string */
?>

<div class="container-fluid d-flex justify-content-center align-items-center" style="min-height: 70vh; background: #f8fafc;">
    <div class="row w-100 justify-content-center">
        <div class="col-md-8 col-lg-6 col-xl-5">
            <div class="card shadow border-0" style="font-size:1.07em;">
                <div class="card-header bg-gradient-primary text-white text-center" style="font-size:1.18em; font-weight:600;">
                    <i class="fas fa-file-signature mr-2"></i> Nueva Solicitud de Papeleta de Salida
                </div>
                <div class="card-body p-4">
                    <div class="solicitudes-papeletas-salida-form">
                        <?php $form = ActiveForm::begin(['options' => ['class' => 'needs-validation', 'novalidate' => true]]); ?>
                        <div class="row">
                            <div class="col-12">
                                <table class="table table-bordered table-sm mb-4" style="background: #fff;">
                                    <tbody>
                                        <tr>
                                            <th class="text-left align-middle" style="width: 38%;">Nombre Completo</th>
                                            <td class="align-middle">
                                                <?= Html::textInput('nombre-completo', $NombreCompleto, ['class' => 'form-control-plaintext text-dark', 'readonly' => true, 'style' => 'background:transparent;']) ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-left align-middle">Unidad</th>
                                            <td class="align-middle">
                                                <?= Html::textInput('unidad', $unidad, ['class' => 'form-control-plaintext text-dark', 'readonly' => true, 'style' => 'background:transparent;']) ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th class="text-left align-middle">Tipo de Salida</th>
                                            <td class="align-middle">
                                                <?= $form->field($model, 'TipoSalida')->dropDownList([
                                                    'SO' => 'Salida Oficial',
                                                    'SU' => 'Salida Seguro Universitario',
                                                    'SP' => 'Salida Particular',
                                                ], [
                                                    'prompt' => 'Seleccione un tipo de salida',
                                                    'id' => 'tiposalida-select',
                                                    'class' => 'form-control',
                                                ])->label(false) ?>
                                            </td>
                                        </tr>
                                        <tr id="tipo-papeleta-particular" style="display:none;">
                                            <th class="text-left align-middle">Tipo de papeleta particular</th>
                                            <td class="align-middle">
                                                <label class="mr-3"><input type="radio" name="tipoPapeletaAux" value="N" checked> Normal</label>
                                                <label class="mr-3"><input type="radio" name="tipoPapeletaAux" value="SR"> Salida Sin Retorno</label>
                                                <label><input type="radio" name="tipoPapeletaAux" value="I"> Ingreso Salida</label>
                                                <div id="alerta-validacion-particular" style="margin-top:8px;"></div>
                                                <div id="info-validacion-particular" style="margin-top:8px;">
                                                    <?php if (isset($horasAcumuladas)): ?>
                                                        <div class="text-info small">Horas acumuladas este mes: <b><?=($horasAcumuladasTexto) ?></b> / Límite:3 horas</div>
                                                    <?php endif; ?>
                                                    <?php if (isset($cantidadParticulares)): ?>
                                                        <div class="text-info small">Cantidad de salidas particulares este mes: <b><?= $cantidadParticulares ?></b> / Limite: 4 salidas</div>
                                                        <?php if ($cantidadParticulares > 4): ?>
                                                            <div class="text-danger small font-weight-bold">Está excediendo el número de salidas particulares permitidas. Solo se permiten 3 horas al mes, distribuidas en hasta 4 salidas.</div>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                    <div id="msg-responsabilidad" class="text-danger small" style="display:none;"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <?= $form->field($model, 'FechaSalida')->textInput([
                                    'type' => 'date',
                                    'value' => $model->FechaSalida ?? date('Y-m-d'),
                                    'min' => date('Y-m-d'),
                                    'id' => 'fechasalida-input',
                                    'class' => 'form-control',
                                ])->label('Fecha <span class="text-danger">*</span>') ?>
                            </div>
                            <div id="horasalida-field" class="col-md-6 mb-3">
                                <?= $form->field($model, 'HoraSalida')->textInput(['type' => 'time', 'id' => 'horasalida-input', 'class' => 'form-control'])->label('Hora de Salida <span class="text-danger">*</span>') ?>
                                <div id="hora-salida-feedback" class="invalid-feedback" style="display:none;"></div>
                            </div>
                            <div id="horaretorno-field" class="col-md-6 mb-3" style="display:none;">
                                <label id="label-horaretorno" for="horaretorno-input" class="font-weight-bold">Hora de Retorno</label>
                                <input type="time" id="horaretorno-input" name="SolicitudesPapeletasSalida[HoraRetorno]" class="form-control text-center" />
                            </div>
                            <div class="col-12 mb-3">
                                <?= Html::label('Observaciones', null, ['class' => 'font-weight-bold']) ?>
                                <?= $form->field($model, 'Observaciones')->textarea([
                                    'rows' => 4,
                                    'class' => 'form-control',
                                    'style' => 'resize:none; width:100%; min-width:100%; max-width:100%;',
                                    'placeholder' => 'Ingrese aquí sus observaciones...'
                                ])->label(false) ?>
                            </div>
                        </div>
                        <div class="form-group text-right mt-4">
                            <?= Html::submitButton('<i class="fas fa-save mr-1"></i> Guardar', ['class' => 'btn btn-success px-4 shadow-sm']) ?>
                        </div>
                        <?php ActiveForm::end(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="alerta-validacion-particular"></div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var tipoSalidaSelect = document.getElementById('tiposalida-select');
        var tipoPapeletaDiv = document.getElementById('tipo-papeleta-particular');
        var radios = document.querySelectorAll('input[name="tipoPapeletaAux"]');
        var labelHoraRetorno = document.getElementById('label-horaretorno');
        var horaSalida = document.getElementById('horasalida-input');
        var horaRetorno = document.getElementById('horaretorno-input');

        // --- INICIO: Turnos PHP a JS ---
        var datosTurnos = <?php echo json_encode($datosTurnos ?? []); ?>;
        // --- FIN: Turnos PHP a JS ---

        function sumarRestarHora(hora, minutos) {
            // hora: '1899-12-30 08:00:00.000' o '08:00:00' o '08:00', minutos: puede ser negativo
            // Extraer solo HH:mm de la cadena
            var match = hora.match(/(\d{2}):(\d{2})/);
            if (!match) return '';
            var h = parseInt(match[1]);
            var m = parseInt(match[2]);
            var d = new Date();
            d.setHours(h, m, 0, 0);
            d.setMinutes(d.getMinutes() + minutos);
            var hh = d.getHours().toString().padStart(2, '0');
            var mm = d.getMinutes().toString().padStart(2, '0');
            return hh + ':' + mm;
        }

        function getHorasSR() {
            // Para SR: opciones = [horaSalida turno M -1h, horaSalida turno T -1h, horaSalida turno N -1h]
            var opciones = [];
            datosTurnos.forEach(function(turno) {
                if ((turno.CodigoTurno === 'M' || turno.CodigoTurno === 'T' || turno.CodigoTurno === 'N') && turno.HoraSalida) {
                    opciones.push(sumarRestarHora(turno.HoraSalida, -60));
                }
            });
            return opciones;
        }

        function getHorasPI() {
            // Para PI: opciones = [horaEntrada turno M +1h, horaEntrada turno T +1h, horaEntrada turno N +1h]
            var opciones = [];
            datosTurnos.forEach(function(turno) {
                if ((turno.CodigoTurno === 'M' || turno.CodigoTurno === 'T' || turno.CodigoTurno === 'N') && turno.HoraEntrada) {
                    opciones.push(sumarRestarHora(turno.HoraEntrada, 60));
                }
            });
            return opciones;
        }

        function getAmPmLabel(hora) {
            // hora en formato 'HH:mm'
            var partes = hora.split(':');
            if (partes.length < 2) return '';
            var h = parseInt(partes[0]);
            return h < 12 ? 'AM' : 'PM';
        }

        function setOptionsHoraRetorno(options) {
            var horaRetornoDiv = document.getElementById('horaretorno-field');
            // Elimina el select anterior si existe
            var selectExistente = document.getElementById('horaretorno-select');
            if (selectExistente) {
                selectExistente.remove();
            }
            // Si hay opciones, crea el select
            if (options && options.length > 0) {
                var select = document.createElement('select');
                select.id = 'horaretorno-select';
                select.name = 'SolicitudesPapeletasSalida[HoraRetorno]';
                select.className = 'form-control';
                var optionDefault = document.createElement('option');
                optionDefault.value = '';
                optionDefault.textContent = 'Seleccione una hora';
                select.appendChild(optionDefault);
                options.forEach(function(hora) {
                    var option = document.createElement('option');
                    option.value = hora;
                    option.textContent = hora + ' ' + getAmPmLabel(hora);
                    select.appendChild(option);
                });
                // Reemplaza el input por el select
                var input = document.getElementById('horaretorno-input');
                input.style.display = 'none';
                input.parentNode.appendChild(select);
                // Sincroniza el valor seleccionado con el input oculto
                select.addEventListener('change', function() {
                    input.value = this.value;
                    input.dispatchEvent(new Event('change'));
                });
            } else {
                // Si no hay opciones, muestra el input normal
                var input = document.getElementById('horaretorno-input');
                input.style.display = '';
                var selectExistente = document.getElementById('horaretorno-select');
                if (selectExistente) {
                    selectExistente.remove();
                }
            }
        }

        function setOptionsHoraSalida(options) {
            var horaSalidaDiv = document.getElementById('horasalida-field');
            // Elimina el select anterior si existe
            var selectExistente = document.getElementById('horasalida-select');
            if (selectExistente) {
                selectExistente.remove();
            }
            // Si hay opciones, crea el select
            if (options && options.length > 0) {
                var select = document.createElement('select');
                select.id = 'horasalida-select';
                select.name = 'SolicitudesPapeletasSalida[HoraSalida]';
                select.className = 'form-control';
                var optionDefault = document.createElement('option');
                optionDefault.value = '';
                optionDefault.textContent = 'Seleccione una hora';
                select.appendChild(optionDefault);
                options.forEach(function(hora) {
                    var option = document.createElement('option');
                    option.value = hora;
                    option.textContent = hora + ' ' + getAmPmLabel(hora);
                    select.appendChild(option);
                });
                // Reemplaza el input por el select
                var input = document.getElementById('horasalida-input');
                input.style.display = 'none';
                input.parentNode.appendChild(select);
                // Sincroniza el valor seleccionado con el input oculto
                select.addEventListener('change', function() {
                    input.value = this.value;
                    input.dispatchEvent(new Event('change'));
                });
            } else {
                // Si no hay opciones, muestra el input normal
                var input = document.getElementById('horasalida-input');
                input.style.display = '';
                var selectExistente = document.getElementById('horasalida-select');
                if (selectExistente) {
                    selectExistente.remove();
                }
            }
        }

        function toggleTipoPapeletaParticular() {
            var tipoSalida = tipoSalidaSelect.value;
            if (tipoSalida === 'SP') {
                tipoPapeletaDiv.style.display = '';
            } else {
                tipoPapeletaDiv.style.display = 'none';
                var radioNormal = document.querySelector('input[name="tipoPapeletaAux"][value="N"]');
                if (radioNormal) radioNormal.checked = true;
            }
            toggleHorasParticular();
        }

        function toggleHorasParticular() {
            var tipoSalida = tipoSalidaSelect.value;
            var tipoPapeleta = document.querySelector('input[name="tipoPapeletaAux"]:checked')?.value || 'N';
            var horaSalidaDiv = document.getElementById('horasalida-field');
            var horaRetornoDiv = document.getElementById('horaretorno-field');
            var observacionesDiv = document.querySelector('.field-solicitudespapeletassalida-observaciones');
            var labelHoraSalida = document.querySelector('#horasalida-field label') || document.querySelector('label[for="horasalida-input"]');
            var labelHoraRetorno = document.querySelector('#horaretorno-field label') || document.querySelector('label[for="horaretorno-input"]');
            if (tipoSalida === 'SP') {
                tipoPapeletaDiv.style.display = '';
                if (observacionesDiv) observacionesDiv.style.display = '';
                if (tipoPapeleta === 'I') {
                    if (labelHoraSalida) labelHoraSalida.textContent = 'Hora de Ingreso';
                } else {
                    if (labelHoraSalida) labelHoraSalida.textContent = 'Hora de Salida';
                }
                if (tipoPapeleta === 'SR') {
                    // Sin Retorno: hora salida solo opciones calculadas, no hay hora retorno
                    horaSalidaDiv.style.display = '';
                    horaRetornoDiv.style.display = 'none';
                    var opciones = getHorasSR();
                    setOptionsHoraSalida(opciones);
                    horaSalida.value = '';
                    horaSalida.readOnly = false;
                    horaRetorno.value = '';
                    horaRetorno.readOnly = true;
                    setOptionsHoraRetorno([]);
                    if (labelHoraRetorno) labelHoraRetorno.textContent = 'Hora de Retorno';
                    // Restaurar autocompletado: al elegir hora de salida, autollenar hora de retorno (oculto)
                    horaSalida.onchange = function() {
                        var valor = this.value;
                        // Buscar el turno correspondiente a la opción elegida
                        var turno = datosTurnos.find(function(t) {
                            // La opción es horaSalida -1h, así que sumamos 1h para comparar
                            return sumarRestarHora(t.HoraSalida, -60) === valor;
                        });
                        if (turno) {
                            // Hora de retorno es la hora de salida real del turno
                            horaRetorno.value = turno.HoraSalida ? sumarRestarHora(turno.HoraSalida, 0) : '';
                        } else {
                            horaRetorno.value = '';
                        }
                    };
                    horaRetorno.onchange = null;
                } else if (tipoPapeleta === 'I') {
                    // Ingreso: hora retorno solo opciones calculadas, hora salida autollenada (horaEntrada -1h y readonly)
                    horaSalidaDiv.style.display = 'none';
                    horaRetornoDiv.style.display = '';
                    var opciones = getHorasPI();
                    setOptionsHoraSalida([]);
                    setOptionsHoraRetorno(opciones);
                    horaSalida.readOnly = true;
                    horaRetorno.readOnly = false;
                    horaSalida.value = '';
                    horaRetorno.value = '';
                    if (labelHoraRetorno) labelHoraRetorno.textContent = 'Hora de Ingreso';
                    // Restaurar autocompletado: al elegir hora de ingreso, autollenar hora de salida (oculto)
                    horaRetorno.onchange = function() {
                        var valor = this.value;
                        // Buscar el turno correspondiente a la opción elegida
                        var turno = datosTurnos.find(function(t) {
                            // La opción es horaEntrada +1h, así que restamos 1h para comparar
                            return sumarRestarHora(t.HoraEntrada, 60) === valor;
                        });
                        if (turno) {
                            // Hora de salida es la hora de entrada real del turno
                            horaSalida.value = turno.HoraEntrada ? sumarRestarHora(turno.HoraEntrada, 0) : '';
                        } else {
                            horaSalida.value = '';
                        }
                    };
                    horaSalida.onchange = null;
                } else {
                    // Normal: hora salida editable, no hay hora retorno
                    horaSalidaDiv.style.display = '';
                    horaRetornoDiv.style.display = 'none';
                    setOptionsHoraSalida([]);
                    setOptionsHoraRetorno([]);
                    horaSalida.value = '';
                    horaSalida.readOnly = false;
                    horaSalida.onchange = null;
                    horaRetorno.onchange = null;
                    if (labelHoraRetorno) labelHoraRetorno.textContent = 'Hora de Retorno';
                }
            } else if (tipoSalida === 'SU') {
                if (observacionesDiv) observacionesDiv.style.display = 'none';
                tipoPapeletaDiv.style.display = 'none';
                horaSalidaDiv.style.display = '';
                horaRetornoDiv.style.display = 'none';
                setOptionsHoraSalida([]);
                setOptionsHoraRetorno([]);
                horaSalida.value = '';
                horaSalida.readOnly = false;
                horaSalida.onchange = null;
                horaRetorno.onchange = null;
                if (labelHoraRetorno) labelHoraRetorno.textContent = 'Hora de Retorno';
            } else {
                if (observacionesDiv) observacionesDiv.style.display = '';
                tipoPapeletaDiv.style.display = 'none';
                horaSalidaDiv.style.display = '';
                horaRetornoDiv.style.display = 'none';
                setOptionsHoraSalida([]);
                setOptionsHoraRetorno([]);
                horaSalida.value = '';
                horaSalida.readOnly = false;
                horaSalida.onchange = null;
                horaRetorno.onchange = null;
                if (labelHoraRetorno) labelHoraRetorno.textContent = 'Hora de Retorno';
            }
        }
        tipoSalidaSelect.addEventListener('change', toggleTipoPapeletaParticular);
        radios.forEach(function(radio) {
            radio.addEventListener('change', toggleHorasParticular);
        });
        // --- INICIO: Validación visual para salida particular (sin AJAX) ---
        function mostrarAlertaValidacion(mensaje) {
            var alertaDiv = document.getElementById('alerta-validacion-particular');
            if (mensaje) {
                alertaDiv.innerHTML = '<div class="alert alert-warning alert-dismissible fade show" role="alert">' +
                    mensaje +
                    '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>' +
                    '</div>';
            } else {
                alertaDiv.innerHTML = '';
            }
        }
        function validarParticularVisual() {
            var tipoSalida = document.getElementById('tiposalida-select').value;
            var tipoPapeleta = document.querySelector('input[name="tipoPapeletaAux"]:checked')?.value || 'N';
            var tieneSR = Number(<?= isset($tieneSR) ? (int)$tieneSR : 0 ?>);
            var tienePI = Number(<?= isset($tienePI) ? (int)$tienePI : 0 ?>);
            var horasAcumuladas = Number(<?= isset($horasAcumuladas) ? (float)$horasAcumuladas : 0 ?>);
            var msgResponsabilidad = document.getElementById('msg-responsabilidad');
            // Ocultar mensaje de responsabilidad por defecto
            if (msgResponsabilidad) msgResponsabilidad.style.display = 'none';
            if (tipoSalida === 'SP') {
                if (tipoPapeleta === 'SR' && (tieneSR > 0 || tienePI > 0)) {
                    msgResponsabilidad.innerHTML = 'Está solicitando una papeleta que excede el límite permitido o ya tiene una de este tipo este mes. <b>La solicitud será bajo su responsabilidad.</b>';
                    msgResponsabilidad.style.display = '';
                } else if (tipoPapeleta === 'I' && (tieneSR > 0 || tienePI > 0)) {
                    msgResponsabilidad.innerHTML = 'Está solicitando una papeleta que excede el límite permitido o ya tiene una de este tipo este mes. <b>La solicitud será bajo su responsabilidad.</b>';
                    msgResponsabilidad.style.display = '';
                } else if (tipoPapeleta === 'N' && horasAcumuladas >= 3) {
                    mostrarAlertaValidacion('Ha superado el máximo permitido de 3 horas de salida particular al mes.');
                }
                // Mensaje principal
                if (tipoPapeleta === 'N' && horasAcumuladas < 3) {
                    mostrarAlertaValidacion('Recuerde: El máximo permitido es 3 horas de salida particular al mes.');
                } 
            } else {
                mostrarAlertaValidacion('');
            }
        }
        tipoSalidaSelect.addEventListener('change', validarParticularVisual);
        radios.forEach(function(radio) {
            radio.addEventListener('change', validarParticularVisual);
        });
        validarParticularVisual();
        // Ocultar los campos de fecha que no correspondan
        var fechaInput = document.getElementById('fechasalida-input');
        if (fechaInput) {
            // Limitar la selección solo a hoy
            var hoy = new Date();
            var yyyy = hoy.getFullYear();
            var mm = (hoy.getMonth() + 1).toString().padStart(2, '0');
            var dd = hoy.getDate().toString().padStart(2, '0');
            var hoyStr = yyyy + '-' + mm + '-' + dd;
            fechaInput.setAttribute('min', hoyStr);
            fechaInput.setAttribute('max', hoyStr);
            // Validar solo lunes a viernes
            fechaInput.addEventListener('input', function() {
                var valor = this.value;
                if (valor) {
                    var fecha = new Date(valor + 'T00:00:00');
                    var dia = fecha.getDay(); // 0: domingo, 6: sábado
                    if (dia === 0 || dia === 6) {
                        alert('Solo puede seleccionar lunes a viernes, y solo la fecha actual.');
                        this.value = '';
                    }
                }
            });
        }
        // Validación de hora de salida no menor a la actual
        var horaSalidaInput = document.getElementById('horasalida-input');
        var horaSalidaFeedback = document.getElementById('hora-salida-feedback');
        if (horaSalidaInput) {
            horaSalidaInput.addEventListener('change', function() {
                var hoy = new Date();
                var horaActual = hoy.getHours().toString().padStart(2, '0') + ':' + hoy.getMinutes().toString().padStart(2, '0');
                var valor = this.value;
                if (valor && valor < horaActual) {
                    horaSalidaFeedback.textContent = 'No puede registrar una hora de salida menor a la hora actual (' + horaActual + ').';
                    horaSalidaFeedback.style.display = 'block';
                    this.classList.add('is-invalid');
                    this.value = '';
                    this.focus();
                } else {
                    horaSalidaFeedback.textContent = '';
                    horaSalidaFeedback.style.display = 'none';
                    this.classList.remove('is-invalid');
                }
            });
        }
        // Validación de hora de retorno no menor a la actual cuando es Ingreso Salida
        var horaRetornoInput = document.getElementById('horaretorno-input');
        var labelHoraRetorno = document.getElementById('label-horaretorno');
        function horaToMinutes(horaStr) {
            if (!horaStr) return 0;
            var partes = horaStr.split(':');
            return parseInt(partes[0], 10) * 60 + parseInt(partes[1], 10);
        }
        function validarHoraRetorno(valor) {
            var hoy = new Date();
            var horaActual = hoy.getHours().toString().padStart(2, '0') + ':' + hoy.getMinutes().toString().padStart(2, '0');
            var input = document.getElementById('horaretorno-input');
            var select = document.getElementById('horaretorno-select');
            var campo = select && select.offsetParent !== null ? select : input;
            // Buscar o crear el feedback justo después del campo visible
            var feedback = campo.nextElementSibling;
            if (!feedback || !feedback.classList.contains('invalid-feedback')) {
                feedback = document.createElement('div');
                feedback.className = 'invalid-feedback';
                feedback.style.display = 'none';
                campo.parentNode.insertBefore(feedback, campo.nextSibling);
            }
            if (valor && horaToMinutes(valor) < horaToMinutes(horaActual)) {
                feedback.textContent = 'No puede registrar una hora de ingreso menor a la hora actual (' + horaActual + ').';
                feedback.style.display = 'block';
                if (input) input.classList.add('is-invalid');
                if (select) select.classList.add('is-invalid');
                if (input) input.value = '';
                if (select) select.value = '';
            } else {
                feedback.textContent = '';
                feedback.style.display = 'none';
                if (input) input.classList.remove('is-invalid');
                if (select) select.classList.remove('is-invalid');
            }
        }
        if (horaRetornoInput) {
            horaRetornoInput.addEventListener('input', function() {
                var tipoPapeleta = document.querySelector('input[name="tipoPapeletaAux"]:checked')?.value || 'N';
                if (tipoPapeleta === 'I' && horaRetornoInput.offsetParent !== null) {
                    validarHoraRetorno(this.value);
                }
            });
        }
        // Validación para el select dinámico de hora de retorno
        document.addEventListener('change', function(e) {
            if (e.target && e.target.id === 'horaretorno-select') {
                var tipoPapeleta = document.querySelector('input[name="tipoPapeletaAux"]:checked')?.value || 'N';
                if (tipoPapeleta === 'I' && e.target.offsetParent !== null) {
                    validarHoraRetorno(e.target.value);
                }
            }
        });
        // Ejecutar al cargar
        toggleTipoPapeletaParticular();
    });
</script>