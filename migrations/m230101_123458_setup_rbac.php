<?php

use yii\db\Migration;

class m230101_123458_setup_rbac extends Migration
{
    public function safeUp()
    {
        $auth = Yii::$app->authManager;

        // Add "admin" role
        $admin = $auth->createRole('admin');
        $auth->add($admin);

        // Add "user" role
        $user = $auth->createRole('user');
        $auth->add($user);
        
        // Optionally assign some user IDs to roles if needed for testing, 
        // but typically this is done via a seed or admin UI.
    }

    public function safeDown()
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();
    }
}
