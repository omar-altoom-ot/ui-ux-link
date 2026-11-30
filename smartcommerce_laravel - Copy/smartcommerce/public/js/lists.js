'use strict';

// Fetch server-rendered lists. Normal links/forms still work without JavaScript.
let listRequest = null;
let listRequestNumber = 0;

async function loadList(url, region, updateHistory) {
  if (listRequest) listRequest.abort();
  listRequest = new AbortController();
  const requestNumber = ++listRequestNumber;
  const loader = region.querySelector('.list-loader');
  const error = region.querySelector('.list-error');
  region.setAttribute('aria-busy', 'true');
  if (loader) loader.hidden = false;
  if (error) error.hidden = true;

  try {
    const response = await fetch(url, {
      signal: listRequest.signal,
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      credentials: 'same-origin'
    });
    if (!response.ok) throw new Error('Unable to load items');
    const documentCopy = new DOMParser().parseFromString(await response.text(), 'text/html');
    if (requestNumber !== listRequestNumber) return;
    const newRegion = documentCopy.getElementById(region.id);
    if (!newRegion) throw new Error('The page could not be loaded.');
    region.innerHTML = newRegion.innerHTML;
    if (updateHistory) history.pushState({ listRegion: region.id }, '', url);
    document.title = documentCopy.title;
    region.classList.remove('list-arrived');
    requestAnimationFrame(function () { region.classList.add('list-arrived'); });
    const heading = region.querySelector('.collection-heading h2');
    const focusTarget = heading || region;
    focusTarget.tabIndex = -1;
    focusTarget.focus({ preventScroll: true });
    focusTarget.scrollIntoView({ block: 'start', behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth' });
  } catch (exception) {
    if (exception.name !== 'AbortError' && requestNumber === listRequestNumber && error) {
      error.textContent = 'We couldn’t load those items. Your current results are still here. Please try again.';
      error.hidden = false;
    }
  } finally {
    if (requestNumber === listRequestNumber) {
      region.setAttribute('aria-busy', 'false');
      const currentLoader = region.querySelector('.list-loader');
      if (currentLoader) currentLoader.hidden = true;
    }
  }
}

document.addEventListener('click', function (event) {
  const link = event.target.closest('[data-list-region] .pagination a, [data-list-link]');
  if (!link || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
  const region = link.closest('[data-list-region]');
  if (!region || new URL(link.href).origin !== location.origin) return;
  event.preventDefault();
  loadList(link.href, region, true);
});

document.addEventListener('submit', function (event) {
  const form = event.target.closest('[data-list-form]');
  if (!form) return;
  const region = form.closest('[data-list-region]');
  if (!region) return;
  event.preventDefault();
  const url = new URL(form.action || location.href);
  url.search = new URLSearchParams(new FormData(form)).toString();
  loadList(url.href, region, true);
});

window.addEventListener('popstate', function () {
  const region = document.querySelector('[data-list-region]');
  if (region) loadList(location.href, region, false);
});
