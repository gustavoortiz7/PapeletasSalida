
<?php
/* @var $this yii\web\View */
/* @var $jefeSimulado array */
/* @var $funcionario common\models\VFuncionarios */

use yii\helpers\Html;
?>
<div class="autorizacionpapeletas-default-index">
    <?php
    $this->title = 'Simulación de Usuario'; // Título de la vista
    ?>

    <h1>Bienvenido al sistema de simulación de usuario</h1>

<p><strong>Usuario Simulado:</strong> <?= Html::encode($jefeSimulado['IdPersona']) ?></p>
<p><strong>Funcionario:</strong> <?= Html::encode($funcionario->NombreCompleto) ?></p>
<p><strong>Código de Usuario:</strong> <?= Html::encode($jefeSimulado['CodigoUsuario']) ?></p>
<p><strong>Rol:</strong> <?= Html::encode($jefeSimulado['IdRol']) ?></p>
</div>
