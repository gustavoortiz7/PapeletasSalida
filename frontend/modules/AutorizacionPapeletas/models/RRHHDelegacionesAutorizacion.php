<?php

namespace frontend\modules\AutorizacionPapeletas\models;

use Yii;

/**
 * This is the model class for table "RRHH.DelegacionesAutorizacion".
 *
 * @property int $Id
 * @property string $IdJefe
 * @property string $IdDelegado
 * @property int $IdUnidad
 * @property string $FechaInicio 
 * @property string|null $FechaFin
 * @property string $Estado
 * @property string|null $Observaciones
 */
class RRHHDelegacionesAutorizacion extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'RRHH.DelegacionesAutorizacion';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['FechaFin', 'Observaciones'], 'default', 'value' => null],
            [['FechaInicio'], 'default', 'value' => 'etdate('],
            [['Estado'], 'default', 'value' => 'A'],
            [['IdJefe', 'IdDelegado', 'IdUnidad'], 'required'],
            [['IdJefe', 'IdDelegado', 'IdUnidad'], 'string'],
            [['FechaInicio', 'FechaFin'], 'safe'],
            [['Estado'], 'string', 'max' => 1],
            [['Observaciones'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'Id' => 'ID',
            'IdJefe' => 'Id Jefe',
            'IdDelegado' => 'Id Delegado',
            'IdUnidad' => 'Id Unidad',
            'FechaInicio' => 'Fecha Inicio',
            'FechaFin' => 'Fecha Fin',
            'Estado' => 'Estado',
            'Observaciones' => 'Observaciones',
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function beforeValidate()
    {
        if (parent::beforeValidate()) {
            // Validar que el delegado pertenezca a la unidad del jefe o a una unidad hija
            $jefe = \common\models\VFuncionarios::findOne(['IdPersona' => $this->IdJefe]);
            $delegado = \common\models\VFuncionarios::findOne(['IdPersona' => $this->IdDelegado]);
            if ($jefe && $delegado) {
                $idUnidadJefe = $jefe->IdUnidad;
                $idUnidadDelegado = $delegado->IdUnidad;
                // Buscar hijos directos del jefe
                $hijos = \common\models\Organigrama::find()->select('IdUnidad')->where(['IdPadreUnidad' => $idUnidadJefe])->column();
                $unidadesPermitidas = array_merge([$idUnidadJefe], $hijos);
                if (!in_array($idUnidadDelegado, $unidadesPermitidas)) {
                    $this->addError('IdDelegado', 'Solo puede delegar a funcionarios de su unidad o de sus unidades hijas.');
                    return false;
                }
            }
        }
        return true;
    }
}
