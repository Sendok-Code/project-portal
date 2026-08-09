@props(['name', 'label', 'options' => [], 'selected' => null, 'required' => false, 'placeholder' => 'Pilih...'])
@php($uid = $name.'_'.substr(md5(uniqid('', true)), 0, 8))

<div>
    <label for="{{ $uid }}" class="block font-label-md text-label-md text-on-surface mb-1.5">{{ $label }}@if($required) <span class="text-error">*</span>@endif</label>
    <select
        name="{{ $name }}"
        id="{{ $uid }}"
        @if ($required) required @endif
        {{ $attributes->merge(['class' => 'w-full px-3.5 py-2 border border-outline-variant rounded-lg focus:ring-2 focus:ring-secondary focus:border-secondary outline-none font-body-sm text-body-sm bg-white']) }}
    >
        <option value="">{{ $placeholder }}</option>
        @foreach ($options as $optValue => $optLabel)
            <option value="{{ $optValue }}" @selected((string) old($name, $selected) === (string) $optValue)>{{ $optLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="mt-1 font-body-sm text-body-sm text-error">{{ $message }}</p>
    @enderror
</div>
