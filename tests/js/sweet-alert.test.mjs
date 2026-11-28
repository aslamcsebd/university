import assert from 'node:assert/strict';
import test from 'node:test';
import { bindAlertConfirmations, createSweetAlert, deferSweetAlerts } from '../../resources/js/sweet-alert.js';

test('alerts share one load on first use and a confirmation still resolves', async () => {
    let loads = 0;
    const dialogs = [];
    const alerts = deferSweetAlerts(async () => {
        loads++;
        return { fire: async options => { dialogs.push(options); return { isConfirmed: true }; } };
    });
    assert.equal(loads, 0);
    const confirmation = alerts.confirm('Vacate this room?');
    const notification = alerts.error('Could not save.');
    assert.equal(await confirmation, true);
    await notification;
    assert.equal(loads, 1);
    assert.deepEqual(dialogs.map(dialog => dialog.text), ['Vacate this room?', 'Could not save.']);
});

function formHarness(confirm) {
    let listener;
    const document = { addEventListener: (name, callback) => { assert.equal(name, 'submit'); listener = callback; } };
    bindAlertConfirmations(document, { confirm });
    const form = {
        dataset: { confirm: 'Delete this student?' },
        hasAttribute: (name) => name === 'data-confirm',
        isConnected: true,
        valid: true,
        submissions: [],
        requestSubmit(button) {
            if (!this.valid) return;
            const event = submitEvent(button);
            listener(event);
            if (!event.defaultPrevented) this.submissions.push(button);
        },
    };
    const button = { name: 'action', value: 'delete', hasAttribute: () => false };
    const submitEvent = (submitter) => ({
        target: form, submitter, defaultPrevented: false,
        preventDefault() { this.defaultPrevented = true; },
    });
    return { form, button, submit: (button) => listener(submitEvent(button)) };
}

test('cancelled confirmations never submit the form', async () => {
    const harness = formHarness(async () => false);
    await harness.submit(harness.button);
    assert.deepEqual(harness.form.submissions, []);
});

test('confirmation submits once with the original button and ignores repeated clicks', async () => {
    let finish;
    let confirmations = 0;
    const harness = formHarness(() => {
        confirmations++;
        return new Promise(resolve => { finish = resolve; });
    });
    const pending = harness.submit(harness.button);
    await harness.submit(harness.button);
    assert.equal(confirmations, 1);
    finish(true);
    await pending;
    assert.deepEqual(harness.form.submissions, [harness.button]);
});

test('Enter and programmatic submission without a button also confirm', async () => {
    const harness = formHarness(async () => true);
    await harness.submit(null);
    assert.deepEqual(harness.form.submissions, [undefined]);
});

test('validation still runs after confirmation and a later retry must confirm again', async () => {
    let confirmations = 0;
    const harness = formHarness(async () => { confirmations++; return true; });
    harness.form.valid = false;
    await harness.submit(harness.button);
    assert.equal(harness.form.submissions.length, 0);
    harness.form.valid = true;
    await harness.submit(harness.button);
    assert.equal(confirmations, 2);
    assert.equal(harness.form.submissions.length, 1);
});

test('forms removed while the confirmation is open never submit', async () => {
    const harness = formHarness(async () => { harness.form.isConnected = false; return true; });
    await harness.submit(harness.button);
    assert.equal(harness.form.submissions.length, 0);
});

test('button-specific confirmation messages override the form message', async () => {
    let message;
    const harness = formHarness(async (text) => { message = text; return false; });
    await harness.submit({ hasAttribute: () => true, dataset: { confirm: 'Publish these results?' } });
    assert.equal(message, 'Publish these results?');
});

test('notifications wait for an open confirmation instead of replacing it', async () => {
    const opened = [];
    const finish = [];
    const alerts = createSweetAlert({ fire: (options) => {
        opened.push(options);
        return new Promise(resolve => { finish.push(resolve); });
    } });
    const confirmation = alerts.confirm('Delete?', { confirmButtonText: 'Delete' });
    const notification = alerts.error('Unable to save.');
    await Promise.resolve();
    assert.equal(opened.length, 1);
    assert.equal(opened[0].focusCancel, true);
    finish[0]({ isConfirmed: true });
    assert.equal(await confirmation, true);
    await Promise.resolve();
    assert.equal(opened.length, 2);
    finish[1]({});
    await notification;
});

test('messages render as text, including markup and multiline validation errors', async () => {
    const opened = [];
    const alerts = createSweetAlert({ fire: async (options) => { opened.push(options); return {}; } });
    await alerts.show({ title: '<img onerror="alert(1)">', text: '<script>test</script>\nEmail is required.', html: '<b>unsafe</b>' });
    assert.equal(opened[0].titleText, '<img onerror="alert(1)">');
    assert.equal(opened[0].text, '<script>test</script>\nEmail is required.');
    assert.equal(opened[0].html, undefined);
    assert.equal(opened[0].heightAuto, false);
});

test('a confirmation dismisses a paused toast and opens without waiting for its timer', async () => {
    const opened = [];
    let finishToast;
    let closes = 0;
    const alerts = createSweetAlert({
        fire: options => {
            opened.push(options);
            return options.toast
                ? new Promise(resolve => { finishToast = resolve; })
                : Promise.resolve({ isConfirmed: true });
        },
        close: () => { closes++; finishToast({ isDismissed: true }); },
    });
    const notification = alerts.success('Faculty created successfully.');
    await Promise.resolve();
    const confirmation = alerts.confirm('Delete this faculty?');
    assert.equal(await confirmation, true);
    await notification;
    assert.equal(closes, 1);
    assert.equal(opened.length, 2);
    assert.equal(opened[0].position, 'bottom-end');
    assert.match(opened[0].customClass.popup, /ums-alert-toast/);
    assert.doesNotMatch(opened[1].customClass.popup, /ums-alert-toast/);
});

test('queued success notifications do not delay a pending dialog', async () => {
    const opened = [];
    const alerts = createSweetAlert({ fire: async options => { opened.push(options); return { isConfirmed: true }; } });
    const notification = alerts.success('Saved.');
    const confirmation = alerts.confirm('Publish?');
    await Promise.all([notification, confirmation]);
    assert.equal(opened.length, 1);
    assert.equal(opened[0].text, 'Publish?');
});
