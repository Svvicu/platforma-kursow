<?php

use yii\db\Migration;

class m260702_182202_add_image_to_course_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Kolumna na nazwę pliku (np. "kurs-php.jpg")
        $this->addColumn('{{%course}}', 'image', $this->string()->null());
    }

    public function safeDown()
    {
        $this->dropColumn('{{%course}}', 'image');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260702_182202_add_image_to_course_table cannot be reverted.\n";

        return false;
    }
    */
}
