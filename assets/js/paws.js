(function () {
  const WORKER_URL = 'https://petvolunteers.ldvasudev.workers.dev';
  const maxMediaFiles = 5;
  const maxMediaFileBytes = 10 * 1024 * 1024;
  const maxMediaTotalBytes = 20 * 1024 * 1024;

  function setupReportForm(form) {
    const city = document.getElementById('pawsCity');
    const status = document.getElementById('caseReportStatus');
    const tags = new Set(['Critical']);
    const selectedTags = document.getElementById('selectedCaseTags');

    function renderTags() {
      if (!selectedTags) return;
      selectedTags.innerHTML = Array.from(tags).map(function (tag) {
        return '<span>#' + tag.replace(/[^a-zA-Z0-9_-]/g, '') + '</span>';
      }).join('') || '<span>No tags selected</span>';
    }

    // Report tags
    form.querySelectorAll('[data-tag]').forEach(function (chip) {
      chip.addEventListener('click', function () {
        const group = chip.closest('[data-tag-group]');
        if (group && group.dataset.tagGroup === 'urgency') {
          group.querySelectorAll('[data-tag]').forEach(function (item) {
            item.classList.remove('active');
            tags.delete(item.dataset.tag);
          });
        }
        chip.classList.toggle('active');
        if (chip.classList.contains('active')) tags.add(chip.dataset.tag);
        else tags.delete(chip.dataset.tag);
        renderTags();
      });
    });
    const customTagsInput = document.getElementById('caseCustomTags');
    const addCustomTags = document.getElementById('addCustomTags');
    if (customTagsInput && addCustomTags) {
      addCustomTags.addEventListener('click', function () {
        customTagsInput.value.split(/[\s,]+/).map(function (tag) {
          return tag.replace(/^#+/, '').replace(/[^a-zA-Z0-9_-]/g, '').slice(0, 40);
        }).filter(Boolean).forEach(function (tag) { tags.add(tag); });
        customTagsInput.value = '';
        renderTags();
      });
    }
    renderTags();

    // Use my current location (GPS + reverse geocode)
    document.getElementById('useReportLocation').addEventListener('click', function (event) {
      const btn = event.currentTarget;
      const locStatus = document.getElementById('caseLocationStatus');
      if (!navigator.geolocation) {
        locStatus.textContent = 'Location detection is not supported by this browser.';
        return;
      }
      btn.disabled = true;
      locStatus.textContent = 'Getting your location…';
      navigator.geolocation.getCurrentPosition(async function (pos) {
        const lat = pos.coords.latitude;
        const lng = pos.coords.longitude;
        document.getElementById('caseLatitude').value = lat.toFixed(6);
        document.getElementById('caseLongitude').value = lng.toFixed(6);
        try {
          const r = await fetch(
            'https://nominatim.openstreetmap.org/reverse?format=jsonv2&addressdetails=1&lat=' +
              encodeURIComponent(lat) + '&lon=' + encodeURIComponent(lng),
            { headers: { 'Accept-Language': 'en' } }
          );
          if (!r.ok) throw new Error('Reverse geocoding failed');
          const j = await r.json();
          const a = j.address || {};
          document.getElementById('caseArea').value = j.display_name || (lat.toFixed(6) + ', ' + lng.toFixed(6));
          document.getElementById('caseDetectedArea').value =
            a.suburb || a.neighbourhood || a.city_district || a.town || a.village || a.city || '';
          locStatus.textContent = 'Location added. A map pin will be included.';
        } catch (e) {
          document.getElementById('caseArea').value = lat.toFixed(6) + ', ' + lng.toFixed(6);
          locStatus.textContent = 'GPS added; neighbourhood lookup unavailable. The map pin will still be included.';
        } finally {
          btn.disabled = false;
        }
      }, function (err) {
        btn.disabled = false;
        locStatus.textContent = err.code === 1
          ? 'Location permission was denied.'
          : 'Unable to get your current location.';
      }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 60000 });
    });

    // Submit
    form.addEventListener('submit', async function (event) {
      event.preventDefault();
      const submit = form.querySelector('button[type="submit"]');
      const token = form.querySelector('[name="cf-turnstile-response"]');
      const mediaInput = document.getElementById('caseMedia');
      const files = mediaInput ? Array.from(mediaInput.files) : [];
      const total = files.reduce(function (t, f) { return t + f.size; }, 0);

      if (status) status.textContent = 'Sending rescue alert…';
      if (submit) submit.disabled = true;

      try {
        if (!token || !token.value) throw new Error('Please complete the CAPTCHA.');
        if (!form.querySelector('[data-tag-group="species"] .active')) throw new Error('Please select at least one species.');
        if (!form.querySelector('[data-tag-group="urgency"] .active')) throw new Error('Please select an urgency or case type.');
        if (!document.getElementById('caseArea').value.trim() ||
            !document.getElementById('reporterName').value.trim() ||
            !document.getElementById('reporterPhone').value.trim()) {
          throw new Error('Please complete the required fields.');
        }
        if (files.length > maxMediaFiles) throw new Error('Please select no more than ' + maxMediaFiles + ' files.');
        if (files.some(function (f) { return !/^(image|video|audio)\//.test(f.type); })) {
          throw new Error('Only image, video and audio files are supported.');
        }
        if (files.some(function (f) { return f.size > maxMediaFileBytes; })) throw new Error('Each file must be 10 MB or smaller.');
        if (total > maxMediaTotalBytes) throw new Error('Total media size must be 20 MB or smaller.');

        const honeypot = form.querySelector('[name="website"]');
        const payload = {
          region: city ? city.options[city.selectedIndex].text : '',
          location: document.getElementById('caseArea').value.trim(),
          latitude: document.getElementById('caseLatitude').value,
          longitude: document.getElementById('caseLongitude').value,
          detectedArea: document.getElementById('caseDetectedArea').value,
          tags: Array.from(tags),
          description: document.getElementById('caseDetails').value.trim(),
          name: document.getElementById('reporterName').value.trim(),
          phone: document.getElementById('reporterPhone').value.trim(),
          email: document.getElementById('reporterEmail').value.trim(),
          website: honeypot ? honeypot.value : '',
          turnstileToken: token.value
        };
        if (payload.latitude && payload.longitude) {
          payload.mapUrl = 'https://www.google.com/maps/search/?api=1&query=' +
            encodeURIComponent(payload.latitude + ',' + payload.longitude);
        }

        const fd = new FormData();
        fd.append('payload', JSON.stringify(payload));
        files.forEach(function (f) { fd.append('media', f, f.name); });

        // No Content-Type header: the browser sets the multipart boundary.
        const res = await fetch(WORKER_URL, { method: 'POST', body: fd });
        const out = await res.json();
        if (!out.ok && out.status !== 'ok') throw new Error(out.message || out.error || 'The server rejected the alert.');

        form.reset();
        tags.clear();
        form.querySelectorAll('[data-tag].active').forEach(function (c) { c.classList.remove('active'); });
        const defaultUrgency = form.querySelector('[data-tag-group="urgency"] [data-tag="Critical"]');
        if (defaultUrgency) {
          defaultUrgency.classList.add('active');
          tags.add('Critical');
        }
        renderTags();
        document.getElementById('caseLatitude').value = '';
        document.getElementById('caseLongitude').value = '';
        document.getElementById('caseDetectedArea').value = '';
        if (status) {
          status.textContent = out.mediaFailed
            ? 'Alert sent, but ' + out.mediaFailed + ' file(s) could not be attached.'
            : 'Rescue alert sent to the Telegram channel.';
        }
      } catch (error) {
        console.error('Unable to send rescue alert:', error);
        if (status) status.textContent = 'Unable to send the alert: ' + error.message;
      } finally {
        if (submit) submit.disabled = false;
        if (window.turnstile) window.turnstile.reset(); // tokens are single-use
      }
    });
  }

  // City selector
  const citySelect = document.getElementById('pawsCity');
  if (citySelect) {
    citySelect.addEventListener('change', function () {
      const url = new URL(window.location.href);
      url.searchParams.set('city', citySelect.value);
      url.searchParams.delete('lat');
      url.searchParams.delete('lng');
      window.location.assign(url.toString());
    });
  }

  // Resource filter pills (cards carry data-category)
  document.querySelectorAll('[data-filter]').forEach(function (button) {
    button.addEventListener('click', function () {
      document.querySelectorAll('[data-filter]').forEach(function (item) { item.classList.remove('active'); });
      button.classList.add('active');
      document.querySelectorAll('#resourceGrid .paws-card').forEach(function (card) {
        card.hidden = button.dataset.filter !== 'all' && card.dataset.category !== button.dataset.filter;
      });
    });
  });

  // "Use my location" next to the city selector
  const detect = document.querySelector('[data-detect-location]');
  if (detect && navigator.geolocation) {
    detect.addEventListener('click', function () {
      const locStatus = document.querySelector('[data-location-status]');
      locStatus.textContent = 'Locating…';
      navigator.geolocation.getCurrentPosition(function (position) {
        const url = new URL(window.location.href);
        url.searchParams.set('lat', position.coords.latitude.toFixed(5));
        url.searchParams.set('lng', position.coords.longitude.toFixed(5));
        locStatus.textContent = 'Location found. Matching city…';
        window.location.assign(url.toString());
      }, function () {
        locStatus.textContent = 'Location unavailable; choose a city above.';
      });
    });
  }

  const reportForm = document.getElementById('caseReportForm');
  if (reportForm) setupReportForm(reportForm);
}());
