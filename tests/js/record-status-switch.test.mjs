import assert from 'node:assert/strict';
import test from 'node:test';
import recordStatusSwitch from '../../resources/js/record-status-switch.js';

globalThis.document = { querySelector: () => ({ content: 'test-csrf-token' }) };

test('saves the requested state and uses the server response', async () => {
    let request;
    globalThis.fetch = async (url, options) => {
        request = { url, options };
        return { ok: true, json: async () => ({ active: false }) };
    };
    const state = recordStatusSwitch('/record-status/campuses/123', true, 'Main campus');
    await state.save();
    assert.equal(state.active, false);
    assert.equal(state.busy, false);
    assert.equal(request.options.method, 'PATCH');
    assert.deepEqual(JSON.parse(request.options.body), { is_active: false });
    assert.equal(request.options.headers['X-CSRF-TOKEN'], 'test-csrf-token');
});

test('denied and failed saves preserve the displayed state and allow retry', async () => {
    const state = recordStatusSwitch('/record-status/campuses/123', true, 'Main campus');
    globalThis.fetch = async () => ({ ok: false, json: async () => ({ message: 'Permission denied.' }) });
    await state.save();
    assert.equal(state.active, true);
    assert.equal(state.error, 'Permission denied.');
    assert.equal(state.busy, false);

    globalThis.fetch = async () => { throw new Error('Network unavailable'); };
    await state.save();
    assert.equal(state.active, true);
    assert.match(state.error, /Please try again/);
    assert.equal(state.busy, false);

    globalThis.fetch = async () => ({ ok: true, json: async () => ({ active: false }) });
    await state.save();
    assert.equal(state.active, false);
    assert.equal(state.error, '');
});

test('repeated clicks while saving send only one request', async () => {
    let finish;
    let calls = 0;
    globalThis.fetch = async () => {
        calls += 1;
        return new Promise((resolve) => { finish = resolve; });
    };
    const state = recordStatusSwitch('/record-status/campuses/123', false, 'Main campus');
    const pending = state.save();
    await state.save();
    assert.equal(calls, 1);
    assert.equal(state.busy, true);
    finish({ ok: true, json: async () => ({ active: true }) });
    await pending;
    assert.equal(state.active, true);
    assert.equal(state.busy, false);
});

test('database errors are shown without raw SQL details', async () => {
    globalThis.fetch = async () => ({
        ok: false,
        status: 500,
        json: async () => ({ message: 'SQLSTATE[01000]: insert into activity_log failed' }),
    });
    const state = recordStatusSwitch('/record-status/faculties/123', true, 'Faculty');
    await state.save();
    assert.equal(state.active, true);
    assert.equal(state.busy, false);
    assert.equal(state.error, 'Unable to save the status. Please try again.');
    assert.doesNotMatch(state.error, /SQLSTATE|activity_log/);
});
