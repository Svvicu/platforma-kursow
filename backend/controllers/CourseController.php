<?php

namespace backend\controllers;

use Yii; 
use common\models\Course;
use backend\models\CourseSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile; 
use yii\helpers\Url;

/**
 * CourseController implements the CRUD actions for Course model.
 */
class CourseController extends Controller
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
     * Lists all Course models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new CourseSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Course model.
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
     * Creates a new Course model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Course();

        $model->created_at = time();
        $model->updated_at = time();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                
                // Łapiemy plik z formularza
                $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
                
                // Bezpieczna walidacja przed przeniesieniem pliku z folderu tmp
                if ($model->validate()) {
                    if ($model->imageFile) {
                        $fileName = time() . '_' . $model->imageFile->baseName . '.' . $model->imageFile->extension;
                        $path = Yii::getAlias('@frontend/web/uploads/') . $fileName;
                        
                        if ($model->imageFile->saveAs($path)) {
                            $model->image = $fileName;
                        }
                    }

                    if ($model->save(false)) {
                        // Obsługa żądania AJAX (np. dla paska postępu)
                        if ($this->request->isAjax) {
                            Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                            return ['success' => true, 'redirect' => Url::to(['view', 'id' => $model->id])];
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
     * Updates an existing Course model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $model->updated_at = time();

        $oldImage = $model->image;

        if ($this->request->isPost && $model->load($this->request->post())) {
            
            // 1. Łapiemy plik z formularza
            $model->imageFile = UploadedFile::getInstance($model, 'imageFile');
            
            // 2. Najpierw odpalamy walidację (Yii sprawdzi rozszerzenie pliku w folderze tmp)
            if ($model->validate()) {
                
                if ($model->imageFile) {
                    $fileName = time() . '_' . $model->imageFile->baseName . '.' . $model->imageFile->extension;
                    $path = Yii::getAlias('@frontend/web/uploads/') . $fileName;
                    
                    // 3. Dopiero po udanej walidacji bezpiecznie przenosimy plik
                    if ($model->imageFile->saveAs($path)) {
                        $model->image = $fileName;
                    }
                } else {
                    $model->image = $oldImage;
                }

                // 4. Zapisujemy model bez ponownej walidacji (bo już ją zrobiliśmy wyżej)
                if ($model->save(false)) { 
                    // Obsługa żądania AJAX (np. dla paska postępu)
                    if ($this->request->isAjax) {
                        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
                        return ['success' => true, 'redirect' => Url::to(['view', 'id' => $model->id])];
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
     * Deletes an existing Course model.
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
     * Finds the Course model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Course the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Course::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}