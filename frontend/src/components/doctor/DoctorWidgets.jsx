import { useEffect } from 'react';
import { Link } from 'react-router-dom';
import { getStatusMeta } from './doctorUtils';

export function StatusBadge({ status }) {
  const meta = getStatusMeta(status);
  return (
    <span className={`inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ${meta.badge}`}>
      <span className={`h-1.5 w-1.5 rounded-full ${meta.dot}`} />
      {meta.label}
    </span>
  );
}

export function EmptyState({ icon = 'fa-calendar-times', title, description, action }) {
  return (
    <div className="flex flex-col items-center justify-center px-6 py-12 text-center">
      <div className="mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-emerald-50 text-emerald-600 ring-8 ring-emerald-50/50">
        <i className={`fas ${icon} text-xl`} />
      </div>
      <h6 className="text-base font-bold text-ink">{title}</h6>
      {description && <p className="mt-1 max-w-md text-sm text-muted">{description}</p>}
      {action && <div className="mt-4">{action}</div>}
    </div>
  );
}

export function AppointmentActions({ appt, busyId, onUpdateStatus }) {
  const isBusy = busyId === appt.id;
  const pillBase =
    'inline-flex cursor-pointer items-center gap-1 rounded-full border px-2.5 py-1 text-xs font-semibold transition disabled:cursor-not-allowed disabled:opacity-50';

  return (
    <div className="flex flex-wrap items-center gap-1.5">
      {appt.status === 'pending' && (
        <>
          <button
            type="button"
            disabled={isBusy}
            onClick={() => onUpdateStatus(appt.id, 'approved')}
            className={`${pillBase} border-emerald-600 bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white`}
            title="Accept appointment"
          >
            <i className={`fas ${isBusy ? 'fa-spinner fa-spin' : 'fa-check'}`} />
            <span>Accept</span>
          </button>
          <button
            type="button"
            disabled={isBusy}
            onClick={() => onUpdateStatus(appt.id, 'rejected')}
            className={`${pillBase} border-red-300 bg-red-50 text-red-600 hover:border-red-600 hover:bg-red-600 hover:text-white`}
            title="Reject appointment"
          >
            <i className={`fas ${isBusy ? 'fa-spinner fa-spin' : 'fa-times'}`} />
            <span>Reject</span>
          </button>
        </>
      )}
      {appt.status === 'approved' && (
        <>
          <button
            type="button"
            disabled={isBusy}
            onClick={() => onUpdateStatus(appt.id, 'completed')}
            className={`${pillBase} border-blue-600 bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white`}
            title="Mark appointment completed"
          >
            <i className={`fas ${isBusy ? 'fa-spinner fa-spin' : 'fa-clipboard-check'}`} />
            <span>Complete</span>
          </button>
          <Link
            to={`/doctor/prescriptions?appt_id=${appt.id}`}
            className={`${pillBase} border-emerald-600 bg-white text-emerald-700 hover:bg-emerald-600 hover:text-white`}
            title="Write prescription"
          >
            <i className="fas fa-file-prescription" />
            <span>Write Rx</span>
          </Link>
        </>
      )}
      {!['pending', 'approved'].includes(appt.status) && (
        <span className="text-xs text-muted">—</span>
      )}
    </div>
  );
}

export function ConfirmModal({
  open,
  title,
  message,
  confirmLabel = 'Confirm',
  danger = true,
  busy = false,
  onConfirm,
  onCancel,
}) {
  useEffect(() => {
    if (!open) return undefined;
    const onKey = (e) => {
      if (e.key === 'Escape' && !busy) onCancel();
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, [open, busy, onCancel]);

  if (!open) return null;

  return (
    <div
      className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-[1px]"
      onClick={() => !busy && onCancel()}
      role="dialog"
      aria-modal="true"
    >
      <div
        className="w-full max-w-md overflow-hidden rounded-2xl bg-white shadow-2xl"
        onClick={(e) => e.stopPropagation()}
      >
        <div className="flex items-start gap-3 p-5">
          <div
            className={`flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full ${
              danger ? 'bg-red-100 text-red-600' : 'bg-emerald-100 text-emerald-600'
            }`}
          >
            <i className={`fas ${danger ? 'fa-exclamation-triangle' : 'fa-question-circle'}`} />
          </div>
          <div className="min-w-0 flex-1">
            <h5 className="text-base font-bold text-ink">{title}</h5>
            <p className="mt-1 text-sm text-muted">{message}</p>
          </div>
        </div>
        <div className="flex justify-end gap-2 border-t border-slate-100 bg-slate-50 px-5 py-3">
          <button
            type="button"
            disabled={busy}
            onClick={onCancel}
            className="cursor-pointer rounded-lg border border-line bg-white px-4 py-2 text-sm font-semibold text-ink transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-60"
          >
            Cancel
          </button>
          <button
            type="button"
            disabled={busy}
            onClick={onConfirm}
            className={`inline-flex cursor-pointer items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold text-white transition disabled:cursor-not-allowed disabled:opacity-60 ${
              danger ? 'bg-red-600 hover:bg-red-700' : 'bg-emerald-600 hover:bg-emerald-700'
            }`}
          >
            {busy && <i className="fas fa-spinner fa-spin" />}
            <span>{confirmLabel}</span>
          </button>
        </div>
      </div>
    </div>
  );
}
