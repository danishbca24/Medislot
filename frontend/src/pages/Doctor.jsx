import { useCallback, useEffect, useState } from 'react';
import { useLocation } from 'react-router-dom';
import { post } from '../api';
import { Alert } from '../components/Field';
import DoctorLayout from '../components/doctor/DoctorLayout';
import DoctorDashboardView from '../components/doctor/DoctorDashboardView';
import DoctorAppointmentsView from '../components/doctor/DoctorAppointmentsView';
import DoctorPatientsView from '../components/doctor/DoctorPatientsView';
import DoctorPrescriptionsView from '../components/doctor/DoctorPrescriptionsView';
import DoctorScheduleView from '../components/doctor/DoctorScheduleView';
import DoctorProfileView from '../components/doctor/DoctorProfileView';
import DoctorPasswordView from '../components/doctor/DoctorPasswordView';

export default function Doctor() {
  const page = useLocation().pathname.split('/')[2] || '';
  const [data, setData] = useState(null);
  const [loading, setLoading] = useState(true);
  const [loadError, setLoadError] = useState('');
  const [notice, setNotice] = useState(null);
  const [busyApptId, setBusyApptId] = useState(null);
  const [mobileOpen, setMobileOpen] = useState(false);
  const [desktopCollapsed, setDesktopCollapsed] = useState(false);

  const load = useCallback(async () => {
    try {
      setLoadError('');
      const res = await fetch('/api/doctor.php');
      if (res.status === 401) {
        window.location.assign('/login?role=doctor');
        return;
      }
      const json = await res.json();
      if (!res.ok || json.error) {
        throw new Error(json.error || 'Failed to load doctor dashboard data.');
      }
      setData(json);
    } catch (err) {
      setLoadError(err.message || 'Unable to connect to the server.');
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    setNotice(null);
    load();
  }, [page, load]);

  async function send(body, successMessage) {
    setNotice(null);
    try {
      const res = await fetch('/api/doctor.php', {
        method: 'POST',
        headers: { 'X-App': 'medislot' },
        body,
      });
      if (res.status === 401) {
        window.location.assign('/login?role=doctor');
        return false;
      }
      const out = await res.json().catch(() => ({ error: 'Server error. Please try again.' }));
      if (!res.ok || out.error) {
        setNotice({ type: 'error', text: out.error || 'Request failed.' });
        return false;
      }
      await load();
      if (successMessage) {
        setNotice({ type: 'success', text: successMessage });
      }
      return true;
    } catch (err) {
      setNotice({ type: 'error', text: err.message || 'Network error. Please check your connection.' });
      return false;
    }
  }

  async function handleAction(fields, successMessage) {
    const body = new FormData();
    Object.entries(fields).forEach(([k, v]) => body.append(k, v));
    return send(body, successMessage);
  }

  async function handleStatusUpdate(id, status) {
    setBusyApptId(id);
    const label = status.charAt(0).toUpperCase() + status.slice(1);
    await handleAction({ action: 'status', id, status }, `Appointment marked as ${label}.`);
    setBusyApptId(null);
  }

  async function handleLogout() {
    try {
      await post('logout', {});
    } catch {
      // Redirect even if session already expired
    }
    window.location.assign('/login?role=doctor');
  }

  function handleToggleSidebar() {
    if (window.innerWidth < 1024) {
      setMobileOpen((v) => !v);
    } else {
      setDesktopCollapsed((v) => !v);
    }
  }

  if (loading && !data) {
    return (
      <div className="flex h-screen w-full items-center justify-center bg-slate-50 p-6 font-sans text-ink">
        <div className="flex flex-col items-center gap-3 text-center">
          <div className="flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
            <i className="fas fa-spinner fa-spin text-xl" />
          </div>
          <p className="text-sm font-semibold text-muted">Loading Doctor Dashboard…</p>
        </div>
      </div>
    );
  }

  if (!data) {
    return (
      <div className="flex h-screen w-full items-center justify-center bg-slate-50 p-6 font-sans text-ink">
        <div className="w-full max-w-md rounded-2xl border border-red-200 bg-white p-6 text-center shadow-sm">
          <div className="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600">
            <i className="fas fa-exclamation-triangle text-lg" />
          </div>
          <h2 className="text-base font-bold text-ink">Could not load dashboard</h2>
          <p className="mt-1 text-sm text-muted">{loadError || 'Server error occurred.'}</p>
          <button
            type="button"
            onClick={() => { setLoading(true); load(); }}
            className="mt-4 inline-flex cursor-pointer items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-700"
          >
            <i className="fas fa-redo" />
            <span>Try Again</span>
          </button>
        </div>
      </div>
    );
  }

  const pendingCount = (data.appointments || []).filter((a) => a.status === 'pending').length;

  let view;
  if (page === 'appointments') {
    view = (
      <DoctorAppointmentsView
        appointments={data.appointments || []}
        busyId={busyApptId}
        onUpdateStatus={handleStatusUpdate}
      />
    );
  } else if (page === 'patients') {
    view = <DoctorPatientsView appointments={data.appointments || []} />;
  } else if (page === 'prescriptions') {
    view = <DoctorPrescriptionsView data={data} onSubmitForm={send} />;
  } else if (page === 'schedule') {
    view = (
      <DoctorScheduleView
        data={data}
        onSubmitForm={send}
        onAction={handleAction}
        onClientError={(text) => setNotice({ type: 'error', text })}
      />
    );
  } else if (page === 'profile') {
    view = <DoctorProfileView profile={data.profile || {}} onSubmitForm={send} />;
  } else if (page === 'change-password') {
    view = (
      <DoctorPasswordView
        onSubmitForm={send}
        onClientError={(text) => setNotice({ type: 'error', text })}
      />
    );
  } else {
    view = (
      <DoctorDashboardView
        data={data}
        busyId={busyApptId}
        onUpdateStatus={handleStatusUpdate}
      />
    );
  }

  return (
    <DoctorLayout
      profile={data.profile || {}}
      page={page}
      today={data.today}
      pendingCount={pendingCount}
      mobileOpen={mobileOpen}
      desktopCollapsed={desktopCollapsed}
      onToggleSidebar={handleToggleSidebar}
      onCloseMobile={() => setMobileOpen(false)}
      onLogout={handleLogout}
    >
      {loadError && (
        <Alert type="error" onClose={() => setLoadError('')}>
          {loadError}
        </Alert>
      )}
      {notice && (
        <Alert type={notice.type} onClose={() => setNotice(null)}>
          {notice.text}
        </Alert>
      )}
      {view}
    </DoctorLayout>
  );
}
