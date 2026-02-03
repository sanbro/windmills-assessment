<?php
namespace app\jobs;

use Yii;
use yii\base\BaseObject;
use yii\queue\JobInterface;

class SendSubscriptionEmailJob extends BaseObject implements JobInterface
{
    public $subscriptionId;
    public $type;

    public function execute($queue)
    {
        $subscription = \app\modules\subscription\models\Subscription::findOne($this->subscriptionId);
        if (!$subscription || !$subscription->user) {
            return;
        }

        $user = $subscription->user;
        $subject = 'Subscription Update';
        $body = 'Your subscription has been updated.';

        if ($this->type === 'trial_converted') {
            $subject = 'Your Trial has Converted to Paid';
            $body = "Hi {$user->username}, your trial subscription for plan {$subscription->plan->name} has expired and has been converted to a paid subscription.";
        }

        Yii::$app->mailer->compose()
            ->setTo($user->email)
            ->setSubject($subject)
            ->setTextBody($body)
            ->send();
    }
}
