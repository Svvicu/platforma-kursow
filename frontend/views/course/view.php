<?php

use yii\helpers\Html;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var common\models\Course $course */
/** @var common\models\Lesson[] $lessons */
/** @var common\models\Lesson|null $activeLesson */
/** @var common\models\Comment $newComment */

$this->title = $course->title;
?>

<style>
    /* ==========================================================================
       1. STYL WSPÓLNY I TRYB JASNY (DOMYŚLNY)
       ========================================================================== */
    
    /* Główny nagłówek kursu */
    .course-title {
        color: var(--bs-heading-color); /* Automatyczny jasny/ciemny kolor nagłówka */
        font-weight: 700;
    }

    /* Karta ze spisem lekcji */
    .lessons-card {
        border: 1px solid #cfdbd5 !important;
        border-radius: 8px;
        overflow: hidden;
    }
    .lessons-card .card-header {
        background-color: #242423 !important;
        color: #e8eddf !important;
        border-bottom: 2px solid #f5cb5c;
    }

    /* Lista lekcji - kafelki */
    .custom-list-group .list-group-item {
        background-color: var(--bs-list-group-bg);
        color: var(--bs-list-group-color);
        border-color: #e8eddf;
        transition: all 0.2s ease-in-out;
    }
    .custom-list-group .list-group-item:hover {
        background-color: #e8eddf;
        color: #242423;
    }
    
    /* Aktywna lekcja - Złoty Accent (Zawsze ciemny tekst dla idealnego kontrastu na żółtym tle!) */
    .custom-list-group .list-group-item.active {
        background-color: #f5cb5c !important;
        border-color: #f5cb5c !important;
        color: #242423 !important;
        font-weight: bold;
    }

    /* Główna karta treści lekcji */
    .content-card {
        border: 1px solid #cfdbd5 !important;
        border-radius: 8px;
        background-color: var(--bs-card-bg);
    }

    /* Tekst samej lekcji */
    .lesson-content {
        font-size: 1.1rem;
        line-height: 1.6;
        color: var(--bs-body-color); /* Elastyczny kolor tekstu (ciemny w jasnym, jasny w ciemnym) */
    }

    /* Sekcja zablokowanej treści */
    .locked-box {
        background-color: #e8eddf !important;
        border: 1px solid #cfdbd5 !important;
        color: #242423; /* Ciemny tekst na jasnym tle */
    }
    
    /* Karty komentarzy w trybie jasnym */
    .comment-card {
        background-color: #e8eddf !important;
        border-left: 4px solid #333533 !important;
        color: #242423 !important; /* Wymuszony ciemny tekst na jasnoszarym tle */
    }
    .comment-card .text-muted-custom {
        color: #555555 !important;
    }

    /* Przyciski dopasowane do palety */
    .btn-custom-dark {
        background-color: #242423;
        color: #f5cb5c;
        border: none;
    }
    .btn-custom-dark:hover {
        background-color: #333533;
        color: #f5cb5c;
    }
    .btn-custom-gold {
        background-color: #f5cb5c;
        color: #242423;
        border: none;
        font-weight: bold;
    }
    .btn-custom-gold:hover {
        background-color: #e1b746;
        color: #242423;
    }


    /* ==========================================================================
       2. AUTOMATYCZNE NADPISANIE DLA TRYBU CIEMNEGO (NIGHT MODE)
       ========================================================================== */
    [data-bs-theme="dark"] .custom-list-group .list-group-item:hover {
        background-color: #333533;
        color: #ffffff;
    }
    [data-bs-theme="dark"] .custom-list-group .list-group-item {
        border-color: #333533;
    }
    
    /* Blokada lekcji dopasowana do ciemnego motywu */
    [data-bs-theme="dark"] .locked-box {
        background-color: #242423 !important;
        border: 1px solid #333533 !important;
        color: #f8f9fa !important; /* Zmiana tekstu na jasny w trybie ciemnym */
    }
    [data-bs-theme="dark"] .locked-box h3 {
        color: #ffffff !important;
    }
    [data-bs-theme="dark"] .locked-box .text-muted {
        color: #adbbc4 !important; /* Bardziej czytelny, jasnoszary podtekst blokady */
    }

    /* Karty komentarzy dopasowane do ciemnego motywu */
    [data-bs-theme="dark"] .comment-card {
        background-color: #242423 !important; /* Głęboka czerń zamiast jasnego szarego */
        border-left: 4px solid #f5cb5c !important; /* Złoty pasek z boku zamiast ciemnego */
        color: #f8f9fa !important; /* Biały, w pełni czytelny tekst komentarza */
    }
    [data-bs-theme="dark"] .comment-card .text-muted-custom {
        color: #f5cb5c !important; /* Nick oraz data podświetlą się subtelnie na złoty kolor */
    }
</style>

<div class="course-view">
    <h1 class="mb-4 course-title"><?= Html::encode($course->title) ?></h1>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card shadow-sm lessons-card">
                <div class="card-header">
                    <h5 class="mb-0">Spis lekcji</h5>
                </div>
                <div class="list-group list-group-flush custom-list-group">
                    <?php if (empty($lessons)): ?>
                        <div class="list-group-item text-muted">Ten kurs nie ma jeszcze żadnych lekcji.</div>
                    <?php else: ?>
                        <?php foreach ($lessons as $index => $lesson): ?>
                            <?php 
                            $isActive = ($activeLesson && $activeLesson->id === $lesson->id);
                            ?>
                            <a href="<?= Url::to(['course/view', 'id' => $course->id, 'lesson_id' => $lesson->id]) ?>" 
                               class="list-group-item list-group-item-action <?= $isActive ? 'active' : '' ?>">
                                <?= ($index + 1) . '. ' . Html::encode($lesson->title) ?>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm h-100 content-card">
                <div class="card-body">
                    <?php if ($activeLesson): ?>
                        <h2 class="fw-bold"><?= Html::encode($activeLesson->title) ?></h2>
                        <hr style="border-top: 2px solid #cfdbd5;">
                        
                        <?php if (Yii::$app->user->isGuest && !$activeLesson->is_free): ?>
                            <div class="text-center py-5 border rounded locked-box px-4 shadow-sm">
                                <div class="mb-4">
                                    <span class="fs-1">🔒</span>
                                </div>
                                <h3 class="fw-bold" style="color: #242423;">Ta lekcja jest zablokowana</h3>
                                <p class="text-muted my-3 mx-auto" style="max-width: 500px;">
                                    Treść edukacyjna tego kursu jest dostępna wyłącznie dla zarejestrowanych studentów naszej platformy. Załóż darmowe konto, aby uzyskać natychmiastowy dostęp do wszystkich materiałów wideo, tekstów i quizów!
                                </p>
                                <div class="d-grid gap-2 d-md-block mt-4">
                                    <a href="<?= Url::to(['/site/signup']) ?>" class="btn btn-custom-gold btn-lg px-4 me-md-2">
                                        🚀 Zarejestruj się za darmo
                                    </a>
                                    <a href="<?= Url::to(['/site/login']) ?>" class="btn btn-outline-dark btn-lg px-4">
                                        Zaloguj się
                                    </a>
                                </div>
                                <div class="mt-4 text-start border-top pt-3 mx-auto" style="max-width: 500px; border-top-color: #cfdbd5 !important;">
                                    <small class="text-muted d-block text-center"><strong>Co zyskujesz zakładając konto?</strong></small>
                                    <ul class="text-muted mt-2 mb-0 row row-cols-1 row-cols-sm-2 g-2 small list-unstyled">
                                        <li>✅ Pełny dostęp do lekcji</li>
                                        <li>📈 Zapisywanie postępów</li>
                                        <li>💬 Możliwość zadawania pytań</li>
                                        <li>🏆 Certyfikat ukończenia</li>
                                    </ul>
                                </div>
                            </div>
                        <?php else: ?>
                            
                            <?php if ($activeLesson->video): ?>
                                <div class="ratio ratio-16x9 mb-4 shadow-sm rounded overflow-hidden bg-black" style="border: 1px solid #cfdbd5;">
                                    <video controls controlsList="nodownload">
                                        <source src="<?= Yii::$app->request->baseUrl ?>/videos/<?= $activeLesson->video ?>" type="video/mp4">
                                        Twoja przeglądarka nie obsługuje odtwarzacza wideo.
                                    </video>
                                </div>
                            <?php endif; ?>

                            <div class="lesson-content mt-3" style="font-size: 1.1rem; line-height: 1.6;" text-muted-custom>
                                <?= nl2br(Html::encode($activeLesson->content)) ?>
                            </div>

                            <hr class="my-5" style="border-top: 2px solid #e8eddf;">
                            
                            <div id="comments-section" class="mt-4">
                                <h3 class="fw-bold" text-muted-custom>💬 Pytania i komentarze (<?= count($activeLesson->comments) ?>)</h3>

                                <?php if (!Yii::$app->user->isGuest): ?>
                                    <?php $form = \yii\widgets\ActiveForm::begin(); ?>
                                        <?= $form->field($newComment, 'content')->textarea(['rows' => 3, 'placeholder' => 'Zadaj pytanie dotyczące tej lekcji...'])->label(false) ?>
                                        <div class="form-group text-end">
                                            <?= Html::submitButton('Dodaj komentarz', ['class' => 'btn btn-custom-dark btn-sm px-3']) ?>
                                        </div>
                                    <?php \yii\widgets\ActiveForm::end(); ?>
                                <?php else: ?>
                                    <p class="text-muted small">Musisz się <a href="<?= Url::to(['/site/login']) ?>" style="color: #f5cb5c; font-weight: bold;">zalogować</a>, aby dodać komentarz.</p>
                                <?php endif; ?>

                                <div class="comment-list mt-4">
                                    <?php if (empty($activeLesson->comments)): ?>
                                        <p class="text-muted italic">Brak komentarzy. Bądź pierwszy!</p>
                                    <?php else: ?>
                                        <?php foreach ($activeLesson->comments as $comment): ?>
                                            <div class="card mb-3 comment-card border-0 shadow-sm">
                                                <div class="card-body py-2">
                                                    <div class="d-flex justify-content-between font-weight-bold small text-muted-custom">                                                        <span>👤 <?= Html::encode($comment->user->username) ?></span>
                                                        <span>📅 <?= Yii::$app->formatter->asDatetime($comment->created_at, 'short') ?></span>
                                                    </div>
                                                    <p class="card-text mt-2 mb-1" text-muted-custom><?= nl2br(Html::encode($comment->content)) ?></p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                    <?php else: ?>
                        <div class="text-center text-muted py-5">
                            <p class="fs-4">Wybierz lekcję z menu po lewej stronie, aby rozpocząć naukę.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>