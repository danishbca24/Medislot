export const inputCls =
  'w-full min-w-0 border-[1.5px] border-line bg-white px-3.5 py-2.5 text-sm text-ink transition-colors outline-none focus:border-primary focus:ring-4 focus:ring-primary/10 disabled:cursor-not-allowed disabled:bg-slate-100 disabled:text-slate-400';

export const buttonCls =
  'w-full cursor-pointer rounded-lg bg-primary py-2.5 text-sm font-bold text-white transition hover:bg-primary-dark disabled:cursor-not-allowed disabled:opacity-60';

export default function Field({ label, icon, children, hint, wrapperClassName = 'mb-4', className = '', ...props }) {
  const isFile = props.type === 'file';
  const cursorStyle = isFile ? 'cursor-pointer file:mr-3 file:cursor-pointer file:rounded-md file:border-0 file:bg-slate-100 file:px-3 file:py-1 file:text-xs file:font-semibold file:text-ink hover:file:bg-slate-200' : '';

  return (
    <label className={`${wrapperClassName} block`}>
      {label && <span className="mb-1.5 block text-sm font-semibold text-muted">{label}</span>}
      <span className="flex">
        {icon && (
          <span className="flex items-center rounded-l-lg border-[1.5px] border-r-0 border-line bg-primary-light px-3 text-sm text-primary">
            <i className={`fas ${icon}`} />
          </span>
        )}
        <input
          {...props}
          className={`${inputCls} ${cursorStyle} ${icon ? '' : 'rounded-l-lg'} ${children ? '' : 'rounded-r-lg'} ${className}`}
        />
        {children}
      </span>
      {hint && <span className="mt-1 block text-xs text-muted">{hint}</span>}
    </label>
  );
}

export function Alert({ type = 'error', children, onClose }) {
  const color = type === 'error'
    ? 'border-red-200 bg-red-50 text-red-800'
    : 'border-emerald-200 bg-emerald-50 text-emerald-800';
  return (
    <div role="alert" className={`mb-4 flex items-start justify-between gap-3 rounded-lg border p-3 text-sm ${color}`}>
      <div className="flex items-center gap-2">
        <i className={`fas ${type === 'error' ? 'fa-exclamation-circle text-red-600' : 'fa-check-circle text-emerald-600'}`} />
        <span>{children}</span>
      </div>
      {onClose && (
        <button
          type="button"
          onClick={onClose}
          aria-label="Dismiss alert"
          className="cursor-pointer rounded p-0.5 text-current opacity-60 transition hover:opacity-100"
        >
          <i className="fas fa-times" />
        </button>
      )}
    </div>
  );
}
