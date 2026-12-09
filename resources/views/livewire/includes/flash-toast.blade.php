@php
    $cemaraFlash = null;
    if (session()->has('success')) {
        $cemaraFlash = ['type' => 'success', 'message' => session('success')];
    } elseif (session()->has('message')) {
        $cemaraFlash = ['type' => 'success', 'message' => session('message')];
    } elseif (session()->has('error')) {
        $cemaraFlash = ['type' => 'error', 'message' => session('error')];
    } elseif (session()->has('warning')) {
        $cemaraFlash = ['type' => 'warning', 'message' => session('warning')];
    }
@endphp

@if ($cemaraFlash)
    <div hidden
         wire:key="cemara-flash-{{ $cemaraFlash['type'] }}-{{ md5($cemaraFlash['message']) }}-{{ str_replace('.', '', (string) microtime(true)) }}"
         x-data
         x-init="setTimeout(() => window.dispatchEvent(new CustomEvent('cemara-toast', { detail: @js($cemaraFlash) })), 30)"
         aria-hidden="true"></div>
@endif
