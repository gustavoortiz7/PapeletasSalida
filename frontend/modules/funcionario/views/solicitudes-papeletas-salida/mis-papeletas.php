<?php

use yii\helpers\Html;
use yii\grid\GridView;

/* @var $this yii\web\View */
/* @var $searchModel frontend\modules\funcionario\models\SolicitudesPapeletasSalidaSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
/* @var $nombreCompleto string */
/* @var $idPersona string */
/* @var $unidad string */

$this->title = 'MIS PAPELETAS DE SALIDA';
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
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="row mb-2">
                    </div>


                    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'filterModel' => null,
                        'columns' => [
                            ['class' => 'yii\grid\SerialColumn'],
                            [
                                'attribute' => 'IdTramite',
                                'label' => 'ID Trámite',
                                'filter' => false,
                            ],
                            [
                                'attribute' => 'TipoSalida',
                                'value' => function($model) {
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
                                    return isset($salidaParticular[$model->SalidaParticular]) ? Html::encode($salidaParticular[$model->SalidaParticular]) : '<span class="text-muted">(No aplica)</span>';
                                },
                                'format' => 'raw',
                            ],
                            [
                                'attribute' => 'FechaSalida',
                                'value' => function($model) {
                                    return $model->FechaSalida ? date('d/m/Y', strtotime($model->FechaSalida)) : '';
                                },
                                'label' => 'Fecha de Salida',
                                'filter' => false,
                            ],
                            [
                                'attribute' => 'HoraSalida',
                                'filter' => false,
                            ],
                            [
                                'attribute' => 'HoraRetorno',
                                'filter' => false,
                            ],
                            [
                                'attribute' => 'CodigoEstado',
                                'value' => function($model) {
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
                                'value' => function($model) {
                                    return $model->Observaciones ?: '';
                                },
                                'filter' => false,
                            ],
                            [
                                'class' => 'hail812\\adminlte3\\yii\\grid\\ActionColumn',
                                'template' => '{view}',
                                'buttons' => [
                                    'view' => function ($url, $model, $key) {
                                        return Html::a('Ver', 'javascript:void(0);', [
                                            'class' => 'btn btn-info btn-ver-modal',
                                            'data-id' => $model->IdTramite,
                                        ]);
                                    },
                                ],
                            ],
                        ],
                        'summaryOptions' => ['class' => 'summary mb-2'],
                        'pager' => [
                            'class' => 'yii\bootstrap4\LinkPager',
                        ]
                    ]); ?>


                </div>
                <!--.card-body-->
            </div>
            <!--.card-->
        </div>
        <!--.col-md-12-->
    </div>
    <!--.row-->
</div>

<!-- Modal Bootstrap -->
<div class="modal fade" id="modal-solicitud" tabindex="-1" role="dialog" aria-labelledby="modalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalLabel">Detalle de Solicitud</h5>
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
<?php
$viewUrl = \yii\helpers\Url::to(['view']);
$this->registerJs('
    $(document).on("click", ".btn-ver-modal", function() {
        var id = $(this).data("id");
        $("#modal-solicitud .modal-body").html("<div class=\"text-center\">Cargando...</div>");
        $("#modal-solicitud").modal("show");
        $.get("' . $viewUrl . '", {IdTramite: id}, function(data) {
            $("#modal-solicitud .modal-body").html(data);
        });
    });
');
?>
