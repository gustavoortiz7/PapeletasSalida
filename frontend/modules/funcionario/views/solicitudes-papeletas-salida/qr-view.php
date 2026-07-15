<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Solicitud de Papeleta de Salida';
?>
<style>
.qr-table {
    width: 100%;
    border-collapse: collapse;
    background: #f8f9fa;
    box-shadow: 0 2px 16px rgba(0,0,0,0.12);
    border-radius: 16px;
    overflow: hidden;
    font-size: 2.2rem;
}
.qr-table th, .qr-table td {
    border: 1.5px solid #b6b6b6;
    padding: 32px 24px;
    font-size: 2.2rem;
    word-break: break-word;
}
.qr-table th {
    background:rgb(4, 34, 65);
    color: #fff;
    font-weight: 700;
    width: 45%;
}
.qr-table tr:nth-child(even) td {
    background: #e9f0fa;
}
.qr-table tr:nth-child(odd) td {
    background: #f8f9fa;
}
.qr-table tr:hover td {
    background: #d0e3fa;
}
.qr-title {
    text-align: center;
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 40px;
    color: #042241;
}
@media (max-width: 900px) {
    .qr-title {
        font-size: 2.2rem;
        margin-bottom: 24px;
    }
    .qr-table, .qr-table th, .qr-table td {
        font-size: 1.5rem;
    }
    .qr-table th, .qr-table td {
        padding: 18px 10px;
    }
    .qr-table th {
        width: 60%;
    }
}
@media (max-width: 600px) {
    .qr-title {
        font-size: 2rem;
        margin-bottom: 18px;
        padding: 0 10px;
    }
    .qr-table, .qr-table th, .qr-table td {
        font-size: 1.15rem;
    }
    .qr-table th, .qr-table td {
        padding: 10px 4px;
    }
    .qr-table th {
        width: 100%;
    }
    .qr-table {
        display: block;
        width: 100%;
        border: none;
        box-shadow: none;
    }
    .qr-table tbody {
        display: block;
    }
    .qr-table tr {
        display: block;
        background: #fff;
        margin-bottom: 4vw;
        padding: 5vw 2vw;
        border: 1px solid #ccc;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.12);
    }
    .qr-table th, .qr-table td {
        display: block;
        width: 100%;
        text-align: left;
        border: none;
        padding: 2vw 0;
    }
    .qr-table th {
        font-weight: bold;
        color: #042241;
    }
    .qr-table td {
        font-size: 6.5vw;
        color: #333;
        padding-bottom: 2vw;
    }
}
</style>
<div class="qr-title">Detalles de la Papeleta de Salida</div>
<table class="qr-table">
    <tbody>
        <tr>
            <th>Nombre del Funcionario</th>
            <td><?php if (!empty($nombreCompleto)): ?><?= Html::encode($nombreCompleto) ?><?php endif; ?></td>
        </tr>
        <tr>
            <th>Carnet de Identidad</th>
            <td><?= Html::encode($model->IdPersona) ?></td>
        </tr>
        <tr>
            <th>ID Unidad</th>
            <td><?= Html::encode($model->idUnidad) ?><?php if (!empty($nombreUnidad)): ?> - <b><?= Html::encode($nombreUnidad) ?></b><?php endif; ?></td>
        </tr>
        <tr>
            <th>ID Trámite</th>
            <td><?= Html::encode($model->IdTramite) ?></td>
        </tr>
        <tr>
            <th>Tipo de Salida</th>
            <td><?= $model->TipoSalida == 'SO' ? 'Salida Oficial' : ($model->TipoSalida == 'SU' ? 'Salida Seguro Universitario' : ($model->TipoSalida == 'SP' ? 'Salida Particular' : Html::encode($model->TipoSalida))) ?></td>
        </tr>
        <tr>
            <th>Fecha de Salida</th>
            <td><?= $model->FechaSalida ? date('d/m/Y', strtotime($model->FechaSalida)) : '' ?></td>
        </tr>
        <tr>
            <th>Hora de Salida</th>
            <td><?= Html::encode($model->HoraSalida) ?></td>
        </tr>
        <tr>
            <th>Hora de Retorno</th>
            <td><?= Html::encode($model->HoraRetorno) ?></td>
        </tr>
        <tr>
            <th>Estado</th>
            <td><?php
                $estados = [
                    'P' => 'Pendiente',
                    'A' => 'Aceptado',
                    'R' => 'Rechazado',
                    'T' => 'Terminado',
                    'D' => 'Despachado',
                ];
                echo isset($estados[$model->CodigoEstado]) ? $estados[$model->CodigoEstado] : Html::encode($model->CodigoEstado);
            ?></td>
        </tr>
        <tr>
            <th>Observaciones</th>
            <td><?= nl2br(Html::encode($model->Observaciones)) ?></td>
        </tr>
    </tbody>
</table>