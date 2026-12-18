export const doctorMenu = [
  {
    group: 'Main',
    items: [
      { path: '', label: 'Dashboard', icon: 'fa-tachometer-alt' },
    ],
  },
  {
    group: 'Appointments',
    items: [
      { path: 'appointments', label: 'My Appointments', icon: 'fa-calendar-check' },
      { path: 'patients', label: 'My Patients', icon: 'fa-users' },
      { path: 'prescriptions', label: 'Prescriptions', icon: 'fa-file-prescription' },
      { path: 'schedule', label: 'My Schedule', icon: 'fa-clock' },
    ],
  },
  {
    group: 'Account',
    items: [
      { path: 'profile', label: 'My Profile', icon: 'fa-user-cog' },
      { path: 'change-password', label: 'Change Password', icon: 'fa-key' },
    ],
  },
];

export const docInputCls =
  'w-full min-w-0 rounded-lg border-[1.5px] border-line bg-white px-3.5 py-2.5 text-sm text-ink transition-colors outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-500/10 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400';

export const docSelectCls =
  'w-full min-w-0 cursor-pointer rounded-lg border-[1.5px] border-line bg-white px-3.5 py-2.5 text-sm text-ink transition-colors outline-none focus:border-emerald-600 focus:ring-4 focus:ring-emerald-500/10 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400';

export const docBtnCls =
  'inline-flex cursor-pointer items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700 active:scale-[0.99] disabled:cursor-not-allowed disabled:opacity-60';

export const docSecondaryBtnCls =
  'inline-flex cursor-pointer items-center justify-center gap-2 rounded-lg border border-line bg-white px-4 py-2.5 text-sm font-semibold text-ink transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-60';

export const cardCls = 'rounded-xl border border-slate-200/80 bg-white shadow-sm';

export function formatDate(dateStr) {
  if (!dateStr) return '—';
  const clean = String(dateStr).split(' ')[0];
  const d = new Date(`${clean}T00:00:00`);
  if (Number.isNaN(d.getTime())) return dateStr;
  return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
}

export function formatTime(timeStr) {
  if (!timeStr) return '—';
  const [hStr, mStr = '00'] = String(timeStr).split(':');
  const h = Number(hStr);
  if (Number.isNaN(h)) return String(timeStr).slice(0, 5);
  const suffix = h >= 12 ? 'PM' : 'AM';
  const h12 = h % 12 || 12;
  return `${String(h12).padStart(2, '0')}:${mStr.slice(0, 2)} ${suffix}`;
}

export function formatDoctorName(name) {
  const clean = String(name || '').trim();
  if (!clean) return 'Doctor';
  return /^dr\.?\s/i.test(clean) ? clean : `Dr. ${clean}`;
}

export function formatCurrency(amount) {
  const n = Number(amount || 0);
  return `₹${n.toLocaleString('en-IN', { minimumFractionDigits: 0, maximumFractionDigits: 2 })}`;
}

export function getStatusMeta(status) {
  switch (status) {
    case 'pending':
      return {
        label: 'Pending',
        badge: 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20',
        dot: 'bg-amber-500',
      };
    case 'approved':
      return {
        label: 'Approved',
        badge: 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20',
        dot: 'bg-emerald-500',
      };
    case 'completed':
      return {
        label: 'Completed',
        badge: 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-600/20',
        dot: 'bg-blue-500',
      };
    case 'rejected':
      return {
        label: 'Rejected',
        badge: 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/20',
        dot: 'bg-red-500',
      };
    case 'cancelled':
      return {
        label: 'Cancelled',
        badge: 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-500/20',
        dot: 'bg-slate-400',
      };
    default:
      return {
        label: status || 'Unknown',
        badge: 'bg-slate-100 text-slate-600 ring-1 ring-inset ring-slate-500/20',
        dot: 'bg-slate-400',
      };
  }
}

export function getAvatarFallback(name, bg = '059669') {
  const encoded = encodeURIComponent(name || 'User');
  return `https://ui-avatars.com/api/?name=${encoded}&background=${bg}&color=fff&size=160&bold=true`;
}

export function getDoctorAvatarUrl(profile) {
  if (profile?.image && profile.image !== 'default.png') {
    return `/uploads/doctors/${profile.image}`;
  }
  if (profile?.avatar) return profile.avatar;
  const bg = profile?.gender === 'Female' ? 'e91e8c' : '059669';
  return getAvatarFallback(profile?.name || 'Doctor', bg);
}

export function getPatientAvatarUrl(appt) {
  if (appt?.patient_image && appt.patient_image !== 'default.png') {
    return `/uploads/patients/${appt.patient_image}`;
  }
  if (appt?.patient_avatar) return appt.patient_avatar;
  return getAvatarFallback(appt?.patient_name || 'Patient', '10b981');
}
