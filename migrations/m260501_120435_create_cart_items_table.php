<?php

use yii\db\Migration;

class m260501_120435_create_cart_items_table extends Migration
{
    public function up()
    {
        $this->createTable('cart_item', [
            'id'         => $this->primaryKey(),
            'user_id'    => $this->integer()->notNull(),
            'product_id' => $this->integer()->notNull(),
            'ilosc'      => $this->integer()->notNull()->defaultValue(1),
        ]);
    }

    public function down()
    {
        $this->dropTable('cart_item');
    }
}