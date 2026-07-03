<?php

use yii\db\Migration;

class m260702_165943_add_is_free_to_lesson_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Dodajemy kolumnę typu integer (0 lub 1) z domyślną wartością 0 (płatna)
        $this->addColumn('{{%lesson}}', 'is_free', $this->integer()->notNull()->defaultValue(0));
    }

    public function safeDown()
    {
        $this->dropColumn('{{%lesson}}', 'is_free');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260702_165943_add_is_free_to_lesson_table cannot be reverted.\n";

        return false;
    }
    */
}
