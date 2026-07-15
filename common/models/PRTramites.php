<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "PR_Tramites".
 *
 * @property int $IdTramite
 * @property int|null $IdProceso
 * @property string|null $IdPersona
 * @property string|null $FechaHoraInicioTramite
 * @property string|null $FechaHoraFinTramite
 * @property string|null $CodigoEstado
 * @property string|null $Observaciones
 * @property string|null $CodigoUsuario
 *
 * @property Estados $codigoEstado
 * @property Usuarios $codigoUsuario
 * @property ControlProcesoPlanilla $controlProcesoPlanilla
 * @property HDHorariosCarrera[] $hDHorariosCarreras
 * @property HDHorariosCarrera[] $hDHorariosCarreras0
 * @property PRProcesos $idProceso
 * @property MateriasConvocadas[] $materiasConvocadas
 * @property PRFlujosTramites[] $pRFlujosTramites
 * @property SolicitudesPapeletasSalida $solicitudesPapeletasSalida
 * @property SolicitudesVacacionesLicencias[] $solicitudesVacacionesLicencias
 */
class PRTramites extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'PR_Tramites';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['IdProceso', 'IdPersona', 'FechaHoraInicioTramite', 'FechaHoraFinTramite', 'CodigoEstado', 'Observaciones', 'CodigoUsuario'], 'default', 'value' => null],
            [['IdProceso'], 'integer'],
            [['FechaHoraInicioTramite', 'FechaHoraFinTramite'], 'safe'],
            [['Observaciones'], 'string'],
            [['IdPersona'], 'string', 'max' => 15],
            [['CodigoEstado'], 'string', 'max' => 1],
            [['CodigoUsuario'], 'string', 'max' => 3],
            [['CodigoEstado'], 'exist', 'skipOnError' => true, 'targetClass' => Estados::class, 'targetAttribute' => ['CodigoEstado' => 'CodigoEstado']],
            [['IdProceso'], 'exist', 'skipOnError' => true, 'targetClass' => PRProcesos::class, 'targetAttribute' => ['IdProceso' => 'IdProceso']],
            [['CodigoUsuario'], 'exist', 'skipOnError' => true, 'targetClass' => Usuarios::class, 'targetAttribute' => ['CodigoUsuario' => 'CodigoUsuario']],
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
            'IdPersona' => 'Id Persona',
            'FechaHoraInicioTramite' => 'Fecha Hora Inicio Tramite',
            'FechaHoraFinTramite' => 'Fecha Hora Fin Tramite',
            'CodigoEstado' => 'Codigo Estado',
            'Observaciones' => 'Observaciones',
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
     * Gets query for [[ControlProcesoPlanilla]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getControlProcesoPlanilla()
    {
        return $this->hasOne(ControlProcesoPlanilla::class, ['IdTramite' => 'IdTramite']);
    }

    /**
     * Gets query for [[HDHorariosCarreras]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHDHorariosCarreras()
    {
        return $this->hasMany(HDHorariosCarrera::class, ['IdTramite' => 'IdTramite']);
    }

    /**
     * Gets query for [[HDHorariosCarreras0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getHDHorariosCarreras0()
    {
        return $this->hasMany(HDHorariosCarrera::class, ['IdTramite' => 'IdTramite']);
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
     * Gets query for [[MateriasConvocadas]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMateriasConvocadas()
    {
        return $this->hasMany(MateriasConvocadas::class, ['IdTramite' => 'IdTramite']);
    }

    /**
     * Gets query for [[PRFlujosTramites]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPRFlujosTramites()
    {
        return $this->hasMany(PRFlujosTramites::class, ['IdTramite' => 'IdTramite']);
    }

    /**
     * Gets query for [[SolicitudesPapeletasSalida]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSolicitudesPapeletasSalida()
    {
        return $this->hasOne(SolicitudesPapeletasSalida::class, ['IdTramite' => 'IdTramite']);
    }

    /**
     * Gets query for [[SolicitudesVacacionesLicencias]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSolicitudesVacacionesLicencias()
    {
        return $this->hasMany(SolicitudesVacacionesLicencias::class, ['IdTramite' => 'IdTramite']);
    }

}
