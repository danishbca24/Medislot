import { useEffect, useState } from 'react';
import { useNavigate, useSearchParams } from 'react-router-dom';
import { inputCls, buttonCls, Alert } from '../components/Field';

const json = (url) => fetch(url).then((r) => r.json());
const ajax = (q) => json(`/patient/book-appointment.php?${new URLSearchParams(q)}`);
const label = 'mb-2 block text-sm font-semibold';

function Select({ title, value, onChange, items, empty }) {
  return (
    <label className="mb-4 block"><span className={label}>{title} *</span>
      <select required value={value} onChange={(e) => onChange(e.target.value)} disabled={!items.length} className={`${inputCls} cursor-pointer rounded-lg`}>
        <option value="">{empty}</option>
        {items.map((i) => <option key={i.id} value={i.id}>{i.name}{i.ownership && ` (${i.ownership === 'Government' ? 'Govt' : 'Private'})`}</option>)}
      </select>
    </label>
  );
}

function nextDate(day) {
  if (!day) return '';
  const d = new Date();
  for (let i = 0; i < 7; i++, d.setDate(d.getDate() + 1))
    if (d.toLocaleDateString('en-US', { weekday: 'long' }) === day) return d.toLocaleDateString('en-CA');
  return '';
}

export default function Book() {
  const [params] = useSearchParams();
  const navigate = useNavigate();
  const [hospitals, setHospitals] = useState([]);
  const [specs, setSpecs] = useState([]);
  const [doctors, setDoctors] = useState([]);
  const [days, setDays] = useState([]);
  const [slots, setSlots] = useState(null);
  const [f, setF] = useState({ hospital_id: params.get('hospital_id') || '', dept: params.get('dept') || '', doctor_id: params.get('doctor_id') || '', appointment_date: nextDate(params.get('day')), appointment_time: '', symptoms: '', payment_method: 'Pay at Hospital', transaction_id: '' });
  const [error, setError] = useState('');
  const set = (v) => setF((old) => ({ ...old, ...v }));

  useEffect(() => { json('/api/booking.php').then(setHospitals); }, []);
  useEffect(() => {
    setSpecs([]);
    if (f.hospital_id) ajax({ ajax_get_specializations: 1, hospital_id: f.hospital_id }).then(setSpecs);
  }, [f.hospital_id]);
  useEffect(() => {
    setDoctors([]);
    if (f.dept) ajax({ ajax_get_doctors: 1, hospital_id: f.hospital_id, dept_id: f.dept }).then(setDoctors);
  }, [f.hospital_id, f.dept]);
  useEffect(() => {
    setDays([]);
    if (f.doctor_id) ajax({ ajax_get_doctor_days: 1, hospital_id: f.hospital_id, doctor_id: f.doctor_id }).then(setDays);
  }, [f.hospital_id, f.doctor_id]);
  useEffect(() => {
    setSlots(null);
    let stale = false;
    if (f.doctor_id && f.appointment_date)
      ajax({ ajax_slots: 1, doctor_id: f.doctor_id, hospital_id: f.hospital_id, date: f.appointment_date }).then((s) => !stale && setSlots(s));
    return () => { stale = true; };
  }, [f.hospital_id, f.doctor_id, f.appointment_date]);

  const dayName = f.appointment_date && new Date(`${f.appointment_date}T00:00`).toLocaleDateString('en-US', { weekday: 'long' });
  const schedule = days.find((d) => d.day === dayName);
  const online = f.payment_method === 'Online UPI Scan';

  async function submit(e) {
    e.preventDefault();
    setError('');
    const res = await fetch('/api/booking.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(f) });
    const data = await res.json().catch(() => ({ error: 'Server error.' }));
    if (data.error) return setError(data.error);
    window.alert('Appointment booked successfully! Waiting for doctor approval.');
    navigate('/patient/appointments');
  }

  return (
    <form onSubmit={submit} className="mx-auto max-w-2xl rounded-xl bg-white p-5 shadow">
      <h5 className="mb-4 font-bold"><i className="fas fa-stethoscope mr-2 text-primary" />New Booking Form</h5>
      {error && <Alert>{error}</Alert>}
      <Select title="Select Hospital / Chamber" empty="-- Choose a location --" items={hospitals} value={f.hospital_id}
        onChange={(v) => set({ hospital_id: v, dept: '', doctor_id: '', appointment_date: '', appointment_time: '' })} />
      <Select title="Select Specialization" empty="-- Choose a specialization --" items={specs} value={f.dept}
        onChange={(v) => set({ dept: v, doctor_id: '', appointment_date: '', appointment_time: '' })} />
      <Select title="Select Doctor" empty="-- Choose a doctor --" items={doctors} value={f.doctor_id}
        onChange={(v) => set({ doctor_id: v, appointment_date: '', appointment_time: '' })} />
      {days.length > 0 && <p className="mb-4 text-sm font-semibold text-primary">{days.map((d) => `${d.day}: ${d.start_time} - ${d.end_time}`).join(', ')}</p>}
      <label className="mb-4 block"><span className={label}>Appointment Date *</span>
        <input type="date" required min={new Date().toLocaleDateString('en-CA')} value={f.appointment_date} disabled={!f.doctor_id}
          onChange={(e) => set({ appointment_date: e.target.value, appointment_time: '' })} className={`${inputCls} cursor-pointer rounded-lg`} />
      </label>
      {slots && (
        <div className="mb-4"><span className={label}>Available Time Slots *</span>
          {!slots.length && <p className="text-sm text-danger">No available slots for selected doctor on this date.</p>}
          <div className="flex flex-wrap gap-2">
            {slots.map((s) => (
              <button type="button" key={s} onClick={() => set({ appointment_time: s })}
                className={`cursor-pointer rounded-full border border-primary px-3 py-1 text-sm transition ${f.appointment_time === s ? 'bg-primary text-white' : 'text-primary hover:bg-primary-light'}`}>{s}</button>
            ))}
          </div>
        </div>
      )}
      {f.appointment_time && (
        <div className="mb-4"><span className={label}>Select Payment Option *</span>
          <div className="grid gap-2 sm:grid-cols-2">
            {[['Pay at Hospital', 'Pay at Hospital', 'Pay cash/card directly at the desk counter'],
              ['Online UPI Scan', 'Online / UPI (QR Scan)', 'Scan and pay now for instant ticket generation']].map(([v, title, note]) => (
              <button type="button" key={v} onClick={() => set({ payment_method: v })}
                className={`cursor-pointer rounded-lg border-2 p-3 transition ${f.payment_method === v ? 'border-primary bg-primary/5' : 'border-line hover:border-primary/40'}`}>
                <span className="block font-bold">{title}</span><span className="text-xs text-muted">{note}</span>
              </button>
            ))}
          </div>
          {online && (
            <div className="mt-3 rounded-lg border border-line bg-slate-50 p-4 text-center text-sm">
              <p className="font-bold">Payable Amount: ₹{Number(schedule?.fee || 0).toFixed(2)}</p>
              <div className="mx-auto my-3 h-40 w-40 border-4 border-black bg-[repeating-linear-gradient(45deg,#000,#000_5px,#fff_5px,#fff_10px)]" />
              <p className="mb-2">MediSlot Healthcare Ltd. · UPI ID: <b>medislot@upi</b></p>
              <input required pattern="[0-9]{12}" maxLength={12} placeholder="12-digit UPI reference number" value={f.transaction_id}
                onChange={(e) => set({ transaction_id: e.target.value })} className={`${inputCls} rounded-lg text-center`} />
            </div>
          )}
        </div>
      )}
      <label className="mb-4 block"><span className={label}>Symptoms / Reason for Visit</span>
        <textarea rows={3} placeholder="Describe your symptoms briefly..." value={f.symptoms} onChange={(e) => set({ symptoms: e.target.value })} className={`${inputCls} rounded-lg`} />
      </label>
      <button disabled={!f.appointment_time} className={buttonCls}>Book Appointment</button>
    </form>
  );
}
