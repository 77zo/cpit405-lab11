// Abdulaziz Bukhari - 2338742
const button = document.querySelector('#load');
const status = document.querySelector('#status');
const rows = document.querySelector('#rows');

button.addEventListener('click', async () => {
  button.disabled = true;
  status.textContent = 'Loading…';
  rows.replaceChildren();
  try {
    const response = await fetch('totals.php', {headers: {Accept: 'application/json'}});
    if (!response.ok) throw new Error('Could not load the assessment data.');
    const totals = await response.json();
    console.log('Lab 11 assessment totals', totals);
    for (const {name, total} of totals) {
      const row = rows.insertRow();
      row.insertCell().textContent = name;
      row.insertCell().textContent = total;
    }
    status.textContent = 'Totals loaded and logged in the browser console.';
  } catch (error) {
    status.textContent = error.message;
  } finally {
    button.disabled = false;
  }
});
