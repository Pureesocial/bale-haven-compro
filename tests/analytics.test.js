import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const script = readFileSync(new URL('../public/js/analytics.js', import.meta.url), 'utf8');

function run({ leadId = null, storage = new Map(), enabled = true } = {}) {
  const calls = [];
  let click;
  const document = {
    querySelector: () => leadId ? { dataset: { leadId } } : null,
    addEventListener: (type, callback) => { if (type === 'click') click = callback; },
  };
  const window = { location: { href: 'https://example.test/' } };
  if (enabled) {
    window.gtag = (...args) => calls.push(['ga', ...args]);
    window.fbq = (...args) => calls.push(['meta', ...args]);
  }
  const sessionStorage = {
    getItem: (key) => storage.get(key),
    setItem: (key, value) => storage.set(key, value),
  };
  vm.runInNewContext(script, { document, window, sessionStorage, URL, console });
  return { calls, click: (href) => click({ target: { closest: () => href ? { href } : null } }) };
}

test('only successful new leads generate conversion events', () => {
  const storage = new Map();
  assert.deepEqual(run({ storage }).calls, []);
  assert.deepEqual(run({ leadId: '1', storage }).calls, [
    ['ga', 'event', 'generate_lead'], ['meta', 'track', 'Lead'],
  ]);
  assert.deepEqual(run({ leadId: '1', storage }).calls, []);
  assert.deepEqual(run({ leadId: '2', storage }).calls, [
    ['ga', 'event', 'generate_lead'], ['meta', 'track', 'Lead'],
  ]);
});

test('WhatsApp links send conversion events without the URL or message', () => {
  const page = run();
  page.click('https://wa.me/628123?text=private');
  page.click('https://api.whatsapp.com/send?phone=628123');
  page.click('https://wa.me.example.test/');
  page.click('https://example.test/');
  page.click(null);
  assert.deepEqual(page.calls, [
    ['ga', 'event', 'whatsapp_click'], ['meta', 'track', 'Contact'],
    ['ga', 'event', 'whatsapp_click'], ['meta', 'track', 'Contact'],
  ]);
});

test('tracking does not prevent navigation when analytics is not configured', () => {
  const page = run({ leadId: '1', enabled: false });
  page.click('https://wa.me/628123');
  assert.deepEqual(page.calls, []);
});
