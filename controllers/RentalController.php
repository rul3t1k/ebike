<?php

namespace app\controllers;

use Yii;
use app\models\Rental;
use app\models\RentalSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use app\models\Bike;
use app\models\RentalStatus;
use app\models\User;
use yii\helpers\ArrayHelper;
use yii\filters\AccessControl;
use yii\web\ForbiddenHttpException;

/**
 * RentalController implements the CRUD actions for Rental model.
 */
class RentalController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
{
    return array_merge(
        parent::behaviors(),
        [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']], // любой авторизованный
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ]
    );
}

    /**
     * Lists all Rental models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new RentalSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Rental model.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
{
    $model = $this->findModel($id);
    $this->checkOwner($model);

    return $this->render('view', [
        'model' => $model,
    ]);
}

    /**
     * Creates a new Rental model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
{
    $model = new Rental();
    $model->bike_id = Yii::$app->request->get('bike_id');
    $isAdmin = Yii::$app->user->identity->isAdmin();

    if ($model->load(Yii::$app->request->post())) {
        if (!$isAdmin) {
            // клиент не может выбрать чужого пользователя или статус
            $model->user_id = Yii::$app->user->id;
            $booked = RentalStatus::findOne(['status' => 'Забронировано']);
            $model->status_id = $booked ? $booked->id : 1;
        }
        if ($model->save()) {
            Yii::$app->session->setFlash('success', 'Заявка на аренду успешно создана.');
            return $this->redirect(['view', 'id' => $model->id]);
        }
    }

    return $this->render('create', [
        'model' => $model,
        'bikes' => ArrayHelper::map(Bike::find()->all(), 'id', 'name'),
        'statuses' => ArrayHelper::map(RentalStatus::find()->all(), 'id', 'status'),
        'users' => ArrayHelper::map(User::find()->all(), 'id', 'email'),
    ]);
}

    /**
     * Updates an existing Rental model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $this->checkOwner($model);
        

        if ($this->request->isPost && $model->load($this->request->post())) {
            if (!Yii::$app->user->identity->isAdmin()) {
                // клиент не может сменить пользователя или статус
                $model->user_id = $model->getOldAttribute('user_id');
                $model->status_id = $model->getOldAttribute('status_id');
            }
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'bikes' => ArrayHelper::map(Bike::find()->all(), 'id', 'name'),
            'statuses' => ArrayHelper::map(RentalStatus::find()->all(), 'id', 'status'),
            'users' => ArrayHelper::map(User::find()->all(), 'id', 'email'),
        ]);
    }

    /**
     * Deletes an existing Rental model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $this->checkOwner($model);
        $model->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Rental model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Rental the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Rental::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    private function checkOwner($model)
{
    if (!Yii::$app->user->identity->isAdmin() && $model->user_id != Yii::$app->user->id) {
        throw new ForbiddenHttpException('Вы не можете работать с чужой заявкой.');
    }
}
}
