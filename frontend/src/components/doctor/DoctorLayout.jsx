import { useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { doctorMenu, formatDate, formatDoctorName, getAvatarFallback, getDoctorAvatarUrl } from './doctorUtils';

export default function DoctorLayout({
  profile,
  page,
  today,
  pendingCount = 0,
  mobileOpen,
  desktopCollapsed,
  onToggleSidebar,
  onCloseMobile,
  onLogout,
  children,
}) {
  const navigate = useNavigate();
  const currentItem = doctorMenu.flatMap((g) => g.items).find((i) => i.path === page) || doctorMenu[0].items[0];
  const avatarUrl = getDoctorAvatarUrl(profile);

  function go(path) {
    onCloseMobile();
    navigate(path ? `/doctor/${path}` : '/doctor');
  }

  useEffect(() => {
    const onKeyDown = (e) => {
      if (e.key === 'Escape' && mobileOpen) onCloseMobile();
    };
    window.addEventListener('keydown', onKeyDown);
    return () => window.removeEventListener('keydown', onKeyDown);
  }, [mobileOpen, onCloseMobile]);

  const asideClasses = [
    'fixed inset-y-0 left-0 z-40 flex h-screen flex-shrink-0 flex-col overflow-hidden',
    'bg-gradient-to-b from-[#064e3b] via-[#065f46] to-[#059669] text-white shadow-xl',
    'transition-all duration-300 ease-in-out',
    mobileOpen ? 'translate-x-0 w-[260px]' : '-translate-x-full w-[260px]',
    'lg:static lg:translate-x-0',
    desktopCollapsed ? 'lg:w-0 lg:opacity-0 lg:pointer-events-none lg:shadow-none' : 'lg:w-[260px] lg:opacity-100',
  ].join(' ');

  return (
    <div className="flex h-screen w-full overflow-hidden bg-slate-50 font-sans text-ink">
      {/* Mobile Backdrop Overlay (only mounted when open so nothing blocks clicks) */}
      {mobileOpen && (
        <div
          className="fixed inset-0 z-30 cursor-pointer bg-slate-900/50 backdrop-blur-[1px] lg:hidden"
          onClick={onCloseMobile}
          aria-hidden="true"
        />
      )}

      {/* Green Doctor Sidebar */}
      <aside className={asideClasses} aria-label="Doctor Navigation">
        <div className="flex h-full w-[260px] flex-col overflow-hidden">
          {/* Brand Header (Pinned) */}
          <div className="flex flex-shrink-0 items-center justify-between border-b border-white/15 px-5 py-4">
            <button
              type="button"
              onClick={() => go('')}
              className="flex cursor-pointer items-center gap-2.5 text-xl font-extrabold tracking-tight text-white transition hover:opacity-90"
            >
              <img
                src="/assets/images/logo.png"
                alt="MediSlot Logo"
                onError={(e) => {
                  e.currentTarget.style.display = 'none';
                }}
                className="h-8 w-8 rounded-full border border-white/25 bg-white/10 object-cover"
              />
              <span>
                Medi<span className="text-emerald-200">Slot</span>
              </span>
            </button>
            <div className="flex items-center gap-2">
              <span className="rounded-full bg-white/15 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wider text-emerald-100 ring-1 ring-white/20">
                Doctor
              </span>
              <button
                type="button"
                onClick={onCloseMobile}
                aria-label="Close navigation menu"
                className="cursor-pointer rounded-lg p-1.5 text-white/80 transition hover:bg-white/15 hover:text-white lg:hidden"
              >
                <i className="fas fa-times text-sm" />
              </button>
            </div>
          </div>

          {/* Doctor Profile Summary (Pinned & Aligned) */}
          <div className="flex-shrink-0 border-b border-white/15 px-4 py-4 text-center">
            <div className="mx-auto mb-2.5 h-14 w-14 overflow-hidden rounded-full border-2 border-emerald-200/50 bg-emerald-800/40 shadow-md">
              <img
                src={avatarUrl}
                alt={formatDoctorName(profile.name)}
                onError={(e) => {
                  e.currentTarget.src = getAvatarFallback(profile.name, '059669');
                }}
                className="h-full w-full object-cover"
              />
            </div>
            <p className="truncate text-sm font-bold text-white" title={formatDoctorName(profile.name)}>
              {formatDoctorName(profile.name)}
            </p>
            {(profile.specialization || profile.dept_name) && (
              <p className="mt-0.5 truncate text-xs font-medium text-emerald-100/90">
                {profile.specialization || profile.dept_name}
              </p>
            )}
            {profile.email && (
              <p className="mt-0.5 truncate text-[11px] text-emerald-100/65" title={profile.email}>
                {profile.email}
              </p>
            )}
          </div>

          {/* Independently Scrollable Menu */}
          <nav className="sidebar-scroll min-h-0 flex-1 overflow-y-auto overflow-x-hidden px-3 py-3">
            {doctorMenu.map((section) => (
              <div key={section.group} className="mb-3 last:mb-0">
                <p className="mb-1.5 px-3 text-[10px] font-bold uppercase tracking-widest text-emerald-100/50">
                  {section.group}
                </p>
                <div className="space-y-1">
                  {section.items.map((item) => {
                    const active = page === item.path;
                    return (
                      <button
                        key={item.path || 'dashboard'}
                        type="button"
                        aria-current={active ? 'page' : undefined}
                        onClick={() => go(item.path)}
                        className={`group relative flex w-full cursor-pointer items-center justify-between rounded-lg px-3.5 py-2.5 text-left text-sm font-medium transition-all duration-150 ${
                          active
                            ? 'bg-white/20 font-semibold text-white shadow-sm'
                            : 'text-emerald-50/85 hover:bg-white/10 hover:text-white'
                        }`}
                      >
                        {active && (
                          <span className="absolute inset-y-1.5 left-0 w-1 rounded-r-full bg-emerald-200" />
                        )}
                        <span className="flex min-w-0 items-center gap-3">
                          <i className={`fas ${item.icon} w-4 text-center text-sm ${active ? 'text-white' : 'text-emerald-200/80 group-hover:text-white'}`} />
                          <span className="truncate">{item.label}</span>
                        </span>
                        {item.path === 'appointments' && pendingCount > 0 && (
                          <span className="ml-2 inline-flex min-w-[20px] items-center justify-center rounded-full bg-amber-400 px-1.5 py-0.5 text-[10px] font-bold text-slate-900">
                            {pendingCount}
                          </span>
                        )}
                      </button>
                    );
                  })}
                </div>
              </div>
            ))}

            <div className="mt-4 border-t border-white/15 pt-3">
              <button
                type="button"
                onClick={onLogout}
                className="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full border border-white/30 bg-white/5 px-4 py-2 text-sm font-semibold text-white transition hover:border-white/50 hover:bg-white/15"
              >
                <i className="fas fa-sign-out-alt" />
                <span>Logout</span>
              </button>
            </div>
          </nav>
        </div>
      </aside>

      {/* Main Content Shell */}
      <div className="flex min-h-0 min-w-0 flex-1 flex-col overflow-hidden">
        {/* Top Navigation Bar */}
        <header className="z-20 flex flex-shrink-0 items-center justify-between gap-3 border-b border-slate-200 bg-white px-4 py-3 shadow-sm sm:px-6">
          <div className="flex min-w-0 items-center gap-3">
            <button
              type="button"
              onClick={onToggleSidebar}
              aria-label="Toggle sidebar"
              title="Toggle sidebar"
              className="inline-flex h-9 w-9 flex-shrink-0 cursor-pointer items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700"
            >
              <i className="fas fa-bars" />
            </button>
            <div className="flex min-w-0 items-center gap-2">
              <span className="hidden h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-emerald-700 sm:inline-flex">
                <i className={`fas ${currentItem.icon} text-sm`} />
              </span>
              <h1 className="truncate text-base font-bold text-ink sm:text-lg">
                {page ? currentItem.label : `Doctor Dashboard`}
              </h1>
            </div>
          </div>

          <div className="flex flex-shrink-0 items-center gap-2.5">
            {today && (
              <span className="hidden items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 sm:inline-flex">
                <i className="fas fa-calendar-day text-[11px]" />
                {formatDate(today)}
              </span>
            )}
            <button
              type="button"
              onClick={onLogout}
              className="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-red-200 bg-red-50/70 px-3.5 py-1.5 text-xs font-semibold text-red-600 transition hover:border-red-600 hover:bg-red-600 hover:text-white"
            >
              <i className="fas fa-sign-out-alt" />
              <span>Logout</span>
            </button>
          </div>
        </header>

        {/* Independently Scrollable Main Content */}
        <main className="main-scroll min-h-0 flex-1 overflow-y-auto overflow-x-hidden p-4 sm:p-6">
          <div className="mx-auto w-full max-w-6xl space-y-5">
            {children}
          </div>
        </main>
      </div>
    </div>
  );
}
