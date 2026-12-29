import Alpine from 'alpinejs';
import Sortable from 'sortablejs';

/* ------------------------------------------------------------------ */
/* Mock data (demo — no backend, no DB)                                */
/* ------------------------------------------------------------------ */

const USERS = {
    alice: { id: 'u1', name: 'الیس رضایی' },
    bob: { id: 'u2', name: 'بابک احمدی' },
    carol: { id: 'u3', name: 'کارول ممزی' },
};

const uid = (prefix = 'id') => `${prefix}-${Math.random().toString(36).slice(2, 9)}`;

const dayOffset = (n) => {
    const d = new Date();
    d.setDate(d.getDate() + n);
    return d;
};

const formatDate = (d) =>
    d ? `${d.getFullYear()}/${String(d.getMonth() + 1).padStart(2, '0')}/${String(d.getDate()).padStart(2, '0')}` : '—';
const formatDateTime = (d) => formatDate(d) + ` ${String(d.getHours()).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')}`;
const isOverdue = (d, status) => d && status !== 'done' && d < new Date(new Date().toDateString());

const PRIORITY_BADGE = {
    critical: 'badge badge-error badge-sm',
    high: 'badge badge-warning badge-sm',
    medium: 'badge badge-ghost badge-sm',
    low: 'badge badge-ghost badge-sm text-base-content/60',
};
const PRIORITY_LABEL = { critical: 'فوق‌أولویت', high: 'بالا', medium: 'متوسط', low: 'کم' };
const STATUS_LABEL = { todo: 'هموندی', in_progress: 'در جریان', review: 'بررسی', done: 'تکمیل‌شده' };
const PROJECT_STATUS = {
    planning: { label: 'برنامه‌ریزی', cls: 'badge badge-ghost' },
    active: { label: 'در جریان', cls: 'badge badge-primary' },
    completed: { label: 'تکمیل‌شده', cls: 'badge badge-success' },
    cancelled: { label: 'تعطیل‌شده', cls: 'badge badge-ghost text-base-content/40' },
};
const WIP_LIMITS = { todo: 0, in_progress: 3, review: 2, done: 0 };

const mockState = () => ({
    projects: [
        { id: 'p1', name: 'پلتفرم انه‌رن', description: 'طراحی و توسعه پلتفرم انه‌رن نسل جدید با تمرکز بر سرعت و تجربه کاربری.', status: 'active', start: dayOffset(-60), due: dayOffset(60) },
        { id: 'p2', name: 'وکالت مارکتینگ', description: 'واحد بازاریابی و تبلیغات — برنامه فصلی چیست.', status: 'planning', start: dayOffset(0), due: dayOffset(120) },
    ],
    tasks: [
        { id: 't1', projectId: 'p1', title: 'طراحی صفحات اصلی', description: 'طراحی لمیان و صفحات اصلی با design system جدید.', status: 'in_progress', priority: 'high', assignee: 'u1', due: dayOffset(2), position: 0, estimated: 5, actual: 2.5, completedAt: null,
            subtasks: [{ id: 's1', title: 'تجزیه الگو', done: true }, { id: 's2', title: 'تهیه mockup', done: true }, { id: 's3', title: 'بررسی نهایی', done: false }],
            comments: [{ id: 'c1', user: 'u1', body: 'پیشرفت خوبی داریم؛ تحت نظر دارم.', at: dayOffset(-1) }] },
        { id: 't2', projectId: 'p1', title: 'اجرای API پروژه', description: 'اجرای REST API با JSON:API و اعتبارسنجی در سطح Form Request.', status: 'todo', priority: 'critical', assignee: 'u2', due: dayOffset(1), position: 0, estimated: 12, actual: 0, completedAt: null, subtasks: [], comments: [] },
        { id: 't3', projectId: 'p1', title: 'بررسی امنیت', description: 'پشتیبانی امنیتی: XSS، CSRF و authorization policies.', status: 'review', priority: 'high', assignee: 'u3', due: dayOffset(3), position: 0, estimated: 4, actual: 1.5, completedAt: null,
            subtasks: [{ id: 's4', title: 'گذاره‌بندی نواقص', done: true }], comments: [] },
        { id: 't4', projectId: 'p1', title: 'تدوین مستندات', description: 'تدوین مستندات فنی و دستیار توسعه.', status: 'todo', priority: 'low', assignee: null, due: dayOffset(6), position: 1, estimated: 3, actual: 0, completedAt: null, subtasks: [], comments: [] },
        { id: 't5', projectId: 'p1', title: 'اتصال تسویه‌حساب', description: 'اتصال درگاه پرداخت و روال تسویه‌حساب.', status: 'done', priority: 'medium', assignee: 'u2', due: dayOffset(-3), position: 0, estimated: 8, actual: 8, completedAt: dayOffset(-2),
            subtasks: [{ id: 's5', title: 'آزمون environments', done: true }], comments: [] },
        { id: 't6', projectId: 'p1', title: 'جلسه تیم بازاریابی', description: '', status: 'todo', priority: 'high', assignee: 'u1', due: dayOffset(1), position: 2, estimated: 1, actual: 0, completedAt: null, subtasks: [], comments: [] },
    ],
    todos: [
        { id: 'td1', title: 'تمرین والج‌بوک Livewire 4', done: false, due: dayOffset(2) },
        { id: 'td2', title: 'پیگیری با مدیر پروژه', done: true, due: null },
        { id: 'td3', title: 'ارائه نهایی طراحی', done: false, due: dayOffset(-1) },
    ],
    user: USERS.alice,
});

/* ------------------------------------------------------------------ */
/* Natural-language intent parser (mirrors app/Support/Nlp)           */
/* ------------------------------------------------------------------ */

const RELATIVE_DAYS = { 'امروز': 0, 'فردا': 1, 'دیروز': -1, 'پس‌ازفردا': 2 };
const PRIORITY_KEYWORDS = [
    ['critical', ['فوق‌أولویت', 'فوق اولویت', 'critical', 'عاجل', 'فوری']],
    ['high', ['بالا', 'high', 'اهم', 'اهمیت']],
    ['low', ['کم', 'low']],
];

function parseIntent(text) {
    const warnings = [];
    let title = text;
    let due = null;

    title = title.replace(/^((فردا|امروز|دیروز|پس‌ازفردا)\s*)/u, '');
    title = title.replace(/^((الان|حالا|ساعت)\s*)/u, '');
    title = title.replace(/\s+/u, ' ').trim();
    if (title === '') title = text;

    const iso = text.match(/\b(\d{4})-(\d{1,2})-(\d{1,2})\b/);
    if (iso) {
        due = new Date(`${iso[1]}-${String(iso[2]).padStart(2, '0')}-${String(iso[3]).padStart(2, '0')}`);
    }

    let priority = null;
    const lower = text.toLowerCase();
    for (const [p, keywords] of PRIORITY_KEYWORDS) {
        if (keywords.some((k) => lower.includes(k))) { priority = p; break; }
    }
    if (!due) {
        for (const [kw, offset] of Object.entries(RELATIVE_DAYS)) {
            if (lower.includes(kw)) { due = dayOffset(offset); break; }
        }
    }

    return { title, due, priority, warnings };
}

/* ------------------------------------------------------------------ */
/* icons                                                              */
/* ------------------------------------------------------------------ */

const ICONS = {
    dash: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
    projects: 'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2zM3 7V5a2 2 0 012-2h14a2 2 0 012 2v2M8 13a2 2 0 100 4 2 2 0 000-4z',
    todos: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
    cal: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
    chat: 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4-.8L3 20l1.3-3.9A7.96 7.96 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
    trash: 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3',
    close: 'M6 18L18 6M6 6l12 12',
    plus: 'M12 4v16m8-8H4',
    moon: 'M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z',
    back: 'M10 19l-7-7m0 0l7-7m-7 7h18',
};

const svg = (path, cls = 'w-5 h-5') =>
    `<svg class="${cls}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${path}" /></svg>`;

/* ------------------------------------------------------------------ */
/* Alpine store                                                        */
/* ------------------------------------------------------------------ */

Alpine.data('pm', () => ({
    state: mockState(),
    view: 'dashboard',
    currentProjectId: 'p1',

    projectSearch: '',
    projectStatusFilter: null,
    todoSearch: '',
    _todoTitle: '',

    showProjectModal: false,
    newProject: { name: '', description: '', due: '' },
    nlInput: '',
    nlIntent: null,
    showNlModal: false,

    openTaskId: null,
    taskDraft: null,
    newSubtaskTitle: '',
    commentBody: '',
    timeEntry: '',

    toast: { message: null, type: null, visible: false },

    /* derived */
    get currentProject() { return this.state.projects.find((p) => p.id === this.currentProjectId); },
    get boardColumns() {
        return ['todo', 'in_progress', 'review', 'done'].map((status) => ({
            status,
            label: STATUS_LABEL[status],
            tasks: this.state.tasks
                .filter((t) => t.projectId === this.currentProjectId && t.status === status)
                .sort((a, b) => a.position - b.position),
        }));
    },
    filteredProjects() {
        return this.state.projects.filter((p) => {
            const okStatus = !this.projectStatusFilter || p.status === this.projectStatusFilter;
            const q = this.projectSearch.trim();
            const okSearch = !q || p.name.includes(q) || (p.description || '').includes(q);
            return okStatus && okSearch;
        });
    },
    filteredTodos() {
        const q = this.todoSearch.trim();
        return this.state.todos.filter((t) => !q || t.title.includes(q));
    },
    dashboardStats() {
        const tasks = this.state.tasks.filter((t) => t.projectId === this.currentProjectId);
        return {
            projectsTotal: this.state.projects.length,
            projectsActive: this.state.projects.filter((p) => p.status === 'active').length,
            tasksOpen: tasks.filter((t) => t.status !== 'done').length,
            tasksOverdue: tasks.filter((t) => isOverdue(t.due, t.status)).length,
            todosOpen: this.state.todos.filter((t) => !t.done).length,
        };
    },
    upcomingTasks() {
        return this.state.tasks
            .filter((t) => t.projectId === this.currentProjectId && t.due && t.status !== 'done' && t.due >= new Date(new Date().toDateString()))
            .sort((a, b) => a.due - b.due).slice(0, 6);
    },
    overdueTasks() {
        return this.state.tasks
            .filter((t) => t.projectId === this.currentProjectId && isOverdue(t.due, t.status))
            .sort((a, b) => a.due - b.due).slice(0, 6);
    },

    /* navigation */
    go(view, projectId = null) {
        this.view = view;
        if (projectId) this.currentProjectId = projectId;
        this.closeAll();
    },
    closeAll() {
        this.showProjectModal = false;
        this.showNlModal = false;
        this.nlInput = '';
        this.nlIntent = null;
        this.openTaskId = null;
        this.taskDraft = null;
    },

    /* toast */
    showToast(message, type = 'success') {
        this.toast = { message, type, visible: true };
        clearTimeout(this._toastTimer);
        this._toastTimer = setTimeout(() => (this.toast.visible = false), 3500);
    },

    /* projects */
    createProject() {
        const name = this.newProject.name.trim();
        if (!name) { this.showToast('نام پروژه الزامی است.', 'error'); return; }
        this.state.projects.push({
            id: uid('p'), name,
            description: this.newProject.description.trim() || null,
            status: 'planning', start: new Date(),
            due: this.newProject.due ? new Date(this.newProject.due) : null,
        });
        this.newProject = { name: '', description: '', due: '' };
        this.showProjectModal = false;
        this.showToast('پروژه با موفقیت ایجاد شد.');
    },

    /* natural language */
    runParse() {
        if (!this.nlInput.trim()) { this.showToast('متن ورودی خالی است.', 'error'); return; }
        this.nlIntent = parseIntent(this.nlInput);
    },
    confirmNl() {
        if (!this.nlIntent || !this.nlIntent.title) return;
        this.state.tasks.push({
            id: uid('t'), projectId: this.currentProjectId,
            title: this.nlIntent.title, description: null,
            status: 'todo', priority: this.nlIntent.priority || 'medium',
            assignee: this.state.user.id, due: this.nlIntent.due, position: 99,
            estimated: null, actual: 0, completedAt: null, subtasks: [], comments: [],
        });
        this.showToast('وظیفه از زبان طبیعی ایجاد شد.');
        this.showNlModal = false;
    },

    /* kanban */
    initBoard() {
        this.$nextTick(() => {
            this.boardColumns.forEach((col) => {
                const el = document.querySelector(`[data-column="${col.status}"]`);
                if (!el || el.__sortable) return;
                el.__sortable = Sortable.create(el, {
                    group: 'kanban', animation: 150,
                    dragClass: 'is-ghost', chosenClass: 'is-dragging',
                    onEnd: (evt) => this.onDrop(evt, col.status),
                });
            });
        });
    },
    onDrop(evt, status) {
        const taskId = evt.item.dataset.taskId;
        const task = this.state.tasks.find((t) => t.id === taskId);
        if (!task) return;
        task.status = status;
        if (status === 'done' && !task.completedAt) task.completedAt = new Date();
        if (status !== 'done') task.completedAt = null;
        this.boardColumns.find((c) => c.status === status).tasks.forEach((t, i) => (t.position = i));
        this.showToast(`«${task.title}» به «${STATUS_LABEL[status]}» منتقل شد.`);
    },

    /* task drawer */
    openTaskDrawer(taskId) {
        const task = this.state.tasks.find((t) => t.id === taskId);
        if (!task) return;
        this.openTaskId = taskId;
        this.taskDraft = JSON.parse(JSON.stringify(task));
        this.newSubtaskTitle = '';
        this.commentBody = '';
        this.timeEntry = '';
    },
    saveTask() {
        const task = this.state.tasks.find((t) => t.id === this.openTaskId);
        if (!task || !this.taskDraft.title.trim()) return;
        Object.assign(task, {
            title: this.taskDraft.title,
            description: this.taskDraft.description,
            priority: this.taskDraft.priority,
            due: this.taskDraft.due,
            assignee: this.taskDraft.assignee,
            estimated: this.taskDraft.estimated,
        });
        this.showToast('وظیفه به‌روز شد.');
    },
    addSubtask() {
        const title = this.newSubtaskTitle.trim();
        if (!title || !this.taskDraft) return;
        this.taskDraft.subtasks.push({ id: uid('s'), title, done: false });
        this.newSubtaskTitle = '';
    },
    toggleSubtask(id) { const s = this.taskDraft.subtasks.find((x) => x.id === id); if (s) s.done = !s.done; },
    deleteSubtask(id) { this.taskDraft.subtasks = this.taskDraft.subtasks.filter((x) => x.id !== id); },
    addComment() {
        const body = this.commentBody.trim();
        if (!body || !this.taskDraft) return;
        this.taskDraft.comments.push({ id: uid('c'), user: this.state.user.id, body, at: new Date() });
        this.commentBody = '';
    },
    logTime() {
        const h = parseFloat(this.timeEntry);
        if (!h || h <= 0) { this.showToast('زمان صرف‌شده باید بزرگ‌تر از صفر باشد.', 'error'); return; }
        if (this.taskDraft) this.taskDraft.actual = (this.taskDraft.actual || 0) + h;
        this.timeEntry = '';
        this.showToast(`${h}h زمان ثبت شد.`);
    },

    /* todos */
    addTodo() {
        const title = this._todoTitle?.trim();
        if (!title) { this.showToast('عنوان Todo الزامی است.', 'error'); return; }
        this.state.todos.push({ id: uid('td'), title, done: false, due: null });
        this._todoTitle = '';
        this.showToast('Todo اضافه شد.');
    },
    toggleTodo(id) { const t = this.state.todos.find((x) => x.id === id); if (t) t.done = !t.done; },
    deleteTodo(id) { this.state.todos = this.state.todos.filter((x) => x.id !== id); },

    /* helpers exposed to template */
    formatDate, formatDateTime,
    PRIORITY_BADGE, PRIORITY_LABEL, STATUS_LABEL, PROJECT_STATUS, USERS,
    userName(id) { return Object.values(USERS).find((u) => u.id === id)?.name || '—'; },
    userInitial(id) { return Object.values(USERS).find((u) => u.id === id)?.name.charAt(0).toUpperCase() || '?'; },
    isTaskOverdue(task) { return isOverdue(task.due, task.status); },
    isProjectOverdue(project) { return project && project.due && project.status === 'active' && project.due < new Date(new Date().toDateString()); },
    wipLimit(status) { return WIP_LIMITS[status] || 0; },
    svg: (p, c) => svg(p, c),
}));

/* ------------------------------------------------------------------ */
/* UI template                                                         */
/* ------------------------------------------------------------------ */

const TEMPLATE = `
<div class="drawer lg:drawer-open" x-data="pm()">

    <!-- Sidebar -->
    <input type="checkbox" id="sidebar-toggle" class="drawer-toggle" />
    <label for="sidebar-toggle" class="drawer-overlay"></label>

    <aside class="drawer-content bg-base-100 border-s border-base-300 min-h-screen w-72 p-4 flex flex-col">
        <div class="flex items-center gap-3 mb-8">
            <div class="badge badge-primary badge-lg">Banner PM</div>
        </div>

        <nav class="menu menu-md gap-1" aria-label="navigation">
            <a href="#" @click.prevent="go('dashboard')" class="menu-item" :class="{ 'menu-active': view === 'dashboard' }" aria-current="page">
                ${svg(ICONS.dash)} داشبورد
            </a>
            <a href="#" @click.prevent="go('projects')" class="menu-item" :class="{ 'menu-active': ['projects', 'board'].includes(view) }" aria-current="page">
                ${svg(ICONS.projects)} پروژه‌ها
            </a>
            <a href="#" @click.prevent="go('todos')" class="menu-item" :class="{ 'menu-active': view === 'todos' }" aria-current="page">
                ${svg(ICONS.todos)} تودوهای من
            </a>
        </nav>

        <div class="mt-auto pt-4 border-t border-base-300">
            <div class="flex items-center gap-3">
                <div class="avatar">
                    <div class="w-10 rounded-full bg-primary/20 flex items-center justify-center text-primary font-semibold" x-text="userInitial(state.user.id)"></div>
                </div>
                <div class="text-sm">
                    <div class="font-medium" x-text="state.user.name"></div>
                    <div class="text-base-content/60 text-xs">alice@banner.test</div>
                </div>
            </div>
        </div>
    </aside>

    <main class="drawer-side min-h-screen w-full">
        <label for="sidebar-toggle" class="drawer-overlay"></label>
        <div class="bg-base-200 min-h-screen w-full px-4 sm:px-6 lg:px-10 py-8">

            <!-- ================= DASHBOARD ================= -->
            <template x-if="view === 'dashboard'">
                <div>
                    <h1 class="text-2xl font-bold mb-6">داشبورد</h1>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                        <div class="card bg-base-100 shadow-sm"><div class="card-body p-5">
                            <div class="text-xs text-base-content/50">پروژه‌ها</div>
                            <div class="text-3xl font-bold mt-1" x-text="dashboardStats().projectsTotal"></div>
                            <div class="text-xs text-base-content/50 mt-1" x-text="dashboardStats().projectsActive + ' در جریان'"></div>
                        </div></div>
                        <div class="card bg-base-100 shadow-sm"><div class="card-body p-5">
                            <div class="text-xs text-base-content/50">وظایف باز</div>
                            <div class="text-3xl font-bold mt-1" x-text="dashboardStats().tasksOpen"></div>
                            <div class="text-xs text-base-content/50 mt-1">در سه حالت اول</div>
                        </div></div>
                        <div class="card bg-base-100 shadow-sm"><div class="card-body p-5">
                            <div class="text-xs text-base-content/50">وظایف تأخیر‌دار</div>
                            <div class="text-3xl font-bold text-error mt-1" x-text="dashboardStats().tasksOverdue"></div>
                            <div class="text-xs text-base-content/50 mt-1" x-text="dashboardStats().todosOpen + ' تودو باز'"></div>
                        </div></div>
                        <div class="card bg-base-100 shadow-sm"><div class="card-body p-5">
                            <div class="text-xs text-base-content/50">پروژهٔ جاری</div>
                            <div class="text-lg font-bold mt-1 truncate" x-text="currentProject?.name"></div>
                            <div class="text-xs text-base-content/50 mt-1" x-text="formatDate(currentProject?.due)"></div>
                        </div></div>
                    </div>

                    <div class="grid lg:grid-cols-2 gap-6">
                        <div class="card bg-base-100 shadow-sm"><div class="card-body p-5">
                            <h2 class="font-semibold">وظایف پیش‌رو</h2>
                            <ul class="mt-3 space-y-2">
                                <template x-for="task in upcomingTasks()" :key="task.id">
                                    <li class="flex items-center justify-between gap-3 text-sm">
                                        <div class="min-w-0">
                                            <p class="truncate" x-text="task.title"></p>
                                            <p class="text-xs text-base-content/50"><span x-text="formatDate(task.due)"></span> · <span x-text="PRIORITY_LABEL[task.priority]"></span></p>
                                        </div>
                                        <a href="#" @click.prevent="go('board', currentProject.id)" class="badge badge-ghost badge-sm shrink-0">باز کردن</a>
                                    </li>
                                </template>
                                <li x-show="upcomingTasks().length === 0" class="text-sm text-base-content/40 py-4">وظیفه‌ای در مهلتِ آینده وجود ندارد.</li>
                            </ul>
                        </div></div>
                        <div class="card bg-base-100 shadow-sm"><div class="card-body p-5">
                            <h2 class="font-semibold text-error">تأخیرها</h2>
                            <ul class="mt-3 space-y-2">
                                <template x-for="task in overdueTasks()" :key="task.id">
                                    <li class="flex items-center justify-between gap-3 text-sm">
                                        <div class="min-w-0">
                                            <p class="truncate" x-text="task.title"></p>
                                            <p class="text-xs text-base-content/50"><span x-text="formatDate(task.due)"></span> · <span x-text="PRIORITY_LABEL[task.priority]"></span></p>
                                        </div>
                                        <span class="badge badge-error badge-sm shrink-0">تأخیر</span>
                                    </li>
                                </template>
                                <li x-show="overdueTasks().length === 0" class="text-sm text-base-content/40 py-4">خوشحال‌کننده: هیچ وظیفه‌ای تأخیر ندارد.</li>
                            </ul>
                        </div></div>
                    </div>
                </div>
            </template>

            <!-- ================= PROJECTS ================= -->
            <template x-if="view === 'projects'">
                <div>
                    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
                        <h1 class="text-2xl font-bold">پروژه‌ها</h1>
                        <button type="button" class="btn btn-primary btn-sm" @click="showProjectModal = true">
                            ${svg(ICONS.plus, 'w-4 h-4')} پروژه جدید
                        </button>
                    </div>

                    <div class="flex gap-3 mb-6 flex-wrap">
                        <div class="input input-bordered input-sm flex-1 min-w-[16rem]">
                            <span class="w-10 flex justify-center">${svg('M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z', 'w-4 h-4')}</span>
                            <input type="search" x-model="projectSearch" placeholder="جستجوی پروژه..." aria-label="جستجو" />
                        </div>
                        <div class="join">
                            <button class="btn btn-sm join-item" :class="!projectStatusFilter ? 'btn-primary' : 'btn-outline'" @click="projectStatusFilter = null">همه</button>
                            <button class="btn btn-sm join-item" :class="projectStatusFilter === 'active' ? 'btn-primary' : 'btn-outline'" @click="projectStatusFilter = 'active'">در جریان</button>
                            <button class="btn btn-sm join-item" :class="projectStatusFilter === 'planning' ? 'btn-primary' : 'btn-outline'" @click="projectStatusFilter = 'planning'">برنامه‌ریزی</button>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        <template x-for="project in filteredProjects()" :key="project.id">
                            <a href="#" @click.prevent="go('board', project.id)" class="card bg-base-100 shadow-sm hover:shadow-md hover:border-primary/40 transition-shadow card-bordered">
                                <div class="card-body p-5">
                                    <div class="flex items-start justify-between">
                                        <h2 class="font-semibold text-lg flex-1" x-text="project.name"></h2>
                                        <span class="badge badge-ghost" x-text="PROJECT_STATUS[project.status].label"></span>
                                    </div>
                                    <p class="text-sm text-base-content/60 line-clamp-2 mt-2" x-show="project.description" x-text="project.description"></p>
                                    <div class="flex items-center justify-between mt-4 text-xs text-base-content/50">
                                        <span x-text="state.tasks.filter(t => t.projectId === project.id).length + ' وظیفه'"></span>
                                        <span x-text="formatDate(project.due)"></span>
                                    </div>
                                </div>
                            </a>
                        </template>
                        <div x-show="filteredProjects().length === 0" class="col-span-full text-center py-20 text-base-content/40">پروژهٔ مدنظر یافت نشد.</div>
                    </div>
                </div>
            </template>

            <!-- ================= BOARD ================= -->
            <template x-if="view === 'board'">
                <div x-init="initBoard">
                    <div class="flex flex-wrap items-start justify-between gap-4 mb-6">
                        <div>
                            <a href="#" @click.prevent="go('projects')" class="link link-hover text-sm mb-1 inline-flex items-center gap-1">
                                ${svg(ICONS.back, 'w-4 h-4')} پروژه‌ها
                            </a>
                            <div class="flex items-center gap-3 flex-wrap">
                                <h1 class="text-2xl font-bold" x-text="currentProject?.name"></h1>
                                <span class="badge badge-primary" x-text="PROJECT_STATUS[currentProject?.status]?.label"></span>
                                <span class="badge badge-error badge-sm" x-show="isProjectOverdue(currentProject)">مهلتِ گذشت‌شده</span>
                            </div>
                            <p class="text-base-content/60 mt-1 max-w-2xl" x-show="currentProject?.description" x-text="currentProject.description"></p>
                        </div>
                        <button type="button" class="btn btn-primary btn-sm" @click="showNlModal = true">
                            ${svg(ICONS.plus, 'w-4 h-4')} افزودن وظیفه (زبان طبیعی)
                        </button>
                    </div>

                    <div class="flex gap-4 overflow-x-auto pb-4" style="min-height: 60vh">
                        <template x-for="col in boardColumns" :key="col.status">
                            <div class="kanban-column flex flex-col bg-base-100/60 rounded-box border border-base-300 flex-1 min-w-[17rem] max-w-[22rem]">
                                <div class="flex items-center justify-between px-4 py-3 border-b border-base-300">
                                    <div class="flex items-center gap-2">
                                        <span class="badge badge-sm badge-ghost" x-text="col.label"></span>
                                        <span class="text-xs text-base-content/50" x-text="col.tasks.length"></span>
                                    </div>
                                    <span class="badge badge-ghost badge-sm text-base-content/50" x-show="wipLimit(col.status) > 0" x-text="'WIP ' + wipLimit(col.status)"></span>
                                </div>
                                <div class="flex-1 overflow-y-auto p-3 space-y-3 min-h-[12rem] custom-scrollbar" :data-column="col.status">
                                    <template x-for="task in col.tasks" :key="task.id">
                                        <div class="kanban-card cursor-pointer rounded-lg border border-base-300 bg-base-100 p-3 shadow-sm hover:shadow-md hover:border-primary/40"
                                             :data-task-id="task.id" @click="openTaskDrawer(task.id)">
                                            <div class="space-y-2">
                                                <div class="flex items-start gap-2">
                                                    <h3 class="font-medium text-sm leading-snug flex-1" x-text="task.title"></h3>
                                                    <span class="shrink-0" :class="PRIORITY_BADGE[task.priority]" x-text="PRIORITY_LABEL[task.priority]"></span>
                                                </div>
                                                <p class="text-xs text-base-content/50 line-clamp-2" x-show="task.description" x-text="task.description"></p>
                                                <div class="flex items-center gap-1.5 text-xs" x-show="task.due" :class="isTaskOverdue(task) ? 'text-error font-medium' : 'text-base-content/50'">
                                                    ${svg(ICONS.cal, 'w-3.5 h-3.5')}
                                                    <span x-text="formatDate(task.due)"></span>
                                                    <span class="badge badge-error badge-xs" x-show="isTaskOverdue(task)">تأخیر</span>
                                                </div>
                                                <div class="flex items-center justify-between pt-1">
                                                    <div class="flex items-center gap-2">
                                                        <span class="avatar" x-show="task.assignee" :title="userName(task.assignee)">
                                                            <div class="w-6 h-6 rounded-full bg-primary/15 flex items-center justify-center text-primary text-xs font-semibold" x-text="userInitial(task.assignee)"></div>
                                                        </span>
                                                        <span class="text-xs text-base-content/40 flex items-center gap-1" x-show="task.comments.length > 0">
                                                            ${svg(ICONS.chat, 'w-3.5 h-3.5')} <span x-text="task.comments.length"></span>
                                                        </span>
                                                    </div>
                                                    <div class="flex items-center gap-2 min-w-[6rem]" x-show="task.subtasks.length > 0">
                                                        <progress class="progress progress-primary progress-xs flex-1"
                                                            :value="Math.round(task.subtasks.filter(s => s.done).length / task.subtasks.length * 100)" max="100" aria-label="پیشرفت چک‌لیست"></progress>
                                                        <span class="text-xs text-base-content/50" x-text="task.subtasks.filter(s => s.done).length + '/' + task.subtasks.length"></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                    <div class="text-center text-sm text-base-content/40 py-8 border-2 border-dashed border-base-300 rounded-lg" x-show="col.tasks.length === 0">هیچ وظیفه‌ای نیست</div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            </template>

            <!-- ================= TODOS ================= -->
            <template x-if="view === 'todos'">
                <div>
                    <h1 class="text-2xl font-bold mb-6">تودوهای من</h1>
                    <div class="grid lg:grid-cols-[20rem_1fr] gap-6">
                        <div class="card bg-base-100 shadow-sm lg:sticky lg:top-4 self-start">
                            <div class="card-body p-5">
                                <h2 class="font-semibold">افزودن Todo</h2>
                                <form @submit.prevent="addTodo" class="mt-3 space-y-3">
                                    <div>
                                        <label class="label" for="todo-title"><span class="label-text">عنوان</span></label>
                                        <input id="todo-title" type="text" x-model="_todoTitle" maxlength="200" class="input input-bordered w-full" />
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-sm w-full">افزودن</button>
                                </form>
                            </div>
                        </div>
                        <div>
                            <div class="input input-bordered input-sm w-full max-w-md mb-4">
                                <span class="w-10 flex justify-center">${svg('M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z', 'w-4 h-4')}</span>
                                <input type="search" x-model="todoSearch" placeholder="جستجو..." aria-label="جستجو در تودوها" />
                            </div>
                            <ul class="space-y-2">
                                <template x-for="todo in filteredTodos()" :key="todo.id">
                                    <li class="card bg-base-100 shadow-sm card-bordered">
                                        <div class="card-body p-4 flex items-center gap-3">
                                            <input type="checkbox" class="checkbox checkbox-primary checkbox-sm" :checked="todo.done" @change="toggleTodo(todo.id)" aria-label="تغییر وضعیت Todo" />
                                            <div class="flex-1 min-w-0">
                                                <p class="break-all font-medium" :class="todo.done ? 'line-through text-base-content/40' : ''" x-text="todo.title"></p>
                                                <span class="text-xs" :class="todo.due && !todo.done && todo.due < new Date(new Date().toDateString()) ? 'text-error' : 'text-base-content/40'">
                                                    <span x-text="todo.due ? formatDate(todo.due) : '—'"></span>
                                                </span>
                                            </div>
                                            <button type="button" class="btn btn-ghost btn-xs btn-circle" @click="deleteTodo(todo.id)" aria-label="حذف">${svg(ICONS.trash, 'w-3.5 h-3.5')}</button>
                                        </div>
                                    </li>
                                </template>
                                <li x-show="filteredTodos().length === 0" class="text-center text-base-content/40 py-16">هنوز Todoیی وجود ندارد.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </template>

            <!-- ================= NL MODAL ================= -->
            <div class="modal modal-bottom sm:modal-middle" x-show="showNlModal" x-transition aria-modal="true">
                <div class="modal-box">
                    <h2 class="font-bold text-lg">ایجاد وظیفه از زبان طبیعی</h2>
                    <p class="text-sm text-base-content/50 mt-1">یک جمله بنویسید؛ عنوان، موعد مقرر و اولویت به‌صورت خودکار استخراج می‌شوند.</p>
                    <textarea x-model="nlInput" rows="3" class="textarea textarea-bordered w-full mt-4"
                        placeholder="مثلاً: فردا جلسه با تیم بازاریابی، فوق‌أولویت" aria-label="متن زبان طبیعی"></textarea>
                    <div class="flex justify-end gap-2 mt-3">
                        <button class="btn btn-ghost btn-sm" @click="showNlModal = false">بستن</button>
                        <button class="btn btn-outline btn-sm" @click="runParse">تفسیر و پیش‌نمایش</button>
                    </div>

                    <div class="mt-4 rounded-box border border-base-300 bg-base-200/60 p-4" x-show="nlIntent">
                        <div class="text-xs font-semibold uppercase tracking-wide text-base-content/50 mb-2">چی دیدم؟</div>
                        <div class="grid grid-cols-2 gap-2 text-sm">
                            <div><div class="text-base-content/50">عنوان</div><div class="font-medium" x-text="nlIntent.title"></div></div>
                            <div><div class="text-base-content/50">موعد مقرر</div><div class="font-medium" x-text="nlIntent.due ? formatDate(nlIntent.due) : '—'"></div></div>
                            <div><div class="text-base-content/50">اولویت</div><div class="font-medium" x-text="nlIntent.priority ? PRIORITY_LABEL[nlIntent.priority] : 'متوسط (پیش‌فرض)'"></div></div>
                        </div>
                        <ul class="mt-3 space-y-1" x-show="nlIntent.warnings.length > 0">
                            <template x-for="w in nlIntent.warnings" :key="w"><li class="text-xs text-warning">⚠ <span x-text="w"></span></li></template>
                        </ul>
                    </div>
                    <div class="flex justify-end gap-2 mt-3" x-show="nlIntent">
                        <button class="btn btn-ghost btn-sm" @click="showNlModal = false">انصراف</button>
                        <button class="btn btn-primary btn-sm" @click="confirmNl">ایجاد وظیفه</button>
                    </div>
                </div>
                <label class="modal-backdrop" @click="showNlModal = false"></label>
            </div>

            <!-- ================= PROJECT MODAL ================= -->
            <div class="modal modal-bottom sm:modal-middle" x-show="showProjectModal" x-transition aria-modal="true">
                <div class="modal-box">
                    <h2 class="font-bold text-lg">پروژهٔ جدید</h2>
                    <div class="mt-4 space-y-4">
                        <div><label class="label" for="p-name"><span class="label-text">نام پروژه</span></label>
                            <input id="p-name" type="text" x-model="newProject.name" class="input input-bordered w-full" /></div>
                        <div><label class="label" for="p-desc"><span class="label-text">توضیحات</span></label>
                            <textarea id="p-desc" x-model="newProject.description" rows="3" class="textarea textarea-bordered w-full"></textarea></div>
                        <div><label class="label" for="p-due"><span class="label-text">مهلت پایان</span></label>
                            <input id="p-due" type="date" x-model="newProject.due" class="input input-bordered w-full" /></div>
                    </div>
                    <div class="flex justify-end gap-2 mt-4">
                        <button class="btn btn-ghost btn-sm" @click="showProjectModal = false">انصراف</button>
                        <button class="btn btn-primary btn-sm" @click="createProject">ایجاد</button>
                    </div>
                </div>
                <label class="modal-backdrop" @click="showProjectModal = false"></label>
            </div>

            <!-- ================= TASK DRAWER ================= -->
            <div class="fixed inset-0 z-50" x-show="openTaskId" x-cloak>
                <div class="absolute inset-0 bg-black/40" @click="openTaskId = null" role="button" tabindex="-1" aria-label="بستن دریچهٔ وظیفه"></div>
                <aside class="absolute inset-y-0 inset-x-0 sm:inset-x-auto sm:right-0 w-full sm:max-w-xl bg-base-100 shadow-2xl flex flex-col" aria-label="جزئیات وظیفه">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-base-300">
                        <div class="min-w-0">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span :class="PRIORITY_BADGE[taskDraft.priority]" x-text="PRIORITY_LABEL[taskDraft.priority]"></span>
                                <span class="text-xs text-base-content/50" x-text="STATUS_LABEL[taskDraft.status]"></span>
                            </div>
                            <h2 class="font-bold text-lg mt-1 break-all" x-text="taskDraft.title"></h2>
                        </div>
                        <button class="btn btn-sm btn-ghost btn-circle" @click="openTaskId = null" aria-label="بستن">${svg(ICONS.close)}</button>
                    </div>

                    <div class="flex-1 overflow-y-auto px-5 py-4 space-y-6">
                        <form @submit.prevent="saveTask" class="space-y-4">
                            <div><label class="label" for="t-title"><span class="label-text">عنوان</span></label>
                                <input id="t-title" type="text" x-model="taskDraft.title" maxlength="200" class="input input-bordered w-full" /></div>
                            <div><label class="label" for="t-desc"><span class="label-text">توضیحات</span></label>
                                <textarea id="t-desc" x-model="taskDraft.description" rows="4" class="textarea textarea-bordered w-full"></textarea></div>
                            <div class="grid grid-cols-2 gap-4">
                                <div><label class="label" for="t-pri"><span class="label-text">اولویت</span></label>
                                    <select id="t-pri" x-model="taskDraft.priority" class="select select-bordered w-full">
                                        <template x-for="(label, key) in PRIORITY_LABEL" :key="key"><option :value="key" x-text="label"></option></template>
                                    </select></div>
                                <div><label class="label" for="t-due"><span class="label-text">موعد مقرر</span></label>
                                    <input id="t-due" type="date" x-model="taskDraft.due" class="input input-bordered w-full" /></div>
                                <div><label class="label" for="t-as"><span class="label-text">مسئول</span></label>
                                    <select id="t-as" x-model="taskDraft.assignee" class="select select-bordered w-full">
                                        <option value="">—</option>
                                        <template x-for="(u, key) in USERS" :key="key"><option :value="u.id" x-text="u.name"></option></template>
                                    </select></div>
                                <div><label class="label" for="t-hrs"><span class="label-text">ساعت پیش‌بینی‌شده</span></label>
                                    <input id="t-hrs" type="number" step="0.5" min="0" x-model="taskDraft.estimated" class="input input-bordered w-full" /></div>
                            </div>
                            <div class="flex justify-end"><button type="submit" class="btn btn-primary btn-sm">ذخیره</button></div>
                        </form>

                        <div class="card bg-base-100 shadow-sm"><div class="card-body p-4">
                            <div class="flex items-center justify-between">
                                <h3 class="font-semibold text-sm">زمان صرف‌شده</h3>
                                <span class="text-sm" x-text="(taskDraft.actual || 0) + 'h / ' + (taskDraft.estimated ?? '—') + 'h'"></span>
                            </div>
                            <div class="flex gap-2 mt-2">
                                <input type="number" step="0.5" min="0" x-model="timeEntry" placeholder="ساعت" class="input input-bordered input-sm flex-1" />
                                <button class="btn btn-outline btn-sm" @click="logTime">ثبت</button>
                            </div>
                        </div></div>

                        <div class="card bg-base-100 shadow-sm"><div class="card-body p-4">
                            <h3 class="font-semibold text-sm">چک‌لیست (<span x-text="taskDraft.subtasks.length"></span>)</h3>
                            <template x-for="s in taskDraft.subtasks" :key="s.id">
                                <div class="flex items-center gap-2 mt-2">
                                    <input type="checkbox" class="checkbox checkbox-sm checkbox-primary" :checked="s.done" @change="toggleSubtask(s.id)" aria-label="تغییر وضعیت وظیفه فرعی" />
                                    <span class="text-sm" :class="s.done ? 'line-through text-base-content/40' : ''" x-text="s.title"></span>
                                    <button class="btn btn-ghost btn-xs btn-circle" @click="deleteSubtask(s.id)" aria-label="حذف">${svg(ICONS.trash, 'w-3.5 h-3.5')}</button>
                                </div>
                            </template>
                            <div class="flex gap-2 mt-3">
                                <input type="text" x-model="newSubtaskTitle" placeholder="وظیفه فرعی جدید..." class="input input-bordered input-sm flex-1"
                                     @keydown.enter.prevent="addSubtask" aria-label="وظیفه فرعی جدید" />
                                <button class="btn btn-outline btn-sm" @click="addSubtask">افزودن</button>
                            </div>
                        </div></div>

                        <div class="card bg-base-100 shadow-sm"><div class="card-body p-4">
                            <h3 class="font-semibold text-sm">نظرات (<span x-text="taskDraft.comments.length"></span>)</h3>
                            <div class="space-y-3 mt-3">
                                <template x-for="c in taskDraft.comments" :key="c.id">
                                    <div class="flex gap-3">
                                        <div class="w-8 h-8 rounded-full bg-primary/15 flex items-center justify-center text-primary text-xs font-semibold shrink-0" x-text="userInitial(c.user)"></div>
                                        <div class="flex-1">
                                            <div class="flex items-center gap-2"><span class="text-xs font-medium" x-text="userName(c.user)"></span><span class="text-xs text-base-content/40" x-text="formatDateTime(c.at)"></span></div>
                                            <p class="text-sm mt-0.5 whitespace-pre-wrap" x-text="c.body"></p>
                                        </div>
                                    </div>
                                </template>
                                <div x-show="taskDraft.comments.length === 0" class="text-sm text-base-content/40">هنوز نظری ثبت نشده.</div>
                            </div>
                            <textarea x-model="commentBody" rows="2" placeholder="نظر خود را بنویسید..." class="textarea textarea-bordered input-sm w-full mt-3"
                                @keydown.ctrl.enter.prevent="addComment" aria-label="نوشتن نظر"></textarea>
                            <div class="flex justify-end mt-2"><button class="btn btn-primary btn-sm" @click="addComment">ارسال نظر</button></div>
                        </div></div>
                    </div>
                </aside>
            </div>

            <!-- ================= TOAST ================= -->
            <div class="fixed bottom-5 inset-x-0 flex justify-center z-[60] pointer-events-none">
                <div x-show="toast.visible" x-transition :class="toast.type === 'success' ? 'alert alert-success' : 'alert alert-error'" class="shadow-lg min-w-[14rem]" role="status">
                    <span x-text="toast.message"></span>
                </div>
            </div>
        </div>
    </main>

    <!-- Dark mode toggle -->
    <div class="fixed top-4 inline-flex left-4 z-50 dropdown">
        <button class="btn btn-circle btn-ghost btn-sm" aria-label="تغییر تم" x-data="{ open: false }"
            x-on:click="open = !open" aria-expanded="false">${svg(ICONS.moon)}</button>
        <ul tabindex="0" class="menu menu-sm dropdown-content mt-3 z-50 p-2 shadow-lg bg-base-100 rounded-box w-52"
            x-show="open" x-cloak @click.outside="open = false">
            <li><button class="menu-item" onclick="document.getElementById('theme-light').checked=true; localStorage.setItem('theme','light')">روشن</button></li>
            <li><button class="menu-item" onclick="document.getElementById('theme-dark').checked=true; localStorage.setItem('theme','dark')">تاریک</button></li>
            <li><button class="menu-item" onclick="localStorage.removeItem('theme'); location.reload()">روی system تنظیم</button></li>
        </ul>
    </div>
</div>
`;

/* ------------------------------------------------------------------ */
/* mount                                                              */
/* ------------------------------------------------------------------ */

document.querySelector('#app').innerHTML = TEMPLATE;
document.querySelector('#app').setAttribute('x-data', 'pm()');
Alpine.start();
