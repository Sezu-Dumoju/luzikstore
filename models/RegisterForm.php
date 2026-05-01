<?php
namespace app\models;

use Yii;
use yii\base\Model;

class RegisterForm extends Model
{
    public $imie;
    public $email;
    public $password;
    public $password_repeat;

    public function rules()
    {
        return [
            [['imie', 'email', 'password', 'password_repeat'], 'required'],
            ['email', 'email'],
            ['email', 'unique', 'targetClass' => User::class, 'targetAttribute' => 'email',
             'message' => 'Ten email jest już zajęty.'],
            ['password', 'string', 'min' => 6],
            ['password_repeat', 'compare', 'compareAttribute' => 'password',
             'message' => 'Hasła muszą być takie same.'],
        ];
    }

    public function register()
    {
        if (!$this->validate()) return false;

        $user = new User();
        $user->imie     = $this->imie;
        $user->email    = $this->email;
        $user->haslo    = Yii::$app->security->generatePasswordHash($this->password);
        $user->auth_key = Yii::$app->security->generateRandomString();
        return $user->save();
    }
}