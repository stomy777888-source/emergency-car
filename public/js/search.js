// Live search: the vehicles table updates while the user types.
// Without JavaScript the search still works with its button.
(() => {
  const form = document.querySelector('.search');
  const input = form?.querySelector('input[type="search"]');
  if (!input) return;

  let timer;
  let request;

  input.addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(update, 250); // wait until the user stops typing
  });

  async function update() {
    const params = new URLSearchParams(new FormData(form));
    if (!params.get('q')) params.delete('q');
    const url = form.action + (params.size ? '?' + params : '');

    request?.abort(); // an older, slower answer must not replace a newer one
    request = new AbortController();

    try {
      const response = await fetch(url, {
        signal: request.signal,
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
      });
      if (!response.ok) throw new Error('HTTP ' + response.status);

      const page = new DOMParser().parseFromString(await response.text(), 'text/html');
      // The filter links are replaced too, because they carry the search word.
      for (const part of ['.vehicles tbody', '.filters']) {
        document.querySelector(part).replaceWith(page.querySelector(part));
      }
      history.replaceState(null, '', url);
    } catch (error) {
      if (error.name !== 'AbortError') form.submit(); // let the browser do it the normal way
    }
  }
})();
