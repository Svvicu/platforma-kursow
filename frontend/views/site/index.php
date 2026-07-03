<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var common\models\Course[] $courses */ // Zakładam, że przekazujesz kursy do widoku

$this->title = 'Platforma Edukacyjna';
?>

<style>
    /* Hero Section - Zawsze ciemny i elegancki, niezależnie od trybu */
    .hero-section {
        background-color: #242423;
        color: #e8eddf;
        padding: 60px 20px;
        border-radius: 12px;
        border-bottom: 5px solid #f5cb5c;
    }
    .hero-section h1 {
        color: #ffffff !important;
        font-weight: 800;
    }
    .hero-section .lead {
        color: #cfdbd5 !important;
    }

    /* Nagłówki sekcji adaptacyjne */
    .section-title {
        color: var(--bs-heading-color);
        font-weight: 700;
    }

    /* Karty kursów dostosowane do trybów */
    .course-card {
        background-color: var(--bs-card-bg);
        border: 1px solid #cfdbd5;
        border-radius: 10px;
        overflow: hidden;
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }
    .course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15) !important;
        border-color: #f5cb5c;
    }
    .course-card .card-title {
        color: var(--bs-heading-color);
    }
    .course-card .card-text {
        color: var(--bs-body-color);
    }

    /* Przyciski */
    .btn-gold {
        background-color: #f5cb5c;
        color: #242423;
        font-weight: bold;
        border: none;
        transition: background-color 0.2s;
    }
    .btn-gold:hover {
        background-color: #e1b746;
        color: #242423;
    }

    /* Tryb Ciemny - Specyficzne poprawki */
    [data-bs-theme="dark"] .course-card {
        border-color: #333533;
    }
</style>

<div class="site-index font-end-home py-4">

    <div class="hero-section text-center mb-5 shadow-sm">
        <h1 class="display-4 mb-3">Witaj na platformie edukacyjnej!</h1>
        <p class="lead fs-4 mx-auto" style="max-width: 600px;">
            Inwestuj w swoją wiedzę. Wybierz kurs dopasowany do Twoich potrzeb i rozwijaj umiejętności z ekspertami.
        </p>
        <div class="mt-4">
            <a href="#kursy" class="btn btn-gold btn-lg px-4 shadow-sm">🚀 Przeglądaj kursy</a>
        </div>
    </div>

    <div id="kursy" class="container text-start">
        <h2 class="text-center mb-4 section-title">Nasze Dostępne Kursy</h2>
        
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <?php if (!empty($courses)): ?>
                <?php foreach ($courses as $course): ?>
                    <div class="col">
                        <div class="card h-100 course-card shadow-sm">
                            <?php if ($course->image): ?>
                                <img src="<?= Yii::$app->request->baseUrl ?>/uploads/<?= $course->image ?>" class="card-img-top" alt="<?= Html::encode($course->title) ?>" style="height: 200px; object-fit: cover;">
                            <?php else: ?>
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 200px; background-color: #333533 !important;">
                                    <span class="fs-1">🎓</span>
                                </div>
                            <?php endif; ?>

                            <div class="card-body d-flex flex-column justify-content-between">
                                <div>
                                    <h5 class="card-title fw-bold"><?= Html::encode($course->title) ?></h5>
                                    <p class="card-text text-muted small mb-3">
                                        <?= Html::encode(\yii\helpers\StringHelper::truncate($course->description, 120, '...')) ?>
                                    </p>
                                </div>
                                <div class="d-grid mt-3">
                                    <a href="<?= Url::to(['course/view', 'id' => $course->id]) ?>" class="btn btn-outline-dark btn-sm fw-bold border-2" style="border-color: var(--bs-heading-color); color: var(--bs-heading-color);">
                                        Zobacz kurs &rarr;
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5 text-muted">
                    <p class="fs-5">Aktualnie przygotowujemy nowe kursy. Wróć do nas niebawem!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>