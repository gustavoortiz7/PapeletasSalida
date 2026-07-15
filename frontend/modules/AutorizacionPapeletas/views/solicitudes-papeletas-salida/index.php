<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel frontend\modules\AutorizacionPapeletas\models\SolicitudesPapeletasSalidaSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Solicitud de papeletas de salida';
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

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">

                    <div class="mb-3 row justify-content-center">
                    </div>

                    <div class="row mb-2 justify-content-center">
                        <div class="col-lg-10 col-md-12 d-flex flex-wrap align-items-center justify-content-between">
                            <div class="d-flex flex-wrap align-items-center">
                                <?= Html::a('<i class="fas fa-file-alt"></i> Reporte de Papeletas', ['reporte-papeletas'], [
                                    'class' => 'btn mr-2',
                                    'style' => 'background-color:#17a2b8;color:white;', // celeste info
                                    'title' => 'Ver reporte de todas las papeletas de salida',
                                ]) ?>
                                <!-- Botón para escanear QR -->
                                <button type="button" class="btn mr-2" style="background-color:#000000;color:white;" data-toggle="modal" data-target="#qrScanModal">
                                    <i class="fas fa-camera"></i> Escanear QR
                                </button>
                                <button id="btn-finalizar-asistencia" class="btn mr-2" style="background-color:#ffc107;color:#212529;" title="Finalizar automáticamente papeletas Sin Retorno o Ingreso por asistencia">
                                    <i class="fas fa-magic"></i> Finalizar Sin Retorno/Ingreso
                                </button>
                            </div>
                            <div class="ml-auto">
                                <?php if (!$esDelegado): ?>
                                    <?= Html::a('<i class="fas fa-user-friends"></i> Delegaciones', ['delegaciones'], [
                                        'class' => 'btn mr-2',
                                        'style' => 'background-color:#6f42c1;color:white;', // morado para delegaciones
                                        'title' => 'Gestionar delegaciones de autorización',
                                    ]) ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Modal para escanear QR -->
                    <div class="modal fade" id="qrScanModal" tabindex="-1" role="dialog" aria-labelledby="qrScanModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="qrScanModalLabel">Escanear QR de Finalización</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-2">
                                        <select id="camera-select" class="form-control" style="display:none;"></select>
                                    </div>
                                    <div id="qr-reader" style="width:100%; min-height:300px; background:#f8f9fa; display:flex; align-items:center; justify-content:center; color:#888;">
                                        <span id="qr-fallback-msg">Cargando cámara...</span>
                                    </div>
                                    <div id="qr-reader-results" class="mt-2 text-center text-danger"></div>
                                    <div class="mt-3 text-center">
                                        <label for="qr-image-upload" class="btn btn-outline-primary btn-sm"><i class="fas fa-upload"></i> Subir imagen QR</label>
                                        <input type="file" id="qr-image-upload" accept="image/*" style="display:none;">
                                    </div>
                                    <noscript>
                                        <div class="alert alert-danger mt-2">Esta función requiere JavaScript habilitado.</div>
                                    </noscript>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Bootstrap para resultado de finalización por asistencia -->
                    <div class="modal fade" id="modal-finalizar-asistencia" tabindex="-1" role="dialog" aria-labelledby="modalFinalizarLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalFinalizarLabel">Resultado de Finalización Automática</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <!-- Aquí se cargará el contenido AJAX -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal para comentario de rechazo -->
                    <div class="modal fade" id="modal-rechazo" tabindex="-1" role="dialog" aria-labelledby="modalRechazoLabel" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="modalRechazoLabel">Motivo de Rechazo</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <form id="form-rechazo">
                                        <div class="form-group">
                                            <label for="comentario-rechazo">Comentario</label>
                                            <textarea class="form-control" id="comentario-rechazo" name="comentario" rows="3" required></textarea>
                                        </div>
                                        <input type="hidden" id="rechazo-idtramite" name="IdTramite" value="">
                                    </form>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                    <button type="button" class="btn btn-danger" id="btn-enviar-rechazo">Enviar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-lg-10 col-md-12">
                            <?= GridView::widget([
                                'dataProvider' => $dataProvider,
                                'filterModel' => null,
                                'columns' => [
                                    ['class' => 'yii\grid\SerialColumn'],
                                    [
                                        'attribute' => 'IdPersona',
                                        'filter' => true,
                                    ],
                                    [
                                        'attribute' => 'TipoSalida',
                                        'value' => function ($model) {
                                            $tiposSalida = [
                                                'SO' => 'Salida Oficial',
                                                'SU' => 'Salida Seguro Universitario',
                                                'SP' => 'Salida Particular',
                                            ];
                                            return isset($tiposSalida[$model->TipoSalida]) ? $tiposSalida[$model->TipoSalida] : $model->TipoSalida;
                                        },
                                        'label' => 'Tipo de Salida',
                                        'filter' => false,
                                    ],
                                    [
                                        'attribute' => 'SalidaParticular',
                                        'value' => function ($model) {
                                            $salidaParticular = [
                                                'SR' => 'Particular Sin Retorno',
                                                'PI' => 'Particular Ingreso',
                                            ];
                                            return isset($salidaParticular[$model->SalidaParticular]) ? Html::encode($salidaParticular[$model->SalidaParticular]) : '<span class="text-muted"></span>';
                                        },
                                        'format' => 'raw',
                                    ],
                                    [
                                        'attribute' => 'FechaSalida',
                                        'value' => function ($model) {
                                            return $model->FechaSalida ? date('d/m/Y', strtotime($model->FechaSalida)) : '';
                                        },
                                        'label' => 'Fecha de Salida',
                                        'filter' => true,
                                    ],

                                    'HoraSalida',
                                    'HoraRetorno',
                                    [
                                        'attribute' => 'CodigoEstado',
                                        'value' => function ($model) {
                                            $estados = [
                                                'P' => 'Pendiente',
                                                'A' => 'Aceptado',
                                                'R' => 'Rechazado',
                                                'T' => 'Terminado',
                                                'D' => 'Despachado',
                                            ];
                                            return isset($estados[$model->CodigoEstado]) ? $estados[$model->CodigoEstado] : $model->CodigoEstado;
                                        },
                                        'label' => 'Estado',
                                        'filter' => false,
                                    ],
                                    [
                                        'attribute' => 'Observaciones',
                                        'format' => 'ntext',
                                        'value' => function ($model) {
                                            return $model->Observaciones ?: '';
                                        },
                                        'filter' => false,
                                    ],
                                    'IdTramite',

                                    [
                                        'class' => 'hail812\adminlte3\yii\grid\ActionColumn',
                                        'template' => '{acceder} {autorizar} {rechazar} {finalizar}',
                                        'buttons' => [
                                            'acceder' => function ($url, $model, $key) {
                                                return Html::a('<i class="fas fa-sign-in-alt"></i> Ver', ['acceder', 'IdTramite' => $model->IdTramite], [
                                                    'class' => 'btn btn-info btn-sm flex-fill',
                                                    'title' => 'Acceder',
                                                ]);
                                            },
                                            'autorizar' => function ($url, $model, $key) {
                                                if ($model->CodigoEstado === 'P') {
                                                    return Html::a('<i class="fas fa-check"></i> Autorizar', 'javascript:void(0);', [
                                                        'class' => 'btn btn-success btn-sm btn-autorizar flex-fill',
                                                        'title' => 'Autorizar',
                                                        'data-id' => $model->IdTramite,
                                                    ]);
                                                } elseif ($model->CodigoEstado === 'A') {
                                                    // Mostrar Autorizar deshabilitado
                                                    return Html::a('<i class="fas fa-check"></i> Autorizar', 'javascript:void(0);', [
                                                        'class' => 'btn btn-success btn-sm flex-fill disabled',
                                                        'title' => 'Solo disponible cuando la papeleta está pendiente',
                                                        'tabindex' => '-1',
                                                        'aria-disabled' => 'true',
                                                        'style' => 'pointer-events: none; opacity: 0.7;',
                                                    ]);
                                                }
                                                return '';
                                            },
                                            'rechazar' => function ($url, $model, $key) {
                                                if ($model->CodigoEstado === 'P') {
                                                    return Html::a('<i class="fas fa-times"></i> Rechazar', 'javascript:void(0);', [
                                                        'class' => 'btn btn-danger btn-sm btn-rechazar flex-fill',
                                                        'title' => 'Rechazar',
                                                        'data-id' => $model->IdTramite,
                                                    ]);
                                                } elseif ($model->CodigoEstado === 'A') {
                                                    // Mostrar Rechazar deshabilitado
                                                    return Html::a('<i class="fas fa-times"></i> Rechazar', 'javascript:void(0);', [
                                                        'class' => 'btn btn-danger btn-sm flex-fill disabled',
                                                        'title' => 'Solo disponible cuando la papeleta está pendiente',
                                                        'tabindex' => '-1',
                                                        'aria-disabled' => 'true',
                                                        'style' => 'pointer-events: none; opacity: 0.7;',
                                                    ]);
                                                }
                                                return '';
                                            },
                                            'finalizar' => function ($url, $model, $key) {
                                                // Solo mostrar el botón activo si está aceptado Y NO es salida particular SR o PI
                                                $esSalidaParticularSRoPI = $model->TipoSalida === 'SP' && in_array($model->SalidaParticular, ['SR', 'PI']);
                                                if ($model->CodigoEstado === 'A' && !$esSalidaParticularSRoPI) {
                                                    return Html::a('<i class="fas fa-clock"></i> Finalizar', ['finalizar-retorno', 'IdTramite' => $model->IdTramite, 'token' => $model->token_qr], [
                                                        'class' => 'btn btn-warning btn-sm flex-fill',
                                                        'title' => 'Finalizar y registrar hora de retorno',
                                                    ]);
                                                } elseif ($model->CodigoEstado === 'A' && $esSalidaParticularSRoPI) {
                                                    // Mostrar Finalizar deshabilitado para SR y PI
                                                    return Html::a('<i class="fas fa-clock"></i> Finalizar', 'javascript:void(0);', [
                                                        'class' => 'btn btn-warning btn-sm flex-fill disabled',
                                                        'title' => 'No disponible para Salida Particular Sin Retorno o Ingreso. Use el botón especial.',
                                                        'tabindex' => '-1',
                                                        'aria-disabled' => 'true',
                                                        'style' => 'pointer-events: none; opacity: 0.7;',
                                                    ]);
                                                } elseif ($model->CodigoEstado === 'P') {
                                                    // Mostrar Finalizar deshabilitado
                                                    return Html::a('<i class="fas fa-clock"></i> Finalizar', 'javascript:void(0);', [
                                                        'class' => 'btn btn-warning btn-sm flex-fill disabled',
                                                        'title' => 'Solo disponible cuando la papeleta esté aceptada',
                                                        'tabindex' => '-1',
                                                        'aria-disabled' => 'true',
                                                        'style' => 'pointer-events: none; opacity: 0.7;',
                                                    ]);
                                                }
                                                return '';
                                            },
                                        ],
                                        'urlCreator' => function ($action, $model, $key, $index) {
                                            return [
                                                $action,
                                                'IdTramite' => $model->IdTramite
                                            ];
                                        },
                                        'contentOptions' => ['class' => 'p-1 align-middle', 'style' => 'width: 350px;'],
                                        'buttonOptions' => ['style' => 'margin-right: 4px; display: inline-block;'],
                                        'headerOptions' => ['style' => 'white-space:nowrap;'],
                                    ],
                                ],
                                'summaryOptions' => ['class' => 'summary mb-2'],
                                'pager' => [
                                    'class' => 'yii\bootstrap4\LinkPager',
                                ]
                            ]); ?>
                        </div>
                    </div>


                </div>
                <!--.card-body-->
            </div>
            <!--.card-->
        </div>
        <!--.col-md-12-->
    </div>
    <!--.row-->
</div>

<!-- html5-qrcode CDN (versión estable disponible) -->
<script src="https://unpkg.com/html5-qrcode"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<?php
$finalizarRetornoUrl = \yii\helpers\Url::to(['solicitudes-papeletas-salida/finalizar-retorno']);
?>
<script>
    $(document).ready(function() {
        let html5QrCode;
        let qrModal = $('#qrScanModal');
        let currentCameraId = null;
        let cameraSelect = document.getElementById('camera-select');
        let qrReader = document.getElementById('qr-reader');
        let qrResults = document.getElementById('qr-reader-results');
        let qrFallbackMsg = document.getElementById('qr-fallback-msg');
        let scannerRunning = false;

        // Diagnóstico: mostrar si falta algún elemento clave
        if (!qrModal.length) {
            if (qrFallbackMsg) qrFallbackMsg.innerText = 'No se encontró el modal #qrScanModal en el DOM.';
            return;
        }
        if (!cameraSelect) {
            if (qrFallbackMsg) qrFallbackMsg.innerText = 'No se encontró el selector de cámara (camera-select) en el DOM.';
            return;
        }
        if (!qrReader) {
            if (qrFallbackMsg) qrFallbackMsg.innerText = 'No se encontró el área de cámara (qr-reader) en el DOM.';
            return;
        }
        if (!qrResults) {
            if (qrFallbackMsg) qrFallbackMsg.innerText = 'No se encontró el área de resultados (qr-reader-results) en el DOM.';
            return;
        }

        function onQrScanSuccess(jwt) {
            if (jwt && jwt.length > 0) {
                let url = '<?= $finalizarRetornoUrl ?>';
                let separador = url.includes('?') ? '&' : '?';
                // Usar AJAX para manejar errores y mostrar mensajes en el modal
                $.ajax({
                    url: url + separador + 'jwt=' + encodeURIComponent(jwt),
                    type: 'GET',
                    dataType: 'json',
                    success: function(resp) {
                        if (resp && resp.success === false && resp.message) {
                            qrResults.innerHTML = '<span class="text-danger">' + resp.message + '</span>';
                        } else if (resp && resp.success === true) {
                            window.location.href = url + separador + 'jwt=' + encodeURIComponent(jwt);
                        } else {
                            // Si no es JSON esperado, redirigir igual
                            window.location.href = url + separador + 'jwt=' + encodeURIComponent(jwt);
                        }
                    },
                    error: function(xhr) {
                        let msg = 'Ocurrió un error al procesar el QR.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            msg = xhr.responseJSON.message;
                        }
                        qrResults.innerHTML = '<span class="text-danger">' + msg + '</span>';
                    }
                });
            } else {
                qrResults.innerHTML = '<span class="text-danger">El QR escaneado no es válido.</span>';
            }
        }

        function startQr(cameraId) {
            if (!window.Html5Qrcode) {
                if (qrFallbackMsg) qrFallbackMsg.innerText = 'No se cargó la librería html5-qrcode. Revisa tu conexión o el CDN.';
                return;
            }
            if (qrFallbackMsg) qrFallbackMsg.innerText = '';
            if (!html5QrCode) {
                html5QrCode = new Html5Qrcode("qr-reader");
            }
            if (scannerRunning) {
                html5QrCode.stop().then(() => {
                    html5QrCode.clear();
                    scannerRunning = false;
                    startQr(cameraId);
                }).catch(() => {
                    scannerRunning = false;
                    startQr(cameraId);
                });
                return;
            }
            qrResults.innerHTML = '';
            html5QrCode.start(
                cameraId, {
                    fps: 10,
                    qrbox: 250
                },
                qrCodeMessage => {
                    qrResults.innerHTML = '<span class="text-info">Procesando QR...</span>';
                    // Ahora el QR solo contiene el JWT, no una URL
                    onQrScanSuccess(qrCodeMessage);
                    html5QrCode.stop().then(() => {
                        html5QrCode.clear();
                        scannerRunning = false;
                    });
                },
                errorMessage => {
                    qrResults.innerHTML = '<span class="text-warning">' + errorMessage + '</span>';
                }
            ).then(() => {
                scannerRunning = true;
            }).catch(err => {
                qrResults.innerHTML = '<span class="text-danger">No se pudo acceder a la cámara: ' + err + '</span>';
                if (qrFallbackMsg) qrFallbackMsg.innerText = 'No se pudo acceder a la cámara: ' + err;
                scannerRunning = false;
            });
        }

        qrModal.on('shown.bs.modal', function() {
            // Forzar visibilidad
            cameraSelect.style.display = 'none';
            qrReader.style.display = '';
            if (qrFallbackMsg) qrFallbackMsg.innerText = 'Cargando cámara...';
            qrResults.innerHTML = '';
            if (!window.Html5Qrcode) {
                if (qrFallbackMsg) qrFallbackMsg.innerText = 'No se cargó la librería html5-qrcode. Revisa tu conexión o el CDN.';
                return;
            }
            Html5Qrcode.getCameras().then(cameras => {
                if (!cameras || cameras.length === 0) {
                    if (qrFallbackMsg) qrFallbackMsg.innerText = "No se detectaron cámaras.";
                    qrResults.innerText = "No se detectaron cámaras.";
                    cameraSelect.style.display = 'none';
                    return;
                }
                if (qrFallbackMsg) qrFallbackMsg.innerText = '';
                // Mostrar selector si hay más de una cámara
                if (cameras.length > 1) {
                    cameraSelect.innerHTML = '';
                    cameras.forEach(cam => {
                        let opt = document.createElement('option');
                        opt.value = cam.id;
                        opt.text = cam.label || cam.id;
                        cameraSelect.appendChild(opt);
                    });
                    cameraSelect.style.display = '';
                    cameraSelect.onchange = function() {
                        currentCameraId = this.value;
                        startQr(currentCameraId);
                    };
                } else {
                    cameraSelect.style.display = 'none';
                }
                // Iniciar con la primera cámara
                currentCameraId = cameras[0].id;
                cameraSelect.value = currentCameraId;
                startQr(currentCameraId);
            }).catch(err => {
                if (qrFallbackMsg) qrFallbackMsg.innerText = "No se detectaron cámaras: " + err;
                qrResults.innerText = "No se detectaron cámaras: " + err;
                cameraSelect.style.display = 'none';
            });
        });
        qrModal.on('hidden.bs.modal', function() {
            if (html5QrCode && scannerRunning) {
                html5QrCode.stop().then(() => {
                    html5QrCode.clear();
                    scannerRunning = false;
                }).catch(() => {
                    scannerRunning = false;
                });
            }
            if (qrFallbackMsg) qrFallbackMsg.innerText = 'Cargando cámara...';
            qrResults.innerHTML = '';
        });

        // Procesar imagen QR
        $('#qr-image-upload').on('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;
            qrResults.innerHTML = '<span class="text-info">Procesando imagen QR...</span>';
            // Limpiar el área de cámara
            if (html5QrCode && scannerRunning) {
                html5QrCode.stop().then(() => {
                    html5QrCode.clear();
                    scannerRunning = false;
                }).catch(() => {
                    scannerRunning = false;
                });
            }
            // Procesar QR de la imagen
            const html5QrCodeImg = new Html5Qrcode("qr-reader");
            html5QrCodeImg.scanFile(file, true)
                .then(qrCodeMessage => {
                    qrResults.innerHTML = '<span class="text-info">Procesando QR...</span>';
                    // Ahora el QR solo contiene el JWT, no una URL
                    onQrScanSuccess(qrCodeMessage);
                })
                .catch(err => {
                    qrResults.innerHTML = '<span class="text-danger">No se detectó ningún QR en la imagen seleccionada.</span>';
                });
            // Limpiar el input para permitir subir otra imagen
            $(this).val('');
        });
    });
</script>

<?php
$finalizarUrl = \yii\helpers\Url::to(['finalizar-por-asistencia']);
$this->registerJs('
    $(document).on("click", "#btn-finalizar-asistencia", function() {
        $("#modal-finalizar-asistencia .modal-body").html("<div class=\"text-center\">Procesando...</div>");
        $("#modal-finalizar-asistencia").modal("show");
        $.get("' . $finalizarUrl . '", function(data) {
            $("#modal-finalizar-asistencia .modal-body").html(data);
        });
    });
');

// Script para manejar el rechazo y autorización
$decidirUrl = \yii\helpers\Url::to(['decidir']);
$scriptRechazo = <<< JS
$(document).ready(function() {
    // Abrir modal de rechazo y setear IdTramite
    $(document).on('click', '.btn-rechazar', function() {
        var id = $(this).data('id');
        $('#rechazo-idtramite').val(id);
        $('#comentario-rechazo').val('');
        $('#modal-rechazo').modal('show');
    });
    // Enviar rechazo usando la acción decidir (igual que en acceder)
    $('#btn-enviar-rechazo').on('click', function() {
        var id = $('#rechazo-idtramite').val();
        var comentario = $('#comentario-rechazo').val();
        if (!comentario) {
            alert('Debe ingresar un comentario.');
            return;
        }
        var formData = new FormData();
        formData.append('Proveido', comentario);
        formData.append('rechazar', 1);
        $.ajax({
            url: '$decidirUrl&IdTramite=' + id,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(resp) {
                $('#modal-rechazo').modal('hide');
                location.reload();
            },
            error: function() {
                alert('Ocurrió un error al rechazar la solicitud.');
            }
        });
    });
    // Enviar autorización usando la acción decidir (igual que en acceder)
    $(document).on('click', '.btn-autorizar', function() {
        var id = $(this).data('id');
        var formData = new FormData();
        formData.append('aceptar', 1);
        $.ajax({
            url: '$decidirUrl&IdTramite=' + id,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(resp) {
                // Mostrar mensaje de éxito
                alert('¡Solicitud autorizada con éxito!');
                location.reload();
            },
            error: function(xhr) {
                var msg = 'Ocurrió un error al autorizar la solicitud.';
                if(xhr.responseJSON && xhr.responseJSON.error) {
                    msg = xhr.responseJSON.error;
                }
                alert(msg);
            }
        });
    });
});
JS;
$this->registerJs($scriptRechazo);
