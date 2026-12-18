import { useState } from 'react';
import { Link } from 'react-router-dom';
import AuthLayout from '../components/AuthLayout';
import Field, { Alert, buttonCls, inputCls } from '../components/Field';
import { post } from '../api';

export default function Register() {
  const [error, setError] = useState('');
  const [done, setDone] = useState(false);
  const today = new Date().toLocaleDateString('en-CA');

  async function submit(e) {
    e.preventDefault();
    const form = e.target;
    setError('');
    setDone(false);
    try {
      await post('register', Object.fromEntries(new FormData(form)));
      form.reset();
      setDone(true);
    } catch (err) {
      setError(err.message);
    }
  }

  return (
    <AuthLayout wide title="Create Account" subtitle="Register as a patient to book appointments">
      {error && <Alert>{error}</Alert>}
      {done && <Alert type="success">Account created successfully! You can now <Link to="/login?role=patient" className="font-bold underline">login here</Link>.</Alert>}
      <form onSubmit={submit}>
        <Field label="Full Name *" icon="fa-user" name="name" placeholder="John Doe" required />
        <Field label="Email Address *" icon="fa-envelope" type="email" name="email" placeholder="you@email.com" required />
        <div className="grid gap-x-4 sm:grid-cols-2">
          <Field label="Phone Number" icon="fa-phone" type="tel" name="phone" placeholder="9876543210" />
          <Field label="Date of Birth" icon="fa-calendar" type="date" name="dob" max={today} />
        </div>
        <label className="mb-4 block">
          <span className="mb-2 block text-sm font-semibold text-muted">Gender</span>
          <select name="gender" className={`${inputCls} cursor-pointer rounded-lg`}>
            <option value="">Select Gender</option>
            <option>Male</option><option>Female</option><option>Other</option>
          </select>
        </label>
        <div className="grid gap-x-4 sm:grid-cols-2">
          <Field label="Password *" type="password" name="password" placeholder="Min. 6 characters" minLength={6} required />
          <Field label="Confirm Password *" type="password" name="confirm_password" placeholder="Repeat password" required />
        </div>
        <label className="mb-4 flex cursor-pointer items-center gap-2 text-sm">
          <input type="checkbox" required className="cursor-pointer" /> <span>I agree to the <a href="#" className="cursor-pointer text-primary hover:underline">Terms & Conditions</a></span>
        </label>
        <button className={buttonCls}><i className="fas fa-user-plus mr-2" />Create My Account</button>
      </form>
      <p className="mt-6 text-center text-sm text-muted">
        Already have an account? <Link to="/login" className="font-semibold text-primary">Sign In</Link>
      </p>
    </AuthLayout>
  );
}
