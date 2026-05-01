<?php
namespace app\controllers;

use Yii;
use app\models\Product;
use app\models\CartItem;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class ProductController extends Controller
{
    // Lista produktów z filtrowaniem
    public function actionIndex()
    {
        $kategoria = Yii::$app->request->get('kategoria', '');
        $szukaj    = Yii::$app->request->get('szukaj', '');

        $query = Product::find();

        if ($kategoria) {
            $query->andWhere(['kategoria' => $kategoria]);
        }

        if ($szukaj) {
            $query->andWhere(['or',
                ['like', 'nazwa', $szukaj],
                ['like', 'opis',  $szukaj],
            ]);
        }

        $products  = $query->all();
        $kategorie = Product::find()->select('kategoria')->distinct()->column();

        return $this->render('index', compact('products', 'kategorie', 'kategoria', 'szukaj'));
    }

    // Szczegóły jednego produktu
    public function actionView($id)
    {
        $product = Product::findOne($id);
        if (!$product) throw new NotFoundHttpException('Produkt nie istnieje.');

        return $this->render('view', ['product' => $product]);
    }
}