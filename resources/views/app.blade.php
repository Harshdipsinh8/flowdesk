<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlowDesk — Modern Mini CRM</title>
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                        }
                    }
                }
            }
        }
    </script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .custom-scrollbar::-webkit-scrollbar { width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-brand-500 selection:text-white">

    <!-- AUTH SECTION -->
    <div id="auth-section" class="min-h-screen flex items-center justify-center p-6 bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900">
        <div class="w-full max-w-md bg-white/95 backdrop-blur-xl p-8 rounded-3xl shadow-2xl border border-white/20">
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-brand-600 text-white shadow-lg shadow-brand-500/30 mb-4">
                    <i data-lucide="layers" class="w-7 h-7"></i>
                </div>
                <h2 id="auth-title" class="text-2xl font-bold tracking-tight text-slate-900">Sign in to FlowDesk</h2>
                <p id="auth-subtitle" class="text-sm text-slate-500 mt-1">Manage contacts, notes, and team activities</p>
            </div>

            <div id="auth-error" class="hidden mb-5 p-3.5 bg-rose-50 border border-rose-200 text-rose-700 text-sm rounded-xl flex items-center gap-2">
                <i data-lucide="alert-circle" class="w-4 h-4 shrink-0"></i>
                <span id="auth-error-text"></span>
            </div>

            <form id="auth-form" class="space-y-4">
                <div id="name-field" class="hidden">
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wider">Full Name</label>
                    <div class="relative">
                        <i data-lucide="user" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                        <input type="text" id="auth-name" placeholder="John Doe" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wider">Email Address</label>
                    <div class="relative">
                        <i data-lucide="mail" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                        <input type="email" id="auth-email" required placeholder="name@company.com" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5 uppercase tracking-wider">Password</label>
                    <div class="relative">
                        <i data-lucide="lock" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3.5"></i>
                        <input type="password" id="auth-password" required placeholder="••••••••" class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:bg-white focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition outline-none">
                    </div>
                </div>

                <button type="submit" id="auth-btn" class="w-full py-3 bg-brand-600 hover:bg-brand-700 text-white font-semibold rounded-xl shadow-lg shadow-brand-500/25 transition transform active:scale-[0.98] flex items-center justify-center gap-2">
                    <span>Sign In</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>

            <div class="text-center mt-6 pt-6 border-t border-slate-100">
                <span id="auth-toggle-text" class="text-sm text-slate-500">Don't have an account?</span>
                <button id="auth-toggle-btn" class="text-sm font-semibold text-brand-600 hover:text-brand-700 ml-1 transition">Create one</button>
            </div>
        </div>
    </div>

    <!-- MAIN APP DASHBOARD -->
    <div id="dashboard-section" class="hidden min-h-screen flex flex-col">
        <!-- Top Navigation -->
        <header class="h-16 bg-white border-b border-slate-200 px-8 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-brand-600 text-white flex items-center justify-center shadow-md shadow-brand-500/20">
                    <i data-lucide="layers" class="w-5 h-5"></i>
                </div>
                <span class="font-extrabold text-xl tracking-tight text-slate-900">FlowDesk<span class="text-brand-600"></span></span>
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center gap-2.5 bg-slate-50 px-3.5 py-1.5 rounded-full border border-slate-200">
                    <div class="w-6 h-6 rounded-full bg-brand-100 text-brand-600 font-bold text-xs flex items-center justify-center" id="user-avatar">U</div>
                    <span id="user-display" class="text-xs font-semibold text-slate-700"></span>
                </div>
                <button onclick="logout()" class="p-2 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-xl transition" title="Logout">
                    <i data-lucide="log-out" class="w-5 h-5"></i>
                </button>
            </div>
        </header>

        <!-- Main Body -->
        <div class="flex-1 flex overflow-hidden">
            <!-- Left Content: Contacts -->
            <main class="flex-1 p-8 overflow-y-auto custom-scrollbar">
                <!-- KPI Metric Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Contacts</p>
                            <h4 id="stat-total" class="text-2xl font-extrabold text-slate-900 mt-1">0</h4>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center"><i data-lucide="users" class="w-6 h-6"></i></div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Active Clients</p>
                            <h4 id="stat-active" class="text-2xl font-extrabold text-emerald-600 mt-1">0</h4>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center"><i data-lucide="check-circle-2" class="w-6 h-6"></i></div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                        <div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Leads</p>
                            <h4 id="stat-leads" class="text-2xl font-extrabold text-amber-500 mt-1">0</h4>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center"><i data-lucide="sparkles" class="w-6 h-6"></i></div>
                    </div>
                </div>

                <!-- Action Bar & Filter Controls -->
                <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-6">
                    <div class="flex items-center gap-3 w-full md:w-auto">
                        <div class="relative w-full md:w-72">
                            <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-3"></i>
                            <input type="text" id="search-input" placeholder="Search contacts..." class="w-full pl-10 pr-4 py-2 bg-white border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition" oninput="loadContacts()">
                        </div>
                        <select id="status-filter" class="bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-700 outline-none focus:ring-2 focus:ring-brand-500 transition" onchange="loadContacts()">
                            <option value="">All Statuses</option>
                            <option value="lead">Leads</option>
                            <option value="active">Active</option>
                            <option value="churned">Churned</option>
                        </select>
                    </div>

                    <button onclick="openModal('create-contact-modal')" class="w-full md:w-auto bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-md shadow-brand-500/20 flex items-center justify-center gap-2 transition transform active:scale-95">
                        <i data-lucide="user-plus" class="w-4 h-4"></i>
                        <span>Add Contact</span>
                    </button>
                </div>

                <!-- Contacts Table Card -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50 text-slate-500 font-semibold text-xs uppercase tracking-wider text-left">
                            <tr>
                                <th class="px-6 py-4">Contact</th>
                                <th class="px-6 py-4">Company</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Tags</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="contacts-table-body" class="divide-y divide-slate-100 font-medium"></tbody>
                    </table>
                </div>
            </main>

            <!-- Right Content: Live Activity Feed Sidebar -->
            <aside class="w-96 bg-white border-l border-slate-200 p-6 flex flex-col">
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-2">
                        <div class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></div>
                        <h3 class="font-bold text-slate-900">Activity Stream</h3>
                    </div>
                    <button onclick="loadActivity()" class="text-slate-400 hover:text-slate-600 transition" title="Refresh">
                        <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                    </button>
                </div>

                <div id="activity-feed" class="flex-1 overflow-y-auto space-y-4 pr-1 custom-scrollbar"></div>
            </aside>
        </div>
    </div>

    <!-- MODAL: CREATE CONTACT -->
    <div id="create-contact-modal" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4 z-50 transition">
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-md p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-lg font-bold text-slate-900">New Contact</h3>
                <button onclick="closeModal('create-contact-modal')" class="text-slate-400 hover:text-slate-600 transition">&times;</button>
            </div>

            <div id="create-error" class="hidden mb-4 p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs rounded-xl"></div>

            <form id="create-contact-form" class="space-y-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Full Name</label>
                    <input type="text" id="new-name" required placeholder="Jane Doe" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:bg-white focus:ring-2 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Email Address</label>
                    <input type="email" id="new-email" required placeholder="jane@acme.com" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:bg-white focus:ring-2 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Company</label>
                    <input type="text" id="new-company" required placeholder="Acme Corp" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:bg-white focus:ring-2 focus:ring-brand-500">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                    <select id="new-status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm outline-none focus:bg-white focus:ring-2 focus:ring-brand-500">
                        <option value="lead">Lead</option>
                        <option value="active">Active</option>
                        <option value="churned">Churned</option>
                    </select>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-4">
                    <button type="button" onclick="closeModal('create-contact-modal')" class="px-4 py-2 text-sm font-semibold text-slate-500 hover:text-slate-700">Cancel</button>
                    <button type="submit" id="save-contact-btn" class="px-5 py-2.5 bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold rounded-xl shadow-md shadow-brand-500/20 transition">Create Contact</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL: CONTACT DETAIL -->
    <div id="detail-modal" class="hidden fixed inset-0 bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4 z-50">
        <div class="bg-white rounded-3xl shadow-2xl border border-slate-100 w-full max-w-2xl max-h-[90vh] flex flex-col overflow-hidden">
            <!-- Modal Header -->
            <div class="p-6 border-b border-slate-100 flex items-start justify-between bg-slate-50/50">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-brand-500/10 text-brand-600 font-bold text-lg flex items-center justify-center" id="detail-avatar"></div>
                    <div>
                        <h3 id="detail-name" class="text-xl font-bold text-slate-900"></h3>
                        <p id="detail-info" class="text-xs font-medium text-slate-500 mt-0.5"></p>
                    </div>
                </div>
                <button onclick="closeModal('detail-modal')" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-400 hover:text-slate-600 flex items-center justify-center transition">&times;</button>
            </div>

            <!-- Modal Scrollable Content -->
            <div class="p-6 overflow-y-auto space-y-6 flex-1 custom-scrollbar">
                <!-- Status Row -->
                <div class="flex items-center justify-between bg-slate-50 p-4 rounded-2xl border border-slate-200/60">
                    <div>
                        <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider block">Lead Lifecycle</span>
                        <span class="text-xs text-slate-500">Update this contact's pipeline stage</span>
                    </div>
                    <select id="detail-status-select" class="bg-white border border-slate-200 rounded-xl px-3 py-1.5 text-xs font-semibold outline-none shadow-sm focus:ring-2 focus:ring-brand-500" onchange="updateContactStatus()"></select>
                </div>

                <!-- Tags Section -->
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2.5">Tags & Labels</label>
                    <div id="detail-tags-list" class="flex flex-wrap gap-1.5 mb-3"></div>
                    <form id="add-tag-form" class="flex gap-2">
                        <input type="text" id="new-tag-input" placeholder="e.g. enterprise, priority" required class="flex-1 px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:ring-2 focus:ring-brand-500">
                        <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-semibold transition">Add Tag</button>
                    </form>
                </div>

                <!-- Notes Timeline -->
                <div>
                    <label class="block text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2.5">Timeline & Notes</label>
                    <div id="detail-notes-list" class="space-y-2.5 mb-4 max-h-52 overflow-y-auto pr-1 custom-scrollbar"></div>

                    <form id="add-note-form" class="space-y-2">
                        <textarea id="new-note-input" required rows="2" placeholder="Write a note or meeting summary..." class="w-full p-3 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:bg-white focus:ring-2 focus:ring-brand-500"></textarea>
                        <div class="flex justify-end">
                            <button type="submit" class="px-4 py-2 bg-brand-600 hover:bg-brand-700 text-white rounded-xl text-xs font-semibold shadow-md shadow-brand-500/20 transition">Post Note</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- FRONTEND APP JAVASCRIPT -->
    <script>
        let isLogin = true;
        let selectedContactId = null;

        // Centralized API Fetcher
        async function api(url, method = 'GET', data = null) {
            const token = localStorage.getItem('token');
            const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
            if (token) headers['Authorization'] = `Bearer ${token}`;

            const res = await fetch(`/api${url}`, {
                method,
                headers,
                body: data ? JSON.stringify(data) : null
            });

            if (res.status === 401 && !url.startsWith('/auth/login') && !url.startsWith('/auth/register')) {
                logout();
                return;
            }

            const json = await res.json();
            if (!res.ok) throw json;
            return json;
        }

        // Toggle Login / Register
        const authForm = document.getElementById('auth-form');
        const authToggleBtn = document.getElementById('auth-toggle-btn');
        const authError = document.getElementById('auth-error');

        authToggleBtn.addEventListener('click', (e) => {
            e.preventDefault();
            isLogin = !isLogin;
            document.getElementById('auth-title').innerText = isLogin ? 'Sign in to FlowDesk' : 'Create your account';
            document.getElementById('auth-subtitle').innerText = isLogin ? 'Manage contacts, notes, and team activities' : 'Start organizing your customers and leads today';
            document.getElementById('name-field').classList.toggle('hidden', isLogin);
            document.getElementById('auth-btn').querySelector('span').innerText = isLogin ? 'Sign In' : 'Get Started';
            document.getElementById('auth-toggle-text').innerText = isLogin ? "Don't have an account?" : "Already have an account?";
            authToggleBtn.innerText = isLogin ? 'Create one' : 'Sign In';
            authError.classList.add('hidden');
        });

        // Submit Auth
        authForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            authError.classList.add('hidden');
            const email = document.getElementById('auth-email').value;
            const password = document.getElementById('auth-password').value;
            const name = document.getElementById('auth-name').value;

            try {
                const endpoint = isLogin ? '/auth/login' : '/auth/register';
                const payload = isLogin ? { email, password } : { name, email, password };
                const res = await api(endpoint, 'POST', payload);
                localStorage.setItem('token', res.token);
                initApp();
            } catch (err) {
                document.getElementById('auth-error-text').innerText = err.message || (err.errors ? Object.values(err.errors).flat().join(', ') : 'Authentication error');
                authError.classList.remove('hidden');
            }
        });

        function logout() {
            api('/auth/logout', 'POST').catch(() => {});
            localStorage.removeItem('token');
            document.getElementById('auth-section').classList.remove('hidden');
            document.getElementById('dashboard-section').classList.add('hidden');
        }

        // Load & Render Contacts
        async function loadContacts() {
            const search = document.getElementById('search-input').value;
            const status = document.getElementById('status-filter').value;
            const query = new URLSearchParams();
            if (search) query.append('search', search);
            if (status) query.append('status', status);

            try {
                const contacts = await api(`/contacts?${query.toString()}`);
                
                // Update KPI Metrics
                document.getElementById('stat-total').innerText = contacts.length;
                document.getElementById('stat-active').innerText = contacts.filter(c => c.status === 'active').length;
                document.getElementById('stat-leads').innerText = contacts.filter(c => c.status === 'lead').length;

                const tbody = document.getElementById('contacts-table-body');
                if (!contacts.length) {
                    tbody.innerHTML = `<tr><td colspan="5" class="px-6 py-12 text-center text-slate-400">No contacts found. Create your first contact above!</td></tr>`;
                    return;
                }

                tbody.innerHTML = contacts.map(c => `
                    <tr class="hover:bg-slate-50/80 transition group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3 cursor-pointer" onclick="openDetail(${c.id})">
                                <div class="w-9 h-9 rounded-xl bg-slate-100 text-slate-700 font-bold text-xs flex items-center justify-center group-hover:bg-brand-500 group-hover:text-white transition">
                                    ${c.name.charAt(0).toUpperCase()}
                                </div>
                                <div>
                                    <p class="font-bold text-slate-900 group-hover:text-brand-600 transition">${c.name}</p>
                                    <p class="text-xs text-slate-400">${c.email}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-slate-600 font-medium">${c.company}</td>
                        <td class="px-6 py-4">${getStatusBadge(c.status)}</td>
                        <td class="px-6 py-4">
                            <div class="flex gap-1 flex-wrap">
                                ${(c.tags || []).map(t => `<span class="bg-slate-100 text-slate-600 font-semibold px-2.5 py-0.5 rounded-md text-[11px]">${t.name}</span>`).join('')}
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <button onclick="deleteContact(${c.id})" class="text-slate-400 hover:text-rose-600 p-1.5 rounded-lg hover:bg-rose-50 transition" title="Delete">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                            </button>
                        </td>
                    </tr>
                `).join('');
                lucide.createIcons();
            } catch (err) {
                console.error('Failed to load contacts:', err);
            }
        }

        function getStatusBadge(status) {
            if (status === 'active') return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/50"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Active</span>`;
            if (status === 'lead') return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200/50"><span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>Lead</span>`;
            return `<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200/50"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Churned</span>`;
        }

        // Load & Render Activity Feed
        async function loadActivity() {
            try {
                const logs = await api('/activity');
                const feed = document.getElementById('activity-feed');
                if (!logs.length) {
                    feed.innerHTML = `<p class="text-xs text-slate-400 text-center py-6">No recent activities.</p>`;
                    return;
                }

                feed.innerHTML = logs.map(l => `
                    <div class="p-3 bg-slate-50 border border-slate-200/60 rounded-xl space-y-1">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">${l.event_type.replace('_', ' ')}</span>
                            <span class="text-[10px] text-slate-400">${new Date(l.created_at).toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })}</span>
                        </div>
                        <p class="text-xs font-semibold text-slate-800">${l.description}</p>
                    </div>
                `).join('');
            } catch (err) {
                console.error('Failed to load activity:', err);
            }
        }

        // Add Contact Form
        document.getElementById('create-contact-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const errorDiv = document.getElementById('create-error');
            const saveBtn = document.getElementById('save-contact-btn');
            errorDiv.classList.add('hidden');
            saveBtn.disabled = true;
            saveBtn.innerText = 'Creating...';

            try {
                await api('/contacts', 'POST', {
                    name: document.getElementById('new-name').value,
                    email: document.getElementById('new-email').value,
                    company: document.getElementById('new-company').value,
                    status: document.getElementById('new-status').value,
                });
                closeModal('create-contact-modal');
                e.target.reset();
                await loadContacts();
                await loadActivity();
            } catch (err) {
                errorDiv.innerText = err.errors ? Object.values(err.errors).flat().join(', ') : (err.message || 'Failed to save contact');
                errorDiv.classList.remove('hidden');
            } finally {
                saveBtn.disabled = false;
                saveBtn.innerText = 'Create Contact';
            }
        });

        async function deleteContact(id) {
            if (!confirm('Are you sure you want to delete this contact?')) return;
            try {
                await api(`/contacts/${id}`, 'DELETE');
                loadContacts();
                loadActivity();
            } catch (err) {
                alert(err.message || 'Failed to delete');
            }
        }

        // Detail Modal
        async function openDetail(id) {
            selectedContactId = id;
            try {
                const contact = await api(`/contacts/${id}`);
                document.getElementById('detail-name').innerText = contact.name;
                document.getElementById('detail-avatar').innerText = contact.name.charAt(0).toUpperCase();
                document.getElementById('detail-info').innerText = `${contact.email} • ${contact.company}`;
                
                const statusSelect = document.getElementById('detail-status-select');
                statusSelect.innerHTML = `
                    <option value="lead" ${contact.status === 'lead' ? 'selected' : ''}>Lead</option>
                    <option value="active" ${contact.status === 'active' ? 'selected' : ''}>Active</option>
                    <option value="churned" ${contact.status === 'churned' ? 'selected' : ''}>Churned</option>
                `;

                renderTags(contact.tags || []);
                renderNotes(contact.notes || []);
                openModal('detail-modal');
            } catch (err) {
                alert(err.message || 'Failed to load details');
            }
        }

        function renderTags(tags) {
            const list = document.getElementById('detail-tags-list');
            if (!tags.length) {
                list.innerHTML = `<span class="text-xs text-slate-400">No tags added yet.</span>`;
                return;
            }
            list.innerHTML = tags.map(t => `
                <span class="bg-indigo-50 text-indigo-700 font-bold px-2.5 py-1 rounded-lg text-xs flex items-center gap-1.5 border border-indigo-100">
                    ${t.name}
                    <button onclick="removeTag(${t.id})" class="text-indigo-400 hover:text-rose-600 font-bold transition">&times;</button>
                </span>
            `).join('');
        }

        function renderNotes(notes) {
            const list = document.getElementById('detail-notes-list');
            if (!notes.length) {
                list.innerHTML = `<p class="text-xs text-slate-400 text-center py-4 bg-slate-50 rounded-xl">No notes recorded yet.</p>`;
                return;
            }
            list.innerHTML = notes.map(n => `
                <div class="bg-slate-50 border border-slate-200/60 p-3 rounded-xl flex items-start justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold text-slate-800">${n.content}</p>
                        <span class="text-[10px] text-slate-400 mt-1 block">${new Date(n.created_at).toLocaleString()}</span>
                    </div>
                    <button onclick="deleteNote(${n.id})" class="text-slate-400 hover:text-rose-600 p-1" title="Delete Note">
                        <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    </button>
                </div>
            `).join('');
            lucide.createIcons();
        }

        async function updateContactStatus() {
            const status = document.getElementById('detail-status-select').value;
            await api(`/contacts/${selectedContactId}`, 'PATCH', { status });
            loadContacts();
            loadActivity();
        }

        document.getElementById('add-tag-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const tagInput = document.getElementById('new-tag-input');
            const res = await api(`/contacts/${selectedContactId}/tags`, 'POST', { tag: tagInput.value });
            tagInput.value = '';
            renderTags(res.tags);
            loadContacts();
            loadActivity();
        });

        async function removeTag(tagId) {
            await api(`/contacts/${selectedContactId}/tags/${tagId}`, 'DELETE');
            openDetail(selectedContactId);
            loadContacts();
            loadActivity();
        }

        document.getElementById('add-note-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const noteInput = document.getElementById('new-note-input');
            await api(`/contacts/${selectedContactId}/notes`, 'POST', { content: noteInput.value });
            noteInput.value = '';
            openDetail(selectedContactId);
            loadActivity();
        });

        async function deleteNote(noteId) {
            await api(`/notes/${noteId}`, 'DELETE');
            openDetail(selectedContactId);
            loadActivity();
        }

        function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

        async function initApp() {
            const token = localStorage.getItem('token');
            if (!token) {
                document.getElementById('auth-section').classList.remove('hidden');
                document.getElementById('dashboard-section').classList.add('hidden');
                lucide.createIcons();
                return;
            }
            try {
                const user = await api('/auth/me');
                document.getElementById('user-display').innerText = user.name;
                document.getElementById('user-avatar').innerText = user.name.charAt(0).toUpperCase();
                document.getElementById('auth-section').classList.add('hidden');
                document.getElementById('dashboard-section').classList.remove('hidden');
                await loadContacts();
                await loadActivity();
                lucide.createIcons();
            } catch {
                logout();
            }
        }

        initApp();
    </script>
</body>
</html>