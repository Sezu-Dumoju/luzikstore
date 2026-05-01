<?php
namespace app\controllers;

use Yii;
use app\models\CartItem;
use app\models\Product;
use yii\web\Controller;
use yii\filters\AccessControl;

class CartController extends Controller
{
    // Tylko zalogowani mają dostęp do koszyka
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
        ];
    }

    // Wyświetl koszyk
    public function actionIndex()
    {
        $userId = Yii::$app->user->id;
        $items  = CartItem::find()
            ->where(['user_id' => $userId])
            ->with('product')
            ->all();

        $total = 0;
        foreach ($items as $item) {
            $total += $item->product->cena * $item->ilosc;
        }

        return $this->render('index', ['items' => $items, 'total' => $total]);
    }

    // Dodaj do koszyka
    public function actionAdd($id)
    {
        $userId = Yii::$app->user->id;
        $item   = CartItem::findOne(['user_id' => $userId, 'product_id' => $id]);

        if ($item) {
            $item->ilosc++;
        } else {
            $item = new CartItem();
            $item->user_id    = $userId;
            $item->product_id = $id;
            $item->ilosc      = 1;
        }
        $item->save();

        return $this->redirect(['cart/index']);
    }

    // Usuń z koszyka
    public function actionRemove($id)
    {
        CartItem::deleteAll(['user_id' => Yii::$app->user->id, 'product_id' => $id]);
        return $this->redirect(['cart/index']);
    }

    // Zmień ilość
    public function actionUpdate($id, $ilosc)
    {
        $item = CartItem::findOne(['user_id' => Yii::$app->user->id, 'product_id' => $id]);
        if ($item) {
            if ($ilosc > 0) {
                $item->ilosc = $ilosc;
                $item->save();
            } else {
                $item->delete();
            }
        }
        return $this->redirect(['cart/index']);
    }
}