<?php

use yii\db\Migration;

class m260703_144245_add_timestamps_to_lesson_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
{
    $this->addColumn('{{%lesson}}', 'created_at', $this->integer()->notNull()->defaultValue(time()));
    $this->addColumn('{{%lesson}}', 'updated_at', $this->integer()->notNull()->defaultValue(time()));
}

public function safeDown()
{
    $this->dropColumn('{{%lesson}}', 'created_at');
    $this->dropColumn('{{%lesson}}', 'updated_at');
}

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m260703_144245_add_timestamps_to_lesson_table cannot be reverted.\n";

        return false;
    }
    */
}
