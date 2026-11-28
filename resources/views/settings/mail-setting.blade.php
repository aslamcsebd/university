@extends('layouts.academic')
@section('title', 'Mail Setting')
@section('heading', 'Mail Setting')
@section('content')
<div class="max-w-lg bg-white rounded-xl border border-gray-200 p-6">
    <form class="flex flex-col gap-4">
        <div><label class="form-label">Mail Driver</label><select class="form-select"><option>SMTP</option><option>Mailgun</option><option>SES</option><option>Sendmail</option></select></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">SMTP Host</label><input type="text" class="form-input" placeholder="smtp.example.com"></div>
            <div><label class="form-label">SMTP Port</label><input type="number" class="form-input" value="587"></div>
        </div>
        <div><label class="form-label">Username</label><input type="text" class="form-input" placeholder="email@example.com"></div>
        <div><label class="form-label">Password</label><input type="password" class="form-input" placeholder="••••••••"></div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="form-label">From Name</label><input type="text" class="form-input" value="Grand University"></div>
            <div><label class="form-label">From Email</label><input type="email" class="form-input" placeholder="noreply@example.com"></div>
        </div>
        <div><button type="submit" class="btn btn-primary">Save Settings</button></div>
    </form>
</div>
@endsection
