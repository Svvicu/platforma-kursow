<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "course".
 *
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string|null $description
 * @property float $price
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Lesson[] $lessons
 */
class Course extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'course';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
{
    return [
        [['title', 'slug', 'created_at', 'updated_at'], 'required'],
        [['description'], 'string'],
        [['price'], 'number'],
        [['status', 'created_at', 'updated_at'], 'integer'],
        [['title', 'slug', 'image'], 'string', 'max' => 255], // <-- dodane 'image' tutaj
        [['slug'], 'unique'],
        // NOWA REGUŁA: Walidacja rozszerzeń i rozmiaru obrazka
        [['imageFile'], 'file', 'skipOnEmpty' => true, 'extensions' => 'png, jpg, jpeg', 'maxSize' => 1024 * 1024 * 2], // max 2MB
    ];
}

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'slug' => 'Slug',
            'description' => 'Description',
            'price' => 'Price',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'imageFile' => 'Miniaturka kursu (Grafika)',
        ];
    }

    /**
     * Gets query for [[Lessons]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLessons()
    {
        return $this->hasMany(Lesson::class, ['course_id' => 'id'])
        ->orderBy(['sort_order' => SORT_ASC]); 
    }
    public $imageFile; // Wirtualne pole na obiekt pliku

}
