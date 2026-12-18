import { useEffect, useState } from 'react';
import {
  cardCls,
  docBtnCls,
  docInputCls,
  docSecondaryBtnCls,
  docSelectCls,
  formatCurrency,
  formatTime,
} from './doctorUtils';
import { ConfirmModal, EmptyState } from './DoctorWidgets';

const DAYS = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
const DURATIONS = [10, 15, 20, 30, 45, 60];

export default function DoctorScheduleView({ data, onSubmitForm, onAction, onClientError }) {
  const [adding, setAdding] = useState(false);
  const [busyShiftId, setBusyShiftId] = useState(null);
  const [editingShift, setEditingShift] = useState(null);
  const [savingEdit, setSavingEdit] = useState(false);
  const [deleteTarget, setDeleteTarget] = useState(null);

  const shifts = data.shifts || [];
  const hospitals = data.hospitals || [];

  useEffect(() => {
    if (!editingShift) return undefined;
    const onKey = (e) => {
      if (e.key === 'Escape' && !savingEdit) setEditingShift(null);
    };
    window.addEventListener('keydown', onKey);
    return () => window.removeEventListener('keydown', onKey);
  }, [editingShift, savingEdit]);

  async function handleAddShift(e) {
    e.preventDefault();
    const form = e.target;
    const body = new FormData(form);
    const start = String(body.get('start_time') || '');
    const end = String(body.get('end_time') || '');
    if (start && end && start >= end) {
      onClientError('End time must be after start time.');
      return;
    }
    body.append('action', 'add_shift');
    setAdding(true);
    const ok = await onSubmitForm(body, 'New sitting shift added successfully.');
    setAdding(false);
    if (ok) form.reset();
  }

  async function handleUpdateShift(e) {
    e.preventDefault();
    if (!editingShift) return;
    const form = e.target;
    const body = new FormData(form);
    const start = String(body.get('start_time') || '');
    const end = String(body.get('end_time') || '');
    if (start && end && start >= end) {
      onClientError('End time must be after start time.');
      return;
    }
    body.append('action', 'update_shift');
    body.append('id', editingShift.id);
    if (!body.has('is_available')) body.set('is_available', '0');
    setSavingEdit(true);
    const ok = await onSubmitForm(body, 'Sitting shift updated successfully.');
    setSavingEdit(false);
    if (ok) setEditingShift(null);
  }

  async function handleToggle(shift) {
    setBusyShiftId(shift.id);
    await onAction(
      { action: 'toggle_shift', id: shift.id },
      `Shift marked as ${Number(shift.is_available) ? 'Unavailable' : 'Available'}.`,
    );
    setBusyShiftId(null);
  }

  async function handleConfirmDelete() {
    if (!deleteTarget) return;
    setBusyShiftId(deleteTarget.id);
    await onAction({ action: 'delete_shift', id: deleteTarget.id }, 'Sitting shift deleted.');
    setBusyShiftId(null);
    setDeleteTarget(null);
  }

  return (
    <div className="grid grid-cols-1 gap-6 lg:grid-cols-12">
      {/* Left: Active Sitting Locations */}
      <div className="space-y-4 lg:col-span-7 xl:col-span-8">
        <div className="flex items-center justify-between">
          <h2 className="flex items-center gap-2 text-base font-bold text-ink">
            <i className="fas fa-hospital-alt text-emerald-600" />
            <span>Active Sitting Locations ({shifts.length})</span>
          </h2>
        </div>

        {shifts.length === 0 ? (
          <div className={cardCls}>
            <EmptyState
              icon="fa-clock"
              title="No schedule shifts configured"
              description="Add your hospital or clinic sitting hours using the form so patients can book appointments with you."
            />
          </div>
        ) : (
          <div className="space-y-3">
            {shifts.map((s) => {
              const available = Number(s.is_available) === 1;
              const isBusy = busyShiftId === s.id;
              return (
                <div key={s.id} className={`${cardCls} overflow-hidden transition hover:shadow-md`}>
                  <div className="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 bg-slate-50/70 px-5 py-3.5">
                    <div className="min-w-0">
                      <div className="flex flex-wrap items-center gap-2">
                        <h3 className="truncate text-sm font-bold text-ink sm:text-base">{s.hospital_name}</h3>
                        {s.hospital_ownership && (
                          <span
                            className={`rounded-full px-2.5 py-0.5 text-[11px] font-semibold ${
                              s.hospital_ownership === 'Government'
                                ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200'
                                : 'bg-blue-50 text-blue-700 ring-1 ring-blue-200'
                            }`}
                          >
                            {s.hospital_ownership}
                          </span>
                        )}
                      </div>
                    </div>

                    <span
                      className={`inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ${
                        available
                          ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200'
                          : 'bg-slate-100 text-slate-600 ring-1 ring-slate-200'
                      }`}
                    >
                      <span className={`h-1.5 w-1.5 rounded-full ${available ? 'bg-emerald-500' : 'bg-slate-400'}`} />
                      {available ? 'Accepting Bookings' : 'Paused'}
                    </span>
                  </div>

                  <div className="space-y-4 p-5">
                    <div className="grid grid-cols-2 gap-3 text-xs sm:grid-cols-4">
                      <div className="rounded-lg bg-slate-50 p-2.5">
                        <p className="text-[11px] font-semibold uppercase text-muted">Day</p>
                        <p className="mt-0.5 font-bold text-ink">{s.day}</p>
                      </div>
                      <div className="rounded-lg bg-slate-50 p-2.5">
                        <p className="text-[11px] font-semibold uppercase text-muted">Hours</p>
                        <p className="mt-0.5 font-bold text-ink">
                          {formatTime(s.start_time)} – {formatTime(s.end_time)}
                        </p>
                      </div>
                      <div className="rounded-lg bg-slate-50 p-2.5">
                        <p className="text-[11px] font-semibold uppercase text-muted">Slot &amp; Fee</p>
                        <p className="mt-0.5 font-bold text-emerald-700">
                          {s.slot_duration} min · {formatCurrency(s.fee)}
                        </p>
                      </div>
                      <div className="rounded-lg bg-slate-50 p-2.5">
                        <p className="text-[11px] font-semibold uppercase text-muted">Location</p>
                        <p className="mt-0.5 truncate font-bold text-ink" title={`${s.building_number || ''} ${s.room_number || ''}`}>
                          {[s.building_number, s.room_number].filter(Boolean).join(', ') || 'Main Block'}
                        </p>
                      </div>
                    </div>

                    <div className="flex flex-wrap items-center justify-end gap-2 border-t border-slate-100 pt-3">
                      <button
                        type="button"
                        disabled={isBusy}
                        onClick={() => handleToggle(s)}
                        className={`inline-flex cursor-pointer items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition disabled:cursor-not-allowed disabled:opacity-50 ${
                          available
                            ? 'border-amber-300 bg-amber-50 text-amber-700 hover:bg-amber-100'
                            : 'border-emerald-600 bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white'
                        }`}
                      >
                        <i className={`fas ${isBusy ? 'fa-spinner fa-spin' : available ? 'fa-pause-circle' : 'fa-play-circle'}`} />
                        <span>{available ? 'Mark Unavailable' : 'Mark Available'}</span>
                      </button>

                      <button
                        type="button"
                        disabled={isBusy}
                        onClick={() => setEditingShift(s)}
                        className="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-blue-200 bg-blue-50 px-3.5 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-600 hover:text-white disabled:cursor-not-allowed disabled:opacity-50"
                      >
                        <i className="fas fa-edit" />
                        <span>Edit</span>
                      </button>

                      <button
                        type="button"
                        disabled={isBusy}
                        onClick={() => setDeleteTarget(s)}
                        className="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-red-200 bg-red-50 px-3.5 py-1.5 text-xs font-semibold text-red-600 transition hover:border-red-600 hover:bg-red-600 hover:text-white disabled:cursor-not-allowed disabled:opacity-50"
                      >
                        <i className="fas fa-trash-alt" />
                        <span>Delete</span>
                      </button>
                    </div>
                  </div>
                </div>
              );
            })}
          </div>
        )}
      </div>

      {/* Right: Add Sitting Chamber Form */}
      <div className="lg:col-span-5 xl:col-span-4">
        <div className={`${cardCls} overflow-hidden`}>
          <div className="border-b border-slate-100 bg-emerald-50/60 px-5 py-4">
            <h3 className="flex items-center gap-2 text-base font-bold text-ink">
              <i className="fas fa-plus-circle text-emerald-600" />
              <span>Add Sitting Chamber</span>
            </h3>
            <p className="mt-0.5 text-xs text-muted">Configure hospital hours, slot length &amp; consultation fee.</p>
          </div>

          <form onSubmit={handleAddShift} className="space-y-3.5 p-5">
            <div>
              <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                Hospital / Clinic <span className="text-red-500">*</span>
              </label>
              <select name="hospital_id" required disabled={adding} className={docSelectCls}>
                <option value="">-- Select hospital --</option>
                {hospitals.map((h) => (
                  <option key={h.id} value={h.id}>
                    {h.name}{h.ownership ? ` (${h.ownership})` : ''}
                  </option>
                ))}
              </select>
            </div>

            <div>
              <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                Sitting Day <span className="text-red-500">*</span>
              </label>
              <select name="day" required disabled={adding} className={docSelectCls}>
                {DAYS.map((d) => (
                  <option key={d} value={d}>{d}</option>
                ))}
              </select>
            </div>

            <div className="grid grid-cols-2 gap-3">
              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                  Start Time <span className="text-red-500">*</span>
                </label>
                <input type="time" name="start_time" required disabled={adding} className={`${docInputCls} cursor-pointer`} />
              </div>
              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                  End Time <span className="text-red-500">*</span>
                </label>
                <input type="time" name="end_time" required disabled={adding} className={`${docInputCls} cursor-pointer`} />
              </div>
            </div>

            <div className="grid grid-cols-2 gap-3">
              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                  Slot (min) <span className="text-red-500">*</span>
                </label>
                <select name="slot_duration" defaultValue="30" required disabled={adding} className={docSelectCls}>
                  {DURATIONS.map((m) => (
                    <option key={m} value={m}>{m} min</option>
                  ))}
                </select>
              </div>
              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                  Fee (₹) <span className="text-red-500">*</span>
                </label>
                <input
                  type="number"
                  name="fee"
                  min="0"
                  step="0.01"
                  required
                  disabled={adding}
                  placeholder="e.g. 500"
                  className={docInputCls}
                />
              </div>
            </div>

            <div className="grid grid-cols-2 gap-3">
              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                  Building / Block
                </label>
                <input
                  type="text"
                  name="building_number"
                  disabled={adding}
                  placeholder="e.g. OPD Block A"
                  className={docInputCls}
                />
              </div>
              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                  Room Number
                </label>
                <input
                  type="text"
                  name="room_number"
                  disabled={adding}
                  placeholder="e.g. Room 204"
                  className={docInputCls}
                />
              </div>
            </div>

            <button type="submit" disabled={adding} className={`${docBtnCls} mt-2 w-full`}>
              {adding ? <i className="fas fa-spinner fa-spin" /> : <i className="fas fa-calendar-plus" />}
              <span>{adding ? 'Adding Shift...' : 'Add Sitting Shift'}</span>
            </button>
          </form>
        </div>
      </div>

      {/* Edit Shift Modal */}
      {editingShift && (
        <div
          className="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4 backdrop-blur-[1px]"
          onClick={() => !savingEdit && setEditingShift(null)}
          role="dialog"
          aria-modal="true"
        >
          <div
            className="flex max-h-[90vh] w-full max-w-lg flex-col overflow-hidden rounded-2xl bg-white shadow-2xl"
            onClick={(e) => e.stopPropagation()}
          >
            <div className="flex flex-shrink-0 items-center justify-between bg-gradient-to-r from-[#065f46] to-[#059669] px-5 py-4 text-white">
              <div>
                <h3 className="text-base font-bold">Edit Sitting Shift</h3>
                <p className="text-xs text-emerald-100">{editingShift.hospital_name}</p>
              </div>
              <button
                type="button"
                disabled={savingEdit}
                onClick={() => setEditingShift(null)}
                aria-label="Close edit modal"
                className="cursor-pointer rounded-lg p-1.5 text-white/80 transition hover:bg-white/15 hover:text-white"
              >
                <i className="fas fa-times" />
              </button>
            </div>

            <form onSubmit={handleUpdateShift} className="main-scroll flex-1 space-y-3.5 overflow-y-auto p-5">
              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">Sitting Day</label>
                <select name="day" defaultValue={editingShift.day} required disabled={savingEdit} className={docSelectCls}>
                  {DAYS.map((d) => (
                    <option key={d} value={d}>{d}</option>
                  ))}
                </select>
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">Start Time</label>
                  <input
                    type="time"
                    name="start_time"
                    defaultValue={String(editingShift.start_time || '').slice(0, 5)}
                    required
                    disabled={savingEdit}
                    className={`${docInputCls} cursor-pointer`}
                  />
                </div>
                <div>
                  <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">End Time</label>
                  <input
                    type="time"
                    name="end_time"
                    defaultValue={String(editingShift.end_time || '').slice(0, 5)}
                    required
                    disabled={savingEdit}
                    className={`${docInputCls} cursor-pointer`}
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">Slot Duration</label>
                  <select
                    name="slot_duration"
                    defaultValue={String(editingShift.slot_duration || 30)}
                    required
                    disabled={savingEdit}
                    className={docSelectCls}
                  >
                    {DURATIONS.map((m) => (
                      <option key={m} value={m}>{m} min</option>
                    ))}
                  </select>
                </div>
                <div>
                  <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">Fee (₹)</label>
                  <input
                    type="number"
                    name="fee"
                    min="0"
                    step="0.01"
                    defaultValue={editingShift.fee}
                    required
                    disabled={savingEdit}
                    className={docInputCls}
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-3">
                <div>
                  <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">Building / Block</label>
                  <input
                    type="text"
                    name="building_number"
                    defaultValue={editingShift.building_number || ''}
                    disabled={savingEdit}
                    className={docInputCls}
                  />
                </div>
                <div>
                  <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">Room Number</label>
                  <input
                    type="text"
                    name="room_number"
                    defaultValue={editingShift.room_number || ''}
                    disabled={savingEdit}
                    className={docInputCls}
                  />
                </div>
              </div>

              <label className="flex cursor-pointer items-center gap-2.5 pt-1 text-sm font-semibold text-ink">
                <input
                  type="checkbox"
                  name="is_available"
                  value="1"
                  defaultChecked={Number(editingShift.is_available) === 1}
                  disabled={savingEdit}
                  className="h-4 w-4 cursor-pointer rounded accent-emerald-600"
                />
                <span>Accept patient bookings for this shift</span>
              </label>

              <div className="flex justify-end gap-2 border-t border-slate-100 pt-4">
                <button
                  type="button"
                  disabled={savingEdit}
                  onClick={() => setEditingShift(null)}
                  className={docSecondaryBtnCls}
                >
                  Cancel
                </button>
                <button type="submit" disabled={savingEdit} className={docBtnCls}>
                  {savingEdit ? <i className="fas fa-spinner fa-spin" /> : <i className="fas fa-check" />}
                  <span>{savingEdit ? 'Saving...' : 'Save Changes'}</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Delete Confirmation Modal */}
      <ConfirmModal
        open={Boolean(deleteTarget)}
        title="Delete Sitting Shift"
        message={
          deleteTarget
            ? `Are you sure you want to delete your ${deleteTarget.day} shift at ${deleteTarget.hospital_name}?`
            : ''
        }
        confirmLabel="Delete Shift"
        busy={Boolean(deleteTarget && busyShiftId === deleteTarget.id)}
        onConfirm={handleConfirmDelete}
        onCancel={() => setDeleteTarget(null)}
      />
    </div>
  );
}
