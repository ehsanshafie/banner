# Banner PM — Demo ماژول مدیریت پروژه، وظیفه و Todo

یک دموی کامل، production-grade ماژول مدیریت پروژه با پشتهٔ **Laravel 13**، **Livewire 4**،
**Tailwind CSS 4**، **DaisyUI 5** و **Alpine.js + SortableJS**، با طراحی بر اساس ترندهای
UI/UX سال ۲۰۲۶ (AI Agents as Interface، Invisible Interfaces، Transparency & Control،
Cognitive-Level Personalization).

## پشته فناوری

| لایه | فناوری |
|---|---|
| Backend | Laravel 13 (PHP 8.3+، JSON:API Resources، PHP Attributes) |
| UI | Livewire 4 (Single-File Components، **Islands**) |
| Styling | Tailwind CSS 4 (logical properties، container queries) + DaisyUI 5 |
| Interactions | Alpine.js + SortableJS (drag & drop با optimistic UI) |
| Auth/ACL | Spatie Laravel Permission + Laravel Policies |
| Testing | Pest 3 (feature + unit)، Laravel Pint، PHPStan (Larastan) |

## قابلیت‌ها

- **مدیریت پروژه** — CRUD کامل، مدیریت اعضا با نقش `owner` / `manager` / `member`، فیلتر بر اساس وضعیت.
- **تخته کانبان** — ستون‌های `todo / in_progress / review / done`:
  - کشیدن و رها کردن با **optimistic UI** (بدون refresh صفحه)
  - مرتب‌سازی درون ستون با فیلد `position` (هم‌زمان مجدد)
  - کارت‌های کامل: عنوان، برچسب اولویت، موعد مقرر (قرمز اگر تأخیر)، آواتار مسئول، تعداد نظرات، پیشرفت چک‌لیست
  - **page_size=25** با **cursor pagination** مستقل برای هر ستون
  - **WIP limits** اختیاری برای هر ستون
- **جزئیات وظیفه (drawer)** — ویرایش عنوان/توضیحات/اولویت/مسئول/موعد، مدیریت چک‌لیست، نظرات، ثبت زمان صرف‌شده.
- **Todo شخصی** — ایجاد مستقل و اتصال polymorphic به وظیفه یا پروژه.
- **داشبورد** — آمار پروژه، وظایف باز، تأخیرها، وظایف پیش‌رو.
- **یادآوری موعد** — Laravel Scheduler + Notification (۲۴ ساعت قبل).
- **حالت تاریک** کامل + **RTL** فارسی.
- **جستجوی معنایی** (semantic search) با لایه embedding قابل تعویض (pgvector در محیط production).
- **ورودی زبان طبیعی** — «فردا جلسه با تیم بازاریابی» → عنوان، موعد و اولویت به‌صورت خودکار استخراج می‌شود،
  با پیش‌نمایش کامل و هشدارهای شفاف (Transparency & Control).
- **Islands در Livewire 4** — هر ستون کانبان به‌صورت مستقل رندر و به‌روز می‌شود.

## ساختار کد

```
app/
├── Actions/            MoveTaskAction (ترتیب مجدد ستون‌ها در transaction)
├── Console/            Kernel (schedule) + Commands (reminders, embeddings reindex)
├── Data/Dto/           TaskIntent, KanbanMove (readonly DTOها)
├── Enums/              ProjectStatus, TaskStatus, TaskPriority, ProjectRole
├── Http/
│   ├── Controllers/    ProjectController, TaskController, TodoController, SearchController
│   ├── Requests/       Store/Update Task & Project، StoreCommentRequest (Form Request)
│   └── Resources/      TaskResource, ProjectResource (JSON:API)
├── Jobs/               RemindDueTasksJob, ReindexTaskEmbeddingJob (#[Tries] / #[Backoff])
├── Livewire/
│   ├── Kanban/Column.php           — ستون کانبان (island، cursor pagination)
│   ├── Projects/Index, Show.php    — لیست و نمای پروژه
│   ├── Tasks/TaskDetail.php        — دریچهٔ جزئیات
│   ├── Tasks/CreateTaskModal.php   — واردش زبان طبیعی
│   ├── Todos/Index.php             — تودوهای شخصی
│   ├── Dashboard/Index.php         — داشبورد
│   └── Toast.php                   — توست جهانی (شفافیت اقدامات سیستم)
├── Models/             Project, Task, Subtask, Todo, TaskComment, ProjectMember, TaskEmbedding, User
├── Policies/           ProjectPolicy, TaskPolicy, TodoPolicy
├── Notifications/      TaskDueSoonNotification
└── Support/
    ├── Nlp/TaskIntentParser.php    — استخراج intent از زبان طبیعی (تفسیر شفاف)
    └── Search/                     — TaskSearchService + EmbeddingGenerator

database/
├── factories/          User, Project, Task, Todo
├── migrations/         تمام migrationها با استاندارد Laravel 13
└── seeders/DatabaseSeeder.php       — دمو + مجوزهای Spatie

resources/
├── css/app.css         Tailwind 4 + DaisyUI 5 (موضوع PM، logical properties، RTL-ready)
├── js/app.js           Alpine.js + SortableJS plugin (kanbanDrag با $wire)
└── views/              layout، livewire/* (Single-File Components)

routes/                 web.php، api.php، auth.php، console.php
tests/                  Pest: feature + unit
```

## راه‌اندازی

```bash
composer install
npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite          # برای DB_CONNECTION=sqlite
php artisan migrate:fresh --seed
php artisan schedule:work               # یادآوری موعد (در محیط production: queue worker)
```

کاربران دمو: `alice@banner.test` / `bob@banner.test` / `carol@banner.test` — رمزعبور: `password`

صفحات: `/dashboard`، `/projects`، `/projects/{project}`، `/todos`

## تست و کیفیت کد

```bash
pest                # تست‌های feature و unit
./vendor/bin/pint   # فرمت‌سازی
./vendor/bin/phpstan analyse   # تحلیل استاتیک
```

## نکات معماری (ترندهای ۲۰۲۶)

- **AI Agents as Interface** — `CreateTaskModal` + `TaskIntentParser`: ورودی زبان طبیعی با پیش‌نمایش
  و هشدارهای قابل بررسی؛ هیچ استخراج غیرشفاف نداریم.
- **Transparency & Control** — توست جهانی اقدامات، پیش‌نمایش تفسیر NLP، نشان‌دهنده WIP و تأخیر.
- **Invisible Interfaces** — یادآوری‌ها، index‌گذاری semantic و همگام‌سازی ستون‌های خواهر در پس‌زمینه.
- **Zero UI flexion** — معاملات کانبان optimistic، بدون refresh، با انیمیشن ظریف و رعایت `prefers-reduced-motion`.
- **Accessibility** — ARIA labels، keyboard navigation، focus management، semantic roles در ستون‌ها.
