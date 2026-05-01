<?php
namespace app\models;

use yii\db\ActiveRecord;

class Product extends ActiveRecord
{
    public static function tableName()
    {
        return 'product';
    }

    // Relacja: produkt ma wiele pozycji w koszyku
    public function getCartItems()
    {
        return $this->hasMany(CartItem::class, ['product_id' => 'id']);
    }

    // Formatowanie ceny
    public function getCenaFormatted()
    {
        return number_format($this->cena, 2, ',', ' ') . ' zł';
    }
}