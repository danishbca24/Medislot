import { useState } from 'react';
import { Link } from 'react-router-dom';
import {
  cardCls,
  docInputCls,
  formatDate,
  getAvatarFallback,
  getPatientAvatarUrl,
} from './doctorUtils';
import { EmptyState } from './DoctorWidgets';

export default function DoctorPatientsView({ appointments }) {
  const [query, setQuery] = useState('');

  // Aggregate unique patients from appointments (preserving existing real data)
  const patientMap = new Map();
  appointments.forEach((a) => {
    const existing = patientMap.get(a.patient_id);
    if (!existing) {
      patientMap.set(a.patient_id, {
        ...a,
        totalVisits: 1,
        lastVisit: a.appointment_date,
      });
    } else {
      existing.totalVisits += 1;
      if (a.appointment_date > existing.lastVisit) {
        existing.lastVisit = a.appointment_date;
      }
    }
  });

  const patients = [...patientMap.values()];
  const filtered = patients.filter((p) => {
    if (!query.trim()) return true;
    const q = query.trim().toLowerCase();
    return `${p.patient_name || ''} ${p.patient_email || ''} ${p.phone || ''} ${p.blood_group || ''}`
      .toLowerCase()
      .includes(q);
  });

  return (
    <div className="space-y-4">
      {/* Search Bar */}
      <div className={`${cardCls} flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between`}>
        <div className="relative flex-1 sm:max-w-sm">
          <i className="fas fa-search pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-muted" />
          <input
            type="search"
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            placeholder="Search patients by name, email, phone..."
            className={`${docInputCls} pl-9`}
          />
        </div>
        <div className="flex items-center gap-2 text-xs font-semibold text-muted">
          <span className="rounded-full bg-emerald-50 px-3 py-1 text-emerald-700">
            {filtered.length} {filtered.length === 1 ? 'Patient' : 'Patients'}
          </span>
        </div>
      </div>

      {/* Patients List */}
      <div className={cardCls}>
        <div className="flex items-center gap-2.5 border-b border-slate-100 px-5 py-4">
          <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
            <i className="fas fa-users text-sm" />
          </span>
          <h2 className="text-base font-bold text-ink">My Patients</h2>
        </div>

        {filtered.length === 0 ? (
          <EmptyState
            icon="fa-users-slash"
            title={query.trim() ? 'No matching patients found' : 'No patients yet'}
            description={
              query.trim()
                ? 'Try searching with a different patient name, phone number, or blood group.'
                : 'Patients who book appointments with you will automatically appear in your patient directory.'
            }
            action={
              query.trim() ? (
                <button
                  type="button"
                  onClick={() => setQuery('')}
                  className="inline-flex cursor-pointer items-center gap-2 rounded-full bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700"
                >
                  <i className="fas fa-times" />
                  <span>Clear Search</span>
                </button>
              ) : null
            }
          />
        ) : (
          <>
            {/* Desktop Table */}
            <div className="hidden overflow-x-auto md:block">
              <table className="w-full min-w-[700px] text-left text-sm">
                <thead className="border-b border-slate-100 bg-slate-50/70 text-xs uppercase tracking-wider text-muted">
                  <tr>
                    <th className="px-5 py-3 font-semibold">#</th>
                    <th className="px-4 py-3 font-semibold">Patient</th>
                    <th className="px-4 py-3 font-semibold">Contact</th>
                    <th className="px-4 py-3 font-semibold">Blood Group</th>
                    <th className="px-4 py-3 font-semibold">Total Visits</th>
                    <th className="px-4 py-3 font-semibold">Last Visit</th>
                    <th className="px-5 py-3 font-semibold">Action</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100">
                  {filtered.map((p, idx) => (
                    <tr key={p.patient_id} className="transition hover:bg-slate-50/80">
                      <td className="px-5 py-3.5 text-xs font-semibold text-muted">{idx + 1}</td>
                      <td className="px-4 py-3.5">
                        <div className="flex items-center gap-3">
                          <img
                            src={getPatientAvatarUrl(p)}
                            alt={p.patient_name}
                            onError={(e) => {
                              e.currentTarget.src = getAvatarFallback(p.patient_name, '10b981');
                            }}
                            className="h-9 w-9 flex-shrink-0 rounded-full object-cover ring-1 ring-slate-200"
                          />
                          <div className="min-w-0">
                            <p className="truncate font-semibold text-ink">{p.patient_name}</p>
                            <p className="truncate text-xs text-muted">
                              {[p.patient_email, p.gender].filter(Boolean).join(' · ') || '—'}
                            </p>
                          </div>
                        </div>
                      </td>
                      <td className="px-4 py-3.5 text-slate-600">{p.phone || '—'}</td>
                      <td className="px-4 py-3.5">
                        {p.blood_group ? (
                          <span className="inline-flex rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-bold text-red-700 ring-1 ring-inset ring-red-600/20">
                            {p.blood_group}
                          </span>
                        ) : (
                          <span className="text-muted">—</span>
                        )}
                      </td>
                      <td className="px-4 py-3.5">
                        <span className="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-bold text-emerald-700">
                          {p.totalVisits} {p.totalVisits === 1 ? 'visit' : 'visits'}
                        </span>
                      </td>
                      <td className="px-4 py-3.5 text-xs font-medium text-slate-600">
                        {formatDate(p.lastVisit)}
                      </td>
                      <td className="px-5 py-3.5">
                        <Link
                          to={`/doctor/appointments?patient_id=${p.patient_id}`}
                          className="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-emerald-600 px-3 py-1 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-600 hover:text-white"
                        >
                          <i className="fas fa-history" />
                          <span>History</span>
                        </Link>
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>

            {/* Mobile Cards */}
            <div className="divide-y divide-slate-100 md:hidden">
              {filtered.map((p) => (
                <div key={p.patient_id} className="space-y-3 p-4">
                  <div className="flex items-start justify-between gap-2">
                    <div className="flex min-w-0 items-center gap-3">
                      <img
                        src={getPatientAvatarUrl(p)}
                        alt={p.patient_name}
                        onError={(e) => {
                          e.currentTarget.src = getAvatarFallback(p.patient_name, '10b981');
                        }}
                        className="h-10 w-10 flex-shrink-0 rounded-full object-cover"
                      />
                      <div className="min-w-0">
                        <p className="truncate font-bold text-ink">{p.patient_name}</p>
                        <p className="truncate text-xs text-muted">{p.phone || p.patient_email || '—'}</p>
                      </div>
                    </div>
                    {p.blood_group && (
                      <span className="rounded-full bg-red-50 px-2.5 py-0.5 text-xs font-bold text-red-700">
                        {p.blood_group}
                      </span>
                    )}
                  </div>
                  <div className="flex items-center justify-between text-xs text-muted">
                    <span>
                      <b className="text-ink">{p.totalVisits}</b> visit(s) · Last: {formatDate(p.lastVisit)}
                    </span>
                    <Link
                      to={`/doctor/appointments?patient_id=${p.patient_id}`}
                      className="inline-flex cursor-pointer items-center gap-1 rounded-full border border-emerald-600 px-3 py-1 font-semibold text-emerald-700"
                    >
                      <i className="fas fa-history" />
                      <span>History</span>
                    </Link>
                  </div>
                </div>
              ))}
            </div>
          </>
        )}
      </div>
    </div>
  );
}
