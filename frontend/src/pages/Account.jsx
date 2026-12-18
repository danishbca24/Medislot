import { useEffect, useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import Field, { Alert, buttonCls, inputCls } from '../components/Field';
import { PHP_BASE } from '../api';

const card = 'rounded-xl bg-white p-5 shadow';

export default function Account({ view }) {
  const [data, setData] = useState(null);
  const [msg, setMsg] = useState(null);
  const [params] = useSearchParams();
  const load = () => fetch('/api/account.php').then((r) => r.json()).then(setData);
  useEffect(() => { load(); setMsg(null); }, [view]);
  if (!data?.profile) return <p className="text-muted">Loading…</p>;

  async function submit(e, action) {
    e.preventDefault();
    const form = e.target;
    const body = new FormData(form);
    body.append('action', action);
    const res = await fetch('/api/account.php', { method: 'POST', headers: { 'X-App': 'medislot' }, body });
    const out = await res.json().catch(() => ({ error: 'Server error.' }));
    setMsg(out);
    if (!out.error) {
      if (action !== 'profile') form.reset();
      load();
    }
  }
  const notice = msg && <Alert type={msg.error ? 'error' : 'success'}>{msg.error || msg.message}</Alert>;
  const p = data.profile;

  if (view === 'prescriptions') return (
    <div className="space-y-3">
      {!data.prescriptions.length && <p className="text-muted">No prescriptions yet.</p>}
      {data.prescriptions.map((x) => (
        <div key={x.id} className={`${card} text-sm`}>
          <h5 className="font-bold">Dr. {x.doctor_name} · {x.appointment_date}</h5>
          {[['medicines', 'Medicines'], ['instructions', 'Dosage'], ['diagnosis', 'Notes']].map(([k, t]) => x[k] && <p key={k} className="mt-2 whitespace-pre-line"><b>{t}:</b> {x[k]}</p>)}
          {x.file_path && <a href={`${PHP_BASE}/uploads/prescriptions/${x.file_path}`} target="_blank" rel="noreferrer" className="mt-2 inline-block font-semibold text-primary"><i className="fas fa-download mr-1" />Download PDF</a>}
        </div>
      ))}
    </div>
  );

  if (view === 'feedback') return (
    <div className="mx-auto max-w-2xl space-y-3">
      <form onSubmit={(e) => submit(e, 'feedback')} className={card}>
        {notice}
        <select name="appointment_id" required key={data.eligible.length} defaultValue={params.get('appt_id') || ''} className={`${inputCls} mb-3 cursor-pointer rounded-lg`}>
          <option value="">Select a completed appointment</option>
          {data.eligible.map((a) => <option key={a.id} value={a.id}>Dr. {a.doctor_name} · {a.appointment_date}</option>)}
        </select>
        <select name="rating" required className={`${inputCls} mb-3 cursor-pointer rounded-lg`}>
          <option value="">Rating</option>
          {[5, 4, 3, 2, 1].map((n) => <option key={n} value={n}>{'★'.repeat(n)}</option>)}
        </select>
        <textarea name="message" rows={3} placeholder="Your feedback" className={`${inputCls} mb-3 rounded-lg`} />
        <button className={buttonCls}>Submit Feedback</button>
      </form>
      {data.feedback.map((f) => (
        <div key={f.id} className={`${card} text-sm`}><b>Dr. {f.doctor_name}</b> <span className="text-amber-500">{'★'.repeat(f.rating)}</span><p>{f.message}</p></div>
      ))}
    </div>
  );

  if (view === 'change-password') return (
    <form onSubmit={(e) => submit(e, 'password')} className={`${card} mx-auto max-w-md`}>
      {notice}
      <Field label="Current Password" type="password" name="current_password" required />
      <Field label="New Password" type="password" name="new_password" minLength={6} required />
      <Field label="Confirm New Password" type="password" name="confirm_password" minLength={6} required />
      <button className={buttonCls}>Change Password</button>
    </form>
  );

  return (
    <form onSubmit={(e) => submit(e, 'profile')} className={`${card} mx-auto max-w-2xl`}>
      {notice}
      <p className="mb-3 text-sm text-muted">{p.email}</p>
      <Field label="Full Name" name="name" defaultValue={p.name} required />
      <Field label="Phone" name="phone" defaultValue={p.phone || ''} />
      <Field label="Date of Birth" type="date" name="dob" defaultValue={p.dob || ''} />
      {[['gender', 'Gender', ['Male', 'Female', 'Other']], ['blood_group', 'Blood Group', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-']]].map(([name, title, list]) => (
        <label key={name} className="mb-4 block"><span className="mb-2 block text-sm font-semibold text-muted">{title}</span>
          <select name={name} defaultValue={p[name] || ''} className={`${inputCls} cursor-pointer rounded-lg`}>
            <option value="">Select</option>{list.map((x) => <option key={x}>{x}</option>)}
          </select>
        </label>
      ))}
      <label className="mb-4 block"><span className="mb-2 block text-sm font-semibold text-muted">Address</span>
        <textarea name="address" rows={2} defaultValue={p.address || ''} className={`${inputCls} rounded-lg`} />
      </label>
      <Field label="Profile Photo" type="file" name="image" accept="image/*" />
      <button className={buttonCls}>Save Changes</button>
    </form>
  );
}
