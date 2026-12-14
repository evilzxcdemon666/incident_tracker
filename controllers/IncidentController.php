<?php

namespace app\controllers;

use app\models\Comments;
use app\models\Incidents;
use app\models\IncidentsSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

/**
 * IncidentController implements the CRUD actions for Incidents model.
 */
class IncidentController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index'],
                        'matchCallback' => function ($rule, $action) {
                            return !Yii::$app->user->isGuest
                                && (int) Yii::$app->user->identity->role === 1;
                        },
                    ],
                    [
                        'allow' => true,
                        'actions' => ['create', 'update', 'view', 'delete', 'my'],
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    
    public function actionIndex()
    {
        $searchModel = new IncidentsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel'  => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    
    public function actionMy()
    {
        $searchModel = new IncidentsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel'  => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $this->checkAccess($model);

        return $this->render('view', [
            'model'        => $model,
            'commentModel' => new Comments(),
        ]);
    }

    public function actionCreate()
    {
        $model = new Incidents();
        $model->user_id = Yii::$app->user->id;
        $model->status  = 'Новый';

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            if (Yii::$app->user->identity && (int) Yii::$app->user->identity->role === 1) {
                return $this->redirect(['incident/index']);
            }
            return $this->redirect(['site/index']);
        }

        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $this->checkAccess($model);

        if ($this->request->isPost) {
            $oldStatus   = $model->status;
            $oldPriority = $model->priority;

            if ($model->load($this->request->post())) {
                if ((int) Yii::$app->user->identity->role !== 1) {
                    $model->status   = $oldStatus;
                    $model->priority = $oldPriority;
                }

                if ($model->save()) {
                    Yii::$app->session->setFlash('success', 'Инцидент обновлён.');
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $this->checkAccess($model);
        $model->delete();

        return $this->redirect(['index']);
    }
    /**
     * @throws ForbiddenHttpException
     */
    protected function checkAccess($model)
    {
        $user = Yii::$app->user->identity;

        if (!$user) {
            throw new ForbiddenHttpException('Требуется вход.');
        }

        if ((int) $user->role === 1) {
            return;
        }
        if ((int) $model->user_id !== (int) $user->id) {
            throw new ForbiddenHttpException('Нет прав на работу с этим инцидентом.');
        }
    }
    /**
     * Finds the Incidents model based on its primary key value.
     *
     * @param int $id ID
     * @return Incidents the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Incidents::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('Запрошенная страница не существует.');
    }
}
