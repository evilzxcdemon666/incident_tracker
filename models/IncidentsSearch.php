<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Incidents;

/**
 * IncidentsSearch represents the model behind the search form of `app\models\Incidents`.
 */
class IncidentsSearch extends Incidents
{
    /**
     * @var string|null
     */
    public $search_text;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'user_id'], 'integer'],
            [['title', 'description', 'status', 'priority', 'created_at', 'updated_at', 'search_text'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     *
     * @param array $params
     * @param string|null $formName 
     *
     * @return ActiveDataProvider
     */
    public function search($params, $formName = null)
    {
        $query = Incidents::find();

        if (!Yii::$app->user->isGuest && (int) Yii::$app->user->identity->role !== 1) {
            $query->andWhere(['user_id' => Yii::$app->user->id]);
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
            'sort' => [
                'defaultOrder' => ['created_at' => SORT_DESC],
                'attributes' => [
                    'id',
                    'title',
                    'status',
                    'priority',
                    'created_at',
                    'updated_at',
                ],
            ],
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id'      => $this->id,
            'user_id' => $this->user_id,
        ]);

        if (!empty($this->search_text)) {
            $query->andFilterWhere(['or',
                ['like', 'title', $this->search_text],
                ['like', 'description', $this->search_text],
            ]);
        }

        $query->andFilterWhere(['like', 'title', $this->title])
              ->andFilterWhere(['like', 'description', $this->description]);

  
        $query->andFilterWhere(['status'   => $this->status]);
        $query->andFilterWhere(['priority' => $this->priority]);

    
        if (!empty($this->created_at)) {
            $ts = strtotime($this->created_at);
            if ($ts !== false) {
                $query->andFilterWhere(['>=', 'created_at', date('Y-m-d 00:00:00', $ts)]);
                $query->andFilterWhere(['<=', 'created_at', date('Y-m-d 23:59:59', $ts)]);
            }
        }
        if (!empty($this->updated_at)) {
            $ts = strtotime($this->updated_at);
            if ($ts !== false) {
                $query->andFilterWhere(['>=', 'updated_at', date('Y-m-d 00:00:00', $ts)]);
                $query->andFilterWhere(['<=', 'updated_at', date('Y-m-d 23:59:59', $ts)]);
            }
        }

        return $dataProvider;
    }
}