@props(['errors' => null])
@php
    $errors = $errors ?? new \Illuminate\Support\ViewErrorBag;
@endphp

@once
    @php
        $notifications = [];
        foreach (['success', 'error', 'warning', 'info'] as $type) {
            if (session()->has($type)) {
                $notifications[] = ['icon' => $type, 'text' => (string) session($type)];
            }
        }

        if (session('status')) {
            $statusMessages = [
                'profile-updated' => __('Profile updated successfully.'),
                'password-updated' => __('Password updated successfully.'),
                'verification-link-sent' => __('A new verification link has been sent to your email address.'),
            ];
            $notifications[] = ['icon' => 'success', 'text' => $statusMessages[session('status')] ?? (string) session('status')];
        }

        $validationMessages = [];
        foreach ($errors->getBags() as $bag) {
            $validationMessages = array_merge($validationMessages, $bag->all());
        }
        if ($validationMessages) {
            $notifications[] = [
                'icon' => 'error',
                'title' => __('Please check your input'),
                'text' => implode("\n", array_unique($validationMessages)),
            ];
        }
    @endphp
    <div hidden x-data="sweetAlert" data-alerts="{{ json_encode($notifications) }}"></div>
@endonce
