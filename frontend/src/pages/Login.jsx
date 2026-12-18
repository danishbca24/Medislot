import { useState } from 'react';
import { Link, useSearchParams } from 'react-router-dom';
import AuthLayout from '../components/AuthLayout';
import Field, { Alert, buttonCls } from '../components/Field';
import { post, PHP_BASE } from '../api';

const roles = [['patient', 'Patient', 'fa-user'], ['doctor', 'Doctor', 'fa-user-md'], ['admin', 'Admin', 'fa-user-shield']];

export default function Login() {
  const [params] = useSearchParams();
  const initial = params.get('role');
  const [role, setRole] = useState(roles.some(([r]) => r === initial) ? initial : 'patient');
  const [show, setShow] = useState(false);
  const [error, setError] = useState('');
  const [busy, setBusy] = useState(false);

  async function submit(e) {
    e.preventDefault();
    setError('');
    setBusy(true);
    try {
      await post('login', { ...Object.fromEntries(new FormData(e.target)), role });
      window.location.href = `/${role}`;
    } catch (err) {
      setError(err.message);
      setBusy(false);
    }
  }

  return (
    <AuthLayout title="Welcome Back" subtitle="Sign in to your MediSlot account">
      {error && <Alert><i className="fas fa-exclamation-circle mr-2" />{error}</Alert>}
      <div className="mb-6 flex gap-1">
        {roles.map(([value, label, icon]) => (
          <button key={value} type="button" onClick={() => setRole(value)}
            className={`flex-1 cursor-pointer rounded-lg py-2 text-sm font-medium transition ${role === value ? 'bg-primary text-white' : 'text-primary hover:bg-primary-light'}`}>
            <i className={`fas ${icon} mr-1`} /> {label}
          </button>
        ))}
      </div>
      <form onSubmit={submit}>
        <Field label="Email Address" icon="fa-envelope" type="email" name="email" placeholder="Enter your email" required />
        <Field label="Password" icon="fa-lock" type={show ? 'text' : 'password'} name="password" placeholder="Enter your password" required>
          <button type="button" onClick={() => setShow(!show)} aria-label="Show/hide password"
            className="cursor-pointer rounded-r-lg border border-slate-500 px-3 text-slate-500 transition hover:bg-slate-500 hover:text-white">
            <i className={`fas ${show ? 'fa-eye-slash' : 'fa-eye'}`} />
          </button>
        </Field>
        <div className="mb-6 flex items-center justify-between text-sm">
          <label className="flex cursor-pointer items-center gap-2"><input type="checkbox" className="cursor-pointer" /> Remember me</label>
          <a href={`${PHP_BASE}/forgot-password.php`} className="cursor-pointer text-primary hover:underline">Forgot password?</a>
        </div>
        <button disabled={busy} className={buttonCls}><i className="fas fa-sign-in-alt mr-2" />Sign In</button>
      </form>
      <hr className="my-6 border-line" />
      <p className="text-center text-sm text-muted">
        Don't have an account? <Link to="/register" className="font-semibold text-primary">Register as Patient</Link>
      </p>
    </AuthLayout>
  );
}
