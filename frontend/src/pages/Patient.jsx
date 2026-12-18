import { useEffect, useState } from 'react';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import { post, PHP_BASE } from '../api';
import Book from './Book';
import Account from './Account';
import Directory from './Directory';

const menu = [
  ['Main', [['', 'Dashboard', 'fa-tachometer-alt']]],
  ['Appointments', [['specializations', 'Specializations', 'fa-th-list'], ['hospitals', 'Hospitals', 'fa-hospital'],
    ['search-doctor', 'Find a Doctor', 'fa-search'], ['book-appointment', 'Book Appointment', 'fa-calendar-plus'],
    ['appointments', 'My Appointments', 'fa-calendar-check']]],
  ['Health', [['prescriptions', 'Prescriptions', 'fa-file-prescription'], ['feedback', 'Feedback', 'fa-star']]],
  ['Account', [['profile', 'My Profile', 'fa-user-cog'], ['change-password', 'Change Password', 'fa-key']]],
];
const badge = {
  pending: 'bg-amber-100 text-amber-800', approved: 'bg-green-100 text-green-800', completed: 'bg-blue-100 text-blue-800',
  rejected: 'bg-red-100 text-red-800', cancelled: 'bg-slate-200 text-slate-700',
};
const pill = 'cursor-pointer rounded-full border px-3 py-1 text-xs font-semibold transition';

export default function Patient() {
  const { pathname } = useLocation();
  const navigate = useNavigate();
  const list = pathname.endsWith('/appointments');
  const booking = pathname.endsWith('/book-appointment');
  const page = pathname.split('/')[2] || '';
  const directory = ['hospitals', 'specializations', 'search-doctor'].includes(page);
  const account = ['prescriptions', 'feedback', 'profile', 'change-password'].includes(page);
  const title = menu.flatMap(([, items]) => items).find(([path]) => path === page)?.[1] || 'Dashboard';
  const [data, setData] = useState(null);
  const [filter, setFilter] = useState('');
  const [open, setOpen] = useState(false);

  async function load(cancel) {
    const res = await fetch('/api/patient.php', cancel ? {
      method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ cancel }),
    } : undefined);
    if (res.status === 401) return window.location.assign('/login');
    setData(await res.json());
  }
  useEffect(() => { load(); }, [pathname]);
  if (!data) return <p className="p-8 text-muted">Loading…</p>;

  const all = data.appointments;
  const upcoming = all.filter((a) => a.appointment_date >= data.today && ['pending', 'approved'].includes(a.status));
  const rows = list ? all.filter((a) => !filter || a.status === filter) : [...upcoming].reverse().slice(0, 5);
  const stats = [['Upcoming', upcoming.length], ['Completed', all.filter((a) => a.status === 'completed').length],
    ['Total', all.length], ['Prescriptions', data.prescriptions]];
  const logout = async () => { await post('logout', {}); window.location.assign('/login'); };

  return (
    <div className="flex h-screen w-full overflow-hidden bg-slate-50 font-sans text-ink">
      {open && <div className="fixed inset-0 z-20 cursor-pointer bg-slate-900/40 lg:hidden" onClick={() => setOpen(false)} />}
      <aside className={`fixed inset-y-0 left-0 z-30 flex h-screen w-[260px] flex-shrink-0 flex-col overflow-hidden bg-gradient-to-b from-[#1e3a5f] to-primary text-white transition-transform duration-300 lg:static lg:translate-x-0 ${open ? 'translate-x-0' : '-translate-x-full'}`}>
        <div className="flex flex-shrink-0 items-center justify-between gap-2 p-4 text-xl font-extrabold">
          <div className="flex items-center gap-2">
            <img src="/assets/images/logo.png" alt="" className="h-7 w-7 rounded-full object-cover" />
            <span>Medi<span className="text-blue-300">Slot</span></span>
          </div>
          <button type="button" onClick={() => setOpen(false)} aria-label="Close menu" className="cursor-pointer rounded-lg p-1 text-white/80 hover:bg-white/15 lg:hidden"><i className="fas fa-times text-sm" /></button>
        </div>
        <div className="flex-shrink-0 border-b border-white/10 px-4 pb-3 text-center text-sm">
          <p className="truncate font-semibold">{data.name}</p>
          <p className="truncate text-white/50">{data.email}</p>
        </div>
        <nav className="sidebar-scroll min-h-0 flex-1 overflow-y-auto overflow-x-hidden p-3 text-sm" onClick={() => setOpen(false)}>
          {menu.map(([group, items]) => (
            <div key={group}>
              <p className="mb-1 mt-3 px-3 text-xs text-white/50">{group}</p>
              {items.map(([path, label, icon]) => {
                const active = path === page;
                const cls = `flex w-full cursor-pointer items-center rounded-lg px-3 py-2 text-left transition hover:bg-white/10 ${active ? 'bg-white/20' : ''}`;
                return (
                  <button
                    key={path}
                    type="button"
                    aria-current={active ? 'page' : undefined}
                    onClick={() => { setOpen(false); navigate(`/patient/${path}`); }}
                    className={cls}
                  >
                    <i className={`fas ${icon} mr-3 w-4`} />{label}
                  </button>
                );
              })}
            </div>
          ))}
        </nav>
      </aside>

      <main className="flex min-h-0 min-w-0 flex-1 flex-col overflow-hidden">
        <header className="flex flex-shrink-0 items-center justify-between border-b border-line bg-white px-4 py-3">
          <div className="flex items-center gap-3">
            <button className="cursor-pointer rounded-lg border border-line px-2 py-1 lg:hidden" onClick={() => setOpen(!open)} aria-label="Menu"><i className="fas fa-bars" /></button>
            <h5 className="font-bold">{title}</h5>
          </div>
          <button onClick={logout} className={`${pill} border-red-500 text-red-600 hover:bg-red-600 hover:text-white`}>Logout</button>
        </header>
        <div className="main-scroll min-h-0 flex-1 overflow-y-auto overflow-x-hidden p-4" onClick={() => setOpen(false)}>
          {account ? <Account view={page} /> : directory ? <Directory view={page} /> : booking ? <Book /> : <>
          {!list && (
            <>
              <div className="mb-4 rounded-xl bg-gradient-to-br from-primary to-[#7c3aed] p-5 text-white">
                <h4 className="mb-2 text-xl font-bold">Hello, {data.name}!</h4>
                <Link to="/patient/book-appointment" className={`${pill} inline-block bg-white text-ink`}>Book Appointment</Link>
              </div>
              <div className="mb-4 grid grid-cols-2 gap-3 md:grid-cols-4">
                {stats.map(([label, n]) => (
                  <div key={label} className="rounded-xl bg-white p-4 shadow"><p className="text-2xl font-extrabold">{n}</p><p className="text-sm text-muted">{label}</p></div>
                ))}
              </div>
            </>
          )}
          {list && (
            <div className="mb-3 flex flex-wrap gap-2">
              {['', 'pending', 'approved', 'completed', 'rejected', 'cancelled'].map((s) => (
                <button key={s} onClick={() => setFilter(s)} className={`${pill} capitalize ${filter === s ? 'bg-primary text-white' : 'bg-white text-muted'}`}>{s || 'All'}</button>
              ))}
            </div>
          )}
          <div className="overflow-x-auto rounded-xl bg-white shadow">
            <div className="flex items-center justify-between border-b border-line p-4">
              <h5 className="font-bold">{list ? 'My Appointments' : 'Upcoming Appointments'}</h5>
              {!list && <Link to="/patient/appointments" className={`${pill} bg-primary text-white`}>View All</Link>}
            </div>
            <table className="w-full min-w-[640px] text-left text-sm">
              <thead><tr className="text-muted">{['#', 'Doctor', 'Date & Time', 'Symptoms', 'Status', ...(list ? ['Action'] : [])].map((h) => <th key={h} className="p-3">{h}</th>)}</tr></thead>
              <tbody>
                {rows.length === 0 && <tr><td colSpan={6} className="p-8 text-center text-muted">No appointments found.</td></tr>}
                {rows.map((a, i) => (
                  <tr key={a.id} className="border-t border-line">
                    <td className="p-3">{i + 1}</td>
                    <td className="p-3"><div className="flex items-center gap-2"><img src={a.avatar} alt="" className="h-9 w-9 rounded-full object-cover" />
                      <div><p className="font-semibold">Dr. {a.doctor_name}</p><p className="text-muted">{a.specialization}</p></div></div></td>
                    <td className="p-3"><p className="font-semibold">{a.appointment_date}</p><p className="text-muted">{a.appointment_time.slice(0, 5)} · {a.hospital_name || 'Personal Clinic'}</p></td>
                    <td className="p-3">{(a.reason || 'N/A').slice(0, 50)}</td>
                    <td className="p-3"><span className={`rounded-full px-2 py-1 text-xs font-semibold capitalize ${badge[a.status]}`}>{a.status}</span>
                      {list && <p className="mt-1 text-xs text-muted">{a.payment_method} ({a.payment_status})</p>}</td>
                    {list && (
                      <td className="space-x-1 whitespace-nowrap p-3">
                        {['pending', 'approved', 'completed'].includes(a.status) && <a target="_blank" rel="noreferrer" href={`${PHP_BASE}/patient/ticket.php?id=${a.id}`} className={`${pill} border-primary text-primary`}>Ticket</a>}
                        {a.status === 'pending' && <button onClick={() => window.confirm('Cancel this appointment?') && load(a.id)} className={`${pill} border-red-500 text-red-600`}>Cancel</button>}
                        {a.status === 'completed' && <a href={`/patient/feedback?appt_id=${a.id}`} className={`${pill} border-amber-500 text-amber-600`}>Feedback</a>}
                      </td>
                    )}
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
          </>}
        </div>
      </main>
    </div>
  );
}
