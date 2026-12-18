import { useEffect, useState } from 'react';
import { useSearchParams } from 'react-router-dom';
import { PHP_BASE } from '../../api';
import {
  cardCls,
  docBtnCls,
  docInputCls,
  docSecondaryBtnCls,
  docSelectCls,
  formatDate,
  formatTime,
} from './doctorUtils';
import { EmptyState } from './DoctorWidgets';

export default function DoctorPrescriptionsView({ data, onSubmitForm }) {
  const [searchParams, setSearchParams] = useSearchParams();
  const [modalOpen, setModalOpen] = useState(false);
  const [selectedAppt, setSelectedAppt] = useState('');
  const [query, setQuery] = useState('');
  const [busy, setBusy] = useState(false);

  const eligibleAppointments = data.appointments.filter((a) => a.status === 'approved');
  const prescriptions = data.prescriptions || [];

  useEffect(() => {
    const apptId = searchParams.get('appt_id');
    if (apptId) {
      setSelectedAppt(apptId);
      setModalOpen(true);
    }
  }, [searchParams]);

  useEffect(() => {
    if (!modalOpen) return undefined;
    const onKey = (e) => {
      if (e.key === 'Escape' && !busy) closeModal();
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, [modalOpen, busy]);

  function closeModal() {
    setModalOpen(false);
    if (searchParams.get('appt_id')) {
      const next = new URLSearchParams(searchParams);
      next.delete('appt_id');
      setSearchParams(next);
    }
  }

  async function handleSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const body = new FormData(form);
    body.append('action', 'prescription');
    setBusy(true);
    const ok = await onSubmitForm(body, 'Prescription saved and appointment marked completed.');
    setBusy(false);
    if (ok) {
      form.reset();
      setSelectedAppt('');
      closeModal();
    }
  }

  const filtered = prescriptions.filter((r) => {
    if (!query.trim()) return true;
    const q = query.trim().toLowerCase();
    return `${r.patient_name || ''} ${r.medicines || ''} ${r.instructions || ''} ${r.diagnosis || ''}`
      .toLowerCase()
      .includes(q);
  });

  return (
    <div className="space-y-4">
      {/* Top Action & Search Bar */}
      <div className={`${cardCls} flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between`}>
        <div className="relative flex-1 sm:max-w-sm">
          <i className="fas fa-search pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-muted" />
          <input
            type="search"
            value={query}
            onChange={(e) => setQuery(e.target.value)}
            placeholder="Search by patient or medicine..."
            className={`${docInputCls} pl-9`}
          />
        </div>

        <button
          type="button"
          onClick={() => setModalOpen(true)}
          className={docBtnCls}
        >
          <i className="fas fa-plus" />
          <span>Write Prescription</span>
        </button>
      </div>

      {/* Prescriptions List */}
      <div className={cardCls}>
        <div className="flex items-center justify-between gap-2 border-b border-slate-100 px-5 py-4">
          <div className="flex items-center gap-2.5">
            <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
              <i className="fas fa-file-prescription text-sm" />
            </span>
            <div>
              <h2 className="text-base font-bold text-ink">
                All Prescriptions <span className="text-sm font-semibold text-muted">({filtered.length})</span>
              </h2>
            </div>
          </div>
          {eligibleAppointments.length > 0 && (
            <span className="hidden rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 sm:inline-flex">
              {eligibleAppointments.length} approved appointment(s) ready for Rx
            </span>
          )}
        </div>

        {filtered.length === 0 ? (
          <EmptyState
            icon="fa-prescription"
            title={query.trim() ? 'No matching prescriptions found' : 'No prescriptions written yet'}
            description={
              query.trim()
                ? 'Try clearing your search query to see all prescriptions.'
                : 'Select an approved appointment and click "Write Prescription" to issue a digital prescription.'
            }
            action={
              query.trim() ? (
                <button
                  type="button"
                  onClick={() => setQuery('')}
                  className={docBtnCls}
                >
                  <i className="fas fa-times" />
                  <span>Clear Search</span>
                </button>
              ) : (
                <button
                  type="button"
                  onClick={() => setModalOpen(true)}
                  className={docBtnCls}
                >
                  <i className="fas fa-plus" />
                  <span>Write Prescription</span>
                </button>
              )
            }
          />
        ) : (
          <>
            {/* Desktop Table */}
            <div className="hidden overflow-x-auto md:block">
              <table className="w-full min-w-[760px] text-left text-sm">
                <thead className="border-b border-slate-100 bg-slate-50/70 text-xs uppercase tracking-wider text-muted">
                  <tr>
                    <th className="px-5 py-3 font-semibold">#</th>
                    <th className="px-4 py-3 font-semibold">Patient</th>
                    <th className="px-4 py-3 font-semibold">Visit Date</th>
                    <th className="px-4 py-3 font-semibold">Medicines</th>
                    <th className="px-4 py-3 font-semibold">Dosage &amp; Notes</th>
                    <th className="px-4 py-3 font-semibold">PDF</th>
                    <th className="px-5 py-3 font-semibold">Issued On</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-slate-100">
                  {filtered.map((r, idx) => (
                    <tr key={r.id} className="align-top transition hover:bg-slate-50/80">
                      <td className="px-5 py-4 text-xs font-semibold text-muted">{idx + 1}</td>
                      <td className="px-4 py-4 font-semibold text-ink">{r.patient_name}</td>
                      <td className="px-4 py-4 whitespace-nowrap text-xs text-slate-600">
                        {r.appointment_date ? formatDate(r.appointment_date) : '—'}
                      </td>
                      <td className="max-w-[220px] px-4 py-4 text-xs leading-relaxed text-ink">
                        <p className="whitespace-pre-line break-words font-medium">{r.medicines}</p>
                      </td>
                      <td className="max-w-[240px] px-4 py-4 text-xs leading-relaxed text-slate-600">
                        <p className="whitespace-pre-line break-words">{r.instructions}</p>
                        {r.diagnosis && (
                          <p className="mt-1 whitespace-pre-line break-words text-[11px] text-muted">
                            <span className="font-semibold text-slate-700">Notes:</span> {r.diagnosis}
                          </p>
                        )}
                      </td>
                      <td className="px-4 py-4 whitespace-nowrap">
                        {r.file_path ? (
                          <a
                            href={`${PHP_BASE}/uploads/prescriptions/${r.file_path}`}
                            target="_blank"
                            rel="noreferrer"
                            className="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-red-200 bg-red-50 px-3 py-1 text-xs font-semibold text-red-700 transition hover:bg-red-600 hover:text-white"
                          >
                            <i className="fas fa-file-pdf" />
                            <span>View PDF</span>
                          </a>
                        ) : (
                          <span className="text-xs text-muted">No PDF</span>
                        )}
                      </td>
                      <td className="px-5 py-4 whitespace-nowrap text-xs text-muted">
                        {r.created_at ? formatDate(r.created_at) : '—'}
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>

            {/* Mobile Cards */}
            <div className="divide-y divide-slate-100 md:hidden">
              {filtered.map((r) => (
                <div key={r.id} className="space-y-2.5 p-4 text-sm">
                  <div className="flex items-start justify-between gap-2">
                    <div>
                      <p className="font-bold text-ink">{r.patient_name}</p>
                      <p className="text-xs text-muted">
                        Visit: {r.appointment_date ? formatDate(r.appointment_date) : '—'}
                        {r.created_at ? ` · Issued ${formatDate(r.created_at)}` : ''}
                      </p>
                    </div>
                    {r.file_path && (
                      <a
                        href={`${PHP_BASE}/uploads/prescriptions/${r.file_path}`}
                        target="_blank"
                        rel="noreferrer"
                        className="inline-flex cursor-pointer items-center gap-1 rounded-full border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700"
                      >
                        <i className="fas fa-file-pdf" />
                        <span>PDF</span>
                      </a>
                    )}
                  </div>
                  <div className="rounded-lg bg-slate-50 p-3 text-xs">
                    <p className="font-semibold text-ink">Medicines</p>
                    <p className="mt-0.5 whitespace-pre-line break-words text-slate-700">{r.medicines}</p>
                    <p className="mt-2 font-semibold text-ink">Dosage &amp; Instructions</p>
                    <p className="mt-0.5 whitespace-pre-line break-words text-slate-600">{r.instructions}</p>
                    {r.diagnosis && (
                      <>
                        <p className="mt-2 font-semibold text-ink">Notes</p>
                        <p className="mt-0.5 whitespace-pre-line break-words text-muted">{r.diagnosis}</p>
                      </>
                    )}
                  </div>
                </div>
              ))}
            </div>
          </>
        )}
      </div>

      {/* Write Prescription Modal */}
      {modalOpen && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-[1px]"
          onClick={() => !busy && closeModal()}
          role="dialog"
          aria-modal="true"
          aria-labelledby="rxModalTitle"
        >
          <div
            className="flex max-h-[90vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl bg-white shadow-2xl"
            onClick={(e) => e.stopPropagation()}
          >
            <div className="flex flex-shrink-0 items-center justify-between bg-gradient-to-r from-[#065f46] to-[#059669] px-5 py-4 text-white">
              <h3 id="rxModalTitle" className="flex items-center gap-2 text-base font-bold">
                <i className="fas fa-file-prescription" />
                <span>Write Prescription</span>
              </h3>
              <button
                type="button"
                disabled={busy}
                onClick={closeModal}
                aria-label="Close modal"
                className="cursor-pointer rounded-lg p-1.5 text-white/80 transition hover:bg-white/15 hover:text-white disabled:cursor-not-allowed"
              >
                <i className="fas fa-times" />
              </button>
            </div>

            <form onSubmit={handleSubmit} className="main-scroll flex-1 space-y-4 overflow-y-auto p-5">
              <div>
                <label className="mb-1.5 block text-sm font-semibold text-ink">
                  Approved Appointment <span className="text-red-500">*</span>
                </label>
                <select
                  name="id"
                  required
                  value={selectedAppt}
                  onChange={(e) => setSelectedAppt(e.target.value)}
                  disabled={busy || eligibleAppointments.length === 0}
                  className={docSelectCls}
                >
                  <option value="">
                    {eligibleAppointments.length
                      ? '-- Select an approved appointment --'
                      : 'No approved appointments available'}
                  </option>
                  {eligibleAppointments.map((a) => (
                    <option key={a.id} value={a.id}>
                      {a.patient_name} · {formatDate(a.appointment_date)} at {formatTime(a.appointment_time)}
                    </option>
                  ))}
                </select>
                {eligibleAppointments.length === 0 && (
                  <p className="mt-1.5 text-xs text-amber-700">
                    <i className="fas fa-info-circle mr-1" />
                    Approve a pending appointment first before issuing a prescription.
                  </p>
                )}
              </div>

              <div>
                <label className="mb-1.5 block text-sm font-semibold text-ink">
                  Medicines <span className="text-red-500">*</span>
                </label>
                <textarea
                  name="medicines"
                  rows={3}
                  required
                  disabled={busy}
                  placeholder="e.g. Paracetamol 500mg, Amoxicillin 250mg"
                  className={docInputCls}
                />
              </div>

              <div>
                <label className="mb-1.5 block text-sm font-semibold text-ink">
                  Dosage &amp; Frequency <span className="text-red-500">*</span>
                </label>
                <textarea
                  name="dosage"
                  rows={2}
                  required
                  disabled={busy}
                  placeholder="e.g. 1 tablet twice daily after meals for 5 days"
                  className={docInputCls}
                />
              </div>

              <div>
                <label className="mb-1.5 block text-sm font-semibold text-ink">
                  Additional Notes / Diagnosis
                </label>
                <textarea
                  name="notes"
                  rows={2}
                  disabled={busy}
                  placeholder="Rest instructions, diet advice, follow-up date..."
                  className={docInputCls}
                />
              </div>

              <div>
                <label className="mb-1.5 block text-sm font-semibold text-ink">
                  Upload Prescription PDF (optional)
                </label>
                <input
                  type="file"
                  name="rx_pdf"
                  accept="application/pdf,.pdf"
                  disabled={busy}
                  className={`${docInputCls} cursor-pointer file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-emerald-50 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100`}
                />
                <p className="mt-1 text-xs text-muted">PDF format only, maximum size 2MB.</p>
              </div>

              <div className="flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
                <button
                  type="button"
                  disabled={busy}
                  onClick={closeModal}
                  className={docSecondaryBtnCls}
                >
                  Cancel
                </button>
                <button
                  type="submit"
                  disabled={busy || eligibleAppointments.length === 0}
                  className={docBtnCls}
                >
                  {busy ? <i className="fas fa-spinner fa-spin" /> : <i className="fas fa-save" />}
                  <span>{busy ? 'Saving...' : 'Save Prescription'}</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
