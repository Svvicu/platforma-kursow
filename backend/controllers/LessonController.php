<?php

namespace backend\controllers;

use Yii; 
use common\models\Lesson;
use backend\models\LessonSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use yii\helpers\Url;

/**
 * LessonController implements the CRUD actions for Lesson model.
 */
class LessonController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Lesson models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new LessonSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Lesson model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Lesson model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Lesson();
        $model->created_at = time();
        $model->updated_at = time();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                
                $model->videoFile = UploadedFile::getInstance($model, 'videoFile');
                
                if ($model->validate()) {
                    if ($model->videoFile) {
                        $fileName = time() . '_' . $model->videoFile->baseName . '.' . $model->videoFile->extension;
                        $path = Yii::getAlias('@frontend/web/videos/') . $fileName;
                        
                        if ($model->videoFile->saveAs($path)) {
                            $model->video = $fileName;
                        }
                    }
                    
                    if ($model->save(false)) {
                        // Jeśli formularz przyszedł przez AJAX (pasek postępu), zwracamy JSON sukcesu
                        if ($this->request->isAjax) {
                            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                            return [
                                'success' => true, 
                                'redirect' => Url::to(['view', 'id' => $model->id])
                            ];
                        }
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Lesson model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->updated_at = time();
        
        $oldVideo = $model->video; // Zapamiętujemy stare wideo

        if ($this->request->isPost && $model->load($this->request->post())) {
            
            $model->videoFile = UploadedFile::getInstance($model, 'videoFile');
            
            if ($model->validate()) {
                if ($model->videoFile) {
                    $fileName = time() . '_' . $model->videoFile->baseName . '.' . $model->videoFile->extension;
                    $path = Yii::getAlias('@frontend/web/videos/') . $fileName;
                    
                    if ($model->videoFile->saveAs($path)) {
                        $model->video = $fileName;
                    }
                } else {
                    $model->video = $oldVideo; // Jeśli nie dodano nowego, zostaw stare
                }

                if ($model->save(false)) {
                    // Jeśli formularz przyszedł przez AJAX (pasek postępu), zwracamy JSON sukcesu
                    if ($this->request->isAjax) {
                        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return [
                            'success' => true, 
                            'redirect' => Url::to(['view', 'id' => $model->id])
                        ];
                    }
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Lesson model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Lesson model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Lesson the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Lesson::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}