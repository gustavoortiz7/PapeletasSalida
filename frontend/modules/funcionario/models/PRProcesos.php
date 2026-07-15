<?php

namespace frontend\modules\funcionario\models;

use Yii;

/**
 * This is the model class for table "PR_Procesos".
 *
 * @property int $IdProceso
 * @property string|null $Descripcion
 * @property string|null $FechaHoraRegistro
 * @property string|null $CodigoUsuario
 * @property string|null $Observaciones
 * @property string|null $Carpeta
 *
 * @property PRRequisitos[] $idRequisitos
 * @property PRActividades[] $pRActividades
 * @property PRRequisitosProcesos[] $pRRequisitosProcesos
 * @property PRTramites[] $pRTramites
 */
class PRProcesos extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'PR_Procesos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['Descripcion', 'FechaHoraRegistro', 'CodigoUsuario', 'Observaciones', 'Carpeta'], 'default', 'value' => null],
            [['IdProceso'], 'required'],
            [['IdProceso'], 'integer'],
            [['FechaHoraRegistro'], 'safe'],
            [['Observaciones'], 'string'],
            [['Descripcion'], 'string', 'max' => 250],
            [['CodigoUsuario'], 'string', 'max' => 3],
            [['Carpeta'], 'string', 'max' => 30],
            [['IdProceso'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'IdProceso' => 'Id Proceso',
            'Descripcion' => 'Descripcion',
            'FechaHoraRegistro' => 'Fecha Hora Registro',
            'CodigoUsuario' => 'Codigo Usuario',
            'Observaciones' => 'Observaciones',
            'Carpeta' => 'Carpeta',
        ];
    }

    /**
     * Gets query for [[PRTramites]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPRTramites()
    {
        return $this->hasMany(PRTramites::class, ['IdProceso' => 'IdProceso']);
    }

}
