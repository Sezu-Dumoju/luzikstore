<?php

use yii\db\Migration;

class m260501_120400_create_products_table extends Migration
{
    public function up()
    {
        $this->createTable('product', [
            'id'        => $this->primaryKey(),
            'nazwa'     => $this->string(255)->notNull(),
            'opis'      => $this->text(),
            'cena'      => $this->decimal(10, 2)->notNull(),
            'obraz'     => $this->string(255),
            'kategoria' => $this->string(100),
        ]);

        $this->batchInsert('product', ['nazwa','opis','cena','obraz','kategoria'], [
            ['Callphone 14 Pro Max','Nowy smartfon z systemem iOS',3499,'iphone.jpg','Telefony'],
            ['Speakerphone K32','Flagowiec z Androidem 13',2999,'samsung.jpg','Telefony'],
            ['Słuchawki Pony wLn','Bezprzewodowe z redukcją szumów',799,'sony.jpg','Audio'],
            ['LapTop Alo2 M4','Laptop M4 10 cali',8999,'macbook.jpg','Laptopy'],
            ['Podkraduli Max edition 2','Buty sportowe z amortyzacją',599,'nike.jpg','Obuwie'],
            ['Konsolka Playbox 7','Konsola do gier 4K',2499,'ps5.jpg','Gry'],
        ]);
    }

    public function down()
    {
        $this->dropTable('product');
    }
}