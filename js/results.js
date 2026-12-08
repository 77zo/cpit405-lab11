// Abdulaziz Bukhari - 2338742
const form = document.querySelector('#results-form');
const status = document.querySelector('#status');
const results = document.querySelector('#results');
const rows = document.querySelector('#films');
const button = form.querySelector('button');


form.addEventListener('submit', async event => {
  event.preventDefault();
  const data = new URLSearchParams(new FormData(form));
  button.disabled = true;
  results.hidden = true;
  rows.replaceChildren();
  status.textContent = 'Loading room results…';
  try {
    const response = await fetch(form.action + '?' + data);
    if (!response.ok) {
      const problem = await response.json();
      throw new Error(problem.error || 'The request failed.');
    }
    const result = await response.json();
    document.querySelector('#room-title').textContent = result.title;
    document.querySelector('#round').textContent = 'Round ' + result.round;
    for (const film of result.films) {
      const row = rows.insertRow();
      row.insertCell().textContent = film.title;
      row.insertCell().textContent = film.votes;
    }
    status.textContent = result.films.length ? 'Results loaded.' : 'This room has no listed films.';
    results.hidden = false;
  } catch (error) {
    status.textContent = error.message;
  } finally {
    button.disabled = false;
  }
});
