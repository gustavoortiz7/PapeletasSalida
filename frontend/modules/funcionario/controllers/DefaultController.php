<?php

namespace frontend\modules\funcionario\controllers;

use Yii;
use yii\web\Controller;
use frontend\modules\funcionario\models\Usuarios;
use common\models\VFuncionarios;

/**
 * Default controller for the `funcionario` module
 */
class DefaultController extends Controller
{
    public function actionSimulacionUsuario()
    {
        // Buscar el usuario con el rol 17 y el CodigoUsuario 'LNN'
        $usuario = Usuarios::find()->where(['CodigoUsuario' => 'LNN'])->one();

        if (!$usuario) {
            return "No existe el usuario con rol 17 y Código de usuario 'LNN'";
        }

        // Buscar el funcionario asociado al IdPersona del usuario
        $funcionario = VFuncionarios::findOne(['IdPersona' => $usuario->IdPersona]);
        if (!$funcionario) {
            return "No existe el funcionario con el IdPersona: " . $usuario->IdPersona;
        }

        // Guardar en la sesión para simular un usuario logueado
        Yii::$app->session->set('usuarioSimulado', [
            'IdPersona' => $funcionario->IdPersona,
            'NombreCompleto' => $funcionario->NombreCompleto,
            'IdRol' => $usuario->IdRol,
            'IdUnidad' => $funcionario->IdUnidad,
            'CodigoUsuario' => $usuario->CodigoUsuario,
        ]);

        // Redirigir a la acción 'index' pasando los datos del usuario y funcionario
        return $this->redirect(['index']);
    }

    public function actionIndex()
    {
        // Verificar si hay un usuario simulado en la sesión
        if (Yii::$app->session->has('usuarioSimulado')) {
            // Obtener el usuario simulado de la sesión
            $usuarioSimulado = Yii::$app->session->get('usuarioSimulado');

            // Buscar el funcionario correspondiente al IdPersona
            $funcionario = VFuncionarios::findOne(['IdPersona' => $usuarioSimulado['IdPersona']]);
            if (!$funcionario) {
                return "No existe el funcionario con el IdPersona: " . $usuarioSimulado['IdPersona'];
            }

            // Pasar la información del usuario simulado y el funcionario a la vista
            return $this->render('index', [
                'usuarioSimulado' => $usuarioSimulado,
                'funcionario' => $funcionario,
            ]);
        } else {
            return $this->redirect(['simulacion-usuario']);
        }
    }
}
