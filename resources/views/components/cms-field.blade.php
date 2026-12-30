@props(['name', 'label', 'value' => null, 'type' => 'text', 'options' => [], 'placeholder' => null, 'help' => null, 'required' => false])

@php
    $fieldId = 'cms-'.str_replace(['[', ']', '.'], '-', $name);
    $fieldKey = trim(str_replace(['[', ']'], ['.', ''], $name), '.');
    $current = old($fieldKey, $value);
    $current = is_scalar($current) ? $current : '';
    $hasError = $errors->has($fieldKey);
    $describedBy = implode(' ', array_filter([
        $attributes->get('aria-describedby'),
        $help ? $fieldId.'-help' : null,
        $hasError ? $fieldId.'-error' : null,
    ]));
    $attributes = $attributes->except('aria-describedby')->merge(array_filter([
        'aria-describedby' => $describedBy,
        'aria-invalid' => $hasError ? 'true' : null,
    ]));
    if ($placeholder !== null && in_array($type, ['text', 'textarea', 'search', 'url', 'email', 'tel', 'password', 'number'], true)) {
        $attributes = $attributes->merge(['placeholder' => $placeholder]);
    }
@endphp

<div class="cms-field">
    <label for="{{ $fieldId }}">{{ $label }} @if (!$required) <span>(optional)</span> @endif</label>
    @if ($type === 'textarea')
        <textarea id="{{ $fieldId }}" name="{{ $name }}" @required($required) {{ $attributes }}>{{ $current }}</textarea>
    @elseif ($type === 'select')
        <select id="{{ $fieldId }}" name="{{ $name }}" @required($required) {{ $attributes }}>
            @if ($placeholder !== null || !$required)
                <option value="" @disabled($required) @selected($current === '')>{{ $placeholder ?? 'None' }}</option>
            @endif
            @foreach ($options as $optionValue => $optionLabel)
                <option value="{{ $optionValue }}" @selected((string) $current === (string) $optionValue)>{{ $optionLabel }}</option>
            @endforeach
        </select>
    @else
        <input id="{{ $fieldId }}" name="{{ $name }}" type="{{ $type }}" @if ($type !== 'file') value="{{ $current }}" @endif
            @required($required) {{ $attributes }}>
    @endif
    @if ($help) <p class="cms-field-help" id="{{ $fieldId }}-help">{{ $help }}</p> @endif
    @error($fieldKey) <p class="field-error" id="{{ $fieldId }}-error">{{ $message }}</p> @enderror
</div>
