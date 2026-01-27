<?php

declare(strict_types=1);

test('homepage loads', function (): void {
    $page = visit('/');

    // The Laravel welcome page renders correctly in the browser, but
    // asserting on the <body> element presence can be flaky with
    // Playwright+Pest in this setup. Instead, assert on visible text
    // that confirms the page loaded successfully.
    $page->assertSee('Laravel');
    $page->assertSee('Deploy now');
});

test('login page loads', function (): void {
    $page = visit('/login');
    $page->assertSee('Log in to your account');
});
