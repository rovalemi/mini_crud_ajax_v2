<?php

function load_json(string $path): array
{
    if (!file_exists($path)) {
        return [];
    }
    $raw = file_get_contents($path);
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function save_json(string $path, array $data): bool
{
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    return file_put_contents($path, $json) !== false;
}

function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

function old_field($name, $source = [])
{
    if (isset($source[$name])) {
        return $source[$name];
    }
    return "";
}

function field_error($name, $errors = [])
{
    if (isset($errors[$name])) {
        return "<p style='color: #C81717'>" . $errors[$name] . "</p>";
    }
    return "";
}
