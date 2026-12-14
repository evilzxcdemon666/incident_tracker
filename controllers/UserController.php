<?php

namespace app\controllers;

use app\models\User;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class UserController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'matchCallback' => function ($rule, $action) {
                            $u = Yii::$app->user->identity;
                            return !Yii::$app->user->isGuest && $u && (int) $u->role === 1;
                        },
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => User::find()->orderBy(['id' => SORT_ASC]),
            'pagination' => ['pageSize' => 20],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionApprove($id)
    {
        $user = $this->findModel($id);
        $user->role = 1;
        $user->save(false);

        Yii::$app->session->setFlash('success', 'Права администратора подтверждены.');
        return $this->redirect(['index']);
    }

    public function actionDemote($id)
    {
        $user = $this->findModel($id);
        $user->role = 0;
        $user->save(false);

        Yii::$app->session->setFlash('success', 'Пользователь понижен до сотрудника.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Пользователь не найден.');
    }
}