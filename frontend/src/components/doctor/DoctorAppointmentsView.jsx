import { useEffect, useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import {
  cardCls,
  docInputCls,
  docSelectCls,
  formatDate,
  formatTime,
  getAvatarFallback,
  getPatientAvatarUrl,
} from './doctorUtils';
import { AppointmentActions, EmptyState, StatusBadge } from './DoctorWidgets';

const STATUS_OPTIONS = [
  { value: '', label: 'All Statuses' },
  { value: 'pending', label: 'Pending' },
  { value: 'approved', label: 'Approved' },
  { value: 'completed', label: 'Completed' },
  { value: 'rejected', label: 'Rejected' },
  { value: 'cancelled', label: 'Cancelled' },
];

export default function DoctorAppointmentsView({ appointments, busyId, onUpdateStatus }) {
  const [searchParams, setSearchParams] = useSearchParams();
  const [statusFilter, setStatusFilter] = useState(searchParams.get('status') || '');
  const [dateFilter, setDateFilter] = useState(searchParams.get('date') || '');
  const [patientFilter, setPatientFilter] = useState(searchParams.get('patient_id') || '');
  const [query, setQuery] = useState('');

  useEffect(() => {
    const s = searchParams.get('status') || '';
    const p = searchParams.get('patient_id') || '';
    const d = searchParams.get('date') || '';
    setStatusFilter(s);
    setPatientFilter(p);
    setDateFilter(d);
  }, [searchParams]);

  const filtered = appointments.filter((a) => {
    if (statusFilter && a.status !== statusFilter) return false;
    if (dateFilter && a.appointment_date !== dateFilter) return false;
    if (patientFilter && String(a.patient_id) !== String(patientFilter)) return false;
    if (query.trim()) {
      const q = query.trim().toLowerCase();
      const hay = `${a.patient_name || ''} ${a.patient_email || ''} ${a.phone || ''} ${a.reason || ''} ${a.hospital_name || ''}`.toLowerCase();
      if (!hay.includes(q)) return false;
    }
    return true;
  });

  const hasFilters = Boolean(statusFilter || dateFilter || patientFilter || query.trim());

  const resetFilters = () => {
    setStatusFilter('');
    setDateFilter('');
    setPatientFilter('');
    setQuery('');
    if (searchParams.toString()) setSearchParams({});
  };

  const countFor = (st) => (st ? appointments.filter((a) => a.status === st).length : appointments.length);

  return (
    <div className="space-y-4">
      {/* Quick Status Tabs */}
      <div className="flex flex-wrap gap-2">
        {STATUS_OPTIONS.map((opt) => {
          const active = statusFilter === opt.value;
          const count = countFor(opt.value);
          return (
            <button
              key={opt.value || 'all'}
              type="button"
              onClick={() => {
                setStatusFilter(opt.value);
                if (searchParams.get('status')) {
                  const next = new URLSearchParams(searchParams);
                  if (opt.value) next.set('status', opt.value);
                  else next.delete('status');
                  setSearchParams(next);
                }
              }}
              className={`inline-flex cursor-pointer items-center gap-2 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition ${
                active
                  ? 'border-emerald-600 bg-emerald-600 text-white shadow-sm'
                  : 'border-slate-200 bg-white text-slate-600 hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700'
              }`}
            >
              <span>{opt.label}</span>
              <span
                className={`rounded-full px-1.5 py-0.5 text-[10px] font-bold ${
                  active ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600'
                }`}
              >
                {count}
              </span>
            </button>
          );
        })}
      </div>

      {/* Filter Bar */}
      <div className={`${cardCls} p-4`}>
        <div className="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
          <div className="lg:col-span-4">
            <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
              Search Patient / Symptoms
            </label>
            <div className="relative">
              <i className="fas fa-search pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-muted" />
              <input
                type="search"
                value={query}
                onChange={(e) => setQuery(e.target.value)}
                placeholder="Name, phone, reason, hospital..."
                className={`${docInputCls} pl-9`}
              />
            </div>
          </div>

          <div className="lg:col-span-3">
            <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
              Status
            </label>
            <select
              value={statusFilter}
              onChange={(e) => setStatusFilter(e.target.value)}
              className={docSelectCls}
            >
              {STATUS_OPTIONS.map((opt) => (
                <option key={opt.value || 'all'} value={opt.value}>
                  {opt.label}
                </option>
              ))}
            </select>
          </div>

          <div className="lg:col-span-3">
            <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
              Appointment Date
            </label>
            <input
              type="date"
              value={dateFilter}
              onChange={(e) => setDateFilter(e.target.value)}
              className={`${docInputCls} cursor-pointer`}
            />
          </div>

          <div className="flex items-center gap-2 lg:col-span-2">
            <button
              type="button"
              disabled={!hasFilters}
              onClick={resetFilters}
              className="inline-flex w-full cursor-pointer items-center justify-center gap-1.5 rounded-lg border border-line bg-slate-50 px-3 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50"
            >
              <i className="fas fa-undo text-xs" />
              <span>Reset</span>
            </button>
          </div>
        </div>

        {patientFilter && (
          <div className="mt-3 flex items-center justify-between rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-xs text-emerald-800">
            <span>
              <i className="fas fa-filter mr-1.5" />
              Showing appointment history for selected patient
            </span>
            <button
              type="button"
              onClick={resetFilters}
              className="cursor-pointer font-bold underline hover:text-emerald-950"
            >
              Show all patients
            </button>
          </div>
        )}
      </div>

      {/* Appointments Table Card */}
      <div className={cardCls}>
        <div className="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 px-5 py-4">
          <div className="flex items-center gap-2.5">
            <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
              <i className="fas fa-calendar-check text-sm" />
            </span>
            <div>
              <h2 className="text-base font-bold text-ink">
                Appointments <span className="text-sm font-semibold text-muted">({filtered.length})</span>
              </h2>
            </div>
          </div>
          {hasFilters && (
            <span className="text-xs text-muted">
              Filtered from {appointments.length} total
            </span>
          )}
        </div>

        {filtered.length === 0 ? (
          <EmptyState
            icon="fa-calendar-times"
            title={hasFilters ? 'No matching appointments found' : 'No appointments yet'}
            description={
              hasFilters
                ? 'Try clearing or adjusting your status, date, or search filters to view appointments.'
                : 'When patients book appointments with you, they will appear here for review and management.'
            }
            action={
              hasFilters ? (
                <button
                  type="button"
                  onClick={resetFilters}
                  className="inline-flex cursor-pointer items-center gap-2 rounded-full bg-emerald-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-emerald-700"
                >
                  <i className="fas fa-undo" />
                  <span>Clear Filters</span>
                </button>
              ) : null
            }
          />
        ) : (
          <>
            {/* Desktop Responsive Table */}
            <div className="hidden overflow-x-auto md:block">
              <table className="w-full min-w-[780px] text-left text-sm">
                <thead className="border-b border-slate-100 bg-slate-50/70 text-xs uppercase tracking-wider text-muted">
                  <tr>
                    <th className="px-5 py-3 font-semibold">#</th>
                    <th className="px-4 py-3 font-semibold">Patient</th>
                    <th className="px-4 py-3 font-semibold">Date &amp; Time</th>
                    <th className="px-4 py-3 font-semibold">Symptoms / Reason</th>
                    <th className="px-4 py-3 font-semibold">Status</th>
                    <th className="px-5 py-3 font-semibold">Actions</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100">
                  {filtered.map((a, i) => (
                    <tr key={a.id} className="align-top transition hover:bg-slate-50/80">
                      <td className="px-5 py-4 text-xs font-semibold text-muted">{i + 1}</td>
                      <td className="px-4 py-4">
                        <div className="flex items-start gap-3">
                          <img
                            src={getPatientAvatarUrl(a)}
                            alt={a.patient_name}
                            onError={(e) => {
                              e.currentTarget.src = getAvatarFallback(a.patient_name, '10b981');
                            }}
                            className="h-10 w-10 flex-shrink-0 rounded-full object-cover ring-1 ring-slate-200"
                          />
                          <div className="min-w-0">
                            <p className="font-bold text-ink">{a.patient_name}</p>
                            <p className="text-xs text-muted">
                              {[a.phone, a.gender].filter(Boolean).join(' · ') || 'No contact info'}
                            </p>
                            {a.blood_group && (
                              <span className="mt-1 inline-block rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-bold text-red-700">
                                {a.blood_group}
                              </span>
                            )}
                          </div>
                        </div>
                      </td>
                      <td className="px-4 py-4">
                        <p className="font-semibold text-ink">{formatDate(a.appointment_date)}</p>
                        <p className="text-xs font-medium text-emerald-700">{formatTime(a.appointment_time)}</p>
                        {(a.hospital_name || a.building_number || a.room_number) && (
                          <div className="mt-1.5 inline-flex max-w-[220px] flex-col rounded-md border border-slate-200 bg-slate-50 px-2 py-1 text-[11px] text-slate-600">
                            {a.hospital_name && (
                              <span className="truncate font-medium">
                                <i className="fas fa-hospital mr-1 text-emerald-600" />
                                {a.hospital_name}
                              </span>
                            )}
                            {(a.building_number || a.room_number) && (
                              <span className="truncate text-muted">
                                <i className="fas fa-door-open mr-1 text-blue-500" />
                                {[a.building_number, a.room_number].filter(Boolean).join(', ')}
                              </span>
                            )}
                          </div>
                        )}
                      </td>
                      <td className="max-w-[240px] px-4 py-4 text-xs leading-relaxed text-slate-600">
                        <p className="break-words">{a.reason || 'No symptoms specified'}</p>
                      </td>
                      <td className="px-4 py-4">
                        <StatusBadge status={a.status} />
                        {a.payment_method && (
                          <p className="mt-1.5 text-[11px] text-muted">
                            {a.payment_method}
                            {a.payment_status ? ` (${a.payment_status})` : ''}
                          </p>
                        )}
                      </td>
                      <td className="px-5 py-4">
                        <AppointmentActions appt={a} busyId={busyId} onUpdateStatus={onUpdateStatus} />
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>

            {/* Mobile Card Layout */}
            <div className="divide-y divide-slate-100 md:hidden">
              {filtered.map((a) => (
                <div key={a.id} className="space-y-3 p-4">
                  <div className="flex items-start justify-between gap-2">
                    <div className="flex min-w-0 items-center gap-3">
                      <img
                        src={getPatientAvatarUrl(a)}
                        alt={a.patient_name}
                        onError={(e) => {
                          e.currentTarget.src = getAvatarFallback(a.patient_name, '10b981');
                        }}
                        className="h-10 w-10 flex-shrink-0 rounded-full object-cover"
                      />
                      <div className="min-w-0">
                        <p className="truncate font-bold text-ink">{a.patient_name}</p>
                        <p className="truncate text-xs text-muted">
                          {[a.phone, a.gender, a.blood_group].filter(Boolean).join(' · ') || 'Patient'}
                        </p>
                      </div>
                    </div>
                    <StatusBadge status={a.status} />
                  </div>

                  <div className="flex flex-wrap gap-x-4 gap-y-1 rounded-lg bg-slate-50 px-3 py-2 text-xs">
                    <span className="font-semibold text-ink">
                      <i className="fas fa-calendar-day mr-1.5 text-emerald-600" />
                      {formatDate(a.appointment_date)}
                    </span>
                    <span className="font-semibold text-emerald-700">
                      <i className="fas fa-clock mr-1.5" />
                      {formatTime(a.appointment_time)}
                    </span>
                    {a.hospital_name && (
                      <span className="text-muted">
                        <i className="fas fa-hospital mr-1.5 text-emerald-600" />
                        {a.hospital_name}
                      </span>
                    )}
                  </div>

                  <p className="break-words text-xs text-slate-600">
                    <span className="font-semibold text-ink">Reason:</span> {a.reason || 'No symptoms specified'}
                  </p>

                  <AppointmentActions appt={a} busyId={busyId} onUpdateStatus={onUpdateStatus} />
                </div>
              ))}
            </div>
          </>
        )}
      </div>
    </div>
  );
}
