const fs = require('fs');
const app = fs.readFileSync('resources/views/layouts/app.blade.php', 'utf8');
const admin = fs.readFileSync('resources/views/layouts/admin.blade.php', 'utf8');

const custom = [
  'content-card', 'stat-card', 'stat-label', 'stat-value', 'stats-grid',
  'badge', 'badge-success', 'badge-warning', 'badge-danger', 'badge-info',
  'datatable-wrapper', 'action-bar', 'action-dropdown', 'action-dropdown-menu',
  'action-dropdown-item', 'bulk-bar', 'filter-input', 'filters-grid', 'form-card',
  'form-group', 'form-section-title', 'glass-card', 'glass-input', 'setting-section',
  'danger-zone', 'danger-zone-title', 'backup-card', 'backup-date', 'backup-info',
  'member-avatar', 'meta-label', 'meta-row', 'meta-value', 'password-strength',
  'password-strength-bar', 'pwd-modal', 'pwd-modal-overlay', 'role-card', 'role-icon',
  'search-box', 'tabs-nav', 'page-breadcrumb', 'info-badge', 'table-email',
  'table-user-name', 'user-avatar-lg', 'user-checkbox', 'conditional-section',
  'btn-submit', 'btn-success', 'btn-primary', 'btn-secondary', 'btn-danger',
  'btn-outline-primary', 'btn-outline-secondary', 'btn-outline-danger',
  'form-label', 'form-control', 'form-select', 'form-check'
];

function esc(s) { return s.replace(/[-\/\\^$*+?.()|[\]{}]/g, '\\$&'); }

console.log('CLASS'.padEnd(24), 'app.blade   admin.blade');
console.log('-'.repeat(44));
const missing = [];
for (const c of custom) {
  const re = new RegExp('\\.' + esc(c) + '\\b');
  const inApp = re.test(app);
  const inAdm = re.test(admin);
  if (!inApp) missing.push(c);
  console.log(c.padEnd(24), (inApp ? 'YES' : '--').padEnd(11), (inAdm ? 'YES' : '--'));
}
console.log('\nCLASSES MISSING FROM app.blade.php (' + missing.length + '):');
console.log(missing.join(', '));
