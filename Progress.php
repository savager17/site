<?php
/**
 * controllers/AdminController.php — PHP 8.0+
 * Полный CRUD: уроки, категории, тесты, вопросы, ответы.
 */

declare(strict_types=1);

require_once __DIR__ . '/../models/Lesson.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Progress.php';
require_once __DIR__ . '/../models/Quiz.php';
require_once __DIR__ . '/../models/Group.php';

class AdminController
{
    private Lesson   $lessonModel;
    private Category $categoryModel;
    private User     $userModel;
    private Progress $progressModel;
    private Quiz     $quizModel;
    private Group    $groupModel;

    public function __construct()
    {
        $this->lessonModel   = new Lesson();
        $this->categoryModel = new Category();
        $this->userModel     = new User();
        $this->progressModel = new Progress();
        $this->quizModel     = new Quiz();
        $this->groupModel    = new Group();
    }

    // ----------------------------------------------------------------
    // Dashboard
    // ----------------------------------------------------------------

    public function dashboard(?int $teacherId = null): array
    {
        $base = [
            'users_count'   => $this->userModel->count(),
            'lessons_count' => $this->lessonModel->count(),
            'categories'    => $this->categoryModel->getAll(),
            'lessons'       => $this->lessonModel->getAll(),
            'users'         => $this->userModel->getAll(),
            'global_stats'  => $this->progressModel->getGlobalStats(),
            'quizzes'       => $this->quizModel->getAll(),
            'quiz_stats'    => $this->quizModel->getGlobalStats(),
            'groups'        => $this->groupModel->getAll(),
            'teacher_stats'      => null,
            'teacher_quiz_stats' => null,
        ];

        if ($teacherId !== null) {
            $base['teacher_stats']      = $this->groupModel->getTeacherStats($teacherId);
            $base['teacher_quiz_stats'] = $this->quizModel->getTeacherQuizStats($teacherId);
        }

        return $base;
    }

    // ----------------------------------------------------------------
    // Уроки
    // ----------------------------------------------------------------

    public function createLesson(array $data): array
    {
        $title      = trim($data['title'] ?? '');
        $content    = trim($data['content'] ?? '');
        $categoryId = (int) ($data['category_id'] ?? 0);
        $sortOrder  = (int) ($data['sort_order'] ?? 0);

        if (empty($title) || empty($content) || $categoryId === 0) {
            return ['success' => false, 'error' => 'Заполните все поля.'];
        }

        if ($sortOrder === 0) {
            $sortOrder = $this->lessonModel->nextSortOrder($categoryId);
        }

        $id = $this->lessonModel->create($title, $content, $categoryId, $sortOrder);
        return ['success' => true, 'lesson_id' => $id];
    }

    public function updateLesson(int $id, array $data): array
    {
        $title      = trim($data['title'] ?? '');
        $content    = trim($data['content'] ?? '');
        $categoryId = (int) ($data['category_id'] ?? 0);
        $sortOrder  = (int) ($data['sort_order'] ?? 0);

        if (empty($title) || empty($content) || $categoryId === 0) {
            return ['success' => false, 'error' => 'Заполните все поля.'];
        }

        $this->lessonModel->update($id, $title, $content, $categoryId, $sortOrder);
        return ['success' => true];
    }

    public function deleteLesson(int $id): void
    {
        $this->lessonModel->delete($id);
    }

    public function getLesson(int $id): array|false
    {
        return $this->lessonModel->findById($id);
    }

    // ----------------------------------------------------------------
    // Категории
    // ----------------------------------------------------------------

    public function createCategory(string $name): array
    {
        $name = trim($name);
        if (empty($name)) {
            return ['success' => false, 'error' => 'Введите название категории.'];
        }
        if ($this->categoryModel->create($name) === false) {
            return ['success' => false, 'error' => 'Такая категория уже существует.'];
        }
        return ['success' => true];
    }

    public function deleteCategory(int $id): void
    {
        $this->categoryModel->delete($id);
    }

    public function getCategories(): array
    {
        return $this->categoryModel->getAll();
    }

    // ----------------------------------------------------------------
    // Тесты (Quiz)
    // ----------------------------------------------------------------

    public function createQuiz(array $data): array
    {
        $lessonId  = (int) ($data['lesson_id'] ?? 0);
        $title     = trim($data['title'] ?? '');
        $passScore = max(1, min(100, (int) ($data['pass_score'] ?? 60)));

        if ($lessonId === 0) {
            return ['success' => false, 'error' => 'Выберите урок.'];
        }
        if (empty($title)) {
            $title = 'Проверочный тест';
        }

        // Проверяем, нет ли уже теста у урока
        if ($this->quizModel->findByLesson($lessonId)) {
            return ['success' => false, 'error' => 'У этого урока уже есть тест.'];
        }

        $id = $this->quizModel->create($lessonId, $title, $passScore);
        return ['success' => true, 'quiz_id' => $id];
    }

    public function updateQuiz(int $id, array $data): array
    {
        $title     = trim($data['title'] ?? '');
        $passScore = max(1, min(100, (int) ($data['pass_score'] ?? 60)));

        if (empty($title)) {
            return ['success' => false, 'error' => 'Введите название теста.'];
        }

        $this->quizModel->update($id, $title, $passScore);
        return ['success' => true];
    }

    public function deleteQuiz(int $id): void
    {
        $this->quizModel->delete($id);
    }

    public function getQuiz(int $id): array|false
    {
        return $this->quizModel->findById($id);
    }

    public function getQuizWithQuestions(int $id): array|false
    {
        $quiz = $this->quizModel->findById($id);
        if (!$quiz) return false;

        $quiz['questions'] = $this->quizModel->getQuestionsWithOptions($id);
        $quiz['stats']     = $this->quizModel->getAttemptStats($id);
        return $quiz;
    }

    // ----------------------------------------------------------------
    // Вопросы
    // ----------------------------------------------------------------

    /**
     * Добавить вопрос с вариантами ответов.
     * $data = [
     *   'quiz_id'   => int,
     *   'question'  => string,
     *   'options'   => ['option_0' => text, ...],
     *   'correct'   => int (индекс правильного, 0-based),
     * ]
     */
    public function addQuestion(array $data): array
    {
        $quizId   = (int) ($data['quiz_id'] ?? 0);
        $question = trim($data['question'] ?? '');

        if ($quizId === 0 || empty($question)) {
            return ['success' => false, 'error' => 'Заполните вопрос.'];
        }

        $options = [];
        for ($i = 0; $i < 4; $i++) {
            $text = trim($data['option_' . $i] ?? '');
            if ($text === '') {
                return ['success' => false, 'error' => 'Заполните все варианты ответов.'];
            }
            $options[] = $text;
        }

        $correctIdx = (int) ($data['correct'] ?? -1);
        if ($correctIdx < 0 || $correctIdx > 3) {
            return ['success' => false, 'error' => 'Укажите правильный ответ.'];
        }

        $sort       = $this->quizModel->nextQuestionSort($quizId);
        $questionId = $this->quizModel->addQuestion($quizId, $question, $sort);

        foreach ($options as $i => $text) {
            $this->quizModel->addOption($questionId, $text, $i === $correctIdx, $i + 1);
        }

        return ['success' => true, 'question_id' => $questionId];
    }

    /**
     * Обновить вопрос и варианты.
     */
    public function updateQuestion(int $questionId, array $data): array
    {
        $question = trim($data['question'] ?? '');

        if (empty($question)) {
            return ['success' => false, 'error' => 'Заполните вопрос.'];
        }

        $options = [];
        for ($i = 0; $i < 4; $i++) {
            $text = trim($data['option_' . $i] ?? '');
            if ($text === '') {
                return ['success' => false, 'error' => 'Заполните все варианты ответов.'];
            }
            $options[] = ['text' => $text, 'correct' => false];
        }

        $correctIdx = (int) ($data['correct'] ?? -1);
        if ($correctIdx < 0 || $correctIdx > 3) {
            return ['success' => false, 'error' => 'Укажите правильный ответ.'];
        }

        $options[$correctIdx]['correct'] = true;
        $sortOrder = (int) ($data['sort_order'] ?? 0);

        $this->quizModel->updateQuestion($questionId, $question, $sortOrder);
        $this->quizModel->replaceOptions($questionId, $options);

        return ['success' => true];
    }

    public function deleteQuestion(int $id): void
    {
        $this->quizModel->deleteQuestion($id);
    }

    // ----------------------------------------------------------------
    // Группы
    // ----------------------------------------------------------------

    public function getGroups(): array
    {
        return $this->groupModel->getAll();
    }

    public function getGroup(int $id): array|false
    {
        $group = $this->groupModel->findById($id);
        if (!$group) return false;
        $group['members']  = $this->groupModel->getMembers($id);
        $group['lessons']  = $this->groupModel->getGroupLessons($id);
        $group['teachers'] = $this->groupModel->getTeachers($id);
        $group['subjects'] = $this->groupModel->getGroupSubjects($id);
        return $group;
    }

    public function createGroup(array $data): array
    {
        $name = trim($data['name'] ?? '');
        $desc = trim($data['description'] ?? '');
        if (empty($name)) {
            return ['success' => false, 'error' => 'Введите название группы.'];
        }
        $id = $this->groupModel->create($name, $desc);
        return ['success' => true, 'group_id' => $id];
    }

    public function updateGroup(int $id, array $data): array
    {
        $name = trim($data['name'] ?? '');
        $desc = trim($data['description'] ?? '');
        if (empty($name)) {
            return ['success' => false, 'error' => 'Введите название группы.'];
        }
        $this->groupModel->update($id, $name, $desc);
        return ['success' => true];
    }

    public function deleteGroup(int $id): void
    {
        $this->groupModel->delete($id);
    }

    public function addMemberToGroup(int $groupId, int $userId): void
    {
        $this->groupModel->addMember($groupId, $userId);
    }

    public function removeMemberFromGroup(int $groupId, int $userId): void
    {
        $this->groupModel->removeMember($groupId, $userId);
    }

    public function addLessonToGroup(int $groupId, int $lessonId): void
    {
        $this->groupModel->addLesson($groupId, $lessonId);
    }

    public function removeLessonFromGroup(int $groupId, int $lessonId): void
    {
        $this->groupModel->removeLesson($groupId, $lessonId);
    }

    public function getGroupTeachers(int $groupId): array
    {
        return $this->groupModel->getTeachers($groupId);
    }

    // ── Колледжная модель: предметы в группе ──

    public function addSubjectToGroup(int $groupId, int $categoryId): void
    {
        $this->groupModel->addSubjectToGroup($groupId, $categoryId);
    }

    public function removeSubjectFromGroup(int $groupId, int $categoryId): void
    {
        $this->groupModel->removeSubjectFromGroup($groupId, $categoryId);
    }

    public function assignTeacherToSubject(int $groupId, int $categoryId, int $teacherId): void
    {
        $this->groupModel->assignTeacherToSubject($groupId, $categoryId, $teacherId);
    }

    public function unassignTeacherFromSubject(int $groupId, int $categoryId): void
    {
        $this->groupModel->unassignTeacherFromSubject($groupId, $categoryId);
    }

    // ── Глобальная привязка учителя к предметам ──

    public function addTeacherSubject(int $teacherId, int $categoryId): void
    {
        $this->groupModel->addTeacherSubject($teacherId, $categoryId);
    }

    public function removeTeacherSubject(int $teacherId, int $categoryId): void
    {
        $this->groupModel->removeTeacherSubject($teacherId, $categoryId);
    }

    public function getTeacherSubjects(int $teacherId): array
    {
        return $this->groupModel->getTeacherSubjects($teacherId);
    }

    public function getTeachersForSubject(int $categoryId): array
    {
        return $this->groupModel->getTeachersForSubject($categoryId);
    }

    public function getTeacherGroups(int $teacherId): array
    {
        return $this->groupModel->getTeacherGroups($teacherId);
    }

    // Старые обёртки (совместимость)
    public function addTeacherToGroup(int $groupId, int $teacherId, ?int $categoryId = null): void
    {
        if ($categoryId) $this->groupModel->assignTeacherToSubject($groupId, $categoryId, $teacherId);
    }

    public function removeTeacherFromGroup(int $groupId, int $teacherId, ?int $categoryId = null): void
    {
        if ($categoryId) $this->groupModel->unassignTeacherFromSubject($groupId, $categoryId);
    }

}
