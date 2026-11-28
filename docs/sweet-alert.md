# Shared SweetAlert

Every application layout includes `<x-sweet-alert />`. It displays session
`success`, `error`, `warning`, `info` and `status` messages, plus validation errors
from all error bags. Keep input-level errors beside their fields.

For form confirmations, add `data-confirm` to the form:

```blade
<form method="POST" action="{{ route('students.destroy', $student) }}"
      data-confirm="Delete this student?">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>
```

Optional `data-confirm-title` and `data-confirm-button` customize the labels.
For a form with multiple actions, these attributes can go on individual submit
buttons. The shared handler preserves browser validation and the submit button.

JavaScript actions use the same service:

```js
window.AppAlert.success('Changes saved.');
window.AppAlert.error('Unable to save. Please try again.');
window.AppAlert.warning('Please select a semester.');
window.AppAlert.info('No enrolled students found.');

if (await window.AppAlert.confirm('Publish these results?', {
    confirmButtonText: 'Publish',
})) {
    // Run the existing authorized action.
}
```

Success messages appear as compact timed toasts in the bottom right corner.
Other messages and confirmations use dialogs. A dialog dismisses the current
toast and skips queued toasts, so a paused notification cannot delay an action.
Dialogs retain their queue order and render message content as text. The browser
loads SweetAlert and its light and dark styles from `resources/css/sweet-alert.css`
when the first notification or confirmation is needed. Server authorization and
validation remain required for every action.
