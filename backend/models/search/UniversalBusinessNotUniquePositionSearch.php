<?php
/**
 * Created by PhpStorm.
 * User: hilbr
 * Date: 05.07.2018
 * Time: 11:36
 */

namespace backend\models\search;

use common\models\BusinessPosition;
use common\models\Category;
use yii\data\ActiveDataProvider;
use common\models\UniversalBusinessCategory;
use yii\db\Expression;
use yii\helpers\ArrayHelper;

class UniversalBusinessNotUniquePositionSearch extends UniversalBusinessCategory
{
    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $cityID, $categoryID, $type)
    {
        $category = Category::findOne($categoryID);
        self::$category_name = $category->name_eng;

        $sql_mode = \Yii::$app->db->createCommand('set session sql_mode=\'STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_AUTO_CREATE_USER,NO_ENGINE_SUBSTITUTION\';');
        $sql_mode->execute();

        $query = UniversalBusinessCategory::find()
            ->leftJoin('business', $category->name_eng . '.business_id = business.id')
            ->leftJoin('business_position', 'business.city_id = business_position.city_id AND ' . $category->name_eng . '.position = business_position.type')
            ->leftJoin('client', 'business.client_id = client.id')
            ->leftJoin('business_phone', $category->name_eng . '.business_id = business_phone.business_id')
            ->leftJoin('business_photo', $category->name_eng . '.business_id = business_photo.business_id')
            ->select($category->name_eng . '.*,
             business.city_id,
              business.status,
               business_position.price AS position_price,
               business_position.next_price AS position_next_price,
                client.id AS client_id,
                 client.company_name AS client_name,
                  client.email AS client_email,
                   business_phone.phone AS business_phone,
                   business_photo.path AS path_photo,
                   MIN(business_photo.order)'
                )
            ->groupBy('business.id')
        ;

        // add conditions that should always apply here
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $notUniquePositions = BusinessPosition::find()->where(['business_position.city_id' => $cityID, 'category_id' => $categoryID])->andWhere(['unique' => 0])->andWhere(['>', 'type', 0])->all();
        $notUniquePositions = ArrayHelper::map($notUniquePositions, 'id', 'type');
        $query->where(["{{%business}}.status" => STATUS_ACTIVE, "{{%business}}.city_id" => $cityID]);
        $query->andWhere(new Expression('business_position.category_id = business.category_id'));
        $query->andWhere([$category->name_eng . '.position' => $notUniquePositions]);

        if ($type == BusinessPosition::$PAID) {
            $query->andWhere(['>', 'business_position.price', 0]);
        } else {
            $query->andWhere(['OR',['business_position.price' => null],['<=', 'business_position.price', 0 ]]);
        }

        // grid filtering conditions
        $query->andFilterWhere([
            "{{%$category->name_eng}}.id" => $this->id,
            '{{%business}}.city_id' => $this->city_id,
            "{{%$category->name_eng}}.position" => $this->position,
            "status" => $this->status,
        ]);

        $query->andFilterHaving([
            'position_price' => $this->position_price,
        ]);

       $query
            ->andFilterWhere(['like', "{{%$category->name_eng}}.address", $this->address])
            ->andFilterHaving(['like', "client_name", $this->client_name])
            ->andFilterHaving(['like', "client_email", $this->client_email])
            ->andFilterHaving(['like', "business_phone", $this->business_phone])
        ;

        return $dataProvider;
    }
}