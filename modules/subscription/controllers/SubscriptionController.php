<?php
namespace app\modules\subscription\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use app\modules\subscription\models\Subscription;

class SubscriptionController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'actions' => ['index'],
                        'roles' => ['@'], // logged in users
                    ],
                    [
                        'allow' => true,
                        'actions' => ['view'],
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $query = Subscription::find();
        
        // RBAC: Admin can see all, regular user only their own
        if (!Yii::$app->user->can('admin')) {
            $query->byUser(Yii::$app->user->id);
        }

        // Fix N+1 with eager loading
        $subs = $query->with(['user', 'plan'])
            ->orderBy(['id' => SORT_DESC])
            ->limit(50)
            ->all();

        $totalCount = Subscription::find()->count();

        return $this->render('index', [
            'subs' => $subs,
            'totalCount' => (int)$totalCount,
        ]);
    }

    public function actionView($id)
    {
        $model = Subscription::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Subscription not found');
        }

        // Security check: Only owner or admin
        if (!Yii::$app->user->can('admin') && $model->user_id !== Yii::$app->user->id) {
            throw new ForbiddenHttpException('You are not allowed to view this subscription.');
        }

        return $this->render('view', ['row' => $model->getAttributes()]);
    }
}
