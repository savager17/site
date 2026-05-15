-- ============================================================
-- CodeLearn — Полный дамп базы данных (финальная версия)
-- Включает: основные таблицы + колледжная модель (teacher_categories)
-- MySQL 5.7+ / 8.0+ | OpenServer совместимо
-- Импорт: mysql -u root -p codelearn < codelearn_full.sql
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================================
-- Удаляем старые таблицы (если есть)
-- ============================================================
DROP TABLE IF EXISTS `quiz_attempts`;
DROP TABLE IF EXISTS `quiz_options`;
DROP TABLE IF EXISTS `quiz_questions`;
DROP TABLE IF EXISTS `quizzes`;
DROP TABLE IF EXISTS `progress`;
DROP TABLE IF EXISTS `group_lessons`;
DROP TABLE IF EXISTS `group_members`;
DROP TABLE IF EXISTS `group_teachers`;
DROP TABLE IF EXISTS `teacher_categories`;
DROP TABLE IF EXISTS `lessons`;
DROP TABLE IF EXISTS `categories`;
DROP TABLE IF EXISTS `groups`;
DROP TABLE IF EXISTS `users`;


SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET NAMES utf8mb4 */;

-- --------------------------------------------------------
-- categories
-- --------------------------------------------------------
CREATE TABLE `categories` (
  `id`   int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_category_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name`) VALUES
(1, 'Основы программирования'),
(2, 'Веб-разработка'),
(3, 'Базы данных'),
(4, 'Алгоритмы и структуры данных');

-- --------------------------------------------------------
-- groups
-- --------------------------------------------------------
CREATE TABLE `groups` (
  `id`          int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`        varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `created_at`  timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_group_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- group_lessons
-- --------------------------------------------------------
CREATE TABLE `group_lessons` (
  `group_id`  int UNSIGNED NOT NULL,
  `lesson_id` int UNSIGNED NOT NULL,
  `added_at`  timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`group_id`, `lesson_id`),
  KEY `fk_gl_lesson` (`lesson_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- group_members
-- --------------------------------------------------------
CREATE TABLE `group_members` (
  `group_id` int UNSIGNED NOT NULL,
  `user_id`  int UNSIGNED NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`group_id`, `user_id`),
  KEY `fk_gm_user` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- group_teachers (с category_id!)
-- --------------------------------------------------------
CREATE TABLE `group_teachers` (
  `id`          int UNSIGNED NOT NULL AUTO_INCREMENT,
  `group_id`    int UNSIGNED NOT NULL,
  `teacher_id`  int UNSIGNED NOT NULL,
  `category_id` int UNSIGNED NULL DEFAULT NULL,
  `added_at`    timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_gt_group_teacher_cat` (`group_id`, `teacher_id`, `category_id`),
  KEY `fk_gt_teacher`  (`teacher_id`),
  KEY `fk_gt_category` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- users (с full_name!)
-- --------------------------------------------------------
CREATE TABLE `users` (
  `id`          int UNSIGNED NOT NULL AUTO_INCREMENT,
  `login`       varchar(64)  COLLATE utf8mb4_unicode_ci NOT NULL,
  `email`       varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `full_name`   varchar(128) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password`    varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role`        enum('user','teacher','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `created_at`  timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_login` (`login`),
  UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=5;

-- admin / user (пароли: admin123 / user123)
INSERT INTO `users` (`id`, `login`, `email`, `full_name`, `avatar_path`, `password`, `role`, `created_at`) VALUES
(3, 'admin', NULL, NULL, NULL, '$2y$10$c0DGU5XeoGvxHSOFTgHOU.1x3Hjs6RsO5fqc4V3ztIikN4NTrmab2', 'admin', '2026-05-13 05:53:10'),
(4, 'user',  NULL, NULL, NULL, '$2y$10$604He3rWt/W87HtSr3jMvuUzOgofjCmnL8KwLK3DVsXoO6Z0Imb82', 'user',  '2026-05-13 05:53:10');

-- --------------------------------------------------------
-- lessons
-- --------------------------------------------------------
CREATE TABLE `lessons` (
  `id`          int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title`       varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content`     text COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_id` int UNSIGNED NOT NULL,
  `sort_order`  int UNSIGNED NOT NULL DEFAULT '0',
  `created_at`  timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_lesson_category` (`category_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=21;

INSERT INTO `lessons` (`id`, `title`, `content`, `category_id`, `sort_order`, `created_at`) VALUES
(1, 'Введение в переменные', '<h2>Что такое переменная?</h2>\n<p>Переменная — это именованная область памяти, в которой хранится значение. Представьте её как контейнер с ярлыком.</p>\n<h3>Типы переменных</h3>\n<ul>\n  <li><strong>Целые числа (int)</strong> — например, <code>42</code></li>\n  <li><strong>Вещественные числа (float)</strong> — например, <code>3.14</code></li>\n  <li><strong>Строки (string)</strong> — например, <code>\"Привет, мир!\"</code></li>\n  <li><strong>Булевы значения (bool)</strong> — <code>true</code> или <code>false</code></li>\n</ul>\n<h3>Пример на PHP</h3>\n<pre><code>$name = \"Алексей\";\n$age  = 25;\n$pi   = 3.14159;\n$active = true;\necho \"Привет, $name! Тебе $age лет.\";</code></pre>', 1, 1, '2026-05-13 05:53:10'),
(2, 'Условные операторы', '<h2>Ветвление в программировании</h2>\n<p>Условные операторы позволяют программе принимать решения в зависимости от условий.</p>\n<h3>Оператор if-else</h3>\n<pre><code>$score = 75;\nif ($score >= 90) {\n    echo \"Отлично!\";\n} elseif ($score >= 70) {\n    echo \"Хорошо\";\n} else {\n    echo \"Нужно больше практики\";\n}</code></pre>\n<h3>Тернарный оператор</h3>\n<pre><code>$result = ($score >= 70) ? \"Сдал\" : \"Не сдал\";\necho $result;</code></pre>', 1, 2, '2026-05-13 05:53:10'),
(3, 'HTML — основы разметки', '<h2>Язык гипертекстовой разметки</h2>\n<p>HTML (HyperText Markup Language) — стандартный язык для создания веб-страниц.</p>\n<h3>Базовая структура</h3>\n<pre><code>&lt;!DOCTYPE html&gt;\n&lt;html lang=\"ru\"&gt;\n&lt;head&gt;\n    &lt;meta charset=\"UTF-8\"&gt;\n    &lt;title&gt;Моя страница&lt;/title&gt;\n&lt;/head&gt;\n&lt;body&gt;\n    &lt;h1&gt;Заголовок&lt;/h1&gt;\n    &lt;p&gt;Параграф текста.&lt;/p&gt;\n&lt;/body&gt;\n&lt;/html&gt;</code></pre>', 2, 1, '2026-05-13 05:53:10'),
(4, 'CSS — стилизация страниц', '<h2>Каскадные таблицы стилей</h2>\n<p>CSS управляет внешним видом HTML-элементов.</p>\n<h3>Синтаксис</h3>\n<pre><code>селектор {\n    свойство: значение;\n}</code></pre>\n<h3>Flexbox</h3>\n<pre><code>.container {\n    display: flex;\n    gap: 16px;\n    flex-wrap: wrap;\n}</code></pre>', 2, 2, '2026-05-13 05:53:10'),
(5, 'Введение в SQL', '<h2>Структурированный язык запросов</h2>\n<p>SQL — язык для работы с реляционными базами данных.</p>\n<h3>Основные операции</h3>\n<pre><code>-- Создание таблицы\nCREATE TABLE students (\n    id   INT PRIMARY KEY AUTO_INCREMENT,\n    name VARCHAR(100) NOT NULL\n);\n-- Вставка\nINSERT INTO students (name) VALUES (\"Анна\");\n-- Выборка\nSELECT * FROM students WHERE id = 1;</code></pre>', 3, 1, '2026-05-13 05:53:10'),
(6, 'Алгоритм сортировки пузырьком', '<h2>Bubble Sort</h2>\n<p>Один из простейших алгоритмов сортировки.</p>\n<pre><code>function bubbleSort(array $arr): array {\n    $n = count($arr);\n    for ($i = 0; $i < $n - 1; $i++) {\n        for ($j = 0; $j < $n - $i - 1; $j++) {\n            if ($arr[$j] > $arr[$j + 1]) {\n                [$arr[$j], $arr[$j + 1]] = [$arr[$j + 1], $arr[$j]];\n            }\n        }\n    }\n    return $arr;\n}</code></pre>\n<h3>Сложность</h3>\n<ul><li>Лучший случай: O(n)</li><li>Средний / худший: O(n²)</li></ul>', 4, 1, '2026-05-13 05:53:10'),
(7, 'Циклы в PHP', '<h2>Повторение — мать учения (и итерации)</h2>\n<p>Циклы позволяют выполнять один и тот же блок кода несколько раз. В PHP есть четыре основных вида циклов.</p>\n\n<h3>Цикл for</h3>\n<p>Используется, когда известно точное число итераций.</p>\n<pre><code>for ($i = 1; $i <= 5; $i++) {\n    echo \"Итерация $i\n\";\n}\n// Выведет: Итерация 1 ... Итерация 5</code></pre>\n\n<h3>Цикл while</h3>\n<p>Выполняется, пока условие истинно. Удобен, когда число повторений заранее неизвестно.</p>\n<pre><code>$count = 0;\nwhile ($count < 3) {\n    echo \"count = $count\n\";\n    $count++;\n}\n</code></pre>\n\n<h3>Цикл foreach</h3>\n<p>Специально для обхода массивов и объектов — самый удобный способ перебора.</p>\n<pre><code>$fruits = [\"яблоко\", \"банан\", \"вишня\"];\nforeach ($fruits as $index => $fruit) {\n    echo \"$index: $fruit\n\";\n}\n</code></pre>\n\n<h3>Операторы break и continue</h3>\n<pre><code>for ($i = 0; $i < 10; $i++) {\n    if ($i === 3) continue; // пропустить итерацию\n    if ($i === 7) break;    // выйти из цикла\n    echo \"$i \";\n}\n// Выведет: 0 1 2 4 5 6</code></pre>\n\n<h3>Практика</h3>\n<p>Выведите таблицу умножения на 7 с помощью цикла <code>for</code>. Попробуйте переписать её через <code>while</code> — результат должен быть одинаковым.</p>', 1, 3, '2026-05-13 05:53:10'),
(8, 'Функции в PHP', '<h2>Пишем один раз — используем многократно</h2>\n<p>Функция — это именованный блок кода, который можно вызывать в любом месте программы. Функции делают код читаемым и избавляют от дублирования.</p>\n\n<h3>Объявление и вызов</h3>\n<pre><code>function greet(string $name): string {\n    return \"Привет, $name!\";\n}\n\necho greet(\"Алексей\"); // Привет, Алексей!\necho greet(\"Мария\");   // Привет, Мария!</code></pre>\n\n<h3>Параметры по умолчанию</h3>\n<pre><code>function power(int $base, int $exp = 2): int {\n    return (int) ($base ** $exp);\n}\n\necho power(3);    // 9  (3²)\necho power(2, 8); // 256 (2⁸)</code></pre>\n\n<h3>Возврат нескольких значений</h3>\n<p>PHP не поддерживает несколько return-значений напрямую, но можно вернуть массив:</p>\n<pre><code>function minMax(array $arr): array {\n    return [min($arr), max($arr)];\n}\n\n[$min, $max] = minMax([4, 1, 7, 2, 9]);\necho \"Min: $min, Max: $max\"; // Min: 1, Max: 9</code></pre>\n\n<h3>Анонимные функции и стрелочные функции</h3>\n<pre><code>// Анонимная функция\n$double = function(int $n): int { return $n * 2; };\n\n// Стрелочная функция (PHP 7.4+)\n$triple = fn(int $n): int => $n * 3;\n\necho $double(5); // 10\necho $triple(5); // 15</code></pre>\n\n<h3>Встроенные функции PHP</h3>\n<p>PHP имеет тысячи встроенных функций. Самые частые:</p>\n<ul>\n  <li><code>strlen($str)</code> — длина строки</li>\n  <li><code>strtolower($str)</code> / <code>strtoupper($str)</code> — регистр</li>\n  <li><code>str_replace($search, $replace, $str)</code> — замена подстроки</li>\n  <li><code>array_map($callback, $array)</code> — преобразование массива</li>\n  <li><code>date(\"Y-m-d\")</code> — текущая дата</li>\n</ul>', 1, 4, '2026-05-13 05:53:10'),
(9, 'Массивы в PHP', '<h2>Коллекции данных</h2>\n<p>Массив в PHP — универсальная структура данных, которая объединяет несколько значений под одним именем.</p>\n\n<h3>Индексные массивы</h3>\n<pre><code>$colors = [\"красный\", \"зелёный\", \"синий\"];\necho $colors[0]; // красный\n\n// Добавить элемент\n$colors[] = \"жёлтый\";\n// Или явно:\narray_push($colors, \"фиолетовый\");</code></pre>\n\n<h3>Ассоциативные массивы</h3>\n<p>Ключи — строки вместо чисел. Идеальны для хранения именованных данных.</p>\n<pre><code>$user = [\n    \"login\"  => \"alex42\",\n    \"email\"  => \"alex@example.com\",\n    \"age\"    => 28,\n    \"active\" => true,\n];\n\necho $user[\"login\"];  // alex42\necho $user[\"age\"];    // 28</code></pre>\n\n<h3>Многомерные массивы</h3>\n<pre><code>$students = [\n    [\"name\" => \"Анна\",  \"grade\" => 92],\n    [\"name\" => \"Иван\",  \"grade\" => 78],\n    [\"name\" => \"Мария\", \"grade\" => 85],\n];\n\nforeach ($students as $s) {\n    echo \"{$s[\"name\"]}: {$s[\"grade\"]} баллов\n\";\n}</code></pre>\n\n<h3>Полезные функции для работы с массивами</h3>\n<pre><code>$nums = [3, 1, 4, 1, 5, 9, 2, 6];\n\ncount($nums);              // 8 — количество элементов\nsort($nums);               // сортировка по возрастанию\nin_array(5, $nums);        // true — проверка наличия\narray_unique($nums);       // убрать дубликаты\narray_slice($nums, 0, 3);  // первые 3 элемента\narray_filter($nums, fn($n) => $n > 4); // только > 4\narray_map(fn($n) => $n * 2, $nums);    // удвоить каждый</code></pre>\n\n<h3>Деструктуризация</h3>\n<pre><code>$point = [10, 25];\n[$x, $y] = $point;\necho \"x=$x, y=$y\"; // x=10, y=25</code></pre>', 1, 5, '2026-05-13 05:53:10'),
(10, 'JavaScript — основы', '<h2>Язык интерактивности веба</h2>\n<p>JavaScript (JS) — единственный язык программирования, работающий прямо в браузере. Именно он делает страницы живыми: реагирует на клики, обновляет содержимое без перезагрузки, валидирует формы.</p>\n\n<h3>Переменные: let и const</h3>\n<pre><code>// const — значение не изменится\nconst PI = 3.14159;\nconst appName = \"CodeLearn\";\n\n// let — значение может меняться\nlet score = 0;\nscore += 10;\n\n// var — устаревший способ, лучше не использовать\nvar oldStyle = \"не рекомендуется\";</code></pre>\n\n<h3>Функции</h3>\n<pre><code>// Обычная функция\nfunction add(a, b) {\n    return a + b;\n}\n\n// Стрелочная функция (ES6+)\nconst multiply = (a, b) => a * b;\n\nconsole.log(add(3, 4));       // 7\nconsole.log(multiply(3, 4));  // 12</code></pre>\n\n<h3>Работа с DOM</h3>\n<p>DOM (Document Object Model) — представление HTML-страницы в виде объектов. JS позволяет изменять их на лету.</p>\n<pre><code>// Найти элемент\nconst title = document.getElementById(\"main-title\");\nconst buttons = document.querySelectorAll(\".btn\");\n\n// Изменить содержимое\ntitle.textContent = \"Новый заголовок\";\ntitle.style.color = \"red\";\n\n// Добавить обработчик события\ndocument.getElementById(\"myBtn\").addEventListener(\"click\", function() {\n    alert(\"Кнопка нажата!\");\n});</code></pre>\n\n<h3>Массивы и методы</h3>\n<pre><code>const fruits = [\"яблоко\", \"банан\", \"вишня\"];\n\nfruits.push(\"дыня\");        // добавить в конец\nfruits.pop();               // удалить последний\nfruits.length;              // длина\n\n// Мощные методы:\nfruits.filter(f => f.length > 5);     // фильтр\nfruits.map(f => f.toUpperCase());     // преобразование\nfruits.find(f => f === \"банан\");      // поиск</code></pre>\n\n<h3>Fetch API — запросы к серверу</h3>\n<pre><code>fetch(\"/api/data\")\n    .then(response => response.json())\n    .then(data => console.log(data))\n    .catch(err => console.error(err));\n\n// Современный синтаксис с async/await:\nasync function loadData() {\n    const response = await fetch(\"/api/data\");\n    const data = await response.json();\n    return data;\n}</code></pre>', 2, 3, '2026-05-13 05:53:10'),
(11, 'JOIN в SQL — объединение таблиц', '<h2>Связываем данные из нескольких таблиц</h2>\n<p>Реальные базы данных разделяют информацию по таблицам. JOIN позволяет объединять их в одном запросе.</p>\n\n<h3>Структура примера</h3>\n<pre><code>-- Таблица students\nid | name   | class_id\n---|--------|--------\n1  | Анна   | 2\n2  | Иван   | 1\n3  | Мария  | 2\n\n-- Таблица classes\nid | title\n---|------\n1  | Алгоритмы\n2  | Веб-разработка</code></pre>\n\n<h3>INNER JOIN</h3>\n<p>Возвращает строки, у которых есть совпадение в обеих таблицах.</p>\n<pre><code>SELECT s.name, c.title AS class\nFROM students s\nINNER JOIN classes c ON c.id = s.class_id;\n\n-- Результат:\n-- Анна  | Веб-разработка\n-- Иван  | Алгоритмы\n-- Мария | Веб-разработка</code></pre>\n\n<h3>LEFT JOIN</h3>\n<p>Возвращает ВСЕ строки из левой таблицы, даже если в правой нет совпадения (тогда NULL).</p>\n<pre><code>-- Добавим студента без класса:\n-- 4 | Кирилл | NULL\n\nSELECT s.name, c.title AS class\nFROM students s\nLEFT JOIN classes c ON c.id = s.class_id;\n\n-- Результат:\n-- Анна    | Веб-разработка\n-- Иван    | Алгоритмы\n-- Мария   | Веб-разработка\n-- Кирилл  | NULL</code></pre>\n\n<h3>Несколько JOIN в одном запросе</h3>\n<pre><code>SELECT\n    u.login,\n    l.title   AS lesson,\n    c.name    AS category\nFROM progress p\nJOIN users   u ON u.id = p.user_id\nJOIN lessons l ON l.id = p.lesson_id\nJOIN categories c ON c.id = l.category_id\nWHERE p.completed = 1\nORDER BY u.login, c.name;</code></pre>\n\n<h3>Агрегация с JOIN</h3>\n<pre><code>-- Сколько студентов в каждом классе?\nSELECT\n    c.title,\n    COUNT(s.id) AS student_count\nFROM classes c\nLEFT JOIN students s ON s.class_id = c.id\nGROUP BY c.id, c.title\nORDER BY student_count DESC;</code></pre>', 3, 2, '2026-05-13 05:53:10'),
(12, 'Бинарный поиск', '<h2>Binary Search — поиск за O(log n)</h2>\n<p>Бинарный поиск — один из самых эффективных алгоритмов поиска. Работает только на <strong>отсортированных</strong> массивах, но находит элемент в разы быстрее линейного перебора.</p>\n\n<h3>Принцип работы</h3>\n<p>Вместо того чтобы проверять каждый элемент по порядку, алгоритм каждый раз делит область поиска пополам:</p>\n<ol>\n  <li>Смотрим на средний элемент.</li>\n  <li>Если он равен искомому — нашли!</li>\n  <li>Если искомый меньше — ищем в левой половине.</li>\n  <li>Если больше — ищем в правой половине.</li>\n  <li>Повторяем, пока не найдём или область не опустеет.</li>\n</ol>\n\n<h3>Реализация на PHP (итеративная)</h3>\n<pre><code>function binarySearch(array $arr, int $target): int {\n    $left  = 0;\n    $right = count($arr) - 1;\n\n    while ($left <= $right) {\n        $mid = intdiv($left + $right, 2);\n\n        if ($arr[$mid] === $target) {\n            return $mid;          // Найден — вернуть индекс\n        } elseif ($arr[$mid] < $target) {\n            $left = $mid + 1;     // Искать в правой половине\n        } else {\n            $right = $mid - 1;    // Искать в левой половине\n        }\n    }\n\n    return -1; // Не найден\n}\n\n$sorted = [2, 5, 8, 12, 16, 23, 38, 56, 72, 91];\necho binarySearch($sorted, 23);  // 5 (индекс)\necho binarySearch($sorted, 10);  // -1 (не найден)</code></pre>\n\n<h3>Рекурсивная версия</h3>\n<pre><code>function binarySearchRec(array $arr, int $target, int $left, int $right): int {\n    if ($left > $right) return -1;\n\n    $mid = intdiv($left + $right, 2);\n\n    return match(true) {\n        $arr[$mid] === $target => $mid,\n        $arr[$mid] < $target   => binarySearchRec($arr, $target, $mid + 1, $right),\n        default                => binarySearchRec($arr, $target, $left, $mid - 1),\n    };\n}</code></pre>\n\n<h3>Сложность алгоритма</h3>\n<ul>\n  <li><strong>Лучший случай:</strong> O(1) — target сразу в середине</li>\n  <li><strong>Средний / худший:</strong> O(log n) — каждый шаг вдвое уменьшает область</li>\n  <li><strong>Пространственная сложность:</strong> O(1) итеративный, O(log n) рекурсивный</li>\n</ul>\n<p>На массиве из 1 000 000 элементов линейный поиск делает до 1 000 000 сравнений, бинарный — не более 20.</p>', 4, 2, '2026-05-13 05:53:10'),
(13, 'ООП в PHP — классы и объекты', '<h2>Объектно-ориентированное программирование</h2>\n<p>ООП — это парадигма программирования, основанная на концепции объектов. Объект объединяет данные (свойства) и поведение (методы).</p>\n<h3>Создание класса</h3>\n<pre><code>class Car {\n    public string $brand;\n    public int $year;\n\n    public function __construct(string $brand, int $year) {\n        $this->brand = $brand;\n        $this->year  = $year;\n    }\n\n    public function describe(): string {\n        return \"$this->brand ($this->year)\";\n    }\n}\n\n$car = new Car(\"Toyota\", 2020);\necho $car->describe(); // Toyota (2020)</code></pre>\n<h3>Наследование</h3>\n<pre><code>class ElectricCar extends Car {\n    public int $range; // запас хода в км\n\n    public function __construct(string $brand, int $year, int $range) {\n        parent::__construct($brand, $year);\n        $this->range = $range;\n    }\n\n    public function describe(): string {\n        return parent::describe() . \", запас хода: {$this->range} км\";\n    }\n}\n\n$ev = new ElectricCar(\"Tesla\", 2023, 500);\necho $ev->describe();</code></pre>\n<h3>Модификаторы доступа</h3>\n<ul>\n  <li><strong>public</strong> — доступно везде</li>\n  <li><strong>protected</strong> — доступно в классе и наследниках</li>\n  <li><strong>private</strong> — доступно только внутри класса</li>\n</ul>\n<h3>Интерфейсы</h3>\n<pre><code>interface Printable {\n    public function print(): void;\n}\n\nclass Document implements Printable {\n    public function print(): void {\n        echo \"Печатаю документ...\";\n    }\n}</code></pre>', 1, 7, '2026-05-13 05:53:10'),
(14, 'Обработка ошибок в PHP', '<h2>Исключения и обработка ошибок</h2>\n<p>Грамотная обработка ошибок делает программу надёжной и понятной для пользователя.</p>\n<h3>Try-catch</h3>\n<pre><code>function divide(int $a, int $b): float {\n    if ($b === 0) {\n        throw new InvalidArgumentException(\"Деление на ноль!\");\n    }\n    return $a / $b;\n}\n\ntry {\n    echo divide(10, 0);\n} catch (InvalidArgumentException $e) {\n    echo \"Ошибка: \" . $e->getMessage();\n} finally {\n    echo \"Блок finally выполняется всегда\";\n}</code></pre>\n<h3>Иерархия исключений</h3>\n<ul>\n  <li><strong>Exception</strong> — базовый класс</li>\n  <li><strong>RuntimeException</strong> — ошибки времени выполнения</li>\n  <li><strong>InvalidArgumentException</strong> — неверный аргумент</li>\n  <li><strong>LogicException</strong> — ошибки логики программы</li>\n</ul>\n<h3>Собственные исключения</h3>\n<pre><code>class DatabaseException extends RuntimeException {\n    public function __construct(string $query, int $code = 0) {\n        $message = \"Ошибка БД при выполнении: $query\";\n        parent::__construct($message, $code);\n    }\n}\n\ntry {\n    throw new DatabaseException(\"SELECT * FROM users\");\n} catch (DatabaseException $e) {\n    echo $e->getMessage();\n}</code></pre>\n<h3>Уровни ошибок PHP</h3>\n<p>Используйте <code>error_reporting(E_ALL)</code> во время разработки и логируйте ошибки в продакшне через <code>error_log()</code>.</p>', 1, 8, '2026-05-13 05:53:10'),
(15, 'CSS Flexbox — гибкая вёрстка', '<h2>Flexbox</h2>\n<p>Flexbox (Flexible Box Layout) — модель компоновки CSS, упрощающая выравнивание и распределение элементов.</p>\n<h3>Основные понятия</h3>\n<ul>\n  <li><strong>flex-контейнер</strong> — элемент с <code>display: flex</code></li>\n  <li><strong>flex-элементы</strong> — прямые дочерние элементы контейнера</li>\n</ul>\n<h3>Свойства контейнера</h3>\n<pre><code>.container {\n    display: flex;\n    flex-direction: row;        /* row | column | row-reverse | column-reverse */\n    justify-content: center;    /* выравнивание по главной оси */\n    align-items: center;        /* выравнивание по поперечной оси */\n    flex-wrap: wrap;            /* перенос элементов */\n    gap: 16px;                  /* отступ между элементами */\n}</code></pre>\n<h3>Значения justify-content</h3>\n<ul>\n  <li><code>flex-start</code> — к началу (по умолчанию)</li>\n  <li><code>flex-end</code> — к концу</li>\n  <li><code>center</code> — по центру</li>\n  <li><code>space-between</code> — равные промежутки между</li>\n  <li><code>space-around</code> — равные промежутки вокруг</li>\n</ul>\n<h3>Свойства flex-элементов</h3>\n<pre><code>.item {\n    flex: 1;          /* flex-grow: 1, flex-shrink: 1, flex-basis: 0 */\n    align-self: flex-end;  /* индивидуальное выравнивание */\n    order: 2;         /* порядок отображения */\n}</code></pre>\n<h3>Практический пример — навигация</h3>\n<pre><code>.nav {\n    display: flex;\n    justify-content: space-between;\n    align-items: center;\n    padding: 0 24px;\n}\n.nav-logo { font-weight: bold; }\n.nav-links { display: flex; gap: 20px; list-style: none; }</code></pre>', 2, 5, '2026-05-13 05:53:10'),
(16, 'PHP-формы и валидация', '<h2>Обработка HTML-форм в PHP</h2>\n<p>Формы — основной способ получения данных от пользователя. PHP обрабатывает их через суперглобальные массивы <code>$_GET</code> и <code>$_POST</code>.</p>\n<h3>HTML-форма</h3>\n<pre><code>&lt;form method=\"POST\" action=\"process.php\"&gt;\n  &lt;input type=\"text\" name=\"username\" placeholder=\"Имя\"&gt;\n  &lt;input type=\"email\" name=\"email\" placeholder=\"Email\"&gt;\n  &lt;input type=\"password\" name=\"password\" placeholder=\"Пароль\"&gt;\n  &lt;button type=\"submit\"&gt;Отправить&lt;/button&gt;\n&lt;/form&gt;</code></pre>\n<h3>Получение данных (process.php)</h3>\n<pre><code>if ($_SERVER[\"REQUEST_METHOD\"] === \"POST\") {\n    $username = trim($_POST[\"username\"] ?? \"\");\n    $email    = trim($_POST[\"email\"] ?? \"\");\n    $password = $_POST[\"password\"] ?? \"\";\n}</code></pre>\n<h3>Валидация</h3>\n<pre><code>$errors = [];\n\nif (strlen($username) < 3) {\n    $errors[] = \"Имя должно быть не короче 3 символов\";\n}\nif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {\n    $errors[] = \"Некорректный email\";\n}\nif (strlen($password) < 8) {\n    $errors[] = \"Пароль должен содержать минимум 8 символов\";\n}\n\nif (empty($errors)) {\n    // Данные корректны — сохраняем\n    $hash = password_hash($password, PASSWORD_BCRYPT);\n} else {\n    foreach ($errors as $err) {\n        echo \"&lt;p class=\'error\'&gt;$err&lt;/p&gt;\";\n    }\n}</code></pre>\n<h3>Защита от XSS</h3>\n<p>Всегда экранируйте вывод данных от пользователя:</p>\n<pre><code>echo htmlspecialchars($username, ENT_QUOTES, \"UTF-8\");</code></pre>', 2, 6, '2026-05-13 05:53:10'),
(17, 'GROUP BY и агрегатные функции', '<h2>Группировка данных в SQL</h2>\n<p>GROUP BY позволяет объединять строки по значению столбца и применять к группам агрегатные функции.</p>\n<h3>Основные агрегатные функции</h3>\n<ul>\n  <li><code>COUNT(*)</code> — количество строк</li>\n  <li><code>SUM(col)</code> — сумма значений</li>\n  <li><code>AVG(col)</code> — среднее значение</li>\n  <li><code>MAX(col)</code> / <code>MIN(col)</code> — максимум / минимум</li>\n</ul>\n<h3>Синтаксис</h3>\n<pre><code>SELECT category, COUNT(*) AS total, AVG(price) AS avg_price\nFROM products\nGROUP BY category;</code></pre>\n<h3>Пример с данными</h3>\n<pre><code>-- Таблица orders: id, user_id, amount, status\nSELECT user_id,\n       COUNT(*) AS order_count,\n       SUM(amount) AS total_spent\nFROM orders\nWHERE status = \"paid\"\nGROUP BY user_id\nORDER BY total_spent DESC;</code></pre>\n<h3>HAVING — фильтрация групп</h3>\n<p>WHERE фильтрует строки ДО группировки, HAVING — ПОСЛЕ:</p>\n<pre><code>SELECT user_id, COUNT(*) AS cnt\nFROM orders\nGROUP BY user_id\nHAVING cnt > 5; -- только пользователи с более чем 5 заказами</code></pre>\n<h3>Порядок выполнения SQL</h3>\n<ol>\n  <li>FROM</li>\n  <li>WHERE</li>\n  <li>GROUP BY</li>\n  <li>HAVING</li>\n  <li>SELECT</li>\n  <li>ORDER BY</li>\n  <li>LIMIT</li>\n</ol>', 3, 3, '2026-05-13 05:53:10'),
(18, 'Индексы в MySQL', '<h2>Индексы — ускорение запросов</h2>\n<p>Индекс — это структура данных, которая ускоряет поиск строк в таблице. Без индекса MySQL сканирует все строки (full table scan).</p>\n<h3>Типы индексов</h3>\n<ul>\n  <li><strong>PRIMARY KEY</strong> — уникальный, один на таблицу, автоматически индексируется</li>\n  <li><strong>UNIQUE</strong> — гарантирует уникальность значений</li>\n  <li><strong>INDEX (KEY)</strong> — обычный индекс для ускорения выборки</li>\n  <li><strong>FULLTEXT</strong> — для полнотекстового поиска</li>\n</ul>\n<h3>Создание индекса</h3>\n<pre><code>-- При создании таблицы\nCREATE TABLE users (\n    id    INT PRIMARY KEY AUTO_INCREMENT,\n    email VARCHAR(255) NOT NULL,\n    login VARCHAR(64)  NOT NULL,\n    INDEX idx_login (login),\n    UNIQUE KEY uq_email (email)\n);\n\n-- Для существующей таблицы\nCREATE INDEX idx_created ON orders (created_at);\nALTER TABLE orders ADD INDEX idx_user (user_id);</code></pre>\n<h3>Анализ запросов — EXPLAIN</h3>\n<pre><code>EXPLAIN SELECT * FROM users WHERE login = \"admin\";</code></pre>\n<p>Обращайте внимание на поле <code>type</code>: <code>ref</code>/<code>eq_ref</code> — хорошо, <code>ALL</code> — full scan, нужен индекс.</p>\n<h3>Когда не стоит создавать индекс</h3>\n<ul>\n  <li>Таблица маленькая (до ~1000 строк)</li>\n  <li>Столбец часто обновляется</li>\n  <li>Столбец с низкой кардинальностью (например, gender с 2 значениями)</li>\n</ul>', 3, 4, '2026-05-13 05:53:10'),
(19, 'Стек и очередь', '<h2>Стек (Stack) и очередь (Queue)</h2>\n<p>Это фундаментальные структуры данных с ограниченным доступом к элементам.</p>\n<h3>Стек — LIFO (Last In, First Out)</h3>\n<p>Последний добавленный элемент извлекается первым. Аналог стопки тарелок.</p>\n<pre><code>// Реализация стека на PHP\nclass Stack {\n    private array $items = [];\n\n    public function push(mixed $item): void {\n        $this->items[] = $item;\n    }\n\n    public function pop(): mixed {\n        if ($this->isEmpty()) throw new UnderflowException(\"Стек пуст\");\n        return array_pop($this->items);\n    }\n\n    public function peek(): mixed {\n        return end($this->items);\n    }\n\n    public function isEmpty(): bool {\n        return empty($this->items);\n    }\n}\n\n$stack = new Stack();\n$stack->push(1);\n$stack->push(2);\n$stack->push(3);\necho $stack->pop(); // 3</code></pre>\n<h3>Применение стека</h3>\n<ul>\n  <li>Отмена действий (Ctrl+Z)</li>\n  <li>Обход дерева в глубину (DFS)</li>\n  <li>Проверка скобочных выражений</li>\n  <li>Стек вызовов функций в языках программирования</li>\n</ul>\n<h3>Очередь — FIFO (First In, First Out)</h3>\n<p>Первый добавленный — первый извлечённый. Аналог очереди в магазине.</p>\n<pre><code>class Queue {\n    private array $items = [];\n\n    public function enqueue(mixed $item): void {\n        $this->items[] = $item;\n    }\n\n    public function dequeue(): mixed {\n        if ($this->isEmpty()) throw new UnderflowException(\"Очередь пуста\");\n        return array_shift($this->items);\n    }\n\n    public function isEmpty(): bool {\n        return empty($this->items);\n    }\n}\n\n$q = new Queue();\n$q->enqueue(\"задача 1\");\n$q->enqueue(\"задача 2\");\necho $q->dequeue(); // задача 1</code></pre>\n<h3>Применение очереди</h3>\n<ul>\n  <li>Обход графа в ширину (BFS)</li>\n  <li>Очереди задач (job queues)</li>\n  <li>Буферизация потоков данных</li>\n</ul>', 4, 3, '2026-05-13 05:53:10'),
(20, 'Сортировка слиянием (Merge Sort)', '<h2>Сортировка слиянием</h2>\n<p>Merge Sort — алгоритм сортировки на основе принципа «разделяй и властвуй». Временная сложность: <strong>O(n log n)</strong> в любом случае.</p>\n<h3>Принцип работы</h3>\n<ol>\n  <li><strong>Разделить</strong> массив пополам рекурсивно, пока не останутся подмассивы из одного элемента</li>\n  <li><strong>Слить</strong> отсортированные подмассивы обратно в один отсортированный массив</li>\n</ol>\n<h3>Реализация на PHP</h3>\n<pre><code>function mergeSort(array $arr): array {\n    $n = count($arr);\n    if ($n <= 1) return $arr;\n\n    $mid   = intdiv($n, 2);\n    $left  = mergeSort(array_slice($arr, 0, $mid));\n    $right = mergeSort(array_slice($arr, $mid));\n\n    return merge($left, $right);\n}\n\nfunction merge(array $left, array $right): array {\n    $result = [];\n    $i = $j = 0;\n\n    while ($i < count($left) && $j < count($right)) {\n        if ($left[$i] <= $right[$j]) {\n            $result[] = $left[$i++];\n        } else {\n            $result[] = $right[$j++];\n        }\n    }\n\n    // Добавляем оставшиеся элементы\n    while ($i < count($left))  $result[] = $left[$i++];\n    while ($j < count($right)) $result[] = $right[$j++];\n\n    return $result;\n}\n\n$arr = [38, 27, 43, 3, 9, 82, 10];\nprint_r(mergeSort($arr));\n// [3, 9, 10, 27, 38, 43, 82]</code></pre>\n<h3>Сравнение алгоритмов сортировки</h3>\n<ul>\n  <li><strong>Пузырьковая</strong>: O(n²) — медленная, только для обучения</li>\n  <li><strong>Merge Sort</strong>: O(n log n) — стабильная, хороша для больших данных</li>\n  <li><strong>Quick Sort</strong>: O(n log n) в среднем, O(n²) в худшем — быстрая на практике</li>\n</ul>\n<h3>Стабильность</h3>\n<p>Merge Sort — <strong>стабильная</strong> сортировка: равные элементы сохраняют исходный относительный порядок. Это важно при сортировке объектов по нескольким полям.</p>', 4, 4, '2026-05-13 05:53:10');

-- --------------------------------------------------------
-- progress
-- --------------------------------------------------------
CREATE TABLE `progress` (
  `id`         int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`    int UNSIGNED NOT NULL,
  `lesson_id`  int UNSIGNED NOT NULL,
  `completed`  tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_lesson` (`user_id`, `lesson_id`),
  KEY `fk_progress_lesson` (`lesson_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- quizzes
-- --------------------------------------------------------
CREATE TABLE `quizzes` (
  `id`         int UNSIGNED NOT NULL AUTO_INCREMENT,
  `lesson_id`  int UNSIGNED NOT NULL,
  `title`      varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Проверочный тест',
  `pass_score` tinyint UNSIGNED NOT NULL DEFAULT '60',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_quiz_lesson` (`lesson_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=21;

INSERT INTO `quizzes` (`id`, `lesson_id`, `title`, `pass_score`, `created_at`) VALUES
(1, 1, 'Тест: Переменные', 60, '2026-05-13 05:53:10'),
(2, 2, 'Тест: Условные операторы', 60, '2026-05-13 05:53:10'),
(3, 3, 'Тест: HTML', 60, '2026-05-13 05:53:10'),
(4, 4, 'Тест: CSS', 60, '2026-05-13 05:53:10'),
(5, 5, 'Тест: SQL', 60, '2026-05-13 05:53:10'),
(6, 6, 'Тест: Сортировка пузырьком', 60, '2026-05-13 05:53:10'),
(7, 7, 'Тест: Циклы в PHP', 60, '2026-05-13 05:53:10'),
(8, 8, 'Тест: Функции в PHP', 60, '2026-05-13 05:53:10'),
(9, 9, 'Тест: Массивы в PHP', 60, '2026-05-13 05:53:10'),
(10, 10, 'Тест: JavaScript — основы', 60, '2026-05-13 05:53:10'),
(11, 11, 'Тест: JOIN в SQL', 60, '2026-05-13 05:53:10'),
(12, 12, 'Тест: Бинарный поиск', 60, '2026-05-13 05:53:10'),
(13, 13, 'Тест: ООП в PHP', 60, '2026-05-13 05:53:10'),
(14, 14, 'Тест: Обработка ошибок в PHP', 60, '2026-05-13 05:53:10'),
(15, 15, 'Тест: CSS Flexbox', 60, '2026-05-13 05:53:10'),
(16, 16, 'Тест: PHP-формы и валидация', 60, '2026-05-13 05:53:10'),
(17, 17, 'Тест: GROUP BY и агрегатные функции', 60, '2026-05-13 05:53:10'),
(18, 18, 'Тест: Индексы в MySQL', 60, '2026-05-13 05:53:10'),
(19, 19, 'Тест: Стек и очередь', 60, '2026-05-13 05:53:10'),
(20, 20, 'Тест: Сортировка слиянием', 60, '2026-05-13 05:53:10');

-- --------------------------------------------------------

-- --------------------------------------------------------
-- quiz_attempts
-- --------------------------------------------------------
CREATE TABLE `quiz_attempts` (
  `id`         int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`    int UNSIGNED NOT NULL,
  `quiz_id`    int UNSIGNED NOT NULL,
  `score`      tinyint UNSIGNED NOT NULL DEFAULT '0',
  `passed`     tinyint(1) NOT NULL DEFAULT '0',
  `answers`    json DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_attempt_user` (`user_id`),
  KEY `fk_attempt_quiz` (`quiz_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- quiz_options
-- --------------------------------------------------------
CREATE TABLE `quiz_options` (
  `id`          int UNSIGNED NOT NULL AUTO_INCREMENT,
  `question_id` int UNSIGNED NOT NULL,
  `option_text` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_correct`  tinyint(1) NOT NULL DEFAULT '0',
  `sort_order`  int UNSIGNED NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `fk_option_question` (`question_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=405;


--
-- Дамп данных таблицы `quiz_options`
--

INSERT INTO `quiz_options` (`id`, `question_id`, `option_text`, `is_correct`, `sort_order`) VALUES
(1, 1, 'Именованная область памяти для хранения значений', 1, 1),
(2, 1, 'Постоянная величина, которая не меняется', 0, 2),
(3, 1, 'Функция для вычисления выражений', 0, 3),
(4, 1, 'Тип данных в PHP', 0, 4),
(5, 2, 'int', 0, 1),
(6, 2, 'float', 1, 2),
(7, 2, 'string', 0, 3),
(8, 2, 'bool', 0, 4),
(9, 3, '53', 0, 1),
(10, 3, '8', 1, 2),
(11, 3, '15', 0, 3),
(12, 3, 'Ошибка', 0, 4),
(13, 4, '42', 0, 1),
(14, 4, '\"hello\"', 0, 2),
(15, 4, 'true', 1, 3),
(16, 4, '3.14', 0, 4),
(17, 5, 'Сравнивает два значения', 0, 1),
(18, 5, 'Присваивает значение переменной', 1, 2),
(19, 5, 'Складывает два числа', 0, 3),
(20, 5, 'Проверяет равенство типов', 0, 4),
(21, 6, 'for', 0, 1),
(22, 6, 'if', 1, 2),
(23, 6, 'while', 0, 3),
(24, 6, 'switch только', 0, 4),
(25, 7, 'нет', 0, 1),
(26, 7, 'да', 1, 2),
(27, 7, 'false', 0, 3),
(28, 7, 'null', 0, 4),
(29, 8, 'Цикл с тремя параметрами', 0, 1),
(30, 8, 'Сокращённая форма if-else: условие ? да : нет', 1, 2),
(31, 8, 'Оператор для сравнения трёх значений', 0, 3),
(32, 8, 'Функция сравнения строк', 0, 4),
(33, 9, 'Одна', 0, 1),
(34, 9, 'Две', 0, 2),
(35, 9, 'Минимум три, может быть больше', 1, 3),
(36, 9, 'Ровно четыре', 0, 4),
(37, 10, '0', 0, 1),
(38, 10, '1', 1, 2),
(39, 10, 'true', 0, 3),
(40, 10, 'null', 0, 4),
(41, 11, 'Hyper Transfer Markup Language', 0, 1),
(42, 11, 'HyperText Markup Language', 1, 2),
(43, 11, 'High Text Machine Language', 0, 3),
(44, 11, 'Hyperlink Text Model Language', 0, 4),
(45, 12, '<header>', 0, 1),
(46, 12, '<h1>', 1, 2),
(47, 12, '<title>', 0, 3),
(48, 12, '<heading>', 0, 4),
(49, 13, '<link>', 0, 1),
(50, 13, '<url>', 0, 2),
(51, 13, '<a href=\"\">', 1, 3),
(52, 13, '<href>', 0, 4),
(53, 14, 'В теге <body>', 0, 1),
(54, 14, 'В теге <head>', 1, 2),
(55, 14, 'В теге <footer>', 0, 3),
(56, 14, 'В теге <meta>', 0, 4),
(57, 15, '<!DOCTYPE html5>', 0, 1),
(58, 15, '<!DOCTYPE HTML PUBLIC>', 0, 2),
(59, 15, '<!DOCTYPE html>', 1, 3),
(60, 15, '<!-- DOCTYPE html -->', 0, 4),
(61, 16, '<picture>', 0, 1),
(62, 16, '<img src=\"\">', 1, 2),
(63, 16, '<image>', 0, 3),
(64, 16, '<photo>', 0, 4),
(65, 17, 'Computer Style Sheets', 0, 1),
(66, 17, 'Creative Style System', 0, 2),
(67, 17, 'Cascading Style Sheets', 1, 3),
(68, 17, 'Color and Style Sheets', 0, 4),
(69, 18, 'p { text-color: red; }', 0, 1),
(70, 18, 'p { color: red; }', 1, 2),
(71, 18, 'p { font-color: red; }', 0, 3),
(72, 18, 'p.color = red;', 0, 4),
(73, 19, 'position: flex', 0, 1),
(74, 19, 'layout: flex', 0, 2),
(75, 19, 'display: flex', 1, 3),
(76, 19, 'flex: true', 0, 4),
(77, 20, 'font-size: 16;', 0, 1),
(78, 20, 'font-size: 16px;', 1, 2),
(79, 20, 'text-size: 16px;', 0, 3),
(80, 20, 'size: 16px;', 0, 4),
(81, 21, 'Задаёт ширину рамки', 0, 1),
(82, 21, 'Скругляет углы элемента', 1, 2),
(83, 21, 'Добавляет тень', 0, 3),
(84, 21, 'Задаёт отступы', 0, 4),
(85, 22, 'GET', 0, 1),
(86, 22, 'SELECT', 1, 2),
(87, 22, 'FETCH', 0, 3),
(88, 22, 'READ', 0, 4),
(89, 23, 'ADD INTO students VALUES (\"Анна\")', 0, 1),
(90, 23, 'INSERT INTO students (name) VALUES (\"Анна\")', 1, 2),
(91, 23, 'PUT INTO students name = \"Анна\"', 0, 3),
(92, 23, 'CREATE ROW students (\"Анна\")', 0, 4),
(93, 24, 'Сортирует результаты', 0, 1),
(94, 24, 'Фильтрует строки по условию', 1, 2),
(95, 24, 'Объединяет таблицы', 0, 3),
(96, 24, 'Ограничивает количество строк', 0, 4),
(97, 25, 'REMOVE FROM users WHERE id=5', 0, 1),
(98, 25, 'DELETE FROM users WHERE id=5', 1, 2),
(99, 25, 'DROP users WHERE id=5', 0, 3),
(100, 25, 'ERASE FROM users id=5', 0, 4),
(101, 26, 'Индекс для ускорения поиска', 0, 1),
(102, 26, 'Уникальный идентификатор строки в таблице', 1, 2),
(103, 26, 'Обязательное поле таблицы', 0, 3),
(104, 26, 'Внешний ключ', 0, 4),
(105, 27, 'O(n)', 0, 1),
(106, 27, 'O(n log n)', 0, 2),
(107, 27, 'O(n²)', 1, 3),
(108, 27, 'O(1)', 0, 4),
(109, 28, 'Находится минимальный элемент и перемещается в начало', 0, 1),
(110, 28, 'Сравниваются соседние элементы и меняются местами если нужно', 1, 2),
(111, 28, 'Массив делится пополам и сортируется рекурсивно', 0, 3),
(112, 28, 'Каждый элемент вставляется на своё место', 0, 4),
(113, 29, '3', 0, 1),
(114, 29, '4', 1, 2),
(115, 29, '5', 0, 3),
(116, 29, '10', 0, 4),
(117, 30, 'O(n²)', 0, 1),
(118, 30, 'O(n log n)', 0, 2),
(119, 30, 'O(n)', 1, 3),
(120, 30, 'O(1)', 0, 4),
(121, 31, '$tmp = $a[$i]; $a[$j] = $a[$i]; $a[$i] = $tmp;', 0, 1),
(122, 31, '[$a[$i], $a[$j]] = [$a[$j], $a[$i]];', 1, 2),
(123, 31, 'swap($a[$i], $a[$j]);', 0, 3),
(124, 31, '$a[$i] = $a[$j];', 0, 4),
(125, 32, 'for', 0, 1),
(126, 32, 'while', 0, 2),
(127, 32, 'foreach', 1, 3),
(128, 32, 'loop', 0, 4),
(129, 33, '123', 1, 1),
(130, 33, '012', 0, 2),
(131, 33, '0 1 2', 0, 3),
(132, 33, 'Ошибка', 0, 4),
(133, 34, 'Полностью прерывает выполнение цикла', 0, 1),
(134, 34, 'Пропускает текущую итерацию и переходит к следующей', 1, 2),
(135, 34, 'Повторяет текущую итерацию заново', 0, 3),
(136, 34, 'Выходит из функции', 0, 4),
(137, 35, 'for', 0, 1),
(138, 35, 'while', 0, 2),
(139, 35, 'foreach', 0, 3),
(140, 35, 'do-while', 1, 4),
(141, 36, '6', 0, 1),
(142, 36, '10', 1, 2),
(143, 36, '16', 0, 3),
(144, 36, '4', 0, 4),
(145, 37, 'def', 0, 1),
(146, 37, 'func', 0, 2),
(147, 37, 'function', 1, 3),
(148, 37, 'fn', 0, 4),
(149, 38, '0', 0, 1),
(150, 38, 'false', 0, 2),
(151, 38, 'null', 1, 3),
(152, 38, 'Ошибку', 0, 4),
(153, 39, 'Параметр, который нельзя изменить внутри функции', 0, 1),
(154, 39, 'Значение, используемое, если аргумент не передан при вызове', 1, 2),
(155, 39, 'Глобальная переменная внутри функции', 0, 3),
(156, 39, 'Возвращаемое значение функции', 0, 4),
(157, 40, 'function($x) { return $x; }', 0, 1),
(158, 40, 'fn($x) => $x', 1, 2),
(159, 40, 'lambda($x) => $x', 0, 3),
(160, 40, '=> fn($x) { $x }', 0, 4),
(161, 41, '7', 0, 1),
(162, 41, '14', 1, 2),
(163, 41, '49', 0, 3),
(164, 41, 'Ошибка', 0, 4),
(165, 42, '$arr.push($el)', 0, 1),
(166, 42, '$arr[] = $el;', 1, 2),
(167, 42, 'append($arr, $el)', 0, 3),
(168, 42, '$arr->add($el)', 0, 4),
(169, 43, 'Сумму элементов', 0, 1),
(170, 43, 'Последний индекс', 0, 2),
(171, 43, 'Количество элементов', 1, 3),
(172, 43, 'Максимальное значение', 0, 4),
(173, 44, 'Индексный массив', 0, 1),
(174, 44, 'Ассоциативный массив', 1, 2),
(175, 44, 'Многомерный массив', 0, 3),
(176, 44, 'Статический массив', 0, 4),
(177, 45, 'Возвращает индекс числа 5 в массиве', 0, 1),
(178, 45, 'Удаляет число 5 из массива', 0, 2),
(179, 45, 'Проверяет, есть ли значение 5 в массиве, и возвращает bool', 1, 3),
(180, 45, 'Прибавляет 5 к каждому элементу', 0, 4),
(181, 46, '$items[2]', 1, 1),
(182, 46, '$items[3]', 0, 2),
(183, 46, '$items.get(2)', 0, 3),
(184, 46, '$items{3}', 0, 4),
(185, 47, 'var', 0, 1),
(186, 47, 'let', 0, 2),
(187, 47, 'const', 1, 3),
(188, 47, 'fixed', 0, 4),
(189, 48, 'document.querySelector(\"#header\")', 1, 1),
(190, 48, 'document.get(\"header\")', 0, 2),
(191, 48, 'DOM.findById(\"header\")', 0, 3),
(192, 48, 'window.find(\"#header\")', 0, 4),
(193, 49, 'Функция, которая выполняется при загрузке страницы автоматически', 0, 1),
(194, 49, 'Краткая запись function с синтаксисом: (params) => expression', 1, 2),
(195, 49, 'Функция, доступная во всём файле', 0, 3),
(196, 49, 'Функция для работы с DOM-стрелками навигации', 0, 4),
(197, 50, 'map()', 0, 1),
(198, 50, 'find()', 0, 2),
(199, 50, 'filter()', 1, 3),
(200, 50, 'reduce()', 0, 4),
(201, 51, 'element.onClick = fn', 0, 1),
(202, 51, 'element.addEventListener(\"click\", fn)', 1, 2),
(203, 51, 'element.on(\"click\", fn)', 0, 3),
(204, 51, 'element.click.add(fn)', 0, 4),
(205, 52, 'LEFT JOIN', 0, 1),
(206, 52, 'INNER JOIN', 1, 2),
(207, 52, 'FULL JOIN', 0, 3),
(208, 52, 'CROSS JOIN', 0, 4),
(209, 53, 'INNER JOIN', 0, 1),
(210, 53, 'RIGHT JOIN', 0, 2),
(211, 53, 'LEFT JOIN', 1, 3),
(212, 53, 'CROSS JOIN', 0, 4),
(213, 54, 'В секции WHERE', 0, 1),
(214, 54, 'В секции ON', 1, 2),
(215, 54, 'В секции HAVING', 0, 3),
(216, 54, 'В секции GROUP BY', 0, 4),
(217, 55, 'Строки правой таблицы без совпадения не включаются', 0, 1),
(218, 55, 'NULL в полях правой таблицы', 1, 2),
(219, 55, '0 в полях правой таблицы', 0, 3),
(220, 55, 'Запрос вернёт ошибку', 0, 4),
(221, 56, 'FROM students ALIAS s', 0, 1),
(222, 56, 'FROM students AS s', 1, 2),
(223, 56, 'FROM students @s', 0, 3),
(224, 56, 'RENAME students TO s', 0, 4),
(225, 57, 'Массив должен содержать только числа', 0, 1),
(226, 57, 'Массив должен быть отсортирован', 1, 2),
(227, 57, 'Размер массива должен быть степенью двойки', 0, 3),
(228, 57, 'Массив должен хранить уникальные значения', 0, 4),
(229, 58, 'O(1)', 0, 1),
(230, 58, 'O(n)', 0, 2),
(231, 58, 'O(log n)', 1, 3),
(232, 58, 'O(n²)', 0, 4),
(233, 59, 'Ищет в левой половине массива', 0, 1),
(234, 59, 'Возвращает -1', 0, 2),
(235, 59, 'Ищет в правой половине массива', 1, 3),
(236, 59, 'Перезапускает поиск с начала', 0, 4),
(237, 60, '512', 0, 1),
(238, 60, '10', 1, 2),
(239, 60, '100', 0, 3),
(240, 60, '1024', 0, 4),
(241, 61, '0', 0, 1),
(242, 61, 'false', 0, 2),
(243, 61, '-1', 1, 3),
(244, 61, 'null', 0, 4),
(245, 62, 'object', 0, 1),
(246, 62, 'class', 1, 2),
(247, 62, 'struct', 0, 3),
(248, 62, 'new', 0, 4),
(249, 63, 'Уничтожает объект при выходе из области видимости', 0, 1),
(250, 63, 'Инициализирует объект при его создании', 1, 2),
(251, 63, 'Возвращает строковое представление объекта', 0, 3),
(252, 63, 'Копирует объект', 0, 4),
(253, 64, 'public', 0, 1),
(254, 64, 'protected', 0, 2),
(255, 64, 'private', 1, 3),
(256, 64, 'internal', 0, 4),
(257, 65, 'implements', 0, 1),
(258, 65, 'inherits', 0, 2),
(259, 65, 'extends', 1, 3),
(260, 65, 'parent', 0, 4),
(261, 66, 'Класс, от которого можно наследоваться только один раз', 0, 1),
(262, 66, 'Контракт с набором методов, которые класс обязан реализовать', 1, 2),
(263, 66, 'Абстрактный класс с одним методом', 0, 3),
(264, 66, 'Глобальная переменная, доступная из любого класса', 0, 4),
(265, 67, 'try', 0, 1),
(266, 67, 'catch', 1, 2),
(267, 67, 'finally', 0, 3),
(268, 67, 'throw', 0, 4),
(269, 68, 'raise', 0, 1),
(270, 68, 'error', 0, 2),
(271, 68, 'throw', 1, 3),
(272, 68, 'except', 0, 4),
(273, 69, 'Только если исключение было поймано', 0, 1),
(274, 69, 'Только если исключение не было выброшено', 0, 2),
(275, 69, 'Всегда — независимо от того, было ли исключение', 1, 3),
(276, 69, 'Никогда при наличии исключения', 0, 4),
(277, 70, 'Error', 0, 1),
(278, 70, 'Exception', 1, 2),
(279, 70, 'Throwable', 0, 3),
(280, 70, 'RuntimeError', 0, 4),
(281, 71, 'md5()', 0, 1),
(282, 71, 'sha1()', 0, 2),
(283, 71, 'password_hash()', 1, 3),
(284, 71, 'crypt()', 0, 4),
(285, 72, 'display: block', 0, 1),
(286, 72, 'display: flex', 1, 2),
(287, 72, 'position: flex', 0, 3),
(288, 72, 'layout: flex', 0, 4),
(289, 73, 'align-items', 0, 1),
(290, 73, 'align-content', 0, 2),
(291, 73, 'justify-content', 1, 3),
(292, 73, 'flex-align', 0, 4),
(293, 74, 'row', 0, 1),
(294, 74, 'column', 1, 2),
(295, 74, 'vertical', 0, 3),
(296, 74, 'flex-column', 0, 4),
(297, 75, 'Задаёт ширину элемента в 1 пиксель', 0, 1),
(298, 75, 'Элемент растягивается, занимая всё доступное пространство равномерно', 1, 2),
(299, 75, 'Элемент сжимается до минимального размера', 0, 3),
(300, 75, 'Задаёт порядок отображения элемента', 0, 4),
(301, 76, 'flex-direction: wrap', 0, 1),
(302, 76, 'overflow: wrap', 0, 2),
(303, 76, 'flex-wrap: wrap', 1, 3),
(304, 76, 'align-content: wrap', 0, 4),
(305, 77, '$_GET', 0, 1),
(306, 77, '$_REQUEST', 0, 2),
(307, 77, '$_POST', 1, 3),
(308, 77, '$_FORM', 0, 4),
(309, 78, 'validate_email()', 0, 1),
(310, 78, 'filter_var($email, FILTER_VALIDATE_EMAIL)', 1, 2),
(311, 78, 'check_email()', 0, 3),
(312, 78, 'preg_match_email()', 0, 4),
(313, 79, 'Для ускорения вывода страницы', 0, 1),
(314, 79, 'Для защиты от XSS-атак — экранирует HTML-символы', 1, 2),
(315, 79, 'Для перевода текста в нижний регистр', 0, 3),
(316, 79, 'Для шифрования данных', 0, 4),
(317, 80, '$_SERVER[\"HTTP_METHOD\"]', 0, 1),
(318, 80, '$_REQUEST[\"method\"]', 0, 2),
(319, 80, '$_SERVER[\"REQUEST_METHOD\"]', 1, 3),
(320, 80, 'getMethod()', 0, 4),
(321, 81, 'md5()', 0, 1),
(322, 81, 'base64_encode()', 0, 2),
(323, 81, 'password_hash()', 1, 3),
(324, 81, 'encrypt()', 0, 4),
(325, 82, 'SUM()', 0, 1),
(326, 82, 'COUNT()', 1, 2),
(327, 82, 'TOTAL()', 0, 3),
(328, 82, 'NUM()', 0, 4),
(329, 83, 'Сортирует строки по столбцу', 0, 1),
(330, 83, 'Объединяет строки с одинаковым значением в группы', 1, 2),
(331, 83, 'Фильтрует строки по условию', 0, 3),
(332, 83, 'Объединяет несколько таблиц', 0, 4),
(333, 84, 'Нет разницы, это синонимы', 0, 1),
(334, 84, 'WHERE фильтрует строки до группировки, HAVING — группы после GROUP BY', 1, 2),
(335, 84, 'HAVING быстрее WHERE при большом объёме данных', 0, 3),
(336, 84, 'WHERE используется только с JOIN', 0, 4),
(337, 85, 'MAX()', 0, 1),
(338, 85, 'MEAN()', 0, 2),
(339, 85, 'AVG()', 1, 3),
(340, 85, 'MID()', 0, 4),
(341, 86, 'GROUP BY выполняется до WHERE', 0, 1),
(342, 86, 'WHERE и GROUP BY выполняются одновременно', 0, 2),
(343, 86, 'WHERE выполняется до GROUP BY', 1, 3),
(344, 86, 'Порядок не определён стандартом SQL', 0, 4),
(345, 87, 'Уменьшить размер таблицы на диске', 0, 1),
(346, 87, 'Ускорить поиск и выборку строк', 1, 2),
(347, 87, 'Автоматически сортировать данные при вставке', 0, 3),
(348, 87, 'Защитить данные от изменения', 0, 4),
(349, 88, 'ANALYZE', 0, 1),
(350, 88, 'DESCRIBE', 0, 2),
(351, 88, 'EXPLAIN', 1, 3),
(352, 88, 'INSPECT', 0, 4),
(353, 89, 'Запросы ускорятся значительно', 0, 1),
(354, 89, 'Индекс, скорее всего, не будет использоваться — кардинальность слишком мала', 1, 2),
(355, 89, 'MySQL выдаст ошибку создания индекса', 0, 3),
(356, 89, 'Индекс замедлит только операции записи, а чтение ускорится', 0, 4),
(357, 90, 'Неограниченное количество', 0, 1),
(358, 90, 'Два', 0, 2),
(359, 90, 'Один', 1, 3),
(360, 90, 'Зависит от версии MySQL', 0, 4),
(361, 91, 'PRIMARY KEY', 0, 1),
(362, 91, 'FULLTEXT', 0, 2),
(363, 91, 'UNIQUE', 1, 3),
(364, 91, 'INDEX', 0, 4),
(365, 92, 'FIFO — первым пришёл, первым вышел', 0, 1),
(366, 92, 'LIFO — последним пришёл, первым вышел', 1, 2),
(367, 92, 'Случайный доступ к любому элементу', 0, 3),
(368, 92, 'Элементы извлекаются в порядке приоритета', 0, 4),
(369, 93, 'LIFO — последним пришёл, первым вышел', 0, 1),
(370, 93, 'FIFO — первым пришёл, первым вышел', 1, 2),
(371, 93, 'Случайный доступ к любому элементу', 0, 3),
(372, 93, 'Двусторонний доступ к элементам', 0, 4),
(373, 94, 'enqueue', 0, 1),
(374, 94, 'insert', 0, 2),
(375, 94, 'push', 1, 3),
(376, 94, 'add', 0, 4),
(377, 95, 'Стек', 0, 1),
(378, 95, 'Очередь', 1, 2),
(379, 95, 'Связный список', 0, 3),
(380, 95, 'Дерево', 0, 4),
(381, 96, 'Стек заполнен слишком большими данными', 0, 1),
(382, 96, 'Рекурсия слишком глубокая — стек вызовов превысил лимит памяти', 1, 2),
(383, 96, 'Переменная стека вышла за пределы допустимого диапазона', 0, 3),
(384, 96, 'Метод pop() вызван на пустом стеке', 0, 4),
(385, 97, 'O(n)', 0, 1),
(386, 97, 'O(n²)', 0, 2),
(387, 97, 'O(n log n)', 1, 3),
(388, 97, 'O(log n)', 0, 4),
(389, 98, 'Жадный алгоритм', 0, 1),
(390, 98, 'Динамическое программирование', 0, 2),
(391, 98, 'Разделяй и властвуй', 1, 3),
(392, 98, 'Перебор с возвратом', 0, 4),
(393, 99, 'Нет, порядок равных элементов не гарантируется', 0, 1),
(394, 99, 'Да, равные элементы сохраняют исходный относительный порядок', 1, 2),
(395, 99, 'Зависит от реализации языка', 0, 3),
(396, 99, 'Стабильность не применима к алгоритмам сортировки', 0, 4),
(397, 100, 'Пузырьковая сортировка', 0, 1),
(398, 100, 'Быстрая сортировка (QuickSort)', 0, 2),
(399, 100, 'Сортировка слиянием (MergeSort)', 1, 3),
(400, 100, 'Сортировка вставками', 0, 4),
(401, 101, 'Одну', 0, 1),
(402, 101, 'Две', 1, 2),
(403, 101, 'Три', 0, 3),
(404, 101, 'Зависит от размера массива', 0, 4);


-- --------------------------------------------------------
-- quiz_questions
-- --------------------------------------------------------
CREATE TABLE `quiz_questions` (
  `id`         int UNSIGNED NOT NULL AUTO_INCREMENT,
  `quiz_id`    int UNSIGNED NOT NULL,
  `question`   text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int UNSIGNED NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `fk_question_quiz` (`quiz_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci AUTO_INCREMENT=102;


--
-- Дамп данных таблицы `quiz_questions`
--

INSERT INTO `quiz_questions` (`id`, `quiz_id`, `question`, `sort_order`) VALUES
(1, 1, 'Что такое переменная в программировании?', 1),
(2, 1, 'Какой тип данных используется для хранения числа 3.14?', 2),
(3, 1, 'Какой результат выведет код: $x = 5; $y = 3; echo $x + $y;?', 3),
(4, 1, 'Какое из значений является булевым (bool)?', 4),
(5, 1, 'Что делает оператор присваивания = в PHP?', 5),
(6, 2, 'Какой оператор используется для проверки условия в PHP?', 1),
(7, 2, 'Что выведет код: $x=5; echo ($x>3) ? \"да\" : \"нет\";?', 2),
(8, 2, 'Что такое тернарный оператор?', 3),
(9, 2, 'Сколько ветвей у оператора if-elseif-else?', 4),
(10, 2, 'Чему равно $result если: $result = (10 == 10) ? 1 : 0;?', 5),
(11, 3, 'Что означает аббревиатура HTML?', 1),
(12, 3, 'Какой тег используется для главного заголовка страницы?', 2),
(13, 3, 'Какой тег создаёт гиперссылку?', 3),
(14, 3, 'Где размещается метаинформация страницы (charset, title)?', 4),
(15, 3, 'Какой DOCTYPE нужно указывать в HTML5?', 5),
(16, 3, 'Какой тег используется для изображений?', 6),
(17, 4, 'Что означает CSS?', 1),
(18, 4, 'Как задать красный цвет текста элементу p?', 2),
(19, 4, 'Какое свойство CSS используется для Flexbox?', 3),
(20, 4, 'Как задать размер шрифта 16px?', 4),
(21, 4, 'Что делает свойство border-radius?', 5),
(22, 5, 'Какой оператор SQL используется для выборки данных?', 1),
(23, 5, 'Как вставить запись в таблицу students?', 2),
(24, 5, 'Что делает оператор WHERE?', 3),
(25, 5, 'Как удалить запись с id=5 из таблицы users?', 4),
(26, 5, 'Что такое PRIMARY KEY?', 5),
(27, 6, 'Какова временная сложность сортировки пузырьком в худшем случае?', 1),
(28, 6, 'Что происходит на каждом проходе алгоритма пузырьковой сортировки?', 2),
(29, 6, 'Сколько проходов нужно для массива из 5 элементов?', 3),
(30, 6, 'Какова сложность в лучшем случае (массив уже отсортирован)?', 4),
(31, 6, 'Как в PHP поменять местами два элемента массива $a[$i] и $a[$j]?', 5),
(32, 7, 'Какой цикл в PHP предназначен специально для обхода массивов?', 1),
(33, 7, 'Что выведет код: for ($i=0; $i<3; $i++) { echo $i; }?', 2),
(34, 7, 'Для чего служит оператор continue внутри цикла?', 3),
(35, 7, 'Какой цикл выполнится хотя бы один раз, даже если условие ложно с самого начала?', 4),
(36, 7, 'Чему равен $sum после: $sum=0; for($i=1;$i<=4;$i++) { $sum+=$i; }?', 5),
(37, 8, 'Какое ключевое слово используется для объявления функции в PHP?', 1),
(38, 8, 'Что возвращает функция, если в ней нет оператора return?', 2),
(39, 8, 'Что такое параметр по умолчанию?', 3),
(40, 8, 'Как записывается стрелочная функция в PHP (PHP 7.4+)?', 4),
(41, 8, 'Что выведет: function double($n){return $n*2;} echo double(7);?', 5),
(42, 9, 'Как добавить элемент в конец массива $arr в PHP?', 1),
(43, 9, 'Что возвращает функция count($arr)?', 2),
(44, 9, 'Какой тип массива использует строковые ключи?', 3),
(45, 9, 'Что делает функция in_array(5, $arr)?', 4),
(46, 9, 'Как получить третий элемент массива $items = [10, 20, 30, 40]?', 5),
(47, 10, 'Какое ключевое слово используется для объявления константы в JavaScript?', 1),
(48, 10, 'Как в JS выбрать элемент по id=\"header\"?', 2),
(49, 10, 'Что такое стрелочная функция в JavaScript?', 3),
(50, 10, 'Какой метод массива возвращает новый массив только с элементами, прошедшими проверку?', 4),
(51, 10, 'Каким методом добавить обработчик клика на кнопку в JavaScript?', 5),
(52, 11, 'Какой тип JOIN возвращает только строки с совпадением в обеих таблицах?', 1),
(53, 11, 'Какой тип JOIN возвращает все строки левой таблицы, даже без совпадения?', 2),
(54, 11, 'На что указывается условие объединения таблиц в JOIN?', 3),
(55, 11, 'Что вернёт LEFT JOIN для строк без совпадения в правой таблице?', 4),
(56, 11, 'Как задать псевдоним таблицы в SQL?', 5),
(57, 12, 'Каково главное требование к массиву для применения бинарного поиска?', 1),
(58, 12, 'Какова временная сложность бинарного поиска в худшем случае?', 2),
(59, 12, 'Что делает алгоритм, если средний элемент меньше искомого?', 3),
(60, 12, 'Сколько сравнений понадобится бинарному поиску для массива из 1024 элементов в худшем случае?', 4),
(61, 12, 'Что возвращает корректная реализация бинарного поиска, если элемент не найден?', 5),
(62, 13, 'Какое ключевое слово используется для создания класса в PHP?', 1),
(63, 13, 'Что делает конструктор __construct()?', 2),
(64, 13, 'Какой модификатор доступа делает свойство доступным только внутри класса?', 3),
(65, 13, 'Какое ключевое слово используется для наследования класса?', 4),
(66, 13, 'Что такое интерфейс в PHP?', 5),
(67, 14, 'Какой блок кода выполняется при возникновении исключения?', 1),
(68, 14, 'Какое ключевое слово используется для выброса исключения?', 2),
(69, 14, 'Блок finally в PHP выполняется...', 3),
(70, 14, 'От какого базового класса наследуются все стандартные исключения PHP?', 4),
(71, 14, 'Какая функция PHP используется для хеширования пароля перед сохранением?', 5),
(72, 15, 'Какое CSS-свойство делает элемент flex-контейнером?', 1),
(73, 15, 'Какое свойство управляет выравниванием элементов по главной оси?', 2),
(74, 15, 'Какое значение flex-direction располагает элементы в столбец?', 3),
(75, 15, 'Что делает свойство flex: 1 у flex-элемента?', 4),
(76, 15, 'Какое свойство контейнера включает перенос элементов на новую строку?', 5),
(77, 16, 'Какой суперглобальный массив PHP содержит данные отправленной POST-формы?', 1),
(78, 16, 'Какая функция PHP проверяет корректность email-адреса?', 2),
(79, 16, 'Зачем применяют htmlspecialchars() при выводе данных от пользователя?', 3),
(80, 16, 'Как в PHP узнать метод HTTP-запроса (GET или POST)?', 4),
(81, 16, 'Какую функцию следует использовать для хеширования паролей перед сохранением в БД?', 5),
(82, 17, 'Какая функция SQL подсчитывает количество строк в группе?', 1),
(83, 17, 'Что делает GROUP BY в SQL-запросе?', 2),
(84, 17, 'В чём разница между WHERE и HAVING?', 3),
(85, 17, 'Какая функция возвращает среднее значение столбца?', 4),
(86, 17, 'В каком порядке SQL-движок обрабатывает GROUP BY относительно WHERE?', 5),
(87, 18, 'Какова главная цель создания индекса в MySQL?', 1),
(88, 18, 'Какая команда SQL позволяет проанализировать план выполнения запроса?', 2),
(89, 18, 'Что произойдёт при добавлении индекса на столбец с очень низкой кардинальностью (например, пол: М/Ж)?', 3),
(90, 18, 'Сколько PRIMARY KEY может быть у одной таблицы в MySQL?', 4),
(91, 18, 'Какой тип индекса гарантирует уникальность значений в столбце?', 5),
(92, 19, 'По какому принципу работает стек?', 1),
(93, 19, 'По какому принципу работает очередь?', 2),
(94, 19, 'Как называется операция добавления элемента в стек?', 3),
(95, 19, 'Какая структура данных лучше подходит для обхода графа в ширину (BFS)?', 4),
(96, 19, 'Что такое «переполнение стека» (stack overflow) в контексте рекурсии?', 5),
(97, 20, 'Какова временная сложность сортировки слиянием в худшем случае?', 1),
(98, 20, 'На каком принципе основана сортировка слиянием?', 2),
(99, 20, 'Является ли сортировка слиянием стабильной?', 3),
(100, 20, 'Какой из алгоритмов имеет гарантированную сложность O(n log n) в ЛЮБОМ случае?', 4),
(101, 20, 'Сколько подзадач создаёт сортировка слиянием на каждом шаге разделения?', 5);

-- --------------------------------------------------------

--
-- Структура таблицы `users`
--


-- --------------------------------------------------------
-- FOREIGN KEYS
-- --------------------------------------------------------
ALTER TABLE `group_lessons`
  ADD CONSTRAINT `fk_gl_group`   FOREIGN KEY (`group_id`)   REFERENCES `groups`  (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_gl_lesson`  FOREIGN KEY (`lesson_id`)  REFERENCES `lessons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `group_members`
  ADD CONSTRAINT `fk_gm_group` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_gm_user`  FOREIGN KEY (`user_id`)  REFERENCES `users`  (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `group_teachers`
  ADD CONSTRAINT `fk_gt_group`      FOREIGN KEY (`group_id`)    REFERENCES `groups`     (`id`) ON DELETE CASCADE  ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_gt_teacher_fk` FOREIGN KEY (`teacher_id`)  REFERENCES `users`      (`id`) ON DELETE CASCADE  ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_gt_cat_fk`     FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

ALTER TABLE `lessons`
  ADD CONSTRAINT `fk_lesson_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `progress`
  ADD CONSTRAINT `fk_progress_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_progress_user`   FOREIGN KEY (`user_id`)   REFERENCES `users`   (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `quizzes`
  ADD CONSTRAINT `fk_quiz_lesson` FOREIGN KEY (`lesson_id`) REFERENCES `lessons` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `quiz_attempts`
  ADD CONSTRAINT `fk_attempt_quiz` FOREIGN KEY (`quiz_id`)  REFERENCES `quizzes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_attempt_user` FOREIGN KEY (`user_id`)  REFERENCES `users`   (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `quiz_options`
  ADD CONSTRAINT `fk_option_question` FOREIGN KEY (`question_id`) REFERENCES `quiz_questions` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

ALTER TABLE `quiz_questions`
  ADD CONSTRAINT `fk_question_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

COMMIT;

-- ============================================================
-- teacher_categories — привязка учителей к предметам глобально
-- ============================================================
CREATE TABLE IF NOT EXISTS `teacher_categories` (
  `teacher_id`  int UNSIGNED NOT NULL,
  `category_id` int UNSIGNED NOT NULL,
  `added_at`    timestamp    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`teacher_id`, `category_id`),
  CONSTRAINT `fk_tc_teacher`
    FOREIGN KEY (`teacher_id`)  REFERENCES `users`(`id`)      ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_tc_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- Обновляем group_teachers: teacher_id nullable + правильные FK
-- ============================================================
ALTER TABLE `group_teachers`
  MODIFY COLUMN `teacher_id` int UNSIGNED NULL DEFAULT NULL;

ALTER TABLE `group_teachers`
  ADD UNIQUE KEY  `uq_gt_group_category` (`group_id`, `category_id`),
  ADD KEY         `idx_gt_teacher`        (`teacher_id`),
  ADD KEY         `idx_gt_category`       (`category_id`),
  ADD CONSTRAINT  `fk_gt_group2`
    FOREIGN KEY (`group_id`)    REFERENCES `groups`(`id`)     ON DELETE CASCADE  ON UPDATE CASCADE,
  ADD CONSTRAINT  `fk_gt_teacher2`
    FOREIGN KEY (`teacher_id`)  REFERENCES `users`(`id`)      ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT  `fk_gt_category2`
    FOREIGN KEY (`category_id`) REFERENCES `categories`(`id`) ON DELETE CASCADE  ON UPDATE CASCADE;

SET FOREIGN_KEY_CHECKS = 1;

-- ============================================================
-- Готово!
-- ============================================================
SELECT 'CodeLearn DB — импорт завершён успешно' AS result;
