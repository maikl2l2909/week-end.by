<?php

namespace frontend\modules\account\models\search;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\MenuPortion;

/**
 * MenuPortionSearch represents the model behind the search form about `common\models\MenuPortion`.
 */
class MenuPortionSearch extends MenuPortion
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'menu_item_id', 'price', 'created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['name', 'unit'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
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
    public function search($params, $menu_item_id)
    {
        $query = MenuPortion::find()->where(['menu_item_id' => $menu_item_id]);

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
            'id' => $this->id,
            'menu_item_id' => $this->menu_item_id,
            'price' => $this->price,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
            ->andFilterWhere(['like', 'unit', $this->unit]);

        return $dataProvider;
    }
}
