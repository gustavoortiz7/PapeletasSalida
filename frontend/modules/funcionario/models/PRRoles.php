<?php

namespace frontend\modules\funcionario\models;

use Yii;

/**
 * This is the model class for table "PR_Roles".
 *
 * @property int $IdRol
 * @property string|null $Descripcion
 *
 * @property PRActividades[] $pRActividades
 */
class PRRoles extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'PR_Roles';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['Descripcion'], 'default', 'value' => null],
            [['Descripcion'], 'string', 'max' => 100],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'IdRol' => 'Id Rol',
            'Descripcion' => 'Descripcion',
        ];
    }

}
