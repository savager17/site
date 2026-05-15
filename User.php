<?php
/**
 * controllers/LessonController.php — PHP 8.0+
 */

declare(strict_types=1);

require_once __DIR__ . '/../models/Lesson.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Progress.php';
require_once __DIR__ . '/../models/Quiz.php';
require_once __DIR__ . '/../models/Group.php';

class LessonController
{
    private Lesson   $lessonModel;
    private Category $categoryModel;
    private Progress $progressModel;
    private Quiz     $quizModel;
    private Group    $groupModel;

    public function __construct()
    {
        $this->lessonModel   = new Lesson();
        $this->categoryModel = new Category();
        $this->progressModel = new Progress();
        $this->quizModel     = new Quiz();
        $this->groupModel    = new Group();
    }

    public function index(int $userId, string $search = ''): array
    {
        $lessons    = $this->groupModel->getLessonsForUser($userId, $search);
        $progress   = $this->progressModel->getUserProgress($userId);
        $categories = $this->categoryModel->getAll();

        $totalLessons = $search !== ''
            ? $this->groupModel->countLessonsForUser($userId)
            : count($lessons);

        $percentage = $this->progressModel->getPercentage($userId, $totalLessons);

        foreach ($lessons as &$lesson) {
            $lesson['completed'] = $progress[$lesson['id']] ?? false;

            $quiz = $this->quizModel->findByLesson((int) $lesson['id']);
            $lesson['has_quiz'] = (bool) $quiz;
            if ($quiz) {
                $best = $this->quizModel->getBestAttempt($userId, (int) $quiz['id']);
                $lesson['quiz_passed'] = $best ? (bool) $best['passed'] : false;
                $lesson['quiz_id']     = (int) $quiz['id'];
                $lesson['quiz_score']  = $best ? (int) $best['score'] : null;
            }
        }
        unset($lesson);

        return [
            'lessons'    => $lessons,
            'categories' => $categories,
            'percentage' => $percentage,
            'search'     => $search,
            'groups'     => $this->groupModel->getUserGroups($userId),
        ];
    }

    public function show(int $lessonId, int $userId): array|false
    {
        $lesson = $this->lessonModel->findById($lessonId);
        if (!$lesson) return false;

        $lesson['completed'] = $this->progressModel->isCompleted($userId, $lessonId);

        $quiz = $this->quizModel->findByLesson($lessonId);
        $lesson['quiz'] = $quiz ?: null;

        if ($quiz) {
            $best = $this->quizModel->getBestAttempt($userId, (int) $quiz['id']);
            $lesson['quiz_best']     = $best;
            $lesson['quiz_passed']   = $best ? (bool) $best['passed'] : false;
            $lesson['quiz_attempts'] = $this->quizModel->getUserAttempts($userId, (int) $quiz['id']);
        }

        return $lesson;
    }

    public function toggleComplete(int $lessonId, int $userId): void
    {
        $current = $this->progressModel->isCompleted($userId, $lessonId);
        $this->progressModel->markCompleted($userId, $lessonId, !$current);
    }
}
