<?php
use yii\helpers\Html;
use yii\grid\GridView;
use frontend\modules\AutorizacionPapeletas\models\RRHHDelegacionesAutorizacion;
use yii\data\ActiveDataProvider;

$this->title = 'Delegaciones de Autorización';
$this->params['breadcrumbs'][] = $this->title;

// Obtener el dataProvider si no se pasó desde el controlador (fallback para pruebas)
if (!isset($dataProvider)) {
    $dataProvider = new ActiveDataProvider([
        'query' => RRHHDelegacionesAutorizacion::find(),
        'pagination' => [
            'pageSize' => 20,
        ],
    ]);
}
?>
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8"> <!-- Cambiado para que la tabla no ocupe todo el ancho -->
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h3 class="card-title mb-0">Delegaciones de Autorización</h3>
                </div>
                <div class="card-body">
                    <p>Aquí podrás gestionar las delegaciones de autorización de papeletas.</p>
                    <?= Html::a('Crear nuevo Delegado', ['crear-delegacion'], ['class' => 'btn btn-success']) ?>
                    <!-- Aquí puedes mostrar una tabla o lista de delegaciones -->
                    <?= GridView::widget([
                        'dataProvider' => $dataProvider,
                        'columns' => [
                            ['class' => 'yii\\grid\\SerialColumn'],
                            [
                                'attribute' => 'IdJefe',
                                'value' => function($model) {
                                    return $model['IdJefe'];
                                },
                            ],
                            [
                                'attribute' => 'NombreDelegado',
                                'label' => 'Nombre Delegado',
                                'value' => function($model) {
                                    return $model['NombreDelegado'];
                                },
                            ],
                            'IdUnidad',
                            [
                                'attribute' => 'FechaInicio',
                                'value' => function($model) {
                                    return $model['FechaInicio'] ? date('Y-m-d', strtotime($model['FechaInicio'])) : null;
                                },
                            ],
                            [
                                'attribute' => 'FechaFin',
                                'value' => function($model) {
                                    return $model['FechaFin'] ? date('Y-m-d', strtotime($model['FechaFin'])) : null;
                                },
                            ],
                            [
                                'attribute' => 'Estado',
                                'value' => function($model) {
                                    $estados = ['A' => 'Activo', 'I' => 'Inactivo'];
                                    return isset($estados[$model['Estado']]) ? $estados[$model['Estado']] : $model['Estado'];
                                },
                            ],
                            [
                                'class' => 'yii\\grid\\ActionColumn',
                                'template' => '{update} {renovar}',
                                'header' => 'Acciones',
                                'urlCreator' => function ($action, $model, $key, $index) {
                                    if ($action === 'renovar') {
                                        return ['renovar-delegacion', 'id' => $model['Id']];
                                    }
                                    if ($action === 'update') {
                                        return ['actualizar-delegacion', 'id' => $model['Id']];
                                    }
                                    return '#';
                                },
                                'buttons' => [
                                    'update' => function ($url, $model) {
                                        // Solo mostrar el botón si el estado es 'A' (Activo)
                                        if ($model['Estado'] === 'A') {
                                            return '<a href="' . \yii\helpers\Url::to($url) . '" title="Actualizar" class="btn btn-sm" style="background-color:#dc3545;color:white;" ><span class="fa fa-stop"></span> Stop</a>';
                                        }
                                        return '';
                                    },
                                    'renovar' => function ($url, $model) {
                                        // Verde agua:rgb(70, 106, 226) (Bootstrap teal)
                                        return '<a href="' . \yii\helpers\Url::to($url) . '" title="Renovar 7 días" class="btn btn-sm" style="background-color:rgb(70, 106, 226);color:white;" data-confirm="¿Desea renovar la delegación por 7 días y activarla?" data-method="post"><span class="fa fa-redo"></span> Renovar</a>';
                                    },
                                ],
                            ],
                        ],
                    ]); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal de confirmación para actualizar delegación -->
<div class="modal fade" id="modalConfirmarActualizar" tabindex="-1" role="dialog" aria-labelledby="modalConfirmarActualizarLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalConfirmarActualizarLabel">Confirmar actualización</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        ¿Está seguro que desea inactivar esta delegación?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" id="btnConfirmarActualizar">Sí, actualizar</button>
      </div>
    </div>
  </div>
</div>

<?php
$this->registerJs(<<<JS
let delegacionIdActualizar = null;

// Interceptar click en el botón Actualizar
$(document).on('click', 'a[title="Actualizar"]', function(e) {
    e.preventDefault();
    delegacionIdActualizar = null;
    const url = $(this).attr('href');
    // Extraer el id de la URL (formato: actualizar-delegacion?id=123)
    const match = url.match(/id=(\d+)/);
    if (match) {
        delegacionIdActualizar = match[1];
        $('#modalConfirmarActualizar').modal('show');
        // Guardar la URL para la petición AJAX
        $('#btnConfirmarActualizar').data('url', url);
    }
});

// Confirmar actualización vía AJAX
$('#btnConfirmarActualizar').on('click', function() {
    const url = $(this).data('url');
    if (!url) return;
    $.ajax({
        url: url,
        type: 'POST',
        dataType: 'json',
        success: function(resp) {
            if (resp.success) {
                // Ocultar la fila de la delegación actualizada
                const fila = $('a[title="Actualizar"][href$="id=' + delegacionIdActualizar + '"]').closest('tr');
                fila.fadeOut(400, function() { $(this).remove(); });
                // Opcional: mostrar mensaje de éxito
                $('<div class="alert alert-success alert-dismissible fade show mt-3" role="alert">Delegación inactivada correctamente.<button type="button" class="close" data-dismiss="alert" aria-label="Cerrar"><span aria-hidden="true">&times;</span></button></div>')
                  .insertBefore('.card');
            } else {
                alert(resp.message || 'No se pudo actualizar la delegación.');
            }
        },
        error: function() {
            alert('Error al intentar actualizar la delegación.');
        },
        complete: function() {
            $('#modalConfirmarActualizar').modal('hide');
        }
    });
});
JS);
?>
