<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;
    private $method;
    private $errors = [];
    private $csrfToken = null;
    private $cancelUrl = null;
    private $cancelLabel = 'Kembali';

    public function __construct(string $action = '', string $submit = 'Submit Form', string $method = 'POST')
    {
        $this->action = $action;
        $this->submit = $submit;
        $this->method = strtoupper($method) === 'GET' ? 'GET' : 'POST';
    }

    public function addField(
        string $name,
        string $label,
        string $type = 'text',
        array $options = [],
        bool $required = false,
        $defaultValue = null,
        array $attrs = []
    ): void {
        $allowed = [
            'text',
            'email',
            'number',
            'password',
            'date',
            'textarea',
            'select',
            'radio',
            'checkbox',
            'hidden',
        ];
        if (!in_array($type, $allowed, true)) {
            $type = 'text';
        }

        $this->fields[] = [
            'name' => $name,
            'label' => $label,
            'type' => $type,
            'options' => $options,
            'required' => $required,
            'default' => $defaultValue,
            'attrs' => $attrs,
        ];
    }

    public function setErrors(array $errors): void
    {
        $this->errors = $errors;
    }

    public function setCsrfToken(string $token): void
    {
        $this->csrfToken = $token;
    }

    public function setCancelUrl(string $url, string $label = 'Batal'): void
    {
        $this->cancelUrl = $url;
        $this->cancelLabel = $label;
    }

    private function e($value): string
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
    }

    private function renderExtraAttrs(array $attrs): string
    {
        $allowedAttrs = ['placeholder', 'min', 'max', 'step', 'rows', 'autocomplete', 'minlength', 'maxlength'];
        $html = '';
        foreach ($attrs as $key => $val) {
            if (!in_array($key, $allowedAttrs, true) || $val === null || $val === '') {
                continue;
            }
            $html .= ' ' . $key . '="' . $this->e($val) . '"';
        }
        return $html;
    }

    public function displayForm(): void
    {
        echo '<form class="oop-form" action="' . $this->e($this->action) . '" method="' . $this->e($this->method) . '" novalidate data-loading-form>';

        if ($this->csrfToken !== null && $this->method === 'POST') {
            echo '<input type="hidden" name="csrf_token" value="' . $this->e($this->csrfToken) . '">';
        }

        foreach ($this->fields as $field) {
            $rawName = $field['name'];
            $name = $this->e($rawName);
            $id = 'field_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $rawName);
            $type = $field['type'];
            $required = (bool)$field['required'];
            $default = $field['default'];
            $attrs = $field['attrs'];
            $errorMsg = $this->errors[$rawName] ?? '';
            $hasError = $errorMsg !== '';
            $helpText = isset($attrs['help']) ? (string)$attrs['help'] : '';

            if ($type === 'hidden') {
                echo '<input type="hidden" name="' . $name . '" value="' . $this->e($default ?? '') . '">';
                continue;
            }

            $describedBy = [];
            if ($helpText !== '') {
                $describedBy[] = $id . '_help';
            }
            if ($hasError) {
                $describedBy[] = $id . '_err';
            }
            $ariaAttrs = '';
            if ($hasError) {
                $ariaAttrs .= ' aria-invalid="true"';
            }
            if (!empty($describedBy)) {
                $ariaAttrs .= ' aria-describedby="' . $this->e(implode(' ', $describedBy)) . '"';
            }

            $reqAttr = $required ? ' required' : '';
            $reqBadge = $required ? ' <span class="req-mark">(wajib)</span>' : '';
            $extraAttrs = $this->renderExtraAttrs($attrs);
            $groupClass = 'form-group' . ($hasError ? ' has-error' : '');

            if ($type === 'radio' || $type === 'checkbox') {
                echo '<fieldset class="' . $groupClass . ' choice-fieldset">';
                echo '<legend class="form-label">' . $this->e($field['label']) . $reqBadge . '</legend>';
                echo '<div class="choice-list">';

                $selectedValues = is_array($default) ? array_map('strval', $default) : [(string)$default];
                $idx = 0;
                foreach ($field['options'] as $val => $optLabel) {
                    $idx++;
                    $optId = $id . '_' . $idx;
                    $valStr = (string)$val;
                    $checked = in_array($valStr, $selectedValues, true) ? ' checked' : '';
                    $inputName = $type === 'checkbox' ? $name . '[]' : $name;
                    // Apply required only on radio inputs, never on every checkbox in a multi-select group.
                    $choiceReq = ($type === 'radio' && $required && $idx === 1) ? ' required' : '';

                    echo '<label class="choice-item" for="' . $this->e($optId) . '">';
                    echo '<input type="' . $type . '" id="' . $this->e($optId) . '" name="' . $inputName . '" value="' . $this->e($valStr) . '"' . $checked . $choiceReq . '>';
                    echo '<span>' . $this->e($optLabel) . '</span>';
                    echo '</label>';
                }
                echo '</div>';

                if ($helpText !== '') {
                    echo '<p class="field-help" id="' . $this->e($id . '_help') . '">' . $this->e($helpText) . '</p>';
                }
                if ($hasError) {
                    echo '<p class="field-error" id="' . $this->e($id . '_err') . '" role="alert">Periksa input: ' . $this->e($errorMsg) . '</p>';
                }
                echo '</fieldset>';
                continue;
            }

            echo '<div class="' . $groupClass . '">';
            echo '<label class="form-label" for="' . $this->e($id) . '">' . $this->e($field['label']) . $reqBadge . '</label>';

            switch ($type) {
                case 'textarea':
                    $rows = isset($attrs['rows']) ? (int)$attrs['rows'] : 4;
                    $taAttrs = $attrs;
                    unset($taAttrs['rows']);
                    echo '<textarea class="form-control" id="' . $this->e($id) . '" name="' . $name . '" rows="' . $rows . '"' . $reqAttr . $ariaAttrs . $this->renderExtraAttrs($taAttrs) . '>' . $this->e($default ?? '') . '</textarea>';
                    break;

                case 'select':
                    echo '<select class="form-control" id="' . $this->e($id) . '" name="' . $name . '"' . $reqAttr . $ariaAttrs . $extraAttrs . '>';
                    foreach ($field['options'] as $val => $optLabel) {
                        $selected = ((string)$default !== '' && (string)$val === (string)$default) ? ' selected' : '';
                        echo '<option value="' . $this->e($val) . '"' . $selected . '>' . $this->e($optLabel) . '</option>';
                    }
                    echo '</select>';
                    break;

                case 'password':
                    echo '<input class="form-control" type="password" id="' . $this->e($id) . '" name="' . $name . '"' . $reqAttr . $ariaAttrs . $extraAttrs . '>';
                    break;

                default:
                    echo '<input class="form-control" type="' . $this->e($type) . '" id="' . $this->e($id) . '" name="' . $name . '" value="' . $this->e($default ?? '') . '"' . $reqAttr . $ariaAttrs . $extraAttrs . '>';
                    break;
            }

            if ($helpText !== '') {
                echo '<p class="field-help" id="' . $this->e($id . '_help') . '">' . $this->e($helpText) . '</p>';
            }
            if ($hasError) {
                echo '<p class="field-error" id="' . $this->e($id . '_err') . '" role="alert">Periksa input: ' . $this->e($errorMsg) . '</p>';
            }
            echo '</div>';
        }

        echo '<div class="form-actions">';
        echo '<button type="submit" class="btn btn-primary" data-submit-btn>' . $this->e($this->submit) . '</button>';
        if ($this->cancelUrl !== null) {
            echo '<a href="' . $this->e($this->cancelUrl) . '" class="btn btn-secondary">' . $this->e($this->cancelLabel) . '</a>';
        }
        echo '<span class="form-loading-note" aria-live="polite" hidden>Sedang memproses permintaan...</span>';
        echo '</div>';
        echo '</form>';
    }
}
