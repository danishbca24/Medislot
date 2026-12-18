export async function post(action, body) {
  const res = await fetch(`/api/auth.php?action=${action}`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(body),
  });
  const data = await res.json().catch(() => ({ error: 'Server error. XAMPP check karein.' }));
  if (!res.ok || data.error) throw new Error(data.error);
  return data;
}
// Legacy PHP base URL for standalone PHP pages (forgot password, printable ticket, etc.)
export const PHP_BASE = 'http://localhost/medislo1';
