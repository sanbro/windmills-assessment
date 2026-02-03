<?php
namespace app\modules\subscription\models;

use Yii;
use yii\db\ActiveRecord;
use yii\behaviors\TimestampBehavior;

class Subscription extends ActiveRecord
{
    const STATUS_ACTIVE = 'active';
    const STATUS_CANCELLED = 'cancelled';
    
    const TYPE_TRIAL = 'trial';
    const TYPE_PAID = 'paid';

    public static function tableName(){ return '{{%subscription}}'; }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules()
    {
        return [
            [['user_id','plan_id','status'], 'required'],
            [['user_id','plan_id'], 'integer'],
            [['status','type'], 'string'],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            [['type'], 'default', 'value' => self::TYPE_PAID],
            [['trial_end_at','created_at','updated_at','started_at','ended_at'], 'safe'],
        ];
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert && $this->type === self::TYPE_TRIAL && empty($this->trial_end_at)) {
                $this->trial_end_at = date('Y-m-d H:i:s', strtotime('+7 days'));
            }
            return true;
        }
        return false;
    }

    public function getUser(){ return $this->hasOne(User::class, ['id' => 'user_id']); }
    public function getPlan(){ return $this->hasOne(Plan::class, ['id' => 'plan_id']); }

    public function isTrial()
    {
        return $this->type === self::TYPE_TRIAL;
    }

    /**
     * @return SubscriptionQuery
     */
    public static function find()
    {
        return new SubscriptionQuery(get_called_class());
    }
}

class SubscriptionQuery extends \yii\db\ActiveQuery
{
    public function active()
    {
        return $this->andWhere(['status' => Subscription::STATUS_ACTIVE]);
    }

    public function byUser($userId)
    {
        return $this->andWhere(['user_id' => $userId]);
    }

    public function expiredTrials()
    {
        return $this->andWhere(['type' => Subscription::TYPE_TRIAL])
            ->andWhere(['<', 'trial_end_at', date('Y-m-d H:i:s')])
            ->active();
    }
}
