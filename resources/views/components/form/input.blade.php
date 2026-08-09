@props(['name', 'label', 'type' => 'text', 'value' => null, 'required' => false, 'step' => null])
{{--
    id is derived per-render (not just $name) because a page can have many
    instances of the same field name at once — one per row's edit modal plus
    the create modal — and duplicate DOM ids break label-for and JS lookups.
--}}
@php($uid = $name.'_'.substr(md5(uniqid('', true)), 0, 8))

<div>
    <label for="{{ $uid }}" class="block font-label-md text-label-md text-on-surface mb-1.5">{{ $label }}@if($required) <span class="text-error">*</span>@endif</label>
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $uid }}"
        value="{{ old($name, $value) }}"
        @if ($required) required @endif
        @if ($step) step="{{ $step }}" @endif
        {{ $attributes->merge(['class' => 'w-full px-3.5 py-2 border border-outline-variant rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary outline-none font-body-sm text-body-sm']) }}
    >
    @error($name)
        <p class="mt-1 font-body-sm text-body-sm text-error">{{ $message }}</p>
    @enderror
</div>
