<?php
/**
 * actions/group.php — обработчик всех действий с группами. PHP 8.0+
 * Колледжная модель: учитель привязан к предмету, ведёт только его уроки.
 */

declare(strict_types=1);

session_start();
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../controllers/AdminController.php';
require_once __DIR__ . '/../models/Group.php';

AuthController::requireAuth();
AuthController::verifyCsrf();

$user       = AuthController::currentUser();
$role       = $user['role'];
$ctrl       = new AdminController();
$groupModel = new Group();

$action     = $_POST['action']      ?? $_GET['action']     ?? '';
$groupId    = (int)($_POST['group_id']    ?? $_GET['group_id']   ?? 0);
$userId     = (int)($_POST['user_id']     ?? 0);
$teacherId  = (int)($_POST['teacher_id']  ?? 0);
$lessonId   = (int)($_POST['lesson_id']   ?? 0);
$categoryId = (int)($_POST['category_id'] ?? 0);

// ── Хелперы редиректа ──────────────────────────────────────────────

function rAdmin(string $msg = '', string $t = 'success', int $gid = 0, string $tab = ''): void
{
    $url = BASE_URL . '/admin_groups.php';
    $sep = '?';
    if ($gid > 0)  { $url .= $sep . 'group_id=' . $gid; $sep = '&'; }
    if ($tab)       { $url .= $sep . 'tab=' . urlencode($tab); $sep = '&'; }
    if ($msg !== '') $url .= $sep . $t . '=' . urlencode($msg);
    header('Location: ' . $url); exit;
}

function rTeacher(string $msg = '', string $t = 'success', int $gid = 0, int $cid = 0): void
{
    $url = BASE_URL . '/teacher_groups.php';
    $sep = '?';
    if ($gid > 0) { $url .= $sep . 'group_id=' . $gid; $sep = '&'; }
    if ($cid > 0) { $url .= $sep . 'category_id=' . $cid; $sep = '&'; }
    if ($msg !== '') $url .= $sep . $t . '=' . urlencode($msg);
    header('Location: ' . $url); exit;
}

// ── Права доступа ──────────────────────────────────────────────────

$adminOnlyActions = [
    'create_group','update_group','delete_group',
    'add_subject','remove_subject',
    'assign_teacher','unassign_teacher',
    'add_teacher_subject','remove_teacher_subject',
];

$teacherActions = ['add_member','remove_member','add_lesson','remove_lesson'];

if (in_array($action, $adminOnlyActions, true) && $role !== 'admin') {
    header('Location: ' . BASE_URL . '/dashboard.php'); exit;
}

if (in_array($action, $teacherActions, true)) {
    if (!in_array($role, ['teacher','admin'], true)) {
        header('Location: ' . BASE_URL . '/dashboard.php'); exit;
    }
    // Учитель может управлять только своими группами
    if ($role === 'teacher' && $groupId > 0 && !$groupModel->isTeacher($groupId, $user['id'])) {
        rTeacher('Нет доступа к этой группе', 'error', $groupId);
    }
}

// ── Действия ──────────────────────────────────────────────────────

switch ($action) {

    // ---- Создать группу ----
    case 'create_group':
        $res = $ctrl->createGroup($_POST);
        $res['success']
            ? rAdmin('Группа создана', 'success', (int)$res['group_id'])
            : rAdmin($res['error'], 'error');
        break;

    // ---- Изменить группу ----
    case 'update_group':
        if (!$groupId) { rAdmin('Группа не найдена', 'error'); break; }
        $res = $ctrl->updateGroup($groupId, $_POST);
        $res['success']
            ? rAdmin('Группа обновлена', 'success', $groupId)
            : rAdmin($res['error'], 'error', $groupId);
        break;

    // ---- Удалить группу ----
    case 'delete_group':
        if (!$groupId) { rAdmin('Группа не найдена', 'error'); break; }
        $ctrl->deleteGroup($groupId);
        rAdmin('Группа удалена');
        break;

    // ---- Добавить предмет в группу ----
    case 'add_subject':
        if (!$groupId || !$categoryId) { rAdmin('Выберите предмет', 'error', $groupId, 'subjects'); break; }
        $ctrl->addSubjectToGroup($groupId, $categoryId);
        rAdmin('Предмет добавлен в группу', 'success', $groupId, 'subjects');
        break;

    // ---- Убрать предмет из группы ----
    case 'remove_subject':
        if (!$groupId || !$categoryId) { rAdmin('Неверные данные', 'error', $groupId, 'subjects'); break; }
        $ctrl->removeSubjectFromGroup($groupId, $categoryId);
        rAdmin('Предмет убран из группы', 'success', $groupId, 'subjects');
        break;

    // ---- Назначить учителя на предмет в группе ----
    case 'assign_teacher':
        if (!$groupId || !$categoryId || !$teacherId) {
            rAdmin('Выберите учителя', 'error', $groupId, 'subjects'); break;
        }
        $ctrl->assignTeacherToSubject($groupId, $categoryId, $teacherId);
        rAdmin('Учитель назначен', 'success', $groupId, 'subjects');
        break;

    // ---- Открепить учителя от предмета в группе ----
    case 'unassign_teacher':
        if (!$groupId || !$categoryId) { rAdmin('Неверные данные', 'error', $groupId, 'subjects'); break; }
        $ctrl->unassignTeacherFromSubject($groupId, $categoryId);
        rAdmin('Учитель откреплён', 'success', $groupId, 'subjects');
        break;

    // ---- Привязать учителя к предмету глобально ----
    case 'add_teacher_subject':
        if (!$teacherId || !$categoryId) { rAdmin('Неверные данные', 'error'); break; }
        $ctrl->addTeacherSubject($teacherId, $categoryId);
        rAdmin('Предмет добавлен учителю', 'success');
        break;

    // ---- Убрать у учителя предмет глобально ----
    case 'remove_teacher_subject':
        if (!$teacherId || !$categoryId) { rAdmin('Неверные данные', 'error'); break; }
        $ctrl->removeTeacherSubject($teacherId, $categoryId);
        rAdmin('Предмет убран у учителя', 'success');
        break;

    // ---- Добавить студента в группу ----
    case 'add_member':
        if (!$groupId || !$userId) {
            $role === 'teacher' ? rTeacher('Неверные данные', 'error', $groupId)
                                : rAdmin('Неверные данные', 'error', $groupId, 'students');
            break;
        }
        $ctrl->addMemberToGroup($groupId, $userId);
        $role === 'teacher' ? rTeacher('Студент добавлен', 'success', $groupId)
                            : rAdmin('Студент добавлен', 'success', $groupId, 'students');
        break;

    // ---- Убрать студента из группы ----
    case 'remove_member':
        if (!$groupId || !$userId) {
            $role === 'teacher' ? rTeacher('Неверные данные', 'error', $groupId)
                                : rAdmin('Неверные данные', 'error', $groupId, 'students');
            break;
        }
        $ctrl->removeMemberFromGroup($groupId, $userId);
        $role === 'teacher' ? rTeacher('Студент удалён', 'success', $groupId)
                            : rAdmin('Студент удалён', 'success', $groupId, 'students');
        break;

    // ---- Добавить урок в группу (учитель — только своего предмета) ----
    case 'add_lesson':
        if (!$groupId || !$lessonId) {
            $role === 'teacher' ? rTeacher('Неверные данные', 'error', $groupId)
                                : rAdmin('Неверные данные', 'error', $groupId);
            break;
        }
        // Учитель может добавить урок только из своего предмета
        if ($role === 'teacher') {
            $subj = $groupModel->getTeacherSubjects($user['id']);
            $myCatIds = array_column($subj, 'id');
            require_once __DIR__ . '/../models/Lesson.php';
            $lesson = (new Lesson())->findById($lessonId);
            if (!$lesson || !in_array((int)$lesson['category_id'], $myCatIds, true)) {
                rTeacher('Этот урок не относится к вашему предмету', 'error', $groupId);
            }
        }
        $ctrl->addLessonToGroup($groupId, $lessonId);
        $role === 'teacher' ? rTeacher('Урок добавлен', 'success', $groupId, $categoryId)
                            : rAdmin('Урок добавлен', 'success', $groupId);
        break;

    // ---- Убрать урок из группы ----
    case 'remove_lesson':
        if (!$groupId || !$lessonId) {
            $role === 'teacher' ? rTeacher('Неверные данные', 'error', $groupId)
                                : rAdmin('Неверные данные', 'error', $groupId);
            break;
        }
        $ctrl->removeLessonFromGroup($groupId, $lessonId);
        $role === 'teacher' ? rTeacher('Урок убран', 'success', $groupId, $categoryId)
                            : rAdmin('Урок убран', 'success', $groupId);
        break;

    default:
        $role === 'teacher' ? rTeacher() : rAdmin();
        break;
}
