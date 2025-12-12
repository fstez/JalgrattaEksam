# Инструкция по настройке MongoDB для проекта JalgrattaEksam

## Требования

1. **XAMPP** с установленным PHP (рекомендуется PHP 7.4 или выше)
2. **MongoDB Server** (отдельная установка, не входит в XAMPP)
3. **MongoDB PHP Extension** для PHP

## Установка MongoDB

### 1. Установка MongoDB Server

#### Windows:
1. Скачайте MongoDB Community Server с официального сайта: https://www.mongodb.com/try/download/community
2. Установите MongoDB
3. MongoDB обычно запускается автоматически как служба Windows

#### Linux (WSL):
```bash
# Обновить пакеты
sudo apt update

# Установить MongoDB
sudo apt install -y mongodb

# Запустить MongoDB
sudo service mongod start

# Проверить статус
sudo service mongod status
```

### 2. Установка MongoDB PHP Extension

#### Windows:
1. Определите версию PHP: откройте командную строку и выполните `php -v`
2. Скачайте подходящий `.dll` файл с PECL: https://pecl.php.net/package/mongodb
3. Скопируйте `php_mongodb.dll` в папку `ext` вашей установки XAMPP (обычно `C:\xampp\php\ext\`)
4. Откройте `php.ini` (в папке `C:\xampp\php\`) и добавьте строку:
   ```
   extension=mongodb
   ```
5. Перезапустите Apache в XAMPP

#### Linux (WSL):
```bash
# Установить MongoDB PHP extension через PECL
sudo pecl install mongodb

# Добавить extension в php.ini
echo "extension=mongodb.so" | sudo tee -a /etc/php/7.4/apache2/php.ini
# (замените 7.4 на вашу версию PHP)

# Перезапустить Apache
sudo service apache2 restart
```

#### Альтернативный способ через apt (Ubuntu/Debian):
```bash
sudo apt install php-mongodb
sudo service apache2 restart
```

### 3. Проверка установки

Создайте файл `test_mongodb.php` в корне проекта:

```php
<?php
if (extension_loaded('mongodb')) {
    echo "MongoDB extension is loaded!\n";
    try {
        $client = new MongoDB\Client("mongodb://localhost:27017");
        echo "Connected to MongoDB successfully!\n";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }
} else {
    echo "MongoDB extension is NOT loaded!\n";
}
?>
```

Выполните в командной строке:
```bash
php test_mongodb.php
```

## Конфигурация

Настройки подключения к MongoDB находятся в файле:
`php/configuration/conf.php`

По умолчанию:
- Host: `localhost`
- Port: `27017`
- Database: `jalgratta_eksam`
- Collection: `exams`

При необходимости измените эти значения в файле конфигурации.

## Миграция данных из JSON в MongoDB

После установки MongoDB и PHP extension выполните миграцию данных:

```bash
cd /mnt/c/Users/opilane/source/repos/JalgrattaEksam
php php/migrate_json_to_mongodb.php
```

Скрипт:
1. Прочитает данные из `api/exams.json`
2. Импортирует их в MongoDB
3. Пропустит записи, которые уже существуют в базе

## Использование

После миграции все API endpoints будут работать с MongoDB вместо JSON файла:

- `GET /api/exams` - получить все экзамены
- `GET /api/exams/{id}` - получить экзамен по ID
- `POST /api/exams` - создать новый экзамен
- `PUT /api/exams/{id}` - обновить экзамен
- `PATCH /api/exams/{id}/examiner` - обновить экзаменатора
- `DELETE /api/exams/{id}` - удалить экзамен

## Устранение неполадок

### Ошибка: "Class 'MongoDB\Client' not found"
- Убедитесь, что MongoDB PHP extension установлен и включен в `php.ini`
- Перезапустите Apache

### Ошибка: "Connection refused"
- Убедитесь, что MongoDB Server запущен
- Проверьте настройки в `php/configuration/conf.php`
- Попробуйте подключиться: `mongosh` или `mongo` в командной строке

### Ошибка: "Database connection failed"
- Проверьте логи ошибок PHP
- Убедитесь, что MongoDB доступен по указанному адресу и порту

## Резервное копирование

Для создания резервной копии базы данных MongoDB:

```bash
mongodump --db jalgratta_eksam --out /path/to/backup
```

Для восстановления:

```bash
mongorestore --db jalgratta_eksam /path/to/backup/jalgratta_eksam
```

