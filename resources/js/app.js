import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import i18n, {
  LANGUAGES,
  formatCurrency,
  formatCompactCurrency,
  formatDate,
  formatDateTime,
  formatTime,
  formatMonth,
  daysUntil,
} from './i18n.js';
import './pwa.js';

window.Alpine = Alpine;
Alpine.plugin(collapse);

// ─── localStorage helpers (mirror zustand persist) ──────────────────────────
function load(key, fallback) {
  try {
    const raw = localStorage.getItem(key);
    if (!raw) return fallback;
    const parsed = JSON.parse(raw);
    return parsed && parsed.state ? parsed.state : parsed;
  } catch (_) {
    return fallback;
  }
}
function save(key, state) {
  try {
    localStorage.setItem(key, JSON.stringify({ state, version: 0 }));
  } catch (_) {}
}

const LE = window.LE || {};

// ─── i18n magics ─────────────────────────────────────────────────────────────
// Touch the reactive `ui.lang` inside each magic so x-text/x-bind re-run when
// the language changes (keeps the whole UI reactive to language switching).
Alpine.magic('t', () => (key, params) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.t(key, params);
});
Alpine.magic('currency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCurrency(value, i18n.lang);
});
Alpine.magic('compactCurrency', () => (value) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatCompactCurrency(value, i18n.lang);
});
Alpine.magic('date', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDate(iso, i18n.lang);
});
Alpine.magic('datetime', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatDateTime(iso, i18n.lang);
});
Alpine.magic('time', () => (iso) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return formatTime(iso, i18n.lang);
});
Alpine.magic('tArray', () => (key) => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.tArray(key);
});
Alpine.magic('lang', () => {
  if (Alpine.store('ui')) Alpine.store('ui').lang;
  return i18n.lang;
});

// ─── UI store — key: le-ui (theme, sidebar, toasts, cookies) ─────────────────
let toastId = 0;
const savedUi = load('le-ui', {});
Alpine.store('ui', {
  darkMode: savedUi.darkMode ?? false,
  sidebarCollapsed: savedUi.sidebarCollapsed ?? false,
  sidebarMobileOpen: false,
  toasts: [],
  cookiesAccepted: savedUi.cookiesAccepted ?? false,
  showCookieBanner: false,
  lang: i18n.lang,

  init() {
    this.applyTheme();
    Alpine.effect(() => {
      this.darkMode;
      this.applyTheme();
      save('le-ui', {
        darkMode: this.darkMode,
        sidebarCollapsed: this.sidebarCollapsed,
        cookiesAccepted: this.cookiesAccepted,
      });
    });
    document.addEventListener('i18n:changed', (e) => {
      this.lang = e.detail.lang;
    });
    if (!this.cookiesAccepted) {
      setTimeout(() => this.openCookieBanner(), 800);
    }
  },
  applyTheme() {
    const root = document.documentElement;
    if (this.darkMode) root.classList.add('dark');
    else root.classList.remove('dark');
  },
  toggleDarkMode() {
    this.darkMode = !this.darkMode;
  },
  setDarkMode(v) {
    this.darkMode = v;
  },
  toggleSidebar() {
    this.sidebarCollapsed = !this.sidebarCollapsed;
  },
  toggleSidebarMobile(v) {
    this.sidebarMobileOpen = v !== undefined ? v : !this.sidebarMobileOpen;
  },
  setLang(lang) {
    i18n.setLang(lang);
    this.lang = lang;
  },
  get languages() {
    return LANGUAGES;
  },
  get currentLanguage() {
    return LANGUAGES.find((l) => l.code === this.lang) || LANGUAGES[0];
  },

  notify(message, type = 'info', duration = 4000) {
    const id = ++toastId;
    this.toasts.push({ id, message, type, duration });
    setTimeout(() => this.dismissToast(id), duration);
  },
  notifySuccess(m) {
    this.notify(m, 'success');
  },
  notifyError(m) {
    this.notify(m, 'error');
  },
  notifyWarning(m) {
    this.notify(m, 'warning');
  },
  dismissToast(id) {
    const i = this.toasts.findIndex((t) => t.id === id);
    if (i !== -1) this.toasts.splice(i, 1);
  },
  acceptCookies() {
    this.cookiesAccepted = true;
    this.showCookieBanner = false;
  },
  declineCookies() {
    this.cookiesAccepted = false;
    this.showCookieBanner = false;
  },
  openCookieBanner() {
    this.showCookieBanner = true;
  },
  closeCookieBanner() {
    this.showCookieBanner = false;
  },
});

// ─── Auth store — key: le-auth (demo advogado@escritorio.com / demo123) ──────
Alpine.store('auth', {
  user: load('le-auth', { user: null }).user ?? null,

  init() {
    if (LE.user && !this.user) {
      this.user = LE.user;
    }
    Alpine.effect(() => {
      this.user;
      save('le-auth', { user: this.user });
    });
  },
  get isAuthenticated() {
    return this.user !== null;
  },
  setUser(user) {
    this.user = user;
  },
  logout() {
    this.user = null;
  },
  updateProfile(patch) {
    if (!this.user) return;
    this.user = { ...this.user, ...patch };
  },
});

// ─── Legal data store — key: le-legal ────────────────────────────────────────
// Mirrors legal/react stores/legal.ts: cases / movements / deadlines / hearings
// / clients / lawyers / fees / documents + filters, with the same add/update/
// markDone/setStatus logic and id sequence.
let seq = 0;
const nextId = (prefix) => `${prefix}-new-${Date.now()}-${++seq}`;
const nowISO = () => new Date().toISOString();

const EMPTY_CASE_FILTERS = { query: '', area: '', status: '', responsibleId: '' };

/** Generate a plausible CNJ-style process number for new cases. */
function genCaseNumber() {
  const n = String(1000000 + Math.floor(Math.random() * 8999999));
  const dv = String(10 + Math.floor(Math.random() * 89));
  const year = new Date().getFullYear();
  return `${n}-${dv}.${year}.8.26.0100`;
}

const savedLegal = load('le-legal', {});
Alpine.store('legal', {
  cases: savedLegal.cases ?? (LE.cases || []),
  movements: savedLegal.movements ?? (LE.movements || []),
  deadlines: savedLegal.deadlines ?? (LE.deadlines || []),
  hearings: savedLegal.hearings ?? (LE.hearings || []),
  clients: savedLegal.clients ?? (LE.clients || []),
  lawyers: LE.lawyers || [],
  fees: savedLegal.fees ?? (LE.fees || []),
  documents: LE.documents || [],
  filters: savedLegal.filters ?? { ...EMPTY_CASE_FILTERS },

  init() {
    Alpine.effect(() => {
      this.cases.length;
      this.movements.length;
      this.deadlines.length;
      this.hearings.length;
      this.clients.length;
      this.fees.length;
      this.filters.query;
      this.filters.area;
      this.filters.status;
      this.filters.responsibleId;
      save('le-legal', {
        cases: this.cases,
        movements: this.movements,
        deadlines: this.deadlines,
        hearings: this.hearings,
        clients: this.clients,
        fees: this.fees,
        filters: this.filters,
      });
    });
  },

  addCase(draft) {
    const item = {
      id: nextId('proc'),
      number: genCaseNumber(),
      title: draft.title,
      area: draft.area,
      status: 'ativo',
      phase: draft.phase,
      clientId: draft.clientId,
      opposing: draft.opposing,
      court: draft.court,
      value: Math.abs(Number(draft.value)) || 0,
      responsibleId: draft.responsibleId,
      openedDate: nowISO(),
    };
    const intro = {
      id: nextId('mov'),
      caseId: item.id,
      date: nowISO(),
      title: 'Distribuição da ação',
      description: 'Processo cadastrado e distribuído.',
      important: true,
    };
    this.cases.unshift(item);
    this.movements.unshift(intro);
    return item;
  },

  updateCase(id, patch) {
    const c = this.cases.find((x) => x.id === id);
    if (c) Object.assign(c, patch);
  },

  setCaseStatus(id, status) {
    const c = this.cases.find((x) => x.id === id);
    if (c) c.status = status;
  },

  addMovement(caseId, title, description) {
    const mov = { id: nextId('mov'), caseId, date: nowISO(), title, description };
    this.movements.unshift(mov);
    return mov;
  },

  markDeadlineDone(id) {
    const d = this.deadlines.find((x) => x.id === id);
    if (d) {
      d.status = 'cumprido';
      d.doneDate = nowISO();
    }
  },

  addHearing(draft) {
    const hearing = {
      id: nextId('aud'),
      caseId: draft.caseId,
      datetime: new Date(draft.datetime).toISOString(),
      type: draft.type,
      location: draft.location,
      online: !!draft.online,
    };
    this.hearings.unshift(hearing);
    return hearing;
  },

  addClient(draft) {
    const client = {
      id: nextId('cli'),
      name: draft.name,
      kind: draft.kind,
      document: draft.document,
      email: draft.email,
      phone: draft.phone,
      city: draft.city,
      since: nowISO(),
    };
    this.clients.unshift(client);
    return client;
  },

  setFilters(patch) {
    Object.assign(this.filters, patch);
  },
  resetFilters() {
    this.filters = { ...EMPTY_CASE_FILTERS };
  },

  // ── Lookups ──
  caseById(id) {
    return this.cases.find((c) => c.id === id) || null;
  },
  clientById(id) {
    return this.clients.find((c) => c.id === id) || null;
  },
  lawyerById(id) {
    return this.lawyers.find((l) => l.id === id) || null;
  },
  clientName(id) {
    return this.clientById(id)?.name ?? '—';
  },
  lawyerName(id) {
    return this.lawyerById(id)?.name ?? '—';
  },
});

// ─── Shared helpers exposed to Alpine x-data components ──────────────────────
// Ported from legal/react src/data/query.ts + lib/format.ts.
const AREAS = ['civel', 'trabalhista', 'criminal', 'tributario', 'familia'];

function startOfWeek(d) {
  const r = new Date(d);
  const day = r.getDay(); // 0 = Sunday
  const diff = day === 0 ? -6 : 1 - day; // week starts Monday
  r.setDate(r.getDate() + diff);
  r.setHours(0, 0, 0, 0);
  return r;
}

const legalStore = () => Alpine.store('legal');

window.leHelpers = {
  AREAS,

  // ── Case filtering / search / pagination ──
  filterCases(list, f) {
    const q = (f.query || '').trim().toLowerCase();
    const store = legalStore();
    return list.filter((c) => {
      if (q) {
        const client = (store.clientById(c.clientId)?.name || '').toLowerCase();
        const haystack = `${c.number} ${(c.title || '').toLowerCase()} ${client} ${(c.opposing || '').toLowerCase()} ${(c.court || '').toLowerCase()}`;
        if (!haystack.includes(q)) return false;
      }
      if (f.area && c.area !== f.area) return false;
      if (f.status && c.status !== f.status) return false;
      if (f.responsibleId && c.responsibleId !== f.responsibleId) return false;
      return true;
    });
  },

  paginate(list, page, pageSize) {
    const start = (page - 1) * pageSize;
    return list.slice(start, start + pageSize);
  },

  // ── Case grouping ──
  casesByArea(cases) {
    const map = {};
    for (const c of cases) {
      if (c.status === 'arquivado' || c.status === 'encerrado') continue;
      map[c.area] = (map[c.area] || 0) + 1;
    }
    return AREAS.map((area) => ({ area, count: map[area] || 0 })).filter((s) => s.count > 0);
  },

  // ── Movements / timeline ──
  caseTimeline(movements, caseId) {
    return movements
      .filter((m) => m.caseId === caseId)
      .slice()
      .sort((a, b) => +new Date(b.date) - +new Date(a.date));
  },

  movementsSeries(movements, months = 6) {
    const now = new Date();
    const buckets = [];
    const index = {};
    for (let offset = -(months - 1); offset <= 0; offset++) {
      const d = new Date(now.getFullYear(), now.getMonth() + offset, 1);
      const key = new Date(Date.UTC(d.getFullYear(), d.getMonth(), 1)).toISOString();
      index[key] = buckets.length;
      buckets.push({ key, value: 0 });
    }
    for (const m of movements) {
      const d = new Date(m.date);
      const key = new Date(Date.UTC(d.getFullYear(), d.getMonth(), 1)).toISOString();
      const idx = index[key];
      if (idx === undefined) continue;
      buckets[idx].value += 1;
    }
    return buckets.map((b) => ({ date: b.key, value: b.value }));
  },

  // ── Deadlines (prazos) ──
  caseDeadlines(deadlines, caseId) {
    return deadlines
      .filter((d) => d.caseId === caseId)
      .slice()
      .sort((a, b) => +new Date(a.dueDate) - +new Date(b.dueDate));
  },
  pendingDeadlines(deadlines) {
    return deadlines
      .filter((d) => d.status === 'pendente')
      .slice()
      .sort((a, b) => +new Date(a.dueDate) - +new Date(b.dueDate));
  },
  upcomingDeadlines(deadlines, days = 14) {
    const limit = Date.now() + days * 86400000;
    return this.pendingDeadlines(deadlines).filter((d) => new Date(d.dueDate).getTime() <= limit);
  },
  overdueDeadlineCount(deadlines) {
    const now = Date.now();
    return deadlines.filter((d) => d.status === 'pendente' && new Date(d.dueDate).getTime() < now).length;
  },

  // ── Hearings (audiências) ──
  weekHearings(hearings) {
    const start = startOfWeek(new Date());
    const end = new Date(start);
    end.setDate(end.getDate() + 7);
    return hearings
      .filter((h) => {
        const t = new Date(h.datetime).getTime();
        return t >= start.getTime() && t < end.getTime();
      })
      .slice()
      .sort((a, b) => +new Date(a.datetime) - +new Date(b.datetime));
  },
  monthHearings(hearings) {
    const now = new Date();
    const floor = new Date(now.getFullYear(), now.getMonth(), now.getDate(), 0, 0, 0);
    return hearings
      .filter((h) => {
        const d = new Date(h.datetime);
        return d.getFullYear() === now.getFullYear() && d.getMonth() === now.getMonth() && d >= floor;
      })
      .slice()
      .sort((a, b) => +new Date(a.datetime) - +new Date(b.datetime));
  },
  upcomingHearings(hearings) {
    const now = Date.now();
    return hearings
      .filter((h) => new Date(h.datetime).getTime() >= now)
      .slice()
      .sort((a, b) => +new Date(a.datetime) - +new Date(b.datetime));
  },
  caseHearings(hearings, caseId) {
    return hearings
      .filter((h) => h.caseId === caseId)
      .slice()
      .sort((a, b) => +new Date(b.datetime) - +new Date(a.datetime));
  },

  // ── Fees / billing ──
  caseFees(fees, caseId) {
    return fees.filter((f) => f.caseId === caseId);
  },
  clientFees(fees, clientId) {
    return fees.filter((f) => f.clientId === clientId);
  },
  receivableFees(fees) {
    return fees.filter((f) => f.status !== 'pago').reduce((s, f) => s + f.amount, 0);
  },
  paidFees(fees) {
    return fees.filter((f) => f.status === 'pago').reduce((s, f) => s + f.amount, 0);
  },
  overdueFees(fees) {
    return fees.filter((f) => f.status === 'atrasado').reduce((s, f) => s + f.amount, 0);
  },

  // ── Dashboard metrics ──
  computeMetrics(cases, deadlines, hearings, fees) {
    return {
      activeCases: cases.filter((c) => c.status === 'ativo').length,
      upcomingDeadlines: this.upcomingDeadlines(deadlines).length,
      weekHearings: this.weekHearings(hearings).length,
      receivableFees: this.receivableFees(fees),
      totalCases: cases.length,
      overdueDeadlines: this.overdueDeadlineCount(deadlines),
    };
  },

  // ── format passthroughs (current language) ──
  daysUntil,
  formatCurrency: (v) => formatCurrency(v, i18n.lang),
  formatCompactCurrency: (v) => formatCompactCurrency(v, i18n.lang),
  formatDate: (iso) => formatDate(iso, i18n.lang),
  formatDateTime: (iso) => formatDateTime(iso, i18n.lang),
  formatTime: (iso) => formatTime(iso, i18n.lang),
  formatMonth: (iso) => formatMonth(iso, i18n.lang),
};

// Apply static DOM translations once Alpine is up (for any [data-i18n] nodes).
document.addEventListener('alpine:initialized', () => i18n.applyDom(document));

Alpine.start();
