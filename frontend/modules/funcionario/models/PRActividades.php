<?php

namespace frontend\modules\funcionario\models;

use Yii;

/**
 * This is the model class for table "PR_Actividades".
 *
 * @property int $IdProceso
 * @property int $IdActividad
 * @property string|null $Descripcion
 * @property int|null $IdTipoActividad
 * @property string|null $ActividadAnterior
 * @property string|null $ActividadSiguiente
 * @property string|null $TipoFlujoAnterior
 * @property string|null $TipoFlujoSiguiente
 * @property string|null $Unidad
 * @property int|null $IdRol
 * @property int|null $Duracion
 * @property string|null $Datos
 *
 * @property PRProcesos $idProceso
 * @property PRRoles $idRol
 * @property PRTiposActividad $idTipoActividad
 * @property PRFlujosTramites[] $pRFlujosTramites
 */
class PRActividades extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'PR_Actividades';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['Descripcion', 'IdTipoActividad', 'ActividadAnterior', 'ActividadSiguiente', 'TipoFlujoAnterior', 'TipoFlujoSiguiente', 'Unidad', 'IdRol', 'Duracion', 'Datos'], 'default', 'value' => null],
            [['IdProceso', 'IdActividad'], 'required'],
            [['IdProceso', 'IdActividad', 'IdTipoActividad', 'IdRol', 'Duracion'], 'integer'],
            [['Datos'], 'string'],
            [['Descripcion'], 'string', 'max' => 100],
            [['ActividadAnterior', 'ActividadSiguiente'], 'string', 'max' => 20],
            [['TipoFlujoAnterior', 'TipoFlujoSiguiente'], 'string', 'max' => 1],
            [['Unidad'], 'string', 'max' => 200],
            [['IdActividad', 'IdProceso'], 'unique', 'targetAttribute' => ['IdActividad', 'IdProceso']],
            [['IdProceso'], 'exist', 'skipOnError' => true, 'targetClass' => PRProcesos::class, 'targetAttribute' => ['IdProceso' => 'IdProceso']],
            [['IdTipoActividad'], 'exist', 'skipOnError' => true, 'targetClass' => PRTiposActividad::class, 'targetAttribute' => ['IdTipoActividad' => 'IdTipoActividad']],
            [['IdRol'], 'exist', 'skipOnError' => true, 'targetClass' => PRRoles::class, 'targetAttribute' => ['IdRol' => 'IdRol']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'IdProceso' => 'Id Proceso',
            'IdActividad' => 'Id Actividad',
            'Descripcion' => 'Descripcion',
            'IdTipoActividad' => 'Id Tipo Actividad',
            'ActividadAnterior' => 'Actividad Anterior',
            'ActividadSiguiente' => 'Actividad Siguiente',
            'TipoFlujoAnterior' => 'Tipo Flujo Anterior',
            'TipoFlujoSiguiente' => 'Tipo Flujo Siguiente',
            'Unidad' => 'Unidad',
            'IdRol' => 'Id Rol',
            'Duracion' => 'Duracion',
            'Datos' => 'Datos',
        ];
    }

    /**
     * Gets query for [[IdProceso]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdProceso()
    {
        return $this->hasOne(PRProcesos::class, ['IdProceso' => 'IdProceso']);
    }

    /**
     * Gets query for [[IdRol]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdRol()
    {
        return $this->hasOne(PRRoles::class, ['IdRol' => 'IdRol']);
    }

    /**
     * Gets query for [[IdTipoActividad]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdTipoActividad()
    {
        return $this->hasOne(PRTiposActividad::class, ['IdTipoActividad' => 'IdTipoActividad']);
    }

    /**
     * Gets query for [[PRFlujosTramites]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPRFlujosTramites()
    {
        return $this->hasMany(PRFlujosTramites::class, ['IdProceso' => 'IdProceso', 'IdActividad' => 'IdActividad']);
    }

}
