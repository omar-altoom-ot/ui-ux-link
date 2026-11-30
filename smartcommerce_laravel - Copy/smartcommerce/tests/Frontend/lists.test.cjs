const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const vm = require('node:vm');

function setup() {
  const loader = { hidden: true };
  const error = { hidden: true, textContent: '' };
  const region = {
    id: 'market-list', innerHTML: 'Existing products', attributes: {},
    classList: { add() {}, remove() {} },
    setAttribute(name, value) { this.attributes[name] = value; },
    querySelector(selector) {
      if (selector === '.list-loader') return loader;
      if (selector === '.list-error') return error;
      return null;
    },
    focus() {}, scrollIntoView() {}
  };
  const requests = [];
  const urls = [];
  const context = vm.createContext({
    AbortController, URL, URLSearchParams, FormData,
    location: { origin: 'http://localhost' },
    document: { addEventListener() {}, title: 'Market' },
    window: { addEventListener() {} },
    history: { pushState(state, title, url) { urls.push(url); } },
    requestAnimationFrame(callback) { callback(); },
    matchMedia() { return { matches: true }; },
    DOMParser: class {
      parseFromString(html) {
        return { title: 'Market', getElementById() { return { innerHTML: html }; } };
      }
    },
    fetch(url, options) {
      return new Promise((resolve, reject) => {
        requests.push({ url, resolve, reject });
        options.signal.addEventListener('abort', () => reject(Object.assign(new Error('Aborted'), { name: 'AbortError' })));
      });
    }
  });
  vm.runInContext(fs.readFileSync('public/js/lists.js', 'utf8'), context);
  return { context, region, loader, error, requests, urls };
}

test('shows loading while waiting and updates products and history after success', async () => {
  const app = setup();
  const pending = app.context.loadList('/browse?page=2', app.region, true);
  assert.equal(app.loader.hidden, false);
  assert.equal(app.region.attributes['aria-busy'], 'true');
  assert.equal(app.region.innerHTML, 'Existing products');
  app.requests[0].resolve({ ok: true, text: async () => 'Second page products' });
  await pending;
  assert.equal(app.region.innerHTML, 'Second page products');
  assert.equal(app.loader.hidden, true);
  assert.equal(app.region.attributes['aria-busy'], 'false');
  assert.deepEqual(app.urls, ['/browse?page=2']);
});

test('a network failure preserves current products, clears loading and shows an error', async () => {
  const app = setup();
  const pending = app.context.loadList('/browse?page=2', app.region, true);
  app.requests[0].reject(new Error('Network offline'));
  await pending;
  assert.equal(app.region.innerHTML, 'Existing products');
  assert.equal(app.loader.hidden, true);
  assert.equal(app.error.hidden, false);
  assert.match(app.error.textContent, /try again/);
  assert.deepEqual(app.urls, []);
});

test('rapid clicks cannot let an older response replace the latest selection', async () => {
  const app = setup();
  const oldRequest = app.context.loadList('/browse?page=2', app.region, true);
  const newRequest = app.context.loadList('/browse?page=3', app.region, true);
  await oldRequest;
  assert.equal(app.loader.hidden, false);
  app.requests[1].resolve({ ok: true, text: async () => 'Third page products' });
  await newRequest;
  assert.equal(app.region.innerHTML, 'Third page products');
  assert.equal(app.error.hidden, true);
  assert.deepEqual(app.urls, ['/browse?page=3']);
});
