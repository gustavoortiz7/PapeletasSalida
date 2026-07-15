<?php

namespace frontend\modules\funcionario\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use frontend\modules\funcionario\models\SolicitudesPapeletasSalida;

/**
 * SolicitudesPapeletasSalidaSearch represents the model behind the search form of `frontend\modules\funcionario\models\SolicitudesPapeletasSalida`.
 */
class SolicitudesPapeletasSalidaSearch extends SolicitudesPapeletasSalida
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['IdPersona', 'TipoSalida', 'FechaSalida', 'HoraSalida', 'HoraRetorno', 'CodigoEstado', 'CodigoUsuario', 'Observaciones'], 'safe'],
            [['IdTramite', 'idUnidad'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $query = SolicitudesPapeletasSalida::find();

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'FechaSalida' => $this->FechaSalida,
            'IdTramite' => $this->IdTramite,
            'idUnidad' => $this->idUnidad,
        ]);

        $query->andFilterWhere(['like', 'IdPersona', $this->IdPersona])
            ->andFilterWhere(['like', 'TipoSalida', $this->TipoSalida])
            ->andFilterWhere(['like', 'HoraSalida', $this->HoraSalida])
            ->andFilterWhere(['like', 'HoraRetorno', $this->HoraRetorno])
            ->andFilterWhere(['like', 'CodigoEstado', $this->CodigoEstado])
            ->andFilterWhere(['like', 'CodigoUsuario', $this->CodigoUsuario])
            ->andFilterWhere(['like', 'Observaciones', $this->Observaciones]);

        return $dataProvider;
    }
}
