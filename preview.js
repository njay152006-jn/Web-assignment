// Use the PHP form when the site is served over HTTP.
if (location.protocol === 'http:' || location.protocol === 'https:') {
  location.replace('register.php');
} else {
  const form = document.getElementById('preview-form');
  const result = document.getElementById('preview-result');
  const details = document.getElementById('preview-details');
  const labels = {name:'Full name', email:'Email address', phone:'Phone number', program:'Program of interest', message:'Message'};
  form.addEventListener('submit', event => {
    event.preventDefault();
    details.replaceChildren();
    const values = new FormData(form);
    Object.entries(labels).forEach(([key, label]) => {
      const term = document.createElement('dt');
      const value = document.createElement('dd');
      term.textContent = label;
      value.textContent = values.get(key) || 'Not provided';
      details.append(term, value);
    });
    form.hidden = true;
    result.hidden = false;
    document.getElementById('reset-preview').focus();
  });
  document.getElementById('reset-preview').addEventListener('click', () => {
    form.reset();
    result.hidden = true;
    form.hidden = false;
    document.getElementById('name').focus();
  });
}
