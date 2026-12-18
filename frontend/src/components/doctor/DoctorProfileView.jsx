import { useState } from 'react';
import {
  cardCls,
  docBtnCls,
  docInputCls,
  formatCurrency,
  formatDoctorName,
  getAvatarFallback,
  getDoctorAvatarUrl,
} from './doctorUtils';

export default function DoctorProfileView({ profile, onSubmitForm }) {
  const [busy, setBusy] = useState(false);
  const [preview, setPreview] = useState('');

  const avatarSrc = preview || getDoctorAvatarUrl(profile);

  async function handleSubmit(e) {
    e.preventDefault();
    const form = e.target;
    const body = new FormData(form);
    body.append('action', 'profile');
    setBusy(true);
    const ok = await onSubmitForm(body, 'Profile updated successfully.');
    setBusy(false);
    if (ok) setPreview('');
  }

  function handleFileChange(e) {
    const file = e.target.files?.[0];
    if (file) {
      const url = URL.createObjectURL(file);
      setPreview(url);
    } else {
      setPreview('');
    }
  }

  return (
    <div className="grid grid-cols-1 gap-6 lg:grid-cols-12">
      {/* Left: Profile Overview Card */}
      <div className="lg:col-span-4">
        <div className={`${cardCls} p-6 text-center`}>
          <div className="mx-auto mb-3 h-28 w-28 overflow-hidden rounded-full border-4 border-emerald-100 shadow-md">
            <img
              src={avatarSrc}
              alt={formatDoctorName(profile.name)}
              onError={(e) => {
                e.currentTarget.src = getAvatarFallback(profile.name, '059669');
              }}
              className="h-full w-full object-cover"
            />
          </div>
          <h3 className="text-lg font-extrabold text-ink">{formatDoctorName(profile.name)}</h3>
          {profile.specialization && (
            <p className="mt-0.5 text-sm font-medium text-emerald-700">{profile.specialization}</p>
          )}
          {profile.qualification && (
            <p className="mt-0.5 text-xs text-muted">{profile.qualification}</p>
          )}
          {profile.dept_name && (
            <span className="mt-2.5 inline-block rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-200">
              {profile.dept_name}
            </span>
          )}

          <div className="mt-5 grid grid-cols-2 gap-2 border-t border-slate-100 pt-4 text-left text-xs">
            <div className="rounded-lg bg-slate-50 p-2.5">
              <p className="font-semibold text-muted">Experience</p>
              <p className="mt-0.5 text-sm font-bold text-ink">{profile.experience || 0} yrs</p>
            </div>
            <div className="rounded-lg bg-slate-50 p-2.5">
              <p className="font-semibold text-muted">Standard Fee</p>
              <p className="mt-0.5 text-sm font-bold text-emerald-700">{formatCurrency(profile.fee)}</p>
            </div>
          </div>

          {profile.email && (
            <p className="mt-4 truncate text-xs text-muted" title={profile.email}>
              <i className="fas fa-envelope mr-1.5 text-emerald-600" />
              {profile.email}
            </p>
          )}
        </div>
      </div>

      {/* Right: Edit Profile Form */}
      <div className="lg:col-span-8">
        <div className={`${cardCls} overflow-hidden`}>
          <div className="flex items-center gap-2.5 border-b border-slate-100 px-5 py-4">
            <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
              <i className="fas fa-user-edit text-sm" />
            </span>
            <h2 className="text-base font-bold text-ink">Edit Profile Details</h2>
          </div>

          <form onSubmit={handleSubmit} className="space-y-4 p-5">
            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                  Full Name <span className="text-red-500">*</span>
                </label>
                <input
                  type="text"
                  name="name"
                  defaultValue={profile.name || ''}
                  required
                  disabled={busy}
                  className={docInputCls}
                />
              </div>

              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                  Email Address
                </label>
                <input
                  type="email"
                  value={profile.email || ''}
                  disabled
                  title="Email cannot be changed here"
                  className={docInputCls}
                />
              </div>

              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                  Phone Number
                </label>
                <input
                  type="tel"
                  name="phone"
                  defaultValue={profile.phone || ''}
                  disabled={busy}
                  placeholder="e.g. 9876543210"
                  className={docInputCls}
                />
              </div>

              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                  Experience (years)
                </label>
                <input
                  type="number"
                  name="experience"
                  min="0"
                  defaultValue={profile.experience ?? 0}
                  disabled={busy}
                  className={docInputCls}
                />
              </div>

              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                  Consultation Fee (₹)
                </label>
                <input
                  type="number"
                  name="fee"
                  min="0"
                  step="0.01"
                  defaultValue={profile.fee ?? 0}
                  disabled={busy}
                  className={docInputCls}
                />
              </div>

              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                  Profile Photo
                </label>
                <input
                  type="file"
                  name="image"
                  accept="image/*"
                  disabled={busy}
                  onChange={handleFileChange}
                  className={`${docInputCls} cursor-pointer file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-emerald-50 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-emerald-700 hover:file:bg-emerald-100`}
                />
              </div>
            </div>

            <div className="grid grid-cols-1 gap-4 sm:grid-cols-2">
              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                  Department
                </label>
                <input
                  type="text"
                  value={profile.dept_name || 'General'}
                  disabled
                  className={docInputCls}
                />
              </div>
              <div>
                <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                  Qualification
                </label>
                <input
                  type="text"
                  value={profile.qualification || '—'}
                  disabled
                  className={docInputCls}
                />
              </div>
            </div>

            <div>
              <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
                Bio / About
              </label>
              <textarea
                name="bio"
                rows={4}
                defaultValue={profile.bio || ''}
                disabled={busy}
                placeholder="Share your clinical focus, background, and areas of expertise..."
                className={docInputCls}
              />
            </div>

            <div className="flex justify-end border-t border-slate-100 pt-4">
              <button type="submit" disabled={busy} className={docBtnCls}>
                {busy ? <i className="fas fa-spinner fa-spin" /> : <i className="fas fa-save" />}
                <span>{busy ? 'Saving...' : 'Save Changes'}</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  );
}
