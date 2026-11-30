// Общий клиентский код: обращение к API, шапка, уведомления.
const api = {
  async request(method, path, body) {
    const opts = { method, headers: { 'X-Requested-With': 'shop' } };
    if (body !== undefined) { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
    const res = await fetch('/api' + path, opts);
    if (res.status === 204) return null;
    const json = await res.json().catch(() => ({}));
    if (!res.ok) { const e = new Error(json.error || 'Ошибка запроса'); e.status = res.status; throw e; }
    return json.data;
  },
  get: (p) => api.request('GET', p),
  post: (p, b) => api.request('POST', p, b ?? {}),
  put: (p, b) => api.request('PUT', p, b ?? {}),
  patch: (p, b) => api.request('PATCH', p, b ?? {}),
  del: (p) => api.request('DELETE', p),
};

//текст всегда вставляется как текст (защита от XSS)
function el(tag, props = {}, ...children) {
  const node = document.createElement(tag);
  for (const [k, v] of Object.entries(props)) {
    if (k === 'class') node.className = v;
    else if (k.startsWith('on')) node.addEventListener(k.slice(2), v);
    else if (v !== null && v !== undefined && v !== false) node.setAttribute(k, v === true ? '' : v);
  }
  for (const c of children.flat()) if (c !== null && c !== undefined) node.append(c);
  return node;
}
const money = (v) => new Intl.NumberFormat('ru-RU').format(v) + ' ₽';

function toast(text) {
  let t = document.getElementById('toast');
  if (!t) { t = el('div', { id: 'toast' }); document.body.append(t); }
  t.textContent = text; t.classList.add('show');
  clearTimeout(toast.timer); toast.timer = setTimeout(() => t.classList.remove('show'), 2600);
}

let currentUser = null;
async function loadUser() {
  try { currentUser = await api.get('/auth/me'); } catch { currentUser = null; }
  return currentUser;
}

async function renderTopbar(active) {
  const user = await loadUser();
  const link = (href, text, key) => el('a', { href, class: key === active ? 'active' : '' }, text);
  const nav = el('nav', {}, link('/', 'Главная', 'home'), link('/catalog.html', 'Каталог', 'catalog'));
  const right = el('div', { class: 'user' });
  if (user) {
    nav.append(link('/favorites.html', 'Избранное', 'fav'), link('/cart.html', 'Корзина', 'cart'), link('/orders.html', 'Мои заказы', 'orders'));
    if (user.role === 'admin') nav.append(link('/admin.html', 'Админка', 'admin'));
    right.append(el('span', {}, user.first_name),
      el('button', { class: 'btn ghost', onclick: async () => { await api.post('/auth/logout'); location.href = '/'; } }, 'Выйти'));
  } else {
    right.append(el('a', { class: 'btn ghost', href: '/login.html' }, 'Войти'), el('a', { class: 'btn', href: '/register.html' }, 'Регистрация'));
  }
  const bar = el('header', { class: 'topbar' }, el('img', { class: 'logo', src: '/img/logo.jpg', alt: 'Логотип' }), nav, right);
  document.body.prepend(bar);
  return user;
}

//количество в корзине в шапке
async function cartBadge() {
  if (!currentUser) return;
  try {
    const c = await api.get('/cart');
    const a = document.querySelector('.topbar nav a[href="/cart.html"]');
    if (a && c.count > 0) a.append(el('span', { class: 'badge' }, String(c.count)));
  } catch { /* не критично */ }
}
