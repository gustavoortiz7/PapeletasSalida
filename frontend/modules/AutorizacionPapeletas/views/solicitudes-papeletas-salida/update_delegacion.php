<?php
$this->title = 'Actualizar Delegación';
$this->params['breadcrumbs'][] = ['label' => 'Delegaciones', 'url' => ['delegaciones']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title mb-0">Actualizar Delegación</h3>
        </div>
        <div class="card-body">
            <?= $this->render('_form_delegacion', ['model' => $model]) ?>
        </div>
    </div>
</div>
