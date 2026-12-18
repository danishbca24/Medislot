import { Link } from 'react-router-dom';
import {
  cardCls,
  formatCurrency,
  formatDate,
  formatDoctorName,
  formatTime,
  getAvatarFallback,
  getDoctorAvatarUrl,
  getPatientAvatarUrl,
} from './doctorUtils';
import { AppointmentActions, EmptyState, StatusBadge } from './DoctorWidgets';

export default function DoctorDashboardView({ data, busyId, onUpdateStatus }) {
  const { profile, appointments: all, today } = data;
  const todays = all.filter((a) => a.appointment_date === today);
  const todaysDue = todays.filter((a) => ['pending', 'approved'].includes(a.status));
  const upcoming = all.filter((a) => a.appointment_date > today && ['pending', 'approved'].includes(a.status));
  const completed = all.filter((a) => a.status === 'completed');
  const pending = all.filter((a) => a.status === 'pending');

  const stats = [
    {
      label: "Today's Appointments",
      value: todaysDue.length,
      sub: todays.length > todaysDue.length ? `${todays.length} total today` : formatDate(today),
      icon: 'fa-calendar-day',
      accent: 'bg-blue-50 text-blue-600',
      ring: 'hover:border-blue-300',
      to: '/doctor/appointments',
    },
    {
      label: 'Upcoming',
      value: upcoming.length,
      sub: 'Scheduled future visits',
      icon: 'fa-calendar-check',
      accent: 'bg-emerald-50 text-emerald-600',
      ring: 'hover:border-emerald-300',
      to: '/doctor/appointments?status=approved',
    },
    {
      label: 'Completed',
      value: completed.length,
      sub: 'All-time consultations',
      icon: 'fa-check-double',
      accent: 'bg-teal-50 text-teal-600',
      ring: 'hover:border-teal-300',
      to: '/doctor/appointments?status=completed',
    },
    {
      label: 'Pending Approval',
      value: pending.length,
      sub: 'Awaiting your review',
      icon: 'fa-clock',
      accent: 'bg-amber-50 text-amber-600',
      ring: 'hover:border-amber-300',
      to: '/doctor/appointments?status=pending',
    },
  ];

  return (
    <div className="space-y-5">
      {/* Welcome Banner */}
      <div className="overflow-hidden rounded-2xl bg-gradient-to-r from-[#064e3b] via-[#065f46] to-[#10b981] p-5 text-white shadow-md sm:p-6">
        <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
          <div className="flex items-center gap-4">
            <img
              src={getDoctorAvatarUrl(profile)}
              alt={formatDoctorName(profile.name)}
              onError={(e) => {
                e.currentTarget.src = getAvatarFallback(profile.name, '059669');
              }}
              className="h-16 w-16 flex-shrink-0 rounded-full border-2 border-white/40 bg-white/10 object-cover shadow"
            />
            <div className="min-w-0">
              <h2 className="truncate text-xl font-extrabold sm:text-2xl">
                Welcome, {formatDoctorName(profile.name)}!
              </h2>
              <div className="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-emerald-100 sm:text-sm">
                {(profile.dept_name || profile.specialization) && (
                  <span>
                    <i className="fas fa-stethoscope mr-1.5" />
                    {[profile.dept_name, profile.specialization].filter(Boolean).join(' · ')}
                  </span>
                )}
                {profile.experience > 0 && (
                  <span>
                    <i className="fas fa-briefcase-medical mr-1.5" />
                    {profile.experience} yrs exp.
                  </span>
                )}
                {Number(profile.fee) > 0 && (
                  <span>
                    <i className="fas fa-indian-rupee-sign mr-1" />
                    {formatCurrency(profile.fee)}
                  </span>
                )}
              </div>
            </div>
          </div>

          <div className="flex flex-wrap gap-2">
            <Link
              to="/doctor/appointments"
              className="inline-flex cursor-pointer items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-bold text-emerald-800 shadow-sm transition hover:bg-emerald-50"
            >
              <i className="fas fa-calendar-check" />
              <span>Manage Appointments</span>
            </Link>
            <Link
              to="/doctor/schedule"
              className="inline-flex cursor-pointer items-center gap-2 rounded-full border border-white/30 bg-white/10 px-4 py-2 text-xs font-bold text-white transition hover:bg-white/20"
            >
              <i className="fas fa-clock" />
              <span>My Schedule</span>
            </Link>
          </div>
        </div>
      </div>

      {/* Stat Cards */}
      <div className="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        {stats.map((s) => (
          <Link
            key={s.label}
            to={s.to}
            className={`${cardCls} ${s.ring} group flex cursor-pointer items-center gap-4 p-4 transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md`}
          >
            <div className={`flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-xl ${s.accent} transition group-hover:scale-105`}>
              <i className={`fas ${s.icon} text-lg`} />
            </div>
            <div className="min-w-0">
              <p className="text-xs font-semibold uppercase tracking-wide text-muted">{s.label}</p>
              <p className="mt-0.5 text-2xl font-extrabold text-ink">{s.value}</p>
              <p className="truncate text-xs text-muted">{s.sub}</p>
            </div>
          </Link>
        ))}
      </div>

      {/* Today's Schedule */}
      <div className={cardCls}>
        <div className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 px-5 py-4">
          <div className="flex items-center gap-2.5">
            <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
              <i className="fas fa-list-ul text-sm" />
            </span>
            <div>
              <h3 className="text-base font-bold text-ink">Today&apos;s Appointments</h3>
              <p className="text-xs text-muted">{formatDate(today)} · {todays.length} scheduled</p>
            </div>
          </div>
          <Link
            to="/doctor/appointments"
            className="inline-flex cursor-pointer items-center gap-1.5 rounded-full bg-emerald-600 px-3.5 py-1.5 text-xs font-semibold text-white transition hover:bg-emerald-700"
          >
            <span>View All</span>
            <i className="fas fa-arrow-right text-[10px]" />
          </Link>
        </div>

        {todays.length === 0 ? (
          <EmptyState
            icon="fa-calendar-check"
            title="No appointments scheduled for today"
            description="You have a clear schedule today. Check upcoming appointments or manage your sitting hours."
            action={
              <Link
                to="/doctor/appointments"
                className="inline-flex cursor-pointer items-center gap-2 rounded-full border border-emerald-600 px-4 py-2 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-600 hover:text-white"
              >
                <i className="fas fa-calendar-alt" />
                <span>View All Appointments</span>
              </Link>
            }
          />
        ) : (
          <>
            {/* Desktop Table */}
            <div className="hidden overflow-x-auto md:block">
              <table className="w-full min-w-[680px] text-left text-sm">
                <thead className="border-b border-slate-100 bg-slate-50/70 text-xs uppercase tracking-wider text-muted">
                  <tr>
                    <th className="px-5 py-3 font-semibold">#</th>
                    <th className="px-4 py-3 font-semibold">Patient</th>
                    <th className="px-4 py-3 font-semibold">Time &amp; Location</th>
                    <th className="px-4 py-3 font-semibold">Symptoms</th>
                    <th className="px-4 py-3 font-semibold">Status</th>
                    <th className="px-5 py-3 font-semibold">Actions</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100">
                  {todays.map((a, idx) => (
                    <tr key={a.id} className="transition hover:bg-slate-50/80">
                      <td className="px-5 py-3.5 text-xs font-semibold text-muted">{idx + 1}</td>
                      <td className="px-4 py-3.5">
                        <div className="flex items-center gap-3">
                          <img
                            src={getPatientAvatarUrl(a)}
                            alt={a.patient_name}
                            onError={(e) => {
                              e.currentTarget.src = getAvatarFallback(a.patient_name, '10b981');
                            }}
                            className="h-9 w-9 flex-shrink-0 rounded-full object-cover ring-1 ring-slate-200"
                          />
                          <div className="min-w-0">
                            <p className="truncate font-semibold text-ink">{a.patient_name}</p>
                            <p className="truncate text-xs text-muted">{a.phone || a.patient_email || '—'}</p>
                          </div>
                        </div>
                      </td>
                      <td className="px-4 py-3.5">
                        <p className="font-semibold text-ink">{formatTime(a.appointment_time)}</p>
                        {a.hospital_name && (
                          <p className="mt-0.5 text-xs text-muted">
                            <i className="fas fa-hospital mr-1 text-emerald-600" />
                            {a.hospital_name}
                            {a.room_number ? ` · ${a.room_number}` : ''}
                          </p>
                        )}
                      </td>
                      <td className="max-w-[220px] px-4 py-3.5 text-xs text-slate-600">
                        <p className="line-clamp-2 break-words">{a.reason || 'General consultation'}</p>
                      </td>
                      <td className="px-4 py-3.5">
                        <StatusBadge status={a.status} />
                      </td>
                      <td className="px-5 py-3.5">
                        <AppointmentActions appt={a} busyId={busyId} onUpdateStatus={onUpdateStatus} />
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>

            {/* Mobile Card List */}
            <div className="divide-y divide-slate-100 md:hidden">
              {todays.map((a) => (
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
                        <p className="text-xs text-muted">{formatTime(a.appointment_time)} · {a.phone || '—'}</p>
                      </div>
                    </div>
                    <StatusBadge status={a.status} />
                  </div>
                  {a.reason && <p className="break-words text-xs text-slate-600">{a.reason}</p>}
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
