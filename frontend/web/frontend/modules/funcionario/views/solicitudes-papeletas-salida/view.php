<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model frontend\modules\funcionario\models\SolicitudesPapeletasSalida */

$this->title = $model->IdTramite;
$this->params['breadcrumbs'][] = ['label' => 'Solicitudes Papeletas Salidas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-12">
                    <p>
                        <?= Html::a('Update', ['update', 'IdTramite' => $model->IdTramite], ['class' => 'btn btn-primary']) ?>
                        <?= Html::a('Delete', ['delete', 'IdTramite' => $model->IdTramite], [
                            'class' => 'btn btn-danger',
                            'data' => [
                                'confirm' => 'Are you sure you want to delete this item?',
                                'method' => 'post',
                            ],
                        ]) ?>
                    </p>
                    <?= DetailView::widget([
                        'model' => $model,
                        'attributes' => [
                            'IdPersona',
                            'TipoSalida',
                            'FechaSalida',
                            'HoraSalida',
                            'HoraRetorno',
                            'CodigoEstado',
                            'CodigoUsuario',
                            'Observaciones:ntext',
                            'IdTramite',
                            'idUnidad',
                        ],
                    ]) ?>
                </div>
                <!--.col-md-12-->
            </div>
            <!--.row-->
        </div>
        <!--.card-body-->
    </div>
    <!--.card-->
</div>