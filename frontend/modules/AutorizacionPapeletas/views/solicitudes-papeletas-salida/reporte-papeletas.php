<?php
use yii\grid\GridView;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

$this->title = 'Reporte de Papeletas de Salida';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white" style="border-radius: 0.5rem 0.5rem 0 0;">
                    <h4 class="mb-0"><i class="fa fa-file-alt mr-2"></i> <?= Html::encode($this->title) ?></h4>
                </div>
                <div class="card-body bg-light" style="border-radius: 0 0 0.5rem 0.5rem;">
                    <div class="row justify-content-center mb-3">
                        <div class="col-lg-10 col-md-12">
                            <?php $form = ActiveForm::begin([
                                'method' => 'get',
                                'action' => ['reporte-papeletas'],
                                'options' => ['class' => 'form-inline justify-content-center flex-wrap p-2 rounded', 'style' => 'background:#f8f9fa;'],
                            ]); ?>
                            <div class="form-group mr-2 mb-2">
                                <?= Html::label('Mes', 'mes', ['class' => 'mr-2 font-weight-bold']) ?>
                                <?= Html::dropDownList('mes', $mes, [
                                    '' => 'Todos',
                                    '1' => 'Enero',
                                    '2' => 'Febrero',
                                    '3' => 'Marzo',
                                    '4' => 'Abril',
                                    '5' => 'Mayo',
                                    '6' => 'Junio',
                                    '7' => 'Julio',
                                    '8' => 'Agosto',
                                    '9' => 'Septiembre',
                                    '10' => 'Octubre',
                                    '11' => 'Noviembre',
                                    '12' => 'Diciembre',
                                ], ['class' => 'form-control']) ?>
                            </div>
                            <div class="form-group mr-2 mb-2">
                                <?= Html::label('Año', 'anio', ['class' => 'mr-2 font-weight-bold']) ?>
                                <?= Html::textInput('anio', $anio, ['class' => 'form-control', 'placeholder' => 'Ej: 2025', 'style' => 'width:100px;']) ?>
                            </div>
                            <div class="form-group mr-2 mb-2">
                                <?= Html::label('Id Persona', 'id_persona', ['class' => 'mr-2 font-weight-bold']) ?>
                                <?= Html::textInput('id_persona', $idPersona, ['class' => 'form-control', 'placeholder' => 'Ej: 123456']) ?>
                            </div>
                            <?= Html::submitButton('<i class="fa fa-search"></i> Filtrar', ['class' => 'btn btn-primary mr-2 mb-2']) ?>
                            <?= Html::a('<i class="fa fa-eraser"></i> Limpiar', ['reporte-papeletas'], ['class' => 'btn btn-secondary mb-2']) ?>
                            <?php ActiveForm::end(); ?>
                        </div>
                    </div>

                    <!-- Botón para imprimir el reporte -->
                    <div class="mb-3 text-right d-print-none">
                        <button class="btn btn-success" onclick="window.print()">
                            <i class="fa fa-print"></i> Imprimir Reporte
                        </button>
                    </div>

                    <!-- Título para impresión -->
                    <div id="titulo-impresion" style="display:none; text-align:center; margin-bottom:20px;">
                        <h2>Reporte de Papeletas de Salida</h2>
                        <h4>
                            <?php
                            if (!empty($idPersona) && !empty($nombreCompleto)) {
                                echo Html::encode($nombreCompleto);
                            } elseif (!empty($idPersona)) {
                                echo 'ID Persona: ' . Html::encode($idPersona);
                            } else {
                                echo 'Todos los funcionarios';
                            }
                            ?>
                        </h4>
                    </div>

                    <div id="reporte-tabla" class="table-responsive rounded bg-white p-2">
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'columns' => [
                            [
                                'attribute' => 'IdPersona',
                                'label' => 'Funcionario',
                                'headerOptions' => ['class' => 'bg-primary text-white text-center', 'style' => 'font-size:1rem;'],
                                'contentOptions' => ['class' => 'align-middle text-center', 'style' => 'font-weight:500;'],
                                'value' => function($model) {
                                    return $model->personaNombreCompleto ?? $model->IdPersona;
                                },
                            ],
                            [
                                'attribute' => 'IdUnidad',
                                'label' => 'Unidad',
                                'headerOptions' => ['class' => 'bg-primary text-white text-center', 'style' => 'font-size:1rem;'],
                                'contentOptions' => ['class' => 'align-middle text-center'],
                                'value' => function($model) {
                                    return $model->unidadNombre ?? $model->IdUnidad;
                                },
                            ],
                            [
                                'attribute' => 'TipoSalida',
                                'label' => 'Tipo de Salida',
                                'headerOptions' => ['class' => 'bg-primary text-white text-center', 'style' => 'font-size:1rem;'],
                                'contentOptions' => ['class' => 'align-middle text-center'],
                                'value' => function($model) {
                                    $tiposSalida = [
                                        'SO' => 'Salida Oficial',
                                        'SU' => 'Salida Seguro Universitario',
                                        'SP' => 'Salida Particular',
                                    ];
                                    return $tiposSalida[$model->TipoSalida] ?? $model->TipoSalida;
                                },
                            ],
                            [
                                'attribute' => 'FechaSalida',
                                'label' => 'Fecha de Salida',
                                'headerOptions' => ['class' => 'bg-primary text-white text-center', 'style' => 'font-size:1rem;'],
                                'contentOptions' => ['class' => 'align-middle text-center'],
                                'value' => function($model) {
                                    return $model->FechaSalida ? date('d/m/Y', strtotime($model->FechaSalida)) : '';
                                },
                            ],
                            [
                                'attribute' => 'HoraSalida',
                                'label' => 'Hora de Salida',
                                'headerOptions' => ['class' => 'bg-primary text-white text-center', 'style' => 'font-size:1rem;'],
                                'contentOptions' => ['class' => 'align-middle text-center'],
                            ],
                            [
                                'attribute' => 'HoraRetorno',
                                'label' => 'Hora de Retorno',
                                'headerOptions' => ['class' => 'bg-primary text-white text-center', 'style' => 'font-size:1rem;'],
                                'contentOptions' => ['class' => 'align-middle text-center'],
                            ],
                            [
                                'attribute' => 'ContadorHrs',
                                'label' => 'Horas',
                                'headerOptions' => ['class' => 'bg-primary text-white text-center', 'style' => 'font-size:1rem;'],
                                'contentOptions' => ['class' => 'align-middle text-center'],
                            ],
                            [
                                'attribute' => 'Observaciones',
                                'label' => 'Observaciones',
                                'headerOptions' => ['class' => 'bg-primary text-white text-center', 'style' => 'font-size:1rem;'],
                                'contentOptions' => ['class' => 'align-middle'],
                            ],
                            [
                                'attribute' => 'codigoEstado',
                                'label' => 'Estado',
                                'headerOptions' => ['class' => 'bg-primary text-white text-center', 'style' => 'font-size:1rem;'],
                                'contentOptions' => ['class' => 'align-middle text-center'],
                                'value' => function($model) {
                                    $estados = [
                                        'P' => 'Pendiente',
                                        'A' => 'Aceptado',
                                        'R' => 'Rechazado',
                                        'T' => 'Terminado',
                                        'D' => 'Despachado',
                                        'V' => 'Vigente',
                                    ];
                                    return $estados[$model->codigoEstado] ?? $model->codigoEstado;
                                },
                            ],
                        ],
                        'summary' => false,
                        'pager' => [
                            'class' => 'yii\bootstrap4\LinkPager',
                            'options' => ['class' => 'd-print-none pagination'],
                        ],
                        'tableOptions' => ['class' => 'table table-bordered table-hover table-striped mb-0'],
                    ]); ?>
                    </div>

                    <?php
                    // CSS para impresión: muestra el título solo al imprimir, sin desfigurar la tabla
                    $this->registerCss('
                    @media print {
                        #titulo-impresion { display: block !important; position: fixed; top: 0; left: 0; width: 100vw; background: #fff; z-index: 1000; }
                        #reporte-tabla { margin-top: 80px !important; }
                        h3, .d-print-none, .pagination, form, .card-body > .row { display: none !important; }
                        #reporte-tabla, #reporte-tabla * { visibility: visible !important; }
                    }
                    ');
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
