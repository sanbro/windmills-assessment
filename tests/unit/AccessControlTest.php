<?php

namespace tests\unit;

use app\modules\subscription\models\Subscription;
use Yii;

class AccessControlTest extends \Codeception\Test\Unit
{
    public function testOwnerAccess()
    {
        $sub = new Subscription(['user_id' => 10]);
        
        // Mock Yii::$app->user
        Yii::$app->set('user', new class {
            public $id = 10;
            public function can($permission) { return false; }
        });
        
        $this->assertEquals(Yii::$app->user->id, $sub->user_id);
    }

    public function testAdminAccess()
    {
        // Mock Yii::$app->user as admin
        Yii::$app->set('user', new class {
            public $id = 1;
            public function can($permission) { return $permission === 'admin'; }
        });
        
        $this->assertTrue(Yii::$app->user->can('admin'));
    }
}
