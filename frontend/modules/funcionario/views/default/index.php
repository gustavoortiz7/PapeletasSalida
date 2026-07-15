
<?php
/* @var $this yii\web\View */
/* @var $usuarioSimulado array */
/* @var $funcionario frontend\modules\funcionario\models\VFuncionario */

use yii\helpers\Html;

$this->title = 'Simulación de Usuario'; // Título de la vista
?>

<h1>Bienvenido al sistema de simulación de usuario</h1>

<p><strong>Usuario Simulado:</strong> <?= Html::encode($usuarioSimulado['IdPersona']) ?></p>
<p><strong>Funcionario:</strong> <?= Html::encode($funcionario->NombreCompleto) ?></p>
<p><strong>Código de Usuario:</strong> <?= Html::encode($usuarioSimulado['CodigoUsuario']) ?></p>
<p><strong>Rol:</strong> <?= Html::encode($usuarioSimulado['IdRol']) ?></p>