<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model frontend\modules\AutorizacionPapeletas\models\RRHHDelegacionesAutorizacion */
/* @var $form yii\widgets\ActiveForm */
?>
<div class="delegacion-form d-flex justify-content-center align-items-center" style="min-height:60vh;">
    <div class="card shadow-sm" style="max-width:420px; width:100%; border-radius:12px;">
        <div class="card-body p-4">
            <!-- Título único y centrado -->
            <h5 class="mb-4 text-center" style="font-weight:600; color:#6f42c1;">
                <i class="fas fa-user-friends mr-2"></i>
                <?= $model->isNewRecord ? 'Nueva Delegación' : 'Editar Delegación' ?>
            </h5>
            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($model, 'IdJefe')->textInput(['readonly' => true]) ?>
            <div class="form-group">
                <label for="buscador-persona">Buscar delegado (nombre o apellido):</label>
                <input type="text" id="buscador-persona" class="form-control" autocomplete="off" placeholder="Ingrese al menos 3 letras...">
                <div id="sugerencias-persona" class="list-group" style="position: absolute; z-index: 1000;"></div>
            </div>
            <?= $form->field($model, 'IdDelegado')->hiddenInput(['id' => 'iddelegado-auto'])->label(false) ?>
            <?= $form->field($model, 'IdUnidad')->hiddenInput(['id' => 'idunidad-auto'])->label(false) ?>
            <div class="row">
                <div class="col-6">
                    <?php
                    $fechaHoy = date('Y-m-d');
                    echo $form->field($model, 'FechaInicio')->input('date', ['value' => $model->FechaInicio ?: $fechaHoy]);
                    ?>
                </div>
                <div class="col-6">
                    <?= $form->field($model, 'FechaFin')->input('date') ?>
                </div>
            </div>
            <?= $form->field($model, 'Estado')->dropDownList(['A' => 'Activo', 'I' => 'Inactivo']) ?>
            <?= $form->field($model, 'Observaciones')->textInput(['maxlength' => true]) ?>

            <div class="form-group d-flex justify-content-between mt-4">
                <?= Html::submitButton($model->isNewRecord ? 'Crear' : 'Actualizar', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
                <?= Html::a('Cancelar', ['delegaciones'], ['class' => 'btn btn-secondary']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
<script>
// Autocompletado de personas
const buscador = document.getElementById('buscador-persona');
const sugerencias = document.getElementById('sugerencias-persona');
const idDelegado = document.getElementById('iddelegado-auto');
const idUnidad = document.getElementById('idunidad-auto');
let timeout = null;

buscador.addEventListener('input', function() {
    const q = buscador.value.trim();
    if (q.length < 3) {
        sugerencias.innerHTML = '';
        sugerencias.style.display = 'none';
        return;
    }
    clearTimeout(timeout);
    timeout = setTimeout(function() {
        fetch('index.php?r=autorizacionpapeletas/solicitudes-papeletas-salida/buscar-persona-unidad&q=' + encodeURIComponent(q), {
            headers: { 'Accept': 'application/json' }
        })
            .then(resp => resp.text())
            .then(raw => {
                // Mostrar la respuesta cruda en consola para debug
                console.log('Respuesta AJAX:', raw);
                let data;
                try {
                    data = JSON.parse(raw);
                } catch (e) {
                    sugerencias.innerHTML = '<div class="text-danger p-2">Error de formato JSON:<br><pre style="white-space:pre-wrap;">' + raw + '</pre></div>';
                    sugerencias.style.display = 'block';
                    return;
                }
                sugerencias.innerHTML = '';
                if (data.results && data.results.length > 0) {
                    data.results.forEach(function(item) {
                        const div = document.createElement('a');
                        div.className = 'list-group-item list-group-item-action';
                        div.textContent = item.text;
                        div.style.cursor = 'pointer';
                        div.onclick = function() {
                            buscador.value = item.text;
                            idDelegado.value = item.id;
                            idUnidad.value = item.id_unidad;
                            sugerencias.innerHTML = '';
                            sugerencias.style.display = 'none';
                        };
                        sugerencias.appendChild(div);
                    });
                    sugerencias.style.display = 'block';
                } else {
                    sugerencias.innerHTML = '<div class="text-muted p-2">Sin resultados</div>';
                    sugerencias.style.display = 'block';
                }
            })
            .catch(e => {
                sugerencias.innerHTML = '<div class="text-danger p-2">Error de red o formato JSON</div>';
                sugerencias.style.display = 'block';
            });
    }, 300);
});
// Si el usuario borra el campo, limpiar los ids
buscador.addEventListener('change', function() {
    if (!buscador.value) {
        idDelegado.value = '';
        idUnidad.value = '';
    }
});
// Ocultar sugerencias si se hace click fuera
window.addEventListener('click', function(e) {
    if (!buscador.contains(e.target) && !sugerencias.contains(e.target)) {
        sugerencias.style.display = 'none';
    }
});
</script>
