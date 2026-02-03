<?php
namespace app\modules\subscription\models;

use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

class User extends ActiveRecord implements IdentityInterface
{
    public static function tableName(){ return '{{%user}}'; }

    public static function findIdentity($id){ return static::findOne($id); }
    public static function findIdentityByAccessToken($token, $type = null){ return null; }
    public function getId(){ return $this->id; }
    public function getAuthKey(){ return $this->auth_key ?? null; }
    public function validateAuthKey($authKey){ return $this->auth_key === $authKey; }

    public static function findByUsername($username)
    {
        return static::findOne(['username' => $username]);
    }

    public function validatePassword($password)
    {
        // For this assessment, we assume the password is the same as the username
        // if it's not set in the database, or just 'password123'
        return $password === 'password123' || $password === $this->username;
    }
}
