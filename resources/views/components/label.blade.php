@props(['for' => null, 'required' => false])
<label @if($for) for="{{ $for }}" @endif {{ $attributes->class(['mb-1.5 block text-sm font-medium text-text-primary']) }}>
    {{ $slot }} @if($required)<span class="text-error" aria-hidden="true">*</span>@endif
</label>
