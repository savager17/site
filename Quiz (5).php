<?php
/**
 * controllers/AuthController.php — PHP 8.0+
 */

declare(strict_types=1);

require_once __DIR__ . '/../models/User.php';

class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // ----------------------------------------------------------------
    // CSRF
    // ----------------------------------------------------------------

    /**
     * Генерирует токен сессии (если ещё нет) и возвращает его.
     */
    public static function csrfToken(): string
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Проверяет CSRF-токен из POST. Завершает работу с 403 при несовпадении.
     */
    public static function verifyCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            exit('Forbidden: invalid CSRF token.');
        }
    }

    // ----------------------------------------------------------------
    // Auth
    // ----------------------------------------------------------------

    public function login(string $login, string $password): array
    {
        $login = trim($login);

        if (empty($login) || empty($password)) {
            return ['success' => false, 'error' => 'Заполните все поля.'];
        }

        $user = $this->userModel->findByLogin($login);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            return ['success' => false, 'error' => 'Неверный логин или пароль.'];
        }

        $_SESSION['user_id']        = $user['id'];
        $_SESSION['user_login']     = $user['login'];
        $_SESSION['user_role']      = $user['role'];
        $_SESSION['user_full_name'] = $user['full_name'] ?? null;

        return ['success' => true, 'error' => null];
    }

    public function register(string $login, string $password, string $passwordConfirm): array
    {
        $login = trim($login);

        if (empty($login) || empty($password)) {
            return ['success' => false, 'error' => 'Заполните все поля.'];
        }
        if (strlen($login) < 3 || strlen($login) > 64) {
            return ['success' => false, 'error' => 'Логин: от 3 до 64 символов.'];
        }
        if (!preg_match('/^[a-zA-Z0-9_]+$/', $login)) {
            return ['success' => false, 'error' => 'Логин: только латиница, цифры и _.'];
        }
        if (strlen($password) < 6) {
            return ['success' => false, 'error' => 'Пароль: минимум 6 символов.'];
        }
        // FIX: bcrypt молча обрезает пароли длиннее 72 байт — ограничиваем явно
        if (strlen($password) > 128) {
            return ['success' => false, 'error' => 'Пароль: не более 128 символов.'];
        }
        if ($password !== $passwordConfirm) {
            return ['success' => false, 'error' => 'Пароли не совпадают.'];
        }

        $userId = $this->userModel->create($login, $password);
        if ($userId === false) {
            return ['success' => false, 'error' => 'Этот логин уже занят.'];
        }

        $_SESSION['user_id']    = $userId;
        $_SESSION['user_login'] = $login;
        $_SESSION['user_role']  = 'user';

        return ['success' => true, 'error' => null];
    }

    public function logout(): void
    {
        session_unset();
        session_destroy();
    }

    /**
     * Проверить авторизацию.
     * Также проверяет что user_id из сессии реально существует в БД —
     * защита от устаревшей сессии после переустановки БД.
     */
    public static function requireAuth(): void
    {
        if (session_status() === PHP_SESSION_NONE) session_start();

        if (empty($_SESSION['user_id'])) {
            header('Location: ' . BASE_URL . '/login.php');
            exit;
        }

        // Проверяем существование пользователя в БД
        $userModel = new User();
        $user = $userModel->findById((int) $_SESSION['user_id']);
        if (!$user) {
            // Пользователь удалён или БД пересоздана — сбрасываем сессию
            session_unset();
            session_destroy();
            header('Location: ' . BASE_URL . '/login.php?error=' . urlencode('Сессия устарела. Войдите заново.'));
            exit;
        }

        // Обновляем данные сессии на актуальные из БД
        $_SESSION['user_login']     = $user['login'];
        $_SESSION['user_role']      = $user['role'];
        $_SESSION['user_full_name'] = $user['full_name'] ?? null;
        $_SESSION['user_avatar']    = $user['avatar_path'] ?? null;
    }

    public static function requireAdmin(): void
    {
        self::requireAuth();
        if ($_SESSION['user_role'] !== 'admin') {
            header('Location: ' . BASE_URL . '/dashboard.php');
            exit;
        }
    }

    // FIX: добавлен 'admin' — администратор должен иметь доступ к страницам преподавателя
    public static function requireTeacher(): void
    {
        self::requireAuth();
        if (!in_array($_SESSION['user_role'], ['teacher', 'admin'], true)) {
            header('Location: ' . BASE_URL . '/dashboard.php');
            exit;
        }
    }

    public static function requireAdminOrTeacher(): void
    {
        self::requireAuth();
        if (!in_array($_SESSION['user_role'], ['admin', 'teacher'], true)) {
            header('Location: ' . BASE_URL . '/dashboard.php');
            exit;
        }
    }

    public static function isTeacher(): bool
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        return ($_SESSION['user_role'] ?? '') === 'teacher';
    }

    public static function currentUser(): array|null
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (empty($_SESSION['user_id'])) return null;

        return [
            'id'          => (int) $_SESSION['user_id'],
            'login'       => $_SESSION['user_login'],
            'role'        => $_SESSION['user_role'],
            'full_name'   => $_SESSION['user_full_name'] ?? null,
            'avatar_path' => $_SESSION['user_avatar'] ?? null,
        ];
    }
}
