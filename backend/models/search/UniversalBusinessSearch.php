<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 05.07.2018
 * Time: 11:36
 */

namespace backend\models\search;

use common\models\Category;
use yii\data\ActiveDataProvider;
use common\models\UniversalBusinessCategory;

class UniversalBusinessSearch extends UniversalBusinessCategory
{
    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $cityID, $categoryID)
    {
        $category = Category::findOne($categoryID);
        self::$category_name = $category->name_eng;

        $query = UniversalBusinessCategory::find()
            ->leftJoin('business', $category->name_eng .'.business_id = business.id')
            ->leftJoin('client', 'business.client_id = client.id')
            ->leftJoin('business_phone', $category->name_eng . '.business_id = business_phone.business_id')
            ->select($category->name_eng . '.*, business.city_id, business.status, client.email AS client_email,business_phone.phone AS business_phone,');

        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->where(["{{%business}}.status" => [STATUS_ACTIVE, STATUS_INACTIVE], "{{%business}}.city_id" => $cityID]);

        // grid filtering conditions
        $query->andFilterWhere([
            "{{%$category->name_eng}}.id" => $this->id,
            '{{%business}}.city_id' => $this->city_id,
            "{{%$category->name_eng}}.position" => $this->position,
            "status" => $this->status,
        ]);

       $query
            ->andFilterWhere(['like', "{{%$category->name_eng}}.address", $this->address])
            ->andFilterHaving(['like', "client_email", $this->client_email])
            ->andFilterHaving(['like', "business_phone", $this->business_phone])
        ;

        return $dataProvider;
    }
}