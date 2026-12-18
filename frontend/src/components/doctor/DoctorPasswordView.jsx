import { useState } from 'react';
import { cardCls, docBtnCls, docInputCls } from './doctorUtils';

function PasswordInput({ label, name, value, onChange, disabled }) {
  const [visible, setVisible] = useState(false);

  return (
    <div>
      <label className="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-muted">
        {label} <span className="text-red-500">*</span>
      </label>
      <div className="flex">
        <input
          type={visible ? 'text' : 'password'}
          name={name}
          value={value}
          onChange={onChange}
          minLength={name === 'current_password' ? undefined : 6}
          required
          disabled={disabled}
          className={`${docInputCls} rounded-r-none`}
        />
        <button
          type="button"
          disabled={disabled}
          onClick={() => setVisible((v) => !v)}
          aria-label={visible ? `Hide ${label}` : `Show ${label}`}
          className="cursor-pointer rounded-r-lg border-[1.5px] border-l-0 border-line bg-slate-50 px-3.5 text-slate-500 transition hover:bg-slate-100 hover:text-ink disabled:cursor-not-allowed disabled:opacity-50"
        >
          <i className={`fas ${visible ? 'fa-eye-slash' : 'fa-eye'}`} />
        </button>
      </div>
    </div>
  );
}

export default function DoctorPasswordView({ onSubmitForm, onClientError }) {
  const [fields, setFields] = useState({
    current_password: '',
    new_password: '',
    confirm_password: '',
  });
  const [busy, setBusy] = useState(false);

  const setField = (key) => (e) => setFields((prev) => ({ ...prev, [key]: e.target.value }));

  async function handleSubmit(e) {
    e.preventDefault();
    if (fields.new_password.length < 6) {
      onClientError('New password must be at least 6 characters long.');
      return;
    }
    if (fields.new_password !== fields.confirm_password) {
      onClientError('New password and confirmation do not match.');
      return;
    }
    const body = new FormData();
    body.append('action', 'password');
    body.append('current_password', fields.current_password);
    body.append('new_password', fields.new_password);
    body.append('confirm_password', fields.confirm_password);

    setBusy(true);
    const ok = await onSubmitForm(body, 'Password changed successfully.');
    setBusy(false);
    if (ok) {
      setFields({ current_password: '', new_password: '', confirm_password: '' });
    }
  }

  return (
    <div className="mx-auto max-w-lg">
      <div className={`${cardCls} overflow-hidden`}>
        <div className="flex items-center gap-2.5 border-b border-slate-100 px-5 py-4">
          <span className="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
            <i className="fas fa-lock text-sm" />
          </span>
          <div>
            <h2 className="text-base font-bold text-ink">Update Password</h2>
            <p className="text-xs text-muted">Choose a strong password of at least 6 characters.</p>
          </div>
        </div>

        <form onSubmit={handleSubmit} className="space-y-4 p-5">
          <PasswordInput
            label="Current Password"
            name="current_password"
            value={fields.current_password}
            onChange={setField('current_password')}
            disabled={busy}
          />
          <PasswordInput
            label="New Password"
            name="new_password"
            value={fields.new_password}
            onChange={setField('new_password')}
            disabled={busy}
          />
          <PasswordInput
            label="Confirm New Password"
            name="confirm_password"
            value={fields.confirm_password}
            onChange={setField('confirm_password')}
            disabled={busy}
          />

          <div className="pt-2">
            <button type="submit" disabled={busy} className={`${docBtnCls} w-full`}>
              {busy ? <i className="fas fa-spinner fa-spin" /> : <i className="fas fa-key" />}
              <span>{busy ? 'Updating Password...' : 'Change Password'}</span>
            </button>
          </div>
        </form>
      </div>
    </div>
  );
}
