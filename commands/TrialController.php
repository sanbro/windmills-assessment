<?php
namespace app\commands;

use Yii;
use yii\console\Controller;
use app\modules\subscription\models\Subscription;
use app\jobs\SendSubscriptionEmailJob;

class TrialController extends Controller
{
    /**
     * TODO: Implement logic:
     * - Find expired trials
     * - Convert to paid (unless cancelled)
     * - Push SendSubscriptionEmailJob onto queue
     */
    public function actionRun()
    {
        $expiredTrials = Subscription::find()->expiredTrials()->all();
        $count = 0;

        foreach ($expiredTrials as $subscription) {
            $subscription->type = Subscription::TYPE_PAID;
            if ($subscription->save()) {
                Yii::$app->queue->push(new SendSubscriptionEmailJob([
                    'subscriptionId' => $subscription->id,
                    'type' => 'trial_converted',
                ]));
                $count++;
            } else {
                Yii::error("Failed to convert subscription ID: " . $subscription->id, __METHOD__);
            }
        }

        $this->stdout("Processed $count expired trials.\n");
        return self::EXIT_CODE_NORMAL;
    }
}
