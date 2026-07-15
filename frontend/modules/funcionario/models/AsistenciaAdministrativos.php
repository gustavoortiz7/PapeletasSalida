<?php

namespace frontend\modules\funcionario\models;

use Yii;

/**
 * This is the model class for table "AsistenciaAdministrativos".
 *
 * @property string $IdPersona
 * @property string $CodigoTipoHorario
 * @property string $CodigoTurno
 * @property string $HoraEntrada
 * @property string|null $HoraRegistroEntrada
 * @property string|null $HoraMinimaEntrada
 * @property string|null $HoraMaximaEntrada
 * @property string|null $HoraSalida
 * @property string|null $HoraRegistroSalida
 * @property string|null $HoraMinimaSalida
 * @property string|null $HoraMaximaSalida
 * @property string|null $EstadoEntrada
 * @property string|null $EstadoSalida
 * @property string|null $Sanciones
 * @property string|null $EstadoAsistencia
 * @property string|null $Observaciones
 *
 * @property Personas $idPersona
 */
class AsistenciaAdministrativos extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'AsistenciaAdministrativos';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['HoraRegistroEntrada', 'HoraMinimaEntrada', 'HoraMaximaEntrada', 'HoraSalida', 'HoraRegistroSalida', 'HoraMinimaSalida', 'HoraMaximaSalida', 'EstadoEntrada', 'EstadoSalida', 'Sanciones', 'EstadoAsistencia', 'Observaciones'], 'default', 'value' => null],
            [['IdPersona', 'CodigoTipoHorario', 'CodigoTurno', 'HoraEntrada'], 'required'],
            [['HoraEntrada', 'HoraRegistroEntrada', 'HoraMinimaEntrada', 'HoraMaximaEntrada', 'HoraSalida', 'HoraRegistroSalida', 'HoraMinimaSalida', 'HoraMaximaSalida'], 'safe'],
            [['IdPersona'], 'string', 'max' => 15],
            [['CodigoTipoHorario', 'EstadoAsistencia'], 'string', 'max' => 3],
            [['CodigoTurno'], 'string', 'max' => 1],
            [['EstadoEntrada', 'EstadoSalida', 'Sanciones'], 'string', 'max' => 2],
            [['Observaciones'], 'string', 'max' => 75],
            [['CodigoTipoHorario', 'CodigoTurno', 'HoraEntrada', 'IdPersona'], 'unique', 'targetAttribute' => ['CodigoTipoHorario', 'CodigoTurno', 'HoraEntrada', 'IdPersona']],
            [['IdPersona'], 'exist', 'skipOnError' => true, 'targetClass' => Personas::class, 'targetAttribute' => ['IdPersona' => 'IdPersona']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'IdPersona' => 'Id Persona',
            'CodigoTipoHorario' => 'Codigo Tipo Horario',
            'CodigoTurno' => 'Codigo Turno',
            'HoraEntrada' => 'Hora Entrada',
            'HoraRegistroEntrada' => 'Hora Registro Entrada',
            'HoraMinimaEntrada' => 'Hora Minima Entrada',
            'HoraMaximaEntrada' => 'Hora Maxima Entrada',
            'HoraSalida' => 'Hora Salida',
            'HoraRegistroSalida' => 'Hora Registro Salida',
            'HoraMinimaSalida' => 'Hora Minima Salida',
            'HoraMaximaSalida' => 'Hora Maxima Salida',
            'EstadoEntrada' => 'Estado Entrada',
            'EstadoSalida' => 'Estado Salida',
            'Sanciones' => 'Sanciones',
            'EstadoAsistencia' => 'Estado Asistencia',
            'Observaciones' => 'Observaciones',
        ];
    }

    /**
     * Gets query for [[IdPersona]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getIdPersona()
    {
        return $this->hasOne(Personas::class, ['IdPersona' => 'IdPersona']);
    }

}
