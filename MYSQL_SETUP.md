# Инструкция по настройке MySQL для проекта JalgrattaEksam

## Требования

1. **XAMPP** с установленными PHP и MySQL/MariaDB

## Установка и настройка

### 1. Запуск MySQL в XAMPP

1. Откройте XAMPP Control Panel
2. Запустите службу **MySQL** (кнопка "Start")
3. Убедитесь, что MySQL работает (статус должен быть зеленым)

### 2. Создание базы данных

#### Способ 1: Через phpMyAdmin (рекомендуется)

1. Откройте браузер и перейдите по адресу: `http://localhost/phpmyadmin`
2. В левой панели нажмите на "Новая" (New) для создания новой базы данных
3. Введите имя базы данных: `jalgratta_eksam`
4. Выберите кодировку: `utf8mb4_unicode_ci`
5. Нажмите "Создать" (Create)
6. Выберите созданную базу данных в левой панели
7. Перейдите на вкладку "SQL"
8. Скопируйте и вставьте содержимое файла `database/schema.sql`
9. Нажмите "Выполнить" (Go)

#### Способ 2: Через командную строку

```bash
# Перейдите в папку проекта
cd /mnt/c/Users/opilane/source/repos/JalgrattaEksam

# Выполните SQL скрипт через MySQL
mysql -u root -p < database/schema.sql
```

Или, если пароль не установлен:
```bash
mysql -u root < database/schema.sql
```

### 3. Настройка конфигурации подключения

Откройте файл `php/configuration/conf.php` и при необходимости измените настройки:

```php
define('DB_HOST', 'localhost');      // Хост базы данных
define('DB_PORT', 3306);              // Порт (по умолчанию 3306)
define('DB_NAME', 'jalgratta_eksam'); // Имя базы данных
define('DB_USER', 'root');            // Имя пользователя MySQL
define('DB_PASS', '');                // Пароль MySQL (по умолчанию пустой)
```

Если у вас установлен пароль для пользователя root, укажите его в `DB_PASS`.

### 4. Проверка подключения

Создайте тестовый файл `test_connection.php` в корне проекта:

```php
<?php
require_once __DIR__ . "/php/database_handler.php";

try {
    $db = new DatabaseHandler();
    echo "Успешное подключение к базе данных!\n";
    
    $exams = $db->getAllExams();
    echo "Найдено экзаменов: " . count($exams) . "\n";
} catch (Exception $e) {
    echo "Ошибка: " . $e->getMessage() . "\n";
}
?>
```

Выполните в командной строке:
```bash
php test_connection.php
```

## Миграция данных из JSON в MySQL

После создания базы данных и таблиц выполните миграцию данных:

```bash
cd /mnt/c/Users/opilane/source/repos/JalgrattaEksam
php php/migrate_json_to_mysql.php
```

Скрипт:
1. Прочитает данные из `api/exams.json`
2. Автоматически создаст категории и экзаменаторов в соответствующих таблицах
3. Импортирует все экзамены в базу данных
4. Пропустит записи, которые уже существуют

## Структура базы данных

База данных состоит из трех таблиц:

### Таблица `category`
- `Id` (int, PRIMARY KEY, AUTO_INCREMENT) - идентификатор категории
- `Name` (varchar(60)) - название категории

### Таблица `examiner`
- `Id` (int, PRIMARY KEY, AUTO_INCREMENT) - идентификатор экзаменатора
- `Name` (varchar(40)) - имя экзаменатора
- `Surname` (varchar(50)) - фамилия экзаменатора

### Таблица `eksamid`
- `ID` (int, PRIMARY KEY, AUTO_INCREMENT) - идентификатор экзамена
- `Datee` (datetime) - дата и время экзамена
- `Place` (varchar(60)) - место проведения
- `Time` (varchar(10)) - время начала
- `Duration` (int) - продолжительность в минутах
- `Examiner` (int, FOREIGN KEY) - ссылка на таблицу examiner
- `Category` (int, FOREIGN KEY) - ссылка на таблицу category

## Использование

После миграции все API endpoints будут работать с MySQL:

- `GET /api/exams` - получить все экзамены
- `GET /api/exams/{id}` - получить экзамен по ID
- `POST /api/exams` - создать новый экзамен
- `PUT /api/exams/{id}` - обновить экзамен
- `PATCH /api/exams/{id}/examiner` - обновить экзаменатора
- `DELETE /api/exams/{id}` - удалить экзамен

При добавлении или обновлении экзамена:
- Категории и экзаменаторы автоматически создаются, если их нет в базе
- Имена экзаменаторов разделяются на имя и фамилию (первое слово - имя, остальное - фамилия)

## Резервное копирование

Для создания резервной копии базы данных:

```bash
mysqldump -u root -p jalgratta_eksam > backup_$(date +%Y%m%d).sql
```

Для восстановления из резервной копии:

```bash
mysql -u root -p jalgratta_eksam < backup_YYYYMMDD.sql
```

## Устранение неполадок

### Ошибка: "Access denied for user 'root'@'localhost'"
- Проверьте пароль в `php/configuration/conf.php`
- Если пароль не установлен, оставьте `DB_PASS` пустым

### Ошибка: "Unknown database 'jalgratta_eksam'"
- Убедитесь, что база данных создана (см. раздел "Создание базы данных")
- Проверьте имя базы данных в `php/configuration/conf.php`

### Ошибка: "Table 'eksamid' doesn't exist"
- Убедитесь, что выполнили SQL скрипт `database/schema.sql`
- Проверьте через phpMyAdmin, что все таблицы созданы

### Ошибка: "Cannot connect to MySQL server"
- Убедитесь, что MySQL запущен в XAMPP Control Panel
- Проверьте, что порт 3306 не занят другим приложением
- Попробуйте подключиться через phpMyAdmin: `http://localhost/phpmyadmin`

