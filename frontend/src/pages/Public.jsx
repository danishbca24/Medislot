import { useEffect, useState } from 'react';
import { Link, useLocation } from 'react-router-dom';
import Field, { Alert, buttonCls, inputCls } from '../components/Field';

const card = 'rounded-xl bg-white p-5 shadow';
const services = [['fa-stethoscope', 'Specialist Doctors', 'Access to verified specialists across 8+ medical departments.'], ['fa-calendar-alt', 'Easy Appointment', 'Book appointments in minutes with your preferred doctor.'], ['fa-file-medical', 'Online Prescriptions', 'Receive and download digital prescriptions anytime.'], ['fa-shield-alt', 'Secure & Private', 'Your health data is protected with industry-grade security.'], ['fa-clock', '24/7 Support', 'Our helpdesk is available round the clock for assistance.'], ['fa-mobile-alt', 'Mobile Friendly', 'Access the system from any device, anywhere.']];
const values = [['fa-heart', 'Patient First', 'Every decision we make puts patient wellbeing at the center.'], ['fa-handshake', 'Trust', 'We build transparent relationships between doctors and patients.'], ['fa-bolt', 'Innovation', 'We continuously improve with modern technology.'], ['fa-leaf', 'Accessibility', 'Healthcare for everyone, everywhere.']];
const contacts = [['fa-map-marker-alt', 'Address', '123 Health Avenue, Medical District, City – 400001'], ['fa-phone', 'Phone', '+91 98765 43210'], ['fa-envelope', 'Email', 'support@medislot.com'], ['fa-clock', 'Working Hours', 'Mon – Fri: 9:00 AM – 6:00 PM']];
const faqs = [['How do I book an appointment?', 'Register as a patient, log in, go to "Book Appointment", select a doctor, choose a date and available time slot, and confirm.'], ['Are the doctors verified?', 'Yes, all doctors on MediSlot are added and verified by our system administrators.'], ['Can I cancel my appointment?', 'Yes, you can cancel a pending appointment from your "My Appointments" page.'], ['How do I get my prescription?', 'After your appointment is completed, the doctor will upload a prescription. You can view and download it from your "Prescriptions" page.'], ['Is my data secure?', 'Absolutely. We use industry-standard encryption and never share your personal data with third parties.']];

const Cards = ({ title, items }) => (
  <section>
    <h2 className="mb-4 text-center text-2xl font-extrabold">{title}</h2>
    <div className="grid gap-3 sm:grid-cols-2 md:grid-cols-3">
      {items.map(([icon, name, text]) => <div key={name} className={`${card} text-center`}><i className={`fas ${icon} mb-2 text-2xl text-primary`} /><h5 className="font-bold">{name}</h5><p className="text-sm text-muted">{text}</p></div>)}
    </div>
  </section>
);

export default function Public() {
  const { pathname } = useLocation();
  const [data, setData] = useState(null);
  const [sent, setSent] = useState(false);
  useEffect(() => { fetch('/api/public.php').then((r) => r.json()).then(setData).catch(() => {}); }, []);
  useEffect(() => { setSent(false); window.scrollTo(0, 0); }, [pathname]);

  const hero = (title, text, action) => (
    <div className="bg-gradient-to-br from-[#1e3a8a] to-primary px-4 py-14 text-center text-white">
      <h1 className="mb-3 text-3xl font-extrabold md:text-5xl">{title}</h1>
      <p className="mx-auto max-w-2xl text-white/80">{text}</p>
      {action && <Link to="/register" className="mt-5 inline-block rounded-full bg-amber-400 px-6 py-2 font-bold text-ink">Book Appointment</Link>}
    </div>
  );

  let top, body;
  if (pathname === '/about') {
    top = hero('About MediSlot', 'MediSlot was created with a single goal: make quality healthcare accessible to everyone.');
    body = <>
      <section className={card}><h2 className="mb-2 text-2xl font-extrabold">Our Mission</h2><p>Our platform bridges the gap between patients and doctors by providing a transparent, secure, and user-friendly system for online appointment management.</p></section>
      <Cards title="Our Core Values" items={values} />
    </>;
  } else if (pathname === '/contact') {
    top = hero('Contact Us', "We're here to help. Reach out to us anytime.");
    body = <>
      <div className="grid gap-4 md:grid-cols-2">
        <div className={`${card} space-y-3 text-sm`}>{contacts.map(([icon, k, v]) => <p key={k}><i className={`fas ${icon} mr-2 text-primary`} /><b>{k}:</b> {v}</p>)}</div>
        <form className={card} onSubmit={(e) => { e.preventDefault(); e.target.reset(); setSent(true); }}>
          {sent && <Alert type="success">Your message has been sent. We will get back to you soon.</Alert>}
          <Field label="Your Name" required /><Field label="Email" type="email" required /><Field label="Subject" required />
          <textarea required rows={4} placeholder="Message" className={`${inputCls} mb-3 rounded-lg`} />
          <button className={buttonCls}>Send Message</button>
        </form>
      </div>
      <section><h2 className="mb-3 text-2xl font-extrabold">Frequently Asked Questions</h2>
        {faqs.map(([q, a]) => <details key={q} className={`${card} mb-2`}><summary className="cursor-pointer font-semibold transition hover:text-primary">{q}</summary><p className="mt-2 text-sm">{a}</p></details>)}
      </section>
    </>;
  } else {
    top = hero('Book Doctor Appointments Online', 'Connect with experienced doctors, book appointments instantly, and manage your health journey all in one place.', true);
    body = <>
      {data?.stats && <div className="grid grid-cols-3 gap-3 text-center">{Object.entries(data.stats).map(([k, v]) => <div key={k} className={card}><h3 className="text-2xl font-extrabold text-primary">{v}</h3><p className="text-sm text-muted">{k}</p></div>)}</div>}
      <Cards title="Our Services" items={services} />
      {data?.departments && <section><h2 className="mb-3 text-center text-2xl font-extrabold">Our Departments</h2>
        <div className="grid grid-cols-2 gap-3 md:grid-cols-4">{data.departments.map((d) => <p key={d.id} className={`${card} text-center font-semibold`}>{d.name}</p>)}</div></section>}
      {data?.doctors && <section><h2 className="mb-3 text-center text-2xl font-extrabold">Featured Doctors</h2>
        <div className="grid grid-cols-2 gap-3 md:grid-cols-4">{data.doctors.map((d) => <div key={d.id} className={`${card} text-center text-sm`}><img src={d.avatar} alt="" className="mx-auto mb-2 h-20 w-20 rounded-full object-cover" /><h5 className="font-bold">Dr. {d.name}</h5><p className="text-muted">{d.specialization}</p></div>)}</div></section>}
    </>;
  }

  return (
    <div className="min-h-screen bg-slate-50 font-sans text-ink">
      <nav className="flex flex-wrap items-center justify-between gap-2 bg-white px-4 py-3 shadow">
        <Link to="/" className="text-xl font-extrabold">Medi<span className="text-primary">Slot</span></Link>
        <div className="flex flex-wrap gap-4 text-sm font-semibold"><Link to="/">Home</Link><Link to="/about">About</Link><Link to="/contact">Contact</Link><Link to="/login">Login</Link><Link to="/register" className="text-primary">Register</Link></div>
      </nav>
      {top}
      <main className="mx-auto max-w-5xl space-y-10 p-4 py-8">{body}</main>
      <footer className="bg-slate-900 p-4 text-center text-sm text-white/70">© {new Date().getFullYear()} MediSlot – Online Doctor Appointment System. All rights reserved.</footer>
    </div>
  );
}
