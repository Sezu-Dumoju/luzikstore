<?php
namespace app\controllers;

use Yii;
use app\models\LoginForm;
use app\models\RegisterForm;
use app\models\Product;
use yii\web\Controller;
use yii\filters\VerbFilter;

class SiteController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class'   => VerbFilter::class,
                'actions' => ['logout' => ['post']],
            ],
        ];
    }

    // Strona główna
    public function actionIndex()
    {
        $featured = Product::find()->limit(4)->all();
        return $this->render('index', ['featured' => $featured]);
    }

    // Logowanie
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) return $this->goHome();

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        return $this->render('login', ['model' => $model]);
    }

    // Rejestracja
    public function actionRegister()
    {
        if (!Yii::$app->user->isGuest) return $this->goHome();

        $model = new RegisterForm();
        if ($model->load(Yii::$app->request->post()) && $model->register()) {
            Yii::$app->session->setFlash('success', 'Rejestracja zakończona! Możesz się zalogować.');
            return $this->redirect(['site/login']);
        }

        return $this->render('register', ['model' => $model]);
    }

    // Wylogowanie
    public function actionLogout()
    {
        Yii::$app->user->logout();
        return $this->goHome();
    }
}