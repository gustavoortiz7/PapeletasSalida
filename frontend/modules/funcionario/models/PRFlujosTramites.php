<?php

namespace frontend\modules\funcionario\models;

use Yii;

/**
 * This is the model class for table "PR_FlujosTramites".
 *
 * @property int $IdTramite
 * @property int $IdProceso
 * @property int $IdActividad
 * @property string $FechaHoraRecepcion
 * @property string|null $FechaHoraDespacho
 * @property string|null $CodigoRecepcion
 * @property string|null $Proveido
 * @property string|null $CodigoEstado
 * @property string|null $CodigoUsuario
 *
 * @property Estados $codigoEstado
 * @property Usuarios $codigoUsuario
 * @property PRActividades $idProceso
 * @property PRTramites $idTramite
 */
class PRFlujosTramites extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'PR_FlujosTramites';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['FechaHoraDespacho', 'CodigoRecepcion', 'Proveido', 'CodigoEstado', 'CodigoUsuario'], 'default', 'value' => null],
            [['IdTramite', 'IdProceso', 'IdActividad', 'FechaHoraRecepcion'], 'required'],
            [['IdTramite', 'IdProceso', 'IdActividad'], 'integer'],
            [['FechaHoraRecepcion', 'FechaHoraDespacho'], 'safe'],
            [['Proveido'], 'string'],
            [['CodigoRecepcion'], 'string', 'max' => 10],
            [['CodigoEstado'], 'string', 'max' => 1],
            [['CodigoUsuario'], 'string', 'max' => 3],
            [['FechaHoraRecepcion', 'IdActividad', 'IdProceso', 'IdTramite'], 'unique', 'targetAttribute' => ['FechaHoraRecepcion', 'IdActividad', 'IdProceso', 'IdTramite']],
            [['CodigoEstado'], 'exist', 'skipOnError' => true, 'targetClass' => Estados::class, 'targetAttribute' => ['CodigoEstado' => 'CodigoEstado']],
            [['IdTramite'], 'exist', 'skipOnError' => true, 'targetClass' => PRTramites::class, 'targetAttribute' => ['IdTramite' => 'IdTramite']],
            [['CodigoUsuario'], 'exist', 'skipOnError' => true, 'targetClass' => Usuarios::class, 'targetAttribute' => ['CodigoUsuario' => 'CodigoUsuario']],
            [['IdProceso', 'IdActividad'], 'exist', 'skipOnError' => true, 'targetClass' => PRActividades::class, 'targetAttribute' => ['IdProceso' => 'IdProceso', 'IdActividad' => 'IdActividad']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'IdTramite' => 'Id Tramite',
            'IdProceso' => 'Id Proceso',
            'IdActividad' => 'Id Actividad',
            'FechaHoraRecepcion' => 'Fecha Hora Recepcion',
            'FechaHoraDespacho' => 'Fecha Hora Despacho',
            'CodigoRecepcion' => 'Codigo Recepcion',
            'Proveido' => 'Proveido',
            'CodigoEstado' => 'Codigo Estado',
            'CodigoUsuario' => 'Codigo Usuario',
        ];
    }

    /**
     * Gets query for [[CodigoEstado]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCodigoEstado()
    {
        return $this->hasOne(Estados::class, ['CodigoEstado' => 'CodigoEstado']);
    }

    /**
     * Gets query for [[CodigoUsuario]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCodigoUsuario()
    {
        return $this->hasOne(Usuarios::class, ['CodigoUsuario' => 'CodigoUsuario']);
    }

    /**
     * Gets query for [[IdProceso]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdProceso()
    {
        return $this->hasOne(PRActividades::class, ['IdProceso' => 'IdProceso', 'IdActividad' => 'IdActividad']);
    }

    /**
     * Gets query for [[IdTramite]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdTramite()
    {
        return $this->hasOne(PRTramites::class, ['IdTramite' => 'IdTramite']);
    }

}
