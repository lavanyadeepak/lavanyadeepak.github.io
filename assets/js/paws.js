(function () {
  const city = document.getElementById('pawsCity');
  if (city) {
    city.addEventListener('change', function () {
      const url = new URL(window.location.href);
      url.searchParams.set('city', city.value);
      window.location.assign(url.toString());
    });
  }

  document.querySelectorAll('[data-filter]').forEach(function (button) {
    button.addEventListener('click', function () {
      document.querySelectorAll('[data-filter]').forEach(function (item) { item.classList.remove('active'); });
      button.classList.add('active');
      document.querySelectorAll('#resourceGrid .paws-card').forEach(function (card) {
        card.hidden = button.dataset.filter !== 'all' && card.dataset.filter !== button.dataset.filter;
      });
    });
  });

  const detect = document.querySelector('[data-detect-location]');
  if (detect && navigator.geolocation) {
    detect.addEventListener('click', function () {
      const status = document.querySelector('[data-location-status]');
      status.textContent = 'Locating…';
      navigator.geolocation.getCurrentPosition(function (position) {
        const url = new URL(window.location.href);
        url.searchParams.set('lat', position.coords.latitude.toFixed(5));
        url.searchParams.set('lng', position.coords.longitude.toFixed(5));
        status.textContent = 'Location found. Matching city…';
        window.location.assign(url.toString());
      }, function () { status.textContent = 'Location unavailable; choose a city above.'; });
    });
  }

  const form = document.getElementById('caseReportForm');
  if (form) form.addEventListener('submit', async function (event) {
    event.preventDefault();

    const city = document.getElementById('pawsCity');
    const status = document.getElementById('caseReportStatus');
    const submitButton = form.querySelector('button[type="submit"]');
    const captchaToken = form.querySelector('[name="cf-turnstile-response"]');
    const formData = {
      region: city ? city.options[city.selectedIndex].text : '',
      location: document.getElementById('caseArea').value.trim(),
      urgency: document.getElementById('caseUrgency').value,
      description: document.getElementById('caseDetails').value.trim(),
      contact: document.getElementById('reporterContact').value.trim(),
      turnstileToken: captchaToken ? captchaToken.value : ''
    };

    if (status) status.textContent = 'Sending rescue alert…';
    if (submitButton) submitButton.disabled = true;

    try {
      if (!formData.turnstileToken) throw new Error('Please complete the CAPTCHA.');

      await fetch('https://script.google.com/macros/s/AKfycbxVBb48_PLCzEtvmGjfrkkqdWZWN4pLmgqYa3wZKhwYM8eRx8edC2fHz9jf-NM19vZt/exec', {
        method: 'POST',
        mode: 'no-cors',
        headers: { 'Content-Type': 'text/plain;charset=UTF-8' },
        body: JSON.stringify(formData)
      });

      form.reset();
      if (status) status.textContent = 'Rescue alert sent to the Telegram channel.';
    } catch (error) {
      console.error('Unable to send rescue alert:', error);
      if (status) status.textContent = 'Unable to send the alert: ' + error.message;
    } finally {
      if (submitButton) submitButton.disabled = false;
    }
  });
}());
