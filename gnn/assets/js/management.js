/* GNN management interactions. */
(function () {
 'use strict';
 var config = window.gnnManagement || {};
 document.addEventListener('click', async function (event) {
  var button = event.target.closest('.gnn-plugin-action');
  if (!button) return;
  var status = button.closest('.gnn-plugin-card').querySelector('.gnn-plugin-status');
  button.disabled = true;
  status.textContent = config.busy;
  try {
   var body = new URLSearchParams({action:'gnn_plugin_action',nonce:config.pluginNonce,plugin:button.dataset.plugin,operation:button.dataset.operation});
   var response = await fetch(config.ajax, {method:'POST',credentials:'same-origin',body:body});
   var result = await response.json();
   if (!response.ok || !result.success) throw new Error(result.data && result.data.message || config.failure);
   if (result.data.active) {
    var label = document.createElement('strong'); label.textContent = config.pluginActive; button.replaceWith(label);
    status.textContent = config.done;
    if (label.closest('.gnn-required-plugins')) { window.location.reload(); }
   } else {
    button.dataset.operation = 'activate'; button.textContent = config.pluginActivate; button.disabled = false;
    status.textContent = config.done;
   }
  } catch (error) { status.textContent = error.message || config.failure; button.disabled = false; }
 });
 document.querySelectorAll('select[name^="regions["]').forEach(function (select) {
  select.addEventListener('change', function () {
   var link = select.parentNode.querySelector('.gnn-region-edit');
   if (!link) { return; }
   var id = Number(select.value);
   link.hidden = !Number.isInteger(id) || id <= 0;
   if (!link.hidden) {
    var url = new URL(link.href);
    url.searchParams.set('post', String(id));
    link.href = url.href;
   }
  });
 });
 function pause(milliseconds) {
  return new Promise(function (resolve) { window.setTimeout(resolve, milliseconds); });
 }
 async function demoRequest(body, status) {
  for (var attempt = 0; ; attempt++) {
   var response, result;
   try {
    response = await fetch(config.ajax, {method: 'POST', credentials: 'same-origin', body: body});
    result = await response.json().catch(function () { return null; });
   } catch (error) {
    response = null;
    result = null;
   }
   if (response && response.ok && result && result.success) { return result; }
   // Application errors (including expired nonces) require user action.
   if (result && !result.success) { throw new Error(result.data && result.data.message || config.failure); }
   var transient = !response || [403, 429, 502, 503, 504].indexOf(response.status) !== -1;
   if (!transient || attempt >= 3) {
    throw new Error((config.connectionFailure || config.failure) + (response ? ' (HTTP ' + response.status + ')' : ''));
   }
   var delay = 15000 * Math.pow(2, attempt);
   var retryAfter = response && response.headers.get('Retry-After');
   if (retryAfter) {
    var seconds = Number(retryAfter);
    var requested = Number.isFinite(seconds) ? seconds * 1000 : Date.parse(retryAfter) - Date.now();
    if (requested > 120000) { throw new Error(config.connectionFailure || config.failure); }
    if (requested > delay) { delay = requested; }
   }
   status.textContent = config.waiting || config.busy;
   await pause(delay);
  }
 }
 document.querySelectorAll('.gnn-management-form').forEach(function (form) {
  form.addEventListener('submit', function () {
   var status = form.querySelector('.gnn-operation-status');
   if (status) { status.textContent = config.busy || 'Working…'; }
   var button = form.querySelector('[type=submit]');
   if (button) { button.disabled = true; }
   form.setAttribute('aria-busy', 'true');
  });
 });
 document.querySelectorAll('.gnn-design-topics a').forEach(function (link) {
  link.addEventListener('click', function () {
   var group = document.querySelector(link.hash);
   if (group) { group.open = true; }
  });
 });

 function setting(key) {
  var input = document.querySelector('[name="gnn_options[' + key + ']"]');
  return input ? input.value : '';
 }
 function previews() {
  document.querySelectorAll('[data-type-preview]').forEach(function (preview) {
   var base = 'type_' + preview.dataset.typePreview + '_';
   var size = Number(setting(base + 'size'));
   var leading = Number(setting(base + 'leading'));
   preview.style.fontSize = size ? size + 'px' : '';
   preview.style.lineHeight = leading ? String(leading / 100) : '';
   preview.style.fontWeight = setting(base + 'weight');
   var tracking = setting(base + 'tracking');
   preview.style.letterSpacing = tracking !== '' ? Number(tracking) / 100 + 'em' : '';
   preview.style.textTransform = setting(base + 'transform');
  });
  document.querySelectorAll('.gnn-button-preview').forEach(function (preview, index) {
   var base = 'btn_style_' + (index + 1) + '_';
   preview.textContent = setting(base + 'label') || String(index + 1);
   ['bg', 'text', 'border'].forEach(function (part, i) {
    var value = setting(base + part);
    preview.style[['backgroundColor', 'color', 'borderColor'][i]] = /^#[a-f0-9]{3,8}$/i.test(value) ? value : '';
   });
  });
 }
 document.querySelectorAll('.gnn-design-fields input,.gnn-design-fields select').forEach(function (input) { input.addEventListener('input', previews); });
 previews();
 var running = false;
 async function wipe(start, form, status, button) {
  if (running) { return; }
  running = true;
  button.disabled = true;
  status.textContent = config.busy;
  try {
   var next = start;
   for (;;) {
    var body = new URLSearchParams();
    body.set('action', 'gnn_wipe');
    body.set('nonce', config.nonce);
    if (next && form) {
     new FormData(form).forEach(function (value, key) { body.set(key, value); });
     body.set('start', '1');
    }
    var response = await fetch(config.ajax, {method: 'POST', credentials: 'same-origin', body: body});
    var result = await response.json().catch(function () { return {success: false, data: {message: config.failure}}; });
    if (!response.ok || !result.success) { throw new Error(result.data && result.data.message || config.failure); }
    next = false;
    status.textContent = config.busy + ' (' + result.data.done + ')';
    if (result.data.phase === 'complete') {
     status.textContent = config.done;
     window.location.assign(result.data.redirect);
     break;
    }
    await pause(2500);
   }
  } catch (error) {
   status.textContent = error.message || config.failure;
   button.textContent = config.retry;
   button.disabled = false;
   if (form) { form.dataset.resume = '1'; }
  } finally { running = false; }
 }
 var form = document.querySelector('.gnn-wipe-form');
 if (form) {
  form.addEventListener('submit', function (event) {
   event.preventDefault();
   if (!form.reportValidity()) { return; }
   wipe(!form.dataset.resume, form, form.querySelector('.gnn-wipe-status'), form.querySelector('button'));
  });
 }
 var resume = document.querySelector('.gnn-wipe-resume');
 if (resume) {
  resume.addEventListener('click', function () { wipe(false, null, document.querySelector('.gnn-wipe-status'), resume); });
 }

 var dialog = document.getElementById('gnn-demo-confirm');
 var demoForm = dialog && dialog.querySelector('.gnn-demo-form');
 var demoRunning = false;
 async function replaceDemo(button, status, job, form) {
  if (demoRunning) { return; }
  demoRunning = true;
  button.disabled = true;
  if (dialog) { dialog.querySelector('.gnn-demo-cancel').disabled = true; }
  status.textContent = config.busy;
  try {
   for (;;) {
    var body = new URLSearchParams({action: 'gnn_demo_replace', nonce: config.demoNonce});
    if (job) {
     body.set('job', job);
    } else {
     body.set('start', '1');
     body.set('profile', form.elements.profile.value);
     body.set('confirm_delete', '1');
     body.set('revision', form.elements.gnn_revision.value);
    }
    var result = await demoRequest(body, status);
    job = result.data.job;
    button.dataset.job = job;
    if (result.data.phase === 'complete') {
     if (form && dialog) {
      demoFinished(result.data.redirect);
     } else {
      status.textContent = config.done;
      openPanel(result.data.redirect);
     }
     return;
    }
    status.textContent = (result.data.phase === 'import' ? config.installing : config.deleting) + ' (' + result.data.done + ')';
    await pause(2500);
   }
  } catch (error) {
   status.textContent = error.message || config.failure;
   button.textContent = config.retry;
   button.disabled = false;
   if (dialog) { dialog.querySelector('.gnn-demo-cancel').textContent = config.close; }
  } finally {
   demoRunning = false;
   if (dialog) { dialog.querySelector('.gnn-demo-cancel').disabled = false; }
  }
 }
 // Reload even when only the hash differs from the current address.
 function openPanel(url) {
  var target = new URL(url || config.setup, window.location.href);
  if (target.pathname + target.search === window.location.pathname + window.location.search) {
   window.location.hash = target.hash;
   window.location.reload();
  } else {
   window.location.assign(target.href);
  }
 }
 // Replace the confirmation with a finished state and clear next steps.
 function demoFinished(redirect) {
  var scope = dialog.querySelector('#gnn-demo-scope');
  var cancel = dialog.querySelector('.gnn-demo-cancel');
  var submit = dialog.querySelector('.gnn-demo-submit');
  var view = document.createElement('a');
  dialog.classList.add('is-done');
  scope.textContent = config.demoDone;
  demoForm.querySelector('.gnn-demo-status').textContent = '';
  view.className = 'button button-primary gnn-demo-view';
  view.href = config.home;
  view.textContent = config.viewSite;
  submit.replaceWith(view);
  cancel.textContent = config.close;
  demoForm.dataset.redirect = redirect || '';
  view.focus();
 }
 if (dialog && demoForm) {
  document.querySelectorAll('.gnn-demo-open').forEach(function (button) {
   button.addEventListener('click', function () {
    demoForm.elements.profile.value = button.dataset.profile;
    dialog.querySelector('#gnn-demo-title').textContent = button.dataset.label;
    dialog.showModal();
   });
  });
  dialog.addEventListener('cancel', function (event) { if (demoRunning) { event.preventDefault(); } });
  dialog.querySelector('.gnn-demo-cancel').addEventListener('click', function () { if (!demoRunning) { dialog.close(); } });
  dialog.addEventListener('close', function () { if (demoForm.dataset.attempted) { openPanel(demoForm.dataset.redirect); } });
  demoForm.addEventListener('submit', function (event) {
   event.preventDefault();
   demoForm.dataset.attempted = '1';
   var button = demoForm.querySelector('.gnn-demo-submit');
   replaceDemo(button, demoForm.querySelector('.gnn-demo-status'), button.dataset.job || '', demoForm);
  });
 }
 document.querySelectorAll('.gnn-demo-abort').forEach(function (button) {
  button.addEventListener('click', async function () {
   if (demoRunning) { return; }
   demoRunning = true;
   var status = button.parentNode.querySelector('.gnn-demo-status');
   button.disabled = true;
   status.textContent = config.busy;
   try {
    var result = await demoRequest(new URLSearchParams({action: 'gnn_demo_replace', nonce: config.demoNonce, job: button.dataset.job, cancel: '1'}), status);
    openPanel(result.data.redirect);
   } catch (error) {
    status.textContent = error.message || config.failure;
    button.disabled = false;
   } finally { demoRunning = false; }
  });
 });
 document.querySelectorAll('.gnn-demo-resume').forEach(function (button) {
  button.addEventListener('click', function () {
   replaceDemo(button, button.parentNode.querySelector('.gnn-demo-status'), button.dataset.job, null);
  });
 });
})();
