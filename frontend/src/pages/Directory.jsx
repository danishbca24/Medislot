import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { inputCls } from '../components/Field';

const card = 'rounded-xl bg-white p-4 shadow';
const chip = 'cursor-pointer rounded-full border border-primary px-3 py-1 text-xs font-semibold transition hover:bg-primary hover:text-white';

export default function Directory({ view }) {
  const [data, setData] = useState(null);
  const [q, setQ] = useState('');
  const [dept, setDept] = useState('');
  const [hosp, setHosp] = useState('');
  const [type, setType] = useState('Private');
  useEffect(() => { fetch('/api/directory.php').then((r) => r.json()).then(setData); }, []);
  useEffect(() => { setQ(''); setDept(''); setHosp(''); }, [view]);
  if (!data?.doctors) return <p className="text-muted">Loading…</p>;

  const { hospitals, departments, doctors, shifts } = data;
  const book = (d, h, day) => `/patient/book-appointment?${new URLSearchParams({ hospital_id: h, dept: d.department_id, doctor_id: d.id, ...(day && { day }) })}`;

  const Doctor = ({ d, only }) => {
    const mine = shifts.filter((s) => s.doctor_id === d.id && (!only || s.hospital_id === only));
    const places = [...new Set(mine.map((s) => s.hospital_id))];
    return (
      <div className={card}>
        <div className="flex gap-3">
          <img src={d.avatar} alt="" className="h-14 w-14 rounded-full object-cover" />
          <div className="text-sm">
            <h6 className="font-bold">Dr. {d.name}</h6>
            <p className="text-muted">{d.specialization} · {d.qualification}</p>
            <p className="text-muted">{d.experience} yrs · ₹{d.fee}{d.rating && <> · <i className="fas fa-star text-amber-500" /> {d.rating}</>}</p>
          </div>
        </div>
        {only && mine.map((s, i) => (
          <p key={i} className="mt-2 text-xs text-muted">{s.day} {s.start_time.slice(0, 5)}-{s.end_time.slice(0, 5)} · {s.building_number}, {s.room_number} · ₹{s.fee}{' '}
            <Link to={book(d, only, s.day)} className="font-semibold text-primary">Book</Link></p>
        ))}
        {!only && (
          <div className="mt-3 flex flex-wrap gap-2">
            {places.map((id) => <Link key={id} to={book(d, id)} className={`${chip} text-primary`}>Book at {hospitals.find((h) => h.id === id)?.name}</Link>)}
          </div>
        )}
      </div>
    );
  };

  const grid = 'grid gap-3 md:grid-cols-2';

  if (view === 'hospitals') return (
    <>
      <h3 className="mb-3 text-xl font-extrabold">Explore Associated Hospitals</h3>
      <div className="mb-3 flex gap-2">
        {['Private', 'Government'].map((t) => <button key={t} onClick={() => { setType(t); setHosp(''); }} className={`${chip} ${type === t ? 'bg-primary text-white' : 'text-primary'}`}>{t}</button>)}
      </div>
      {!hospitals.some((h) => h.ownership === type) && <p className="text-muted">No {type} Hospitals Found</p>}
      <div className="space-y-3">
        {hospitals.filter((h) => h.ownership === type).map((h) => {
          const here = doctors.filter((d) => shifts.some((s) => s.doctor_id === d.id && s.hospital_id === h.id));
          return (
            <div key={h.id} className={card}>
              <button onClick={() => setHosp(hosp === h.id ? '' : h.id)} className="w-full cursor-pointer text-left transition hover:opacity-90">
                <h4 className="text-lg font-extrabold">{h.name}</h4>
                <p className="text-sm text-muted">{h.address} · {h.phone}</p>
                <p className="text-sm text-primary">{[...new Set(here.map((d) => d.dept_name))].join(', ')}</p>
              </button>
              {hosp === h.id && <div className={`mt-3 ${grid}`}>{here.map((d) => <Doctor key={d.id} d={d} only={h.id} />)}</div>}
            </div>
          );
        })}
      </div>
    </>
  );

  const found = doctors.filter((d) =>
    (!dept || d.department_id === dept) && (!hosp || shifts.some((s) => s.doctor_id === d.id && s.hospital_id === hosp)) &&
    `${d.name} ${d.specialization} ${d.dept_name}`.toLowerCase().includes(q.toLowerCase()));

  if (view === 'specializations') return (
    <>
      <h4 className="mb-3 text-xl font-extrabold">Browse by Medical Specializations</h4>
      <div className="mb-4 grid grid-cols-2 gap-3 md:grid-cols-4">
        {departments.map((x) => (
          <button key={x.id} onClick={() => setDept(x.id)} className={`${card} cursor-pointer text-left transition hover:-translate-y-0.5 hover:shadow-md ${dept === x.id ? 'ring-2 ring-primary' : ''}`}>
            <h5 className="font-bold">{x.name}</h5>
            <p className="text-xs text-muted">{x.description}</p>
            <p className="mt-1 text-xs font-semibold text-primary">{doctors.filter((d) => d.department_id === x.id).length} doctors</p>
          </button>
        ))}
      </div>
      {dept && !found.length && <p className="text-muted">No Doctors Found</p>}
      {dept && <div className={grid}>{found.map((d) => <Doctor key={d.id} d={d} />)}</div>}
    </>
  );

  const select = (value, set, list, empty) => (
    <select value={value} onChange={(e) => set(e.target.value)} className={`${inputCls} cursor-pointer rounded-lg`}>
      <option value="">{empty}</option>
      {list.map((x) => <option key={x.id} value={x.id}>{x.name}</option>)}
    </select>
  );
  return (
    <>
      <div className="mb-4 grid gap-2 md:grid-cols-3">
        <input value={q} onChange={(e) => setQ(e.target.value)} placeholder="e.g. John, Cardiology..." className={`${inputCls} rounded-lg`} />
        {select(dept, setDept, departments, 'All Departments')}
        {select(hosp, setHosp, hospitals, 'All Hospitals')}
      </div>
      {!found.length && <p className="text-muted">No Doctors Found</p>}
      <div className={grid}>{found.map((d) => <Doctor key={d.id} d={d} />)}</div>
    </>
  );
}
