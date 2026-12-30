<?php

declare(strict_types=1);

namespace Arcade;

/** Opens the session, with a cookie that no script reads, and a token that only our pages know. */
function openSession(): void
{
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Lax',
        'use_strict_mode' => true,
    ]);

    $_SESSION['token'] ??= bin2hex(random_bytes(16));
}

/** Says if the form comes from a page of the arcade. */
function isOurForm(): bool
{
    return hash_equals($_SESSION['token'], field('token'));
}

/** Writes the token in a form, where another site cannot read it. */
function tokenField(): string
{
    return '<input type="hidden" name="token" value="' . text($_SESSION['token']) . '">';
}

/** Makes a text safe inside a page, because the browser runs what looks like a tag. */
function text(string $value): string
{
    return htmlspecialchars($value);
}

/** Reads a field of the form, and refuses the arrays that `name[]=x` creates. */
function field(string $name): string
{
    $value = $_POST[$name] ?? '';

    return is_string($value) ? trim($value) : '';
}

/** Sends the visitor to a page, so that a reload asks for the page and not for the form. */
function redirect(string $address): never
{
    header("Location: {$address}", response_code: 303);
    exit;
}

/** @param array<string, mixed> $values */
function show(string $template, array $values = []): void
{
    extract($values);
    require __DIR__ . "/../templates/{$template}.php";
}
