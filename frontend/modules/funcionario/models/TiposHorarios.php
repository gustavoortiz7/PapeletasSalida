<?php

namespace frontend\modules\funcionario\models;

use Yii;

/**
 * This is the model class for table "TiposHorarios".
 *
 * @property string $CodigoTipoHorario
 * @property string $CodigoTurno
 * @property string|null $HoraEntrada
 * @property string|null $HoraSalida
 * @property string|null $HoraMinimaEntrada
 * @property string|null $HoraMaximaEntrada
 * @property string|null $HoraMinimaSalida
 * @property string|null $HoraMaximaSalida
 * @property string|null $Observaciones
 * @property int|null $IncrementoDia
 * @property string|null $FechaHoraRegistro
 * @property string|null $CodigoUsuario
 */
class TiposHorarios extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'TiposHorarios';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['HoraEntrada', 'HoraSalida', 'HoraMinimaEntrada', 'HoraMaximaEntrada', 'HoraMinimaSalida', 'HoraMaximaSalida', 'Observaciones', 'IncrementoDia', 'FechaHoraRegistro', 'CodigoUsuario'], 'default', 'value' => null],
            [['CodigoTipoHorario', 'CodigoTurno'], 'required'],
            [['HoraEntrada', 'HoraSalida', 'HoraMinimaEntrada', 'HoraMaximaEntrada', 'HoraMinimaSalida', 'HoraMaximaSalida', 'FechaHoraRegistro'], 'safe'],
            [['IncrementoDia'], 'integer'],
            [['CodigoTipoHorario', 'CodigoUsuario'], 'string', 'max' => 3],
            [['CodigoTurno'], 'string', 'max' => 1],
            [['Observaciones'], 'string', 'max' => 100],
            [['CodigoTipoHorario', 'CodigoTurno'], 'unique', 'targetAttribute' => ['CodigoTipoHorario', 'CodigoTurno']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'CodigoTipoHorario' => 'Codigo Tipo Horario',
            'CodigoTurno' => 'Codigo Turno',
            'HoraEntrada' => 'Hora Entrada',
            'HoraSalida' => 'Hora Salida',
            'HoraMinimaEntrada' => 'Hora Minima Entrada',
            'HoraMaximaEntrada' => 'Hora Maxima Entrada',
            'HoraMinimaSalida' => 'Hora Minima Salida',
            'HoraMaximaSalida' => 'Hora Maxima Salida',
            'Observaciones' => 'Observaciones',
            'IncrementoDia' => 'Incremento Dia',
            'FechaHoraRegistro' => 'Fecha Hora Registro',
            'CodigoUsuario' => 'Codigo Usuario',
        ];
    }

}
