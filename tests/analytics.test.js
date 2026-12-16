import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const script = readFileSync(new URL('../public/js/analytics.js', import.meta.url), 'utf8');

function run({ leadId = null, storage = new Map(), enabled = true, gtm = false } = {}) {
  const calls = [];
  const beacons = [];
  const listeners = {};
  const document = {
    querySelector: () => leadId ? { dataset: { leadId } } : null,
    addEventListener: (type, callback) => { listeners[type] = callback; },
  };
  const window = { location: { href: 'https://example.test/', pathname: '/unit-harga' } };
  if (enabled) {
    window.gtag = (...args) => calls.push(JSON.parse(JSON.stringify(['ga', ...args])));
    window.fbq = (...args) => calls.push(['meta', ...args]);
  }
  if (gtm) {
    window.bhGtm = true;
    window.dataLayer = { push: (item) => calls.push(['gtm', JSON.parse(JSON.stringify(item))]) };
  }
  const sessionStorage = {
    getItem: (key) => storage.get(key),
    setItem: (key, value) => storage.set(key, value),
  };
  const navigator = { sendBeacon: (url, data) => beacons.push([url, { ...data.items }]) };
  class FormData { items = {}; append(k, v) { this.items[k] = v; } }
  vm.runInNewContext(script, { document, window, sessionStorage, navigator, FormData, URL, console });
  const link = (href, extra = {}) => (href ? { href, ...extra } : null);
  return {
    calls,
    beacons,
    click: (href, extra) => listeners.click({ target: { closest: () => link(href, extra) } }),
    middleClick: (href) => listeners.auxclick({ button: 1, target: { closest: () => link(href) } }),
    otherAuxClick: (href) => listeners.auxclick({ button: 2, target: { closest: () => link(href) } }),
  };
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

test('WhatsApp links send conversion events with placement but without the URL or message', () => {
  const page = run();
  page.click('https://wa.me/628123?text=private');
  page.click('https://api.whatsapp.com/send?phone=628123');
  page.click('https://wa.me.example.test/');
  page.click('https://example.test/');
  page.click(null);
  assert.deepEqual(page.calls, [
    ['ga', 'event', 'whatsapp_click', { placement: 'page' }], ['meta', 'track', 'Contact'],
    ['ga', 'event', 'whatsapp_click', { placement: 'page' }], ['meta', 'track', 'Contact'],
  ]);
  assert.ok(!JSON.stringify(page.calls).includes('private'));
});

test('placement identifies the floating button', () => {
  const page = run();
  page.click('https://wa.me/628123', { classList: { contains: (c) => c === 'fab' } });
  assert.deepEqual(page.calls[0], ['ga', 'event', 'whatsapp_click', { placement: 'fab' }]);
});

test('middle click on a WhatsApp link counts, other buttons do not', () => {
  const page = run();
  page.middleClick('https://wa.me/628123');
  page.otherAuxClick('https://wa.me/628123');
  assert.equal(page.calls.filter((c) => c[2] === 'whatsapp_click').length, 1);
});

test('events are also recorded for the CMS dashboard without sending the message text', () => {
  const page = run();
  page.click('https://wa.me/628123?text=private');
  assert.deepEqual(page.beacons, [['/t/e', { name: 'whatsapp_click', label: 'page', path: '/unit-harga' }]]);
  const lead = run({ leadId: '9' });
  assert.deepEqual(lead.beacons, [['/t/e', { name: 'generate_lead', path: '/unit-harga' }]]);
});

test('tracking does not prevent navigation when analytics is not configured', () => {
  const page = run({ leadId: '1', enabled: false });
  page.click('https://wa.me/628123');
  assert.deepEqual(page.calls, []);
});

test('with Google Tag Manager, conversions are pushed to the dataLayer as custom events', () => {
  const page = run({ leadId: '5', gtm: true, enabled: false });
  page.click('https://wa.me/628123?text=private', { classList: { contains: (c) => c === 'fab' } });
  assert.deepEqual(page.calls, [
    ['gtm', { event: 'generate_lead' }],
    ['gtm', { event: 'whatsapp_click', placement: 'fab' }],
  ]);
  assert.ok(!JSON.stringify(page.calls).includes('private'));
});
