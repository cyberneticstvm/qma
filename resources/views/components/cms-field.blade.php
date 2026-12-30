@props(['name', 'label', 'value' => null, 'type' => 'text', 'options' => [], 'help' => null, 'required' => false])

@php
    $fieldId = 'cms-'.str_replace(['[', ']', '.'], '-', $name);
    $fieldKey = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $current = old($fieldKey, $value);
    $current = is_scalar($current) ? $current : '';
@endphp

<div class="cms-field">
    <label for="{{ $fieldId }}">{{ $label }} @if (!$required) <span>(optional)</span> @endif</label>
    @if ($type === 'textarea')
        <textarea id="{{ $fieldId }}" name="{{ $name }}" @required($required) {{ $attributes }}>{{ $current }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $fieldId }}" name="{{ $name }}" @required($required) {{ $attributes }}>
            @unless ($required) <option value="">None</option> @endunless
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $current === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @else
        <input id="{{ $fieldId }}" name="{{ $name }}" type="{{ $type }}" @if ($type !== 'file') value="{{ $current }}" @endif
            @required($required) {{ $attributes }}>
    @endif
    @if ($help) <p class="cms-field-help">{{ $help }}</p> @endif
    @error($fieldKey) <p class="field-error">{{ $message }}</p> @enderror
</div>
