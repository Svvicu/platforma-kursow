<?php

use common\models\Lesson;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var backend\models\LessonSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Lessons';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lesson-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Lesson', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],

        'id',
        'course_id', // Tutaj docelowo pewnie masz nazwę kursu, zostawiamy jak jest
        'title',
        // NOWA KOLUMNA: Wyświetla nazwę pliku wideo (z ikonką)
        [
            'attribute' => 'video',
            'label' => 'Plik wideo',
            'value' => function ($model) {
                return $model->video ? '🎥 ' . $model->video : '❌ Brak wideo';
            },
        ],
        'sort_order',
        [
            'attribute' => 'is_free',
            'value' => function($model) {
                return $model->is_free ? 'Tak' : 'Nie';
            }
        ],
        [
            'class' => 'yii\grid\ActionColumn',
        ],
    ],
]); ?>


</div>
