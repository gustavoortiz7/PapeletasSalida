<?php
$this->title = 'Crear Delegación';
$this->params['breadcrumbs'][] = ['label' => 'Delegaciones', 'url' => ['delegaciones']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="container-fluid d-flex justify-content-center align-items-center" style="min-height:70vh;">
    <div class="card shadow-sm" style="max-width:480px; width:100%; border-radius:12px;">
        <div class="card-body p-4">
            <?= $this->render('_form_delegacion', ['model' => $model]) ?>
        </div>
    </div>
</div>
