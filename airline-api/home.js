const BASE = 'http://localhost/airline-api/routes';

function showPage(name) {
    document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
    document.querySelectorAll('.buttons').forEach(b => b.classList.remove('active'));
    document.getElementById('page-' + name).classList.add('active');
    event.target.classList.add('active');

    if (name === 'airlines')     loadAirlines();
    if (name === 'aircraft')     loadAircraft();
    if (name === 'routes')       loadRoutes();
    if (name === 'transactions') loadTransactions();
}

function showMsg(id, text, type) {
    const el = document.getElementById(id);
    el.textContent = text;
    el.className = 'msg ' + type;
    setTimeout(() => el.className = 'msg', 3000);
}

async function loadAirlines() {
    const res  = await fetch(BASE + '/airlines.php');
    const data = await res.json();
    const box  = document.getElementById('airlines-container');
    if (!data.data || data.data.length === 0) { box.innerHTML = '<p>No airlines found.</p>'; return; }
    box.innerHTML = data.data.map(a => `
        <div class="card">
            <h3>${a.airline_name}</h3>
            <p>${a.phone_number}</p>
            <p>${a.address}</p>
            <p>${a.contact_person}</p>
            <p>${a.current_balance}</p>
            <button onclick="deleteAirline(${a.airline_id})">Delete</button>
        </div>
    `).join('');
}

async function searchAirline() {
    const name = document.getElementById('search-airline').value.trim();
    if (!name) return loadAirlines();
    const res  = await fetch(BASE + '/airlines.php?name=' + name);
    const data = await res.json();
    const box  = document.getElementById('airlines-container');
    box.innerHTML = data.data.map(a => `
        <div class="card">
            <h3>${a.airline_name}</h3>
            <p>${a.phone_number}</p>
            <p>${a.address}</p>
            <p>${a.contact_person}</p>
            <p>${a.current_balance}</p>
        </div>
    `).join('');
}

async function createAirline() {
    const body = {
        airline_name:    document.getElementById('a-name').value,
        address:         document.getElementById('a-address').value,
        contact_person:  document.getElementById('a-contact').value,
        phone_number:    document.getElementById('a-phone').value,
        current_balance: document.getElementById('a-balance').value || 0
    };
    const res  = await fetch(BASE + '/airlines.php', { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(body) });
    const data = await res.json();
    if (res.ok) { showMsg('msg-airline', 'Airline added!', 'success'); loadAirlines(); }
    else        { showMsg('msg-airline', data.message || 'Error', 'error'); }
}

async function deleteAirline(id) {
    if (!confirm('Delete this airline?')) return;
    await fetch(BASE + '/airlines.php?id=' + id, { method: 'DELETE' });
    loadAirlines();
}

async function loadAircraft() {
    const res   = await fetch(BASE + '/aircraft.php');
    const data  = await res.json();
    const tbody = document.getElementById('aircraft-tbody');
    tbody.innerHTML = data.data.map(a => `
        <tr>
            <td>${a.aircraft_id}</td>
            <td>${a.model}</td>
            <td>${a.capacity}</td>
            <td>${a.airline_id}</td>
        </tr>
    `).join('');
}

async function createAircraft() {
    const body = {
        model:      document.getElementById('ac-model').value,
        capacity:   document.getElementById('ac-capacity').value,
        airline_id: document.getElementById('ac-airline').value
    };
    const res  = await fetch(BASE + '/aircraft.php', { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(body) });
    const data = await res.json();
    if (res.ok) { showMsg('msg-aircraft', 'Aircraft added!', 'success'); loadAircraft(); }
    else        { showMsg('msg-aircraft', data.message || 'Error', 'error'); }
}

async function searchEmployee() {
    const name  = document.getElementById('search-employee').value.trim();
    if (!name) return;
    const res   = await fetch(BASE + '/employees.php?name=' + name);
    const data  = await res.json();
    const tbody = document.getElementById('employees-tbody');
    tbody.innerHTML = data.data.map(e => `
        <tr>
            <td>${e.employee_id}</td>
            <td>${e.name}</td>
            <td>${e.gender}</td>
            <td>${e.position}</td>
            <td>${e.airline_id}</td>
        </tr>
    `).join('');
}

async function createEmployee() {
    const body = {
        name:       document.getElementById('em-name').value,
        birth_date: document.getElementById('em-birth').value,
        gender:     document.getElementById('em-gender').value,
        position:   document.getElementById('em-position').value,
        airline_id: document.getElementById('em-airline').value
    };
    const res  = await fetch(BASE + '/employees.php', { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(body) });
    const data = await res.json();
    if (res.ok) { showMsg('msg-employee', 'Employee added!', 'success'); }
    else        { showMsg('msg-employee', data.message || 'Error', 'error'); }
}

async function loadRoutes() {
    const res   = await fetch(BASE + '/routes.php');
    const data  = await res.json();
    const tbody = document.getElementById('routes-tbody');
    tbody.innerHTML = data.data.map(r => `
        <tr>
            <td>${r.route_id}</td>
            <td>${r.origin}</td>
            <td>${r.destination}</td>
            <td>${r.distance}</td>
            <td>${r.classification}</td>
        </tr>
    `).join('');
}

async function createRoute() {
    const body = {
        origin:         document.getElementById('r-origin').value,
        destination:    document.getElementById('r-destination').value,
        distance:       document.getElementById('r-distance').value,
        classification: document.getElementById('r-class').value
    };
    const res  = await fetch(BASE + '/routes.php', { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(body) });
    const data = await res.json();
    if (res.ok) { showMsg('msg-route', 'Route added!', 'success'); loadRoutes(); }
    else        { showMsg('msg-route', data.message || 'Error', 'error'); }
}

async function loadTransactions() {
    const res   = await fetch(BASE + '/transactions.php');
    const data  = await res.json();
    const tbody = document.getElementById('transactions-tbody');
    tbody.innerHTML = data.data.map(t => `
        <tr>
            <td>${t.transaction_id}</td>
            <td>${t.transaction_type}</td>
            <td>${t.amount}</td>
            <td>${t.description}</td>
            <td>${t.transaction_date}</td>
            <td>${t.airline_id}</td>
        </tr>
    `).join('');
}

async function createTransaction() {
    const body = {
        transaction_type: document.getElementById('t-type').value,
        amount:           document.getElementById('t-amount').value,
        description:      document.getElementById('t-description').value,
        transaction_date: document.getElementById('t-date').value,
        airline_id:       document.getElementById('t-airline').value
    };
    const res  = await fetch(BASE + '/transactions.php', { method: 'POST', headers: {'Content-Type':'application/json'}, body: JSON.stringify(body) });
    const data = await res.json();
    if (res.ok) { showMsg('msg-transaction', 'Transaction created!', 'success'); loadTransactions(); }
    else        { showMsg('msg-transaction', data.message || 'Error', 'error'); }
}

loadAirlines();
