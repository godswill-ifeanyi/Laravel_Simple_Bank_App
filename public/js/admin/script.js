// Basic Admin Dashboard interactions (SPA via hash routes, demo data, tables)
const byId = (id) => document.getElementById(id);

const ROUTES = ['home','users','transactions','support','profile','settings'];
const state = {
  settings: {
    email: true,
    sms: false,
    currency: 'NGN',
    pageSize: 10
  }
};

// Utilities
function formatCurrency(n){
  const cur = state.settings.currency || 'USD';
  return new Intl.NumberFormat(undefined, {style:'currency', currency: cur}).format(n);
}
function setActiveNav(route){
  document.querySelectorAll('.nav-link').forEach(a => {
    a.classList.toggle('active', a.dataset.route === route);
  });
  byId('pageTitle').textContent = route[0].toUpperCase() + route.slice(1);
}
function showRoute(route){
  ROUTES.forEach(r => {
    byId('route-' + r).classList.toggle('hidden', r !== route);
  });
  setActiveNav(route);
  localStorage.setItem('route', route);
}
function initRouting(){
  const fromHash = location.hash.replace('#','') || localStorage.getItem('route') || 'home';
  const route = ROUTES.includes(fromHash) ? fromHash : 'home';
  showRoute(route);
  window.addEventListener('hashchange', () => {
    const r = location.hash.replace('#','');
    if (ROUTES.includes(r)) showRoute(r);
  });
}

function badge(kind){
  const cls = kind === 'success' ? 'success' : kind === 'pending' ? 'pending' : kind === 'failed' ? 'failed' : kind;
  const label = kind[0].toUpperCase() + kind.slice(1);
  return `<span class="badge ${cls}">${label}</span>`;
}

// Events
function initEvents(){
  byId('userSearch').addEventListener('input', (e)=> renderUsers(e.target.value));
  byId('txnFilter').addEventListener('change', (e)=> renderTx(e.target.value));
  byId('globalSearch').addEventListener('input', (e)=> {
    const q = e.target.value.trim();
    const r = location.hash.replace('#','') || 'home';
    if (r === 'users') renderUsers(q);
    if (r === 'transactions') renderTx('all'); // keep filter separate
  });
  // Sidebar
  byId('openSidebar').addEventListener('click', ()=> byId('sidebar').classList.add('open'));
  byId('closeSidebar').addEventListener('click', ()=> byId('sidebar').classList.remove('open'));
  document.querySelectorAll('.nav-link').forEach(a => a.addEventListener('click', ()=> byId('sidebar').classList.remove('open')));

  // New ticket
  /* byId('ticketForm').addEventListener('submit', (e)=>{
    e.preventDefault();
    const subject = byId('tSubject').value.trim();
    const message = byId('tMessage').value.trim();
    const priority = byId('tPriority').value;
    if(!subject || !message) return;
    const id = 'SUP-' + (Math.floor(Math.random()*900)+100);
    tickets.unshift({id, subject, user:'You', priority, status:'Open'});
    renderTickets();
    byId('ticketForm').reset();
    byId('ticketNotice').textContent = 'Ticket submitted ✔';
    setTimeout(()=> byId('ticketNotice').textContent='', 2500);
  }); */

  // Settings
  const email = byId('setEmail');
  const sms = byId('setSms');
  const currency = byId('setCurrency');
  const pageSize = byId('setPageSize');
  email.checked = state.settings.email;
  sms.checked = state.settings.sms;
  currency.value = state.settings.currency;
  pageSize.value = state.settings.pageSize;
  byId('settingsForm').addEventListener('submit', (e)=>{
    e.preventDefault();
    state.settings.email = email.checked;
    state.settings.sms = sms.checked;
    state.settings.currency = currency.value;
    state.settings.pageSize = parseInt(pageSize.value,10) || 10;
    localStorage.setItem('settings', JSON.stringify(state.settings));
    byId('settingsNotice').textContent = 'Settings saved ✔';
    renderHome();
    renderTx(document.getElementById('txnFilter').value);
    setTimeout(()=> byId('settingsNotice').textContent='', 2500);
  });

  // Theme toggle (simple)
  const themeToggle = byId('themeToggle');
  themeToggle.addEventListener('click', ()=> {
    document.body.classList.toggle('light');
  });
}

function restoreSettings(){
  try{
    const saved = JSON.parse(localStorage.getItem('settings') || 'null');
    if(saved) Object.assign(state.settings, saved);
  }catch{}
}

function init(){
  byId('year').textContent = new Date().getFullYear();
  restoreSettings();
  initRouting();
  initEvents();
  //renderHome();
  renderUsers();
  renderTx();
  renderTickets();
}
document.addEventListener('DOMContentLoaded', init);
