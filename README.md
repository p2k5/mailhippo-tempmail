# TempoMail — Временная почта с полной поддержкой отправки/приёма

Собственный сервис временной электронной почты, который умеет не только принимать, но и **отправлять** письма, прикреплять файлы, хранить историю.

## Возможности

- 📧 **Настоящие адреса** `@ваш-домен.ru` — регистрация за секунды
- 📤 **Отправка писем** — ответы на коды подтверждения, полноценная переписка
- 📎 **Вложения** — приём и отправка файлов до 2 МБ
- ⏱ **Автоочистка** — ящики удаляются через 10 дней неактивности, данные обновляются каждые 6 часов
- 🛡 **Приватность** — без телефона, без личных данных, без капчи
- 🌐 **Мультиязычный** — EN / RU / FA интерфейс
- 📱 **PWA** — работает как приложение на телефоне

## Быстрая установка (Ubuntu 24.04 + Apache + MySQL)

```bash
# 1. Клонируйте проект
cd /var/www/html
git clone https://github.com/yourusername/temposerv.git
cd temposerv

# 2. Настройте базу данных
mysql -u root -p
CREATE DATABASE temposerv;
CREATE USER 'temposerv'@'localhost' IDENTIFIED BY 'ваш_пароль';
GRANT ALL PRIVILEGES ON temposerv.* TO 'temposerv'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# 3. Конфигурация
cp includes/config.sample.php includes/config.php
# Отредактируйте config.php: DB_HOST, DB_NAME, DB_USER, DB_PASS, APP_DOMAIN, MAIL_DOMAIN, APP_URL

# 4. Права на запись
chown -R www-data:www-data storage state

# 5. Apache VirtualHost
# Настройте сайт на ваш домен (DocumentRoot: /var/www/html/temposerv)

# 6. Откройте в браузере и пройдите мастер установки
```

## Структура

```
temposerv/
├── index.html           # Главная страница (SPA)
├── admin/               # Админ-панель
├── api/                 # REST API endpoints
├── cron/                # Крон-задачи (очистка, IMAP polling)
├── includes/            # Ядро: БД, парсер писем, SMTP-клиент
├── pipe/                # Pipe-скрипт для catch-all почты
├── assets/              # JS, CSS, изображения
├── storage/             # Вложения (пишите веб-серверу)
├── state/               # Состояние крон-задач
└── config.sample.php    # Пример конфигурации
```

## Крон-задачи (добавить в crontab)

```bash
# Очистка неактивных аккаунтов — каждый день в 03:00
0 3 * * * /usr/bin/php /var/www/html/temposerv/cron/purge_inactive.php

# IMAP polling входящих писем — каждые 5 минут
*/5 * * * * /usr/bin/php /var/www/html/temposerv/cron/imap_poll.php

# Циклический сброс базы — каждые 6 часов
0 */6 * * * /usr/bin/php /var/www/html/temposerv/cron/reset_cycle.php
```

## Переменные конфигурации (config.php)

| Константа | Описание |
|-----------|----------|
| `DB_HOST` | Хост MySQL (обычно `localhost`) |
| `DB_NAME` | Имя базы данных |
| `DB_USER` | Пользователь БД |
| `DB_PASS` | Пароль БД |
| `APP_DOMAIN` | Ваш домен (например, `temp.mailhippo.ru`) |
| `MAIL_DOMAIN` | Домен для временных адресов (`mailhippo.ru`) |
| `APP_URL` | Полный URL (`https://temp.mailhippo.ru`) |
| `ADMIN_EMAIL` | Email администратора |
| `ADMIN_SEED_PASSWORD` | Пароль при первой установке — **обязательно смените** |
| `PEPPER` | Секрет для хешей — **сгенерируйте свой** |
| `CATCHALL_USER` / `CATCHALL_PASS` | Данные catch-all почтового ящика для IMAP |

## Лицензия

MIT — свободное использование, модификация и распространение с сохранением копирайта.

---

**Сделано для собственного использования.**