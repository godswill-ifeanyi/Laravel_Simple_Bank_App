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

// Demo data
const users = [
  {name:'Ada Lovelace', email:'ada@example.com', role:'Admin', status:'active', joined:'2024-10-11'},
  {name:'Grace Hopper', email:'grace@example.com', role:'Manager', status:'active', joined:'2025-02-04'},
  {name:'Linus Torvalds', email:'linus@example.com', role:'User', status:'suspended', joined:'2023-08-22'},
  {name:'Tim Berners-Lee', email:'tim@example.com', role:'User', status:'active', joined:'2022-12-01'},
  {name:'Margaret Hamilton', email:'margaret@example.com', role:'Support', status:'active', joined:'2023-03-19'}
];

const transactions = [
  {id:'TX-302112', user:'Ada Lovelace', amount:120.50, method:'Card', status:'success', date:'2025-08-20'},
  {id:'TX-302113', user:'Grace Hopper', amount:12.99, method:'Wallet', status:'pending', date:'2025-08-22'},
  {id:'TX-302114', user:'Linus Torvalds', amount:250.00, method:'Bank', status:'failed', date:'2025-08-21'},
  {id:'TX-302115', user:'Tim Berners-Lee', amount:43.10, method:'Card', status:'success', date:'2025-08-25'},
  {id:'TX-302116', user:'Margaret Hamilton', amount:75.00, method:'Card', status:'success', date:'2025-08-28'}
];

const tickets = [
  {id:'SUP-101', subject:'Unable to login', user:'Linus Torvalds', priority:'High', status:'Open'},
  {id:'SUP-102', subject:'Refund inquiry', user:'Grace Hopper', priority:'Low', status:'Open'}
];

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

// Renders
/* function renderHome(){
  byId('metricUsers').textContent = users.length;
  const revenue = transactions.filter(t => t.status==='success').reduce((a,b)=>a+b.amount,0);
  byId('metricRevenue').textContent = formatCurrency(revenue);
  byId('metricTickets').textContent = tickets.length;

  const tb = byId('activityTable').querySelector('tbody');
  tb.innerHTML = '';
  const recent = [
    {time:'Just now', user:'Ada Lovelace', action:'Created ticket', status:'success'},
    {time:'5 min ago', user:'Tim Berners-Lee', action:'Paid invoice', status:'success'},
    {time:'12 min ago', user:'Grace Hopper', action:'Payment pending', status:'pending'},
    {time:'22 min ago', user:'Linus Torvalds', action:'Payment failed', status:'failed'},
  ];
  recent.forEach(r => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${r.time}</td>
      <td>${r.user}</td>
      <td>${r.action}</td>
      <td>${badge(r.status)}</td>
    `;
    tb.appendChild(tr);
  });
} */
function badge(kind){
  const cls = kind === 'success' ? 'success' : kind === 'pending' ? 'pending' : kind === 'failed' ? 'failed' : kind;
  const label = kind[0].toUpperCase() + kind.slice(1);
  return `<span class="badge ${cls}">${label}</span>`;
}
function renderUsers(filter=''){
  const tb = byId('usersTable').querySelector('tbody');
  tb.innerHTML = '';
  users
    .filter(u => (u.name+u.email+u.role+u.status).toLowerCase().includes(filter.toLowerCase()))
    .forEach(u => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${u.name}</td>
        <td>${u.email}</td>
        <td>${u.role}</td>
        <td>${badge(u.status)}</td>
        <td>${u.joined}</td>
        <td style="text-align:right">
          <button class="btn">Edit</button>
        </td>
      `;
      tb.appendChild(tr);
    });
}
function renderTx(filter='all'){
  const tb = byId('txTable').querySelector('tbody');
  tb.innerHTML = '';
  transactions
    .filter(t => filter==='all' ? true : t.status===filter)
    .forEach(t => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>${t.id}</td>
        <td>${t.user}</td>
        <td>${formatCurrency(t.amount)}</td>
        <td>${t.method}</td>
        <td>${badge(t.status)}</td>
        <td>${t.date}</td>
      `;
      tb.appendChild(tr);
    });
}
function renderTickets(){
  const tb = byId('ticketsTable').querySelector('tbody');
  tb.innerHTML = '';
  tickets.forEach(t => {
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${t.id}</td>
      <td>${t.subject}</td>
      <td>${t.user}</td>
      <td>${t.priority}</td>
      <td>${t.status}</td>
    `;
    tb.appendChild(tr);
  });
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
