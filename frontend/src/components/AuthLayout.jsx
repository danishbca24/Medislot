import { PHP_BASE } from '../api';

export default function AuthLayout({ title, subtitle, wide, children }) {
  return (
    <div className="flex min-h-screen items-center justify-center bg-gradient-to-br from-[#1e3a8a] to-primary px-4 py-8 font-sans text-ink">
      <div className={`w-full rounded-xl bg-white p-6 shadow-[0_10px_40px_rgba(0,0,0,.14)] sm:p-10 ${wide ? 'max-w-[560px]' : 'max-w-[480px]'}`}>
        <div className="mx-auto mb-3 flex h-[70px] w-[70px] items-center justify-center rounded-full bg-sky-100 shadow-md">
          <img src="/assets/images/logo.png" alt="MediSlot Logo" className="h-14 w-14 rounded-full object-cover" />
        </div>
        <h2 className="mb-1 text-center text-2xl font-extrabold">{title}</h2>
        <p className="mb-8 text-center text-sm text-muted">{subtitle}</p>
        {children}
        <p className="mt-4 text-center text-sm">
          <a href="/" className="text-muted hover:text-primary">
            <i className="fas fa-arrow-left mr-1" /> Back to Home
          </a>
        </p>
      </div>
    </div>
  );
}
