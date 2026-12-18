import { useEffect, useRef, useState } from 'react';
import { useLocation, useNavigate } from 'react-router-dom';
import Chart from 'chart.js/auto';
import Field, { Alert, buttonCls, inputCls } from '../components/Field';
import { post } from '../api';

const menu = ['dashboard', 'doctors', 'patients', 'appointments', 'departments', 'feedback', 'reports', 'profile', 'change-password'];
const card = 'rounded-xl bg-white p-4 shadow';
const small = 'cursor-pointer rounded-full border px-3 py-1 text-xs font-semibold transition';
const input = `${inputCls} mb-3 rounded-lg`;

function MonthChart({ appointments }) {
  const ref = useRef(null);
  useEffect(() => {
    const months = [...Array(6)].map((_, i) => { const d = new Date(); d.setDate(1); d.setMonth(d.getMonth() - 5 + i); return d.toLocaleDateString('en-CA').slice(0, 7); });
    const chart = new Chart(ref.current, { type: 'bar', data: { labels: months, datasets: [{ label: 'Appointments', backgroundColor: '#2563eb', data: months.map((m) => appointments.filter((a) => a.created_at?.startsWith(m)).length) }] } });
    return () => chart.destroy();
  }, [appointments]);
  return <div className={card}><canvas ref={ref} /></div>;
}

function Table({ head, rows }) {
  return (
    <div className={`${card} overflow-x-auto`}>
      <table className="w-full text-left text-sm">
        <thead><tr>{head.map((h) => <th key={h} className="p-2 text-muted">{h}</th>)}</tr></thead>
        <tbody>{rows.map(([key, ...cells]) => <tr key={key} className="border-t border-line">{cells.map((c, i) => <td key={i} className="p-2">{c}</td>)}</tr>)}</tbody>
      </table>
      {!rows.length && <p className="p-4 text-center text-muted">No records found.</p>}
    </div>
  );
}

export default function Admin() {
  const page = useLocation().pathname.split('/')[2] || 'dashboard';
  const navigate = useNavigate();
  const [data, setData] = useState(null);
  const [error, setError] = useState('');
  const [edit, setEdit] = useState({});
  const [range, setRange] = useState({ from: '', to: '' });
  const [q, setQ] = useState('');
  const [open, setOpen] = useState(false);

  async function load() {
    const res = await fetch('/api/admin.php');
    if (res.status === 401) return window.location.assign('/login?role=admin');
    setData(await res.json());
  }
  useEffect(() => { setError(''); setEdit({}); setQ(''); load(); }, [page]);
  if (!data) return <p className="p-8 text-muted">Loading…</p>;

  async function send(body) {
    const res = await fetch('/api/admin.php', { method: 'POST', headers: { 'X-App': 'medislot' }, body });
    const out = await res.json().catch(() => ({ error: 'Server error.' }));
    setError(out.error || '');
    if (!out.error) await load();
    return !out.error;
  }
  const act = (fields) => { const b = new FormData(); Object.entries(fields).forEach(([k, v]) => b.append(k, v)); send(b); };
  const submit = (action, id) => async (e) => {
    e.preventDefault();
    const form = e.target;
    const body = new FormData(form);
    body.append('action', action);
    if (id) body.append('id', id);
    if (await send(body)) {
      if (action !== 'profile') form.reset();
      setEdit({});
      window.alert('Saved successfully.');
    }
  };
  const del = (table, id) => <button onClick={() => window.confirm('Delete this record? Related data will also be removed.') && act({ action: 'delete', table, id })} className={`${small} border-red-500 text-red-600`}>Delete</button>;
  const editBtn = (row) => <button onClick={() => { setEdit(row); window.scrollTo(0, 0); }} className={`${small} mr-1 border-primary text-primary`}>Edit</button>;
  const match = (x) => Object.values(x).join(' ').toLowerCase().includes(q.toLowerCase());
  const field = (label, name, props) => <Field key={name} label={label} name={name} defaultValue={edit[name] ?? ''} {...props} />;
  const { doctors, patients, appointments, departments, feedback, profile } = data;

  const apptTable = (list, actions) => <Table head={['Patient', 'Doctor', 'Date', 'Status', ...(actions ? ['Action'] : [])]}
    rows={list.map((a) => [a.id, a.patient, `Dr. ${a.doctor}`, `${a.appointment_date} ${a.appointment_time.slice(0, 5)}`, a.status,
      ...(actions ? [<div className="flex gap-1">{['approved', 'rejected', 'completed'].map((s) => <button key={s} onClick={() => act({ action: 'status', id: a.id, status: s })} className={`${small} capitalize`}>{s}</button>)}</div>] : [])])} />;

  let body;
  if (page === 'doctors') body = (
    <>
      <form key={edit.id || 'new'} onSubmit={submit('doctor', edit.id)} className={card}>
        <div className="grid gap-x-3 md:grid-cols-2">
          {field('Name', 'name', { required: true })}{field('Email', 'email', { type: 'email', required: true })}
          {field(edit.id ? 'New Password (optional)' : 'Password', 'password', { type: 'password' })}{field('Phone', 'phone')}
          {field('Specialization', 'specialization')}{field('Qualification', 'qualification')}
          {field('Experience', 'experience', { type: 'number' })}{field('Fee', 'fee', { type: 'number', step: '0.01' })}
        </div>
        <select name="department_id" required defaultValue={edit.department_id || ''} className={`${input} cursor-pointer`}><option value="">Department</option>{departments.map((d) => <option key={d.id} value={d.id}>{d.name}</option>)}</select>
        <select name="status" defaultValue={edit.status || 'active'} className={`${input} cursor-pointer`}><option value="active">Active</option><option value="inactive">Inactive</option></select>
        <textarea name="bio" placeholder="Bio" defaultValue={edit.bio || ''} className={input} />
        <input type="file" name="image" accept="image/*" className={input} />
        <button className={buttonCls}>{edit.id ? 'Update Doctor' : 'Add Doctor'}</button>
      </form>
      <Table head={['Name', 'Department', 'Status', 'Action']} rows={doctors.filter(match).map((d) => [d.id, `Dr. ${d.name}`, d.department, d.status, <>{editBtn(d)}{del('doctors', d.id)}</>])} />
    </>
  );
  else if (page === 'patients') body = <Table head={['Name', 'Email', 'Phone', 'Gender', 'Action']} rows={patients.filter(match).map((x) => [x.id, x.name, x.email, x.phone, x.gender, del('patients', x.id)])} />;
  else if (page === 'appointments') body = apptTable(appointments.filter(match), true);
  else if (page === 'departments') body = (
    <>
      <form key={edit.id || 'new'} onSubmit={submit('department', edit.id)} className={card}>
        {field('Name', 'name', { required: true })}{field('Description', 'description')}
        <button className={buttonCls}>{edit.id ? 'Update' : 'Add'} Department</button>
      </form>
      <Table head={['Name', 'Description', 'Action']} rows={departments.filter(match).map((d) => [d.id, d.name, d.description, <>{editBtn(d)}{del('departments', d.id)}</>])} />
    </>
  );
  else if (page === 'feedback') body = <Table head={['Patient', 'Doctor', 'Rating', 'Message']} rows={feedback.filter(match).map((f) => [f.id, f.patient, f.doctor, '★'.repeat(f.rating), f.message])} />;
  else if (page === 'reports') {
    const list = appointments.filter((a) => (!range.from || a.appointment_date >= range.from) && (!range.to || a.appointment_date <= range.to));
    body = (
      <>
        <div className="grid grid-cols-2 gap-3">{['from', 'to'].map((k) => <Field key={k} label={k === 'from' ? 'From' : 'To'} type="date" value={range[k]} onChange={(e) => setRange({ ...range, [k]: e.target.value })} />)}</div>
        <p className="font-semibold">Total: {list.length} · {['pending', 'approved', 'completed', 'rejected', 'cancelled'].map((s) => `${s}: ${list.filter((a) => a.status === s).length}`).join(', ')}</p>
        {apptTable(list)}
      </>
    );
  } else if (page === 'profile') body = (
    <form onSubmit={submit('profile')} className={card}>
      <Field label="Name" name="name" defaultValue={profile.name} required /><Field label="Email" type="email" name="email" defaultValue={profile.email} required />
      <Field label="Phone" name="phone" defaultValue={profile.phone || ''} /><button className={buttonCls}>Save Changes</button>
    </form>
  );
  else if (page === 'change-password') body = (
    <form onSubmit={submit('password')} className={card}>
      {[['current_password', 'Current Password'], ['new_password', 'New Password'], ['confirm_password', 'Confirm New Password']].map(([n, l]) => <Field key={n} label={l} type="password" name={n} required />)}
      <button className={buttonCls}>Change Password</button>
    </form>
  );
  else body = (
    <>
      <div className="grid grid-cols-2 gap-3 md:grid-cols-4">{[['Doctors', doctors], ['Patients', patients], ['Appointments', appointments], ['Departments', departments]].map(([l, x]) => <div key={l} className={card}><p className="text-2xl font-extrabold">{x.length}</p><p className="text-sm text-muted">{l}</p></div>)}</div>
      <MonthChart appointments={appointments} />
    </>
  );

  return (
    <div className="flex h-screen w-full overflow-hidden bg-slate-50 font-sans text-ink">
      {open && <div className="fixed inset-0 z-20 cursor-pointer bg-slate-900/40 lg:hidden" onClick={() => setOpen(false)} />}
      <aside className={`fixed inset-y-0 left-0 z-30 flex h-screen w-[260px] flex-shrink-0 flex-col overflow-hidden bg-gradient-to-b from-slate-900 to-[#1e3a8a] text-sm text-white transition-transform duration-300 lg:static lg:translate-x-0 ${open ? 'translate-x-0' : '-translate-x-full'}`}>
        <div className="flex flex-shrink-0 items-center justify-between border-b border-white/10 p-4">
          <p className="text-xl font-extrabold">MediSlot <span className="text-xs font-normal text-blue-200">Admin</span></p>
          <button type="button" onClick={() => setOpen(false)} aria-label="Close menu" className="cursor-pointer rounded-lg p-1 text-white/80 hover:bg-white/15 lg:hidden"><i className="fas fa-times text-sm" /></button>
        </div>
        <nav className="sidebar-scroll min-h-0 flex-1 space-y-1 overflow-y-auto overflow-x-hidden p-3" onClick={() => setOpen(false)}>
          {menu.map((m) => (
            <button
              key={m}
              type="button"
              aria-current={page === m ? 'page' : undefined}
              onClick={() => { setOpen(false); navigate(`/admin/${m}`); }}
              className={`block w-full cursor-pointer rounded-lg px-3 py-2 text-left capitalize transition ${page === m ? 'bg-white/20 font-semibold' : 'hover:bg-white/10'}`}
            >
              {m.replace('-', ' ')}
            </button>
          ))}
          <button onClick={async () => { await post('logout', {}); window.location.assign('/login?role=admin'); }} className="mt-3 block w-full cursor-pointer rounded-lg border border-white/20 px-3 py-2 text-left transition hover:bg-white/10">Logout</button>
        </nav>
      </aside>
      <main className="flex min-h-0 min-w-0 flex-1 flex-col overflow-hidden">
        <header className="flex flex-shrink-0 items-center gap-3 border-b border-line bg-white px-4 py-3">
          <button type="button" onClick={() => setOpen(!open)} aria-label="Menu" className="cursor-pointer rounded-lg border border-line px-2 py-1 lg:hidden"><i className="fas fa-bars" /></button>
          <h4 className="text-xl font-bold capitalize">{page.replace('-', ' ')}</h4>
        </header>
        <div className="main-scroll min-h-0 flex-1 space-y-3 overflow-y-auto overflow-x-hidden p-4">
          {error && <Alert>{error}</Alert>}
          {['doctors', 'patients', 'appointments', 'departments', 'feedback'].includes(page) && <input value={q} onChange={(e) => setQ(e.target.value)} placeholder="Search..." className={`${inputCls} rounded-lg`} />}
          {body}
        </div>
      </main>
    </div>
  );
}
