<?php

namespace frontend\modules\AutorizacionPapeletas\controllers;

use Yii;
use yii\web\Controller;
use common\models\Usuarios;
use common\models\VFuncionarios;

/**
 * Default controller for the `funcionario` module
 */
class DefaultController extends Controller
{
    public function actionSimuladoJefe()
    {
        // Buscar el usuario con el rol 17 y el CodigoUsuario 'AOL'
        $usuario = Usuarios::find()->where(['CodigoUsuario' => 'AOL'])->one();

        if (!$usuario) {
            return "No existe Código de usuario 'AOL'";
        }

        // Buscar el funcionario asociado al IdPersona del usuario
        $funcionario = VFuncionarios::findOne(['IdPersona' => $usuario->IdPersona]);
        if (!$funcionario) {
            return "No existe el funcionario con el IdPersona: " . $usuario->IdPersona;
        }

        // Guardar en la sesión para simular un usuario logueado
        Yii::$app->session->set('jefeSimulado', [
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
        if (Yii::$app->session->has('jefeSimulado')) {
            // Obtener el usuario simulado de la sesión
            $jefeSimulado = Yii::$app->session->get('jefeSimulado');

            // Buscar el funcionario correspondiente al IdPersona
            $funcionario = VFuncionarios::findOne(['IdPersona' => $jefeSimulado['IdPersona']]);
            if (!$funcionario) {
                return "No existe el funcionario con el IdPersona: " . $jefeSimulado['IdPersona'];
            }

            // Pasar la información del usuario simulado y el funcionario a la vista
            return $this->render('index', [
                'jefeSimulado' => $jefeSimulado,
                'funcionario' => $funcionario,
            ]);
        } else {
            return $this->redirect(['simulado-jefe']);
            //return $this->redirect(['simulado-jefe']); 
        }
    }
}