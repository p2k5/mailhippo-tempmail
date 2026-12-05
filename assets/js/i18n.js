/* ═══════════════════════════════════════════════════════════
   TEMPORARY MAIL — i18n engine (EN / FA / RU)
   Data attributes: data-i18n="key" (text), data-i18n-ph="key" (placeholder),
   data-i18n-title="key" (title attr)
   ═══════════════════════════════════════════════════════════ */
const I18N = {
en: {
  dir: 'ltr', name: 'English',
  /* meta */
  title: 'TempoMail — Disposable Email, Done Right',
  desc: 'Free temporary email with real send & receive, attachments, scheduled sending and automatic OTP code extraction. No spam, no phone number.',
  /* nav */
  nav_features: 'Features', nav_how: 'How it works', nav_pricing: 'Pricing', nav_guide: 'Self-host',
  nav_login: 'Sign in', nav_logout: 'Sign out',
  /* hero */
  hero_tag: '⚡ Burner email that actually works — send, receive, done',
  hero_l1: 'Your email,', hero_l2: 'on your terms', hero_l3: '— gone when you say so',
  hero_sub: 'No phone number. No personal data. Just a real <span class="mono">@mailhippo.ru</span> inbox in 10 seconds — receive verification codes, reply, attach files, and let the whole thing evaporate every 6 hours. Spammers never see your real address again.',
  hero_cta: 'Create free address', hero_cta2: 'Open my inbox',
  /* marquee */
  mq1: '⚡ <b>10-second</b> signup', mq2: '📥 Real <b>send &amp; receive</b>', mq3: '🔑 Automatic <b>OTP extraction</b>',
  mq4: '📎 Attachments up to <b>2MB</b>', mq5: '📱 Phone hand-off via <b>QR</b>', mq6: '⏳ Auto-wipe every <b>6 hours</b>',
  /* generator */
  gen_num: '⚡ GENERATOR', gen_h: 'Build your own address',
  gen_p: 'Type your favorite name (or roll the dice), pick the domain and register right here — the address is live the same second.',
  gen_ph: 'a name you like… e.g. ali_shop',
  gen_copy: 'Copy', gen_build: '⚡ Create this address',
  gen_hint: 'English letters, digits and <span class="mono">. _ -</span> only — at least 3 characters.',
  gen_pass: '🔑 Suggested password:', gen_newpass: '🎲 another one',
  /* features */
  f_num: '01 — WHY TEMPOMAIL', f_h1: 'A real mailbox,', f_h2: 'zero real commitment',
  f_p: 'Everything you expect from a mail service, with one huge difference: you never get spam, and everything can be wiped whenever you choose.',
  f1_t: 'Lightning signup', f1_p: 'Just a username and a password — no phone number, no captcha, no verification. The @mailhippo.ru address is yours instantly.',
  f2_t: 'Real receiving', f2_p: 'Any mail sent to your address lands in your inbox — including external senders like Gmail.',
  f3_t: 'Real sending', f3_p: 'Not receive-only: send email to any address with full subject and body.',
  f4_t: 'Attachments', f4_p: 'Send and receive files up to 2 MB each; download straight from the inbox.',
  f5_t: 'Automatic OTP', f5_p: 'Verification codes inside unread mail are detected automatically and shown in a big glowing card with a copy button.',
  f6_t: 'Scheduled sending', f6_p: 'Write now, choose when it leaves — with a live countdown to the send moment.',
  f7_t: 'QR & mobile', f7_p: 'Beam your address — or an instant login — to your phone with a QR code. No typing, no typos.',
  f8_t: 'Dark / Light', f8_p: 'The whole interface flips between neon-dark and minimal-light with one click, and remembers your choice.',
  f9_t: 'Premium $10', f9_p: 'Bigger inbox, more sends and 5 attachments per mail. Message support on Telegram to activate.',
  /* how */
  how_num: '02 — HOW IT WORKS', how_h: 'Signed up before you', how_h2: 'finished reading this',
  how1_t: 'Pick a name', how1_p: 'Anything you like — <span class="mono">ali</span>, <span class="mono">shop2026</span>, whatever. Your account is created with your own password.',
  how2_t: 'Your address is ready', how2_p: '<span class="mono">name@mailhippo.ru</span> is yours the same second. Sign up anywhere, spam-free.',
  how3_t: 'Send & receive', how3_p: 'Incoming mail appears in your inbox; reply and attach files — exactly like real email.',
  /* pricing */
  pr_num: '03 — PRICING', pr_h: 'Free forever is not a gimmick.', pr_h2: 'Premium is for the heavy hitters',
  free: 'Free', forever: '/forever', prem: 'Premium',
  q_send: 'Send {n} emails per 6h cycle', q_inbox: 'Keep {n} received emails', q_att: '{n} attachment per email (up to 2MB)', q_att5: '{n} attachments per email (2MB each)',
  free_send: 'Send 10 emails per 6h cycle', free_inbox: 'Keep 50 received emails', free_att: '1 attachment per email (up to 2MB)',
  free_all: 'All base features + OTP & QR', prem_all: 'Everything in Free',
  prem_send: 'Send 100 emails per 6h cycle', prem_inbox: 'Keep 500 received emails', prem_att: '5 attachments per email (2MB each)',
  prem_sup: 'Priority Telegram support', pr_start: 'Get started', pr_act: 'Activate via Telegram',
  /* guide */
  g_num: '04 — SELF-HOST', g_h: 'Run it on your own', g_h2: 'cPanel — in ~20 minutes',
  g_p: 'The whole project is free and open source. Follow the visual guide below — a database, a catch-all mailbox and four cron jobs are all it takes.',
  g_gh: '⭐ GitHub repo (star it!)', g_zip: '⬇️ Download source ZIP',
  gt1: 'Create database', gt2: 'Upload files', gt3: 'Configure & setup', gt4: 'Mailbox', gt5: 'Cron jobs',
  /* footer */
  ft_made: 'Crafted with ♥ by <a href="https://mailhippo.ru" target="_blank" rel="noopener">TempoMail</a> · <a href="https://github.com/yourusername/mailhippo" target="_blank" rel="noopener">GitHub</a>',
  /* auth modal */
  au_login: 'Sign in', au_reg: 'Quick sign-up',
  au_login_hint: 'Enter your inbox with email and password.', au_reg_hint: 'Pick a username; your TempoMail address is created here.',
  au_email: 'Email', au_pass: 'Password', au_user: 'Username (your address: user@mailhippo.ru)', au_newpass: 'New password (min 8 chars)',
  au_btn_login: 'Sign in', au_btn_reg: 'Create address →', au_err: 'Wrong email or password',
  /* ad modal */
  ad_t: '📣 Advertise on TempoMail', ad_p: 'Put your message in front of people who live in their inboxes.',
  ad_cta: '💬 Book a slot on Telegram', ad_close: 'Close',
  ad_soon: 'Coming soon',
  /* QR modal */
  qr_t: '📱 Scan with your phone', qr_p: 'Scan with the phone camera to INSTANTLY open your inbox on mobile — one scan, logged in.',
  /* app */
  ap_refresh: '↻ Refresh', ap_new: '✏️ New email', ap_logout: 'Sign out', ap_admin: 'Admin panel',
  ap_qr: '📱 QR login', ap_auto: '⚡ Auto-refresh: off', ap_auto_on: '⚡ Auto-refresh: on', ap_sound: '🔔 Sound: on', ap_sound_off: '🔔 Sound: off',
  ap_cycle: '⏳ Cycle ends in:', ap_req: '🎁 Request resources', ap_reqs: '🎁 My requests',
  tab_inbox: '📥 Inbox', tab_sent: '📤 Sent', tab_sched: '⏰ Scheduled',
  fl_all: 'All', fl_fav: '⭐ Starred', fl_unread: '🔵 Unread', fl_att: '📎 Has files',
  otp_meta: '🔑 Verification code detected', otp_copy: '📋 Copy code',
  empty_inbox: 'Your inbox is empty.<br>Waiting for the first mail…', empty_sent: 'Nothing sent yet.',
  empty_pick: 'No email selected.<br>Open one from the list, or hit “New email”.',
  rd_from: 'From', rd_to: 'To', rd_time: 'Time', rd_body: 'No body', rd_reply: '↩ Reply', rd_eml: '📤 EML', rd_del: '🗑 Delete',
  cp_t: '✏️ New email', cp_to: 'To (recipient)', cp_subj: 'Subject', cp_body: 'Body',
  cp_att: 'Attachments (optional)', cp_drop: '📎 Drag files here, or click to browse',
  cp_sched: '⏰ Scheduled sending', cp_schedon: 'on/off',
  cp_schedatt: '📎 Optional attachment (max 1 MB)', cp_schednote: 'Time is interpreted as Tehran local time.',
  cp_cancel: 'Cancel', cp_identity: '🎭 Random identity', cp_send: 'Send ✦', cp_schedbtn: '⏰ Schedule',
  cp_sending: 'Sending…',
  t_copied: 'Copied ✓', t_sent: 'Sent to {to} ✦', t_left: ' ({n} left)', t_deleted: 'Deleted', t_delq: 'Delete this email?',
  t_otp_copied: 'Code copied ✓',
  /* requests modal */
  rq_t: '🎁 Request more resources', rq_p: 'Need a bigger limit? Tell the team why — reasonable requests from active users get upgraded for FREE.',
  rq_kind: 'What do you want to increase?', rq_send: 'More outgoing emails per cycle', rq_inbox: 'Longer inbox retention',
  rq_att: 'More attachments per email', rq_prem: 'Premium (everything at once)',
  rq_amount: 'How much do you need?', rq_reason: 'Why do you need it? (the better the reason, the faster the approval)',
  rq_submit: 'Send request', rq_hist: 'My previous requests',
  rq_pending: 'pending', rq_approved: 'approved ✓', rq_rejected: 'rejected',
  /* misc */
  err_generic: 'Something went wrong — try again',
  loading: 'Loading…',
  /* v6.1: logo, pricing, ads, guide, badges, quotas, placeholders */
  ft_tele: 'Telegram: @yoursupport',
  ft_phone: '+98 999 996 0295',
  logo: 'TempoMail<em>.</em>',
  per_month: '/mo',
  ad1_t: '📣 Your ad here', ad1_s: '970×90 or responsive banner — click for rates and booking',
  ad2_t: '📣 Your ad here', ad2_s: '970×250 banner — click and book it today',
  ad3_t: '📣 Your ad here', ad3_s: '728×90 — right in front of active inbox users',
  ad4_t: '📣 Your ad here', ad4_s: 'Footer — the last thing they see, the first they remember',
  adf1: '🎯 Targeted reach of active email users', adf2: '📐 Responsive banner or text + icon',
  adf3: '📅 Flexible window: weekly / monthly', adf4: '📊 Click report (soon)',
  g_docs: '📖 Full documentation', g_telegram: '💬 Questions? Telegram',
  badge_inf: '∞ unlimited', badge_prem: 'Premium', badge_free: 'Free',
  quota_inf: 'Sends <b>∞</b> · files up to <b>{mb}MB</b>',
  quota_line: 'Sends <b>{used}/{limit}</b> this cycle · files up to <b>{mb}MB</b>',
  ph_subj: 'Hi…', ph_body: 'Write…', dice_title: 'Random name',
  g1_t: 'Open cPanel → MySQL® Databases',
  g1_p: 'From the cPanel dashboard, under <code>Databases</code>, open <code>MySQL® Databases</code>. We create the database and its user here.',
  g2_t: 'Create a database',
  g2_p: 'In <code>New Database</code> type a name like <code>tempmail</code> and hit <code>Create Database</code>. The full name usually gets your hosting username prefix, like <code>user_tempmail</code> — note that full name down.',
  g3_t: 'Database user + full privileges',
  g3_p: 'Further down the same page, create a <code>MySQL User</code> with a strong password, then in <code>Add User To Database</code> connect the user to the database and tick <code>ALL PRIVILEGES</code> on the next screen.',
  g4_t: 'Download the source',
  g4_p: 'On the GitHub repo click the green <code>Code</code> button → <code>Download ZIP</code> (or git clone). Extract the ZIP on your machine.',
  g5_t: 'File Manager → subdomain folder',
  g5_p: 'Open <code>File Manager</code> in cPanel. If you have no subdomain yet, create one first under <code>Subdomains</code> (like <code>temp.yoursite.com</code>), then upload the source into that subdomain\u2019s folder (usually <code>public_html/temp</code>) — don\u2019t forget <code>Extract</code>.',
  g6_t: 'The final structure looks like this',
  g6_p: 'That means <code>index.html</code> and the <code>api</code>, <code>includes</code>, <code>cron</code>, <code>pipe</code> folders sit directly inside the subdomain folder. <code>storage</code> and <code>state</code> are created automatically.',
  g7_t: 'Create the config file',
  g7_p: 'In the <code>includes</code> folder make a copy of <code>config.sample.php</code> named <code>config.php</code> and open it for editing.',
  g8_t: 'Fill in the values',
  g8_p: 'Database credentials (the <code>user_tempmail</code> name and its password), your mail domain, and the seed admin details. Every constant has an inline comment.',
  g9_t: 'Open setup.php once, then delete it',
  g9_p: 'Open <code>https://temp.yoursite.com/setup.php</code> in the browser — the database tables and the seed admin account are created. After the success message, delete this file from File Manager (security!).',
  g10_t: 'Create a catch-all mailbox',
  g10_p: 'In cPanel <code>Email Accounts</code> → <code>Create</code>, make a mailbox on your mail domain (like <code>tempmail@yoursite.com</code>) and note its password for the config.',
  g11_t: 'Set the Default Address',
  g11_p: 'In <code>Default Address</code> choose <code>Forward to Email Address</code> and enter that catch-all mailbox. Now any mail to any name on your domain flows into that one mailbox.',
  g12_t: 'Domain MX record',
  g12_p: 'If your domain already receives mail on this host, MX is already set. If its email lives elsewhere, point the domain\u2019s MX record in <code>Zone Editor</code> back to this host so the mail arrives.',
  g13_t: 'Open Cron Jobs',
  g13_p: 'In cPanel go to <code>Advanced → Cron Jobs</code>. Add the four jobs below with <code>Add New Cron Job</code> (replace the folder path with your own).',
  g14_t: 'Add these four cron jobs',
  g14_p: 'The first pulls mail over IMAP every minute, the second sends scheduled mail, the third wipes everything every 6 hours, and the last purges inactive accounts at night.',
  g15_t: 'Done! 🎉',
  g15_p: 'Sign in with the seed admin, change its password in the admin panel, tune the quotas to taste and enjoy. Stuck? Open a GitHub Issue or message support on Telegram.',
},,
ru: {
  dir: 'ltr', name: 'Русский',
  title: 'TempoMail — одноразовая почта, сделанная как надо',
  desc: 'Бесплатная временная почта с реальной отправкой и приёмом, вложениями, отложенной отправкой и автоизвлечением OTP-кодов. Без спама и номера телефона.',
  nav_features: 'Возможности', nav_how: 'Как работает', nav_pricing: 'Тарифы', nav_guide: 'Свой хостинг',
  nav_login: 'Войти', nav_logout: 'Выйти',
  hero_tag: '⚡ Одноразовая почта, которая реально работает — отправляй, получай, всё',
  hero_l1: 'Ваша почта —', hero_l2: 'ваши правила', hero_l3: '— исчезнет по вашему слову',
  hero_sub: 'Без номера телефона. Без личных данных. Настоящий ящик <span class="mono">@mailhippo.ru</span> за 10 секунд — получайте коды подтверждения, отвечайте, отправляйте файлы, и всё это испаряется каждые 6 часов. Спамеры больше никогда не увидят ваш настоящий адрес.',
  hero_cta: 'Создать адрес бесплатно', hero_cta2: 'Открыть мой ящик',
  mq1: '⚡ Регистрация за <b>10 секунд</b>', mq2: '📥 Реальная <b>отправка и приём</b>', mq3: '🔑 Автоизвлечение <b>OTP-кодов</b>',
  mq4: '📎 Вложения до <b>2 МБ</b>', mq5: '📱 Передача на телефон по <b>QR</b>', mq6: '⏳ Автоочистка каждые <b>6 часов</b>',
  gen_num: '⚡ GENERATOR', gen_h: 'Соберите свой адрес',
  gen_p: 'Введите любимое имя (или бросьте кубик), выберите домен и зарегистрируйтесь прямо здесь — адрес живой с этой секунды.',
  gen_ph: 'любое имя… например ali_shop',
  gen_copy: 'Копировать', gen_build: '⚡ Создать этот адрес',
  gen_hint: 'Только латиница, цифры и <span class="mono">. _ -</span> — минимум 3 символа.',
  gen_pass: '🔑 Предлагаемый пароль:', gen_newpass: '🎲 другой',
  f_num: '01 — ПОЧЕМУ TEMPOMAIL', f_h1: 'Настоящий ящик', f_h2: 'без настоящих обязательств',
  f_p: 'Всё, что вы ждёте от почтового сервиса, с одним огромным отличием: спама не будет никогда, а стереть всё можно в любой момент.',
  f1_t: 'Молниеносная регистрация', f1_p: 'Только логин и пароль — без телефона, капчи и подтверждений. Адрес @mailhippo.ru ваш мгновенно.',
  f2_t: 'Реальный приём', f2_p: 'Любое письмо на ваш адрес попадает в ящик — включая внешних отправителей вроде Gmail.',
  f3_t: 'Реальная отправка', f3_p: 'Не только приём: отправляйте письма на любой адрес с темой и текстом.',
  f4_t: 'Вложения', f4_p: 'Отправка и приём файлов до 2 МБ; скачивание прямо из ящика.',
  f5_t: 'Автоизвлечение OTP', f5_p: 'Коды подтверждения из непрочитанных писем находятся автоматически и показываются большой светящейся карточкой с кнопкой копирования.',
  f6_t: 'Отложенная отправка', f6_p: 'Напишите сейчас, выберите время отправки — с живым обратным отсчётом.',
  f7_t: 'QR и мобильный', f7_p: 'Передайте адрес — или мгновенный вход — на телефон по QR. Без ввода, без опечаток.',
  f8_t: 'Тёмная / Светлая', f8_p: 'Весь интерфейс переключается между неоновой тёмной и минималистичной светлой темой одним кликом — и запоминает выбор.',
  f9_t: 'Премиум $10', f9_p: 'Больше места, больше писем и 5 вложений на письмо. Напишите в Telegram для активации.',
  how_num: '02 — КАК ЭТО РАБОТАЕТ', how_h: 'Вы зарегистрируетесь раньше,', how_h2: ' чем дочитаете это',
  how1_t: 'Выберите имя', how1_p: 'Любое — <span class="mono">ali</span>, <span class="mono">shop2026</span>, что угодно. Аккаунт создаётся с вашим паролем.',
  how2_t: 'Адрес готов', how2_p: '<span class="mono">имя@mailhippo.ru</span> ваш с этой же секунды. Регистрируйтесь где угодно без спама.',
  how3_t: 'Отправляйте и получайте', how3_p: 'Входящие появляются в ящике; отвечайте и прикрепляйте файлы — как в настоящей почте.',
  pr_num: '03 — ТАРИФЫ', pr_h: '«Бесплатно навсегда» — не уловка.', pr_h2: 'Премиум — для тех, кому нужно больше',
  free: 'Бесплатно', forever: '/навсегда', prem: 'Премиум',
  q_send: '{n} писем за 6-часовой цикл', q_inbox: 'Хранение {n} входящих', q_att: '{n} вложение на письмо (до 2 МБ)', q_att5: '{n} вложений на письмо (по 2 МБ)',
  free_send: '10 писем за 6-часовой цикл', free_inbox: 'Хранение 50 входящих', free_att: '1 вложение на письмо (до 2 МБ)',
  free_all: 'Все базовые функции + OTP и QR', prem_all: 'Всё из Бесплатного',
  prem_send: '100 писем за 6-часовой цикл', prem_inbox: 'Хранение 500 входящих', prem_att: '5 вложений на письмо (по 2 МБ)',
  prem_sup: 'Приоритетная поддержка в Telegram', pr_start: 'Начать', pr_act: 'Активировать в Telegram',
  g_num: '04 — SELF-HOST', g_h: 'Запустите на своём', g_h2: 'cPanel — примерно за 20 минут',
  g_p: 'Весь проект бесплатный и открытый. Следуйте визуальному гайду — нужны лишь база данных, catch-all ящик и четыре cron-задания.',
  g_gh: '⭐ Репозиторий GitHub (поставьте звезду!)', g_zip: '⬇️ Скачать исходники ZIP',
  gt1: 'Создать базу', gt2: 'Загрузить файлы', gt3: 'Конфигурация', gt4: 'Почтовый ящик', gt5: 'Cron-задания',
  ft_made: 'Сделано с ♥ командой <a href="https://mailhippo.ru" target="_blank" rel="noopener">TempoMail</a> · <a href="https://github.com/yourusername/mailhippo" target="_blank" rel="noopener">GitHub</a>',
  au_login: 'Вход', au_reg: 'Быстрая регистрация',
  au_login_hint: 'Войдите в ящик по email и паролю.', au_reg_hint: 'Выберите логин; адрес TempoMail создастся здесь же.',
  au_email: 'Email', au_pass: 'Пароль', au_user: 'Логин (ваш адрес: user@mailhippo.ru)', au_newpass: 'Пароль (мин. 8 символов)',
  au_btn_login: 'Войти', au_btn_reg: 'Создать адрес →', au_err: 'Неверный email или пароль',
  ad_t: '📣 Реклама на TempoMail', ad_p: 'Покажите ваше сообщение людям, которые живут в своей почте.',
  ad_cta: '💬 Забронировать в Telegram', ad_close: 'Закрыть',
  ad_soon: 'Скоро',
  qr_t: '📱 Отсканируйте телефоном', qr_p: 'Отсканируйте камерой — ящик мгновенно откроется на телефоне: одно сканирование, и вы внутри.',
  ap_refresh: '↻ Обновить', ap_new: '✏️ Новое письмо', ap_logout: 'Выйти', ap_admin: 'Панель админа',
  ap_qr: '📱 QR-вход', ap_auto: '⚡ Автообновление: выкл', ap_auto_on: '⚡ Автообновление: вкл', ap_sound: '🔔 Звук: вкл', ap_sound_off: '🔔 Звук: выкл',
  ap_cycle: '⏳ До конца цикла:', ap_req: '🎁 Запросить ресурсы', ap_reqs: '🎁 Мои запросы',
  tab_inbox: '📥 Входящие', tab_sent: '📤 Отправленные', tab_sched: '⏰ Отложенные',
  fl_all: 'Все', fl_fav: '⭐ Избранные', fl_unread: '🔵 Непрочитанные', fl_att: '📎 С файлами',
  otp_meta: '🔑 Найден код подтверждения', otp_copy: '📋 Копировать код',
  empty_inbox: 'Ящик пуст.<br>Ждём первое письмо…', empty_sent: 'Пока ничего не отправлено.',
  empty_pick: 'Письмо не выбрано.<br>Откройте одно из списка или нажмите «Новое письмо».',
  rd_from: 'От', rd_to: 'Кому', rd_time: 'Время', rd_body: '(нет текста)', rd_reply: '↩ Ответить', rd_eml: '📤 EML', rd_del: '🗑 Удалить',
  cp_t: '✏️ Новое письмо', cp_to: 'Кому (получатель)', cp_subj: 'Тема', cp_body: 'Текст',
  cp_att: 'Вложения (необязательно)', cp_drop: '📎 Перетащите файлы сюда или нажмите',
  cp_sched: '⏰ Отложенная отправка', cp_schedon: 'вкл/выкл',
  cp_schedatt: '📎 Вложение (макс. 1 МБ)', cp_schednote: 'Время трактуется по Тегерану.',
  cp_cancel: 'Отмена', cp_identity: '🎭 Случайная личность', cp_send: 'Отправить ✦', cp_schedbtn: '⏰ Запланировать',
  cp_sending: 'Отправка…',
  t_copied: 'Скопировано ✓', t_sent: 'Отправлено {to} ✦', t_left: ' (осталось: {n})', t_deleted: 'Удалено', t_delq: 'Удалить это письмо?',
  t_otp_copied: 'Код скопирован ✓',
  rq_t: '🎁 Запросить больше ресурсов', rq_p: 'Нужны большие лимиты? Расскажите зачем — разумные запросы от активных пользователей апгрейдятся БЕСПЛАТНО.',
  rq_kind: 'Что увеличить?', rq_send: 'Больше исходящих за цикл', rq_inbox: 'Дольше хранить входящие',
  rq_att: 'Больше вложений на письмо', rq_prem: 'Премиум (всё сразу)',
  rq_amount: 'Сколько вам нужно?', rq_reason: 'Зачем вам это? (чем лучше причина — тем быстрее одобрение)',
  rq_submit: 'Отправить запрос', rq_hist: 'Мои предыдущие запросы',
  rq_pending: 'в ожидании', rq_approved: 'одобрен ✓', rq_rejected: 'отклонён',
  err_generic: 'Что-то пошло не так — попробуйте ещё раз',
  loading: 'Загрузка…',
  ft_tele: 'Telegram: @yoursupport',
  ft_phone: '+98 999 996 0295',
  logo: 'TempoMail<em>.</em>',
  per_month: '/мес',
  ad1_t: '📣 Рекламное место — ваше', ad1_s: 'Баннер 970×90 или адаптивный — нажмите, чтобы узнать тарифы',
  ad2_t: '📣 Рекламное место — ваше', ad2_s: 'Баннер 970×250 — нажмите и забронируйте сегодня',
  ad3_t: '📣 Рекламное место — ваше', ad3_s: 'Формат 728×90 — прямо перед активными пользователями',
  ad4_t: '📣 Рекламное место — ваше', ad4_s: 'Футер — последнее, что видят, и первое, что запоминают',
  adf1: '🎯 Точный охват активных пользователей', adf2: '📐 Адаптивный баннер или текст + иконка',
  adf3: '📅 Гибкие сроки: неделя / месяц', adf4: '📊 Отчёт по кликам (скоро)',
  g_docs: '📖 Полная документация', g_telegram: '💬 Вопросы? Telegram',
  badge_inf: '∞ безлимит', badge_prem: 'Премиум', badge_free: 'Бесплатно',
  quota_inf: 'Отправки <b>∞</b> · файлы до <b>{mb}МБ</b>',
  quota_line: 'Отправки <b>{used}/{limit}</b> за цикл · файлы до <b>{mb}МБ</b>',
  ph_subj: 'Привет…', ph_body: 'Напишите…', dice_title: 'Случайное имя',
  g1_t: 'Откройте cPanel → MySQL® Databases',
  g1_p: 'На панели cPanel, в разделе <code>Databases</code>, откройте <code>MySQL® Databases</code>. Здесь мы создадим базу и её пользователя.',
  g2_t: 'Создайте базу данных',
  g2_p: 'В поле <code>New Database</code> введите имя вроде <code>tempmail</code> и нажмите <code>Create Database</code>. Полное имя обычно получает префикс логина хостинга, например <code>user_tempmail</code> — запишите именно полное имя.',
  g3_t: 'Пользователь БД + все права',
  g3_p: 'Ниже на той же странице создайте <code>MySQL User</code> с надёжным паролем, затем в <code>Add User To Database</code> подключите пользователя к базе и отметьте <code>ALL PRIVILEGES</code> на следующем экране.',
  g4_t: 'Скачайте исходники',
  g4_p: 'В репозитории GitHub нажмите зелёную кнопку <code>Code</code> → <code>Download ZIP</code> (или сделайте git clone). Распакуйте ZIP на своём компьютере.',
  g5_t: 'File Manager → папка поддомена',
  g5_p: 'Откройте <code>File Manager</code> в cPanel. Если поддомена ещё нет, создайте его в разделе <code>Subdomains</code> (например <code>temp.yoursite.com</code>), затем загрузите исходники в папку поддомена (обычно <code>public_html/temp</code>) — не забудьте <code>Extract</code>.',
  g6_t: 'Итоговая структура выглядит так',
  g6_p: 'То есть <code>index.html</code> и папки <code>api</code>, <code>includes</code>, <code>cron</code>, <code>pipe</code> лежат прямо в папке поддомена. Папки <code>storage</code> и <code>state</code> создаются автоматически.',
  g7_t: 'Создайте файл конфигурации',
  g7_p: 'В папке <code>includes</code> сделайте копию <code>config.sample.php</code> с именем <code>config.php</code> и откройте для редактирования.',
  g8_t: 'Заполните значения',
  g8_p: 'Данные базы (то самое <code>user_tempmail</code> и пароль), почтовый домен и данные seed-админа. У каждой константы есть подсказка в комментарии.',
  g9_t: 'Откройте setup.php один раз и удалите',
  g9_p: 'Откройте <code>https://temp.yoursite.com/setup.php</code> в браузере — создаются таблицы базы и seed-админ. После сообщения об успехе удалите этот файл из File Manager (безопасность!).',
  g10_t: 'Создайте catch-all ящик',
  g10_p: 'В cPanel <code>Email Accounts</code> → <code>Create</code> создайте ящик на почтовом домене (например <code>tempmail@yoursite.com</code>) и запишите его пароль для конфига.',
  g11_t: 'Настройте Default Address',
  g11_p: 'В <code>Default Address</code> выберите <code>Forward to Email Address</code> и укажите этот catch-all ящик. Теперь любое письмо на любое имя домена стекает в этот ящик.',
  g12_t: 'MX-запись домена',
  g12_p: 'Если домен уже принимает почту на этом хостинге, MX настроен автоматически. Если почта домена живёт в другом месте, верните MX-запись домена в <code>Zone Editor</code> на этот хост, чтобы письма приходили.',
  g13_t: 'Откройте Cron Jobs',
  g13_p: 'В cPanel зайдите в <code>Advanced → Cron Jobs</code>. Добавьте четыре задания ниже через <code>Add New Cron Job</code> (замените путь на свой).',
  g14_t: 'Добавьте эти четыре задания',
  g14_p: 'Первое забирает почту по IMAP каждую минуту, второе отправляет отложенные письма, третье стирает всё каждые 6 часов, последнее ночью чистит неактивные аккаунты.',
  g15_t: 'Готово! 🎉',
  g15_p: 'Войдите с seed-админом, смените пароль в панели, настройте квоты по вкусу и пользуйтесь. Что-то не так? Откройте Issue на GitHub или напишите в Telegram.',
},
};

/* ── language engine ── */
let LANG = 'ru';
const t = (k, vars) => {
  let s = (I18N[LANG] && I18N[LANG][k]) ?? I18N.en[k] ?? k;
  if (vars) for (const [k2, v] of Object.entries(vars)) s = s.replaceAll('{' + k2 + '}', v);
  return s;
};

function applyI18n() {
  const dict = I18N[LANG];
  document.documentElement.lang = LANG;
  document.documentElement.dir = dict.dir;
  document.title = dict.title;
  const md = document.querySelector('meta[name="description"]');
  if (md) md.setAttribute('content', dict.desc);
  document.querySelectorAll('[data-i18n]').forEach(el => { el.innerHTML = dict[el.dataset.i18n] ?? el.innerHTML; });
  document.querySelectorAll('[data-i18n-ph]').forEach(el => { el.placeholder = dict[el.dataset.i18nPh] ?? el.placeholder; });
  document.querySelectorAll('[data-i18n-title]').forEach(el => { el.title = dict[el.dataset.i18nTitle] ?? el.title; });
  // re-render dynamic areas that hold translated strings
  if (typeof renderList === 'function' && typeof window.CACHE_OBJ !== 'undefined' && window.CACHE_OBJ && window.MAIL_TAB_NOW !== 'sched') renderList(window.CACHE_OBJ.list || []);
  if (typeof updateLangButtons === 'function') updateLangButtons();
}

function setLang(l, save) {
  if (!I18N[l]) l = 'ru';
  LANG = l;
  try { localStorage.setItem('tm_lang', l); } catch(e) {}
  if (save !== false) {
    // persist on the server session (and account when logged in)
    fetch('/api/lang.php', {method:'POST', credentials:'same-origin',
      headers:{'Content-Type':'application/json'}, body: JSON.stringify({lang: l})}).catch(()=>{});
  }
  applyI18n();
  // re-apply live quota texts after the language swap (public landing)
  try { if (typeof applyPublicQuotas === 'function') applyPublicQuotas(); } catch(e) {}
}

function initLang() {
  let l = null;
  try { l = localStorage.getItem('tm_lang'); } catch(e) {}
  // QR login token in URL? handled in boot — language comes after login
  setLang(I18N[l] ? l : 'ru', false);
}
