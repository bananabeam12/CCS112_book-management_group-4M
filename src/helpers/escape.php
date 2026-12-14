<?php

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(404);
    exit;
}

function escapeHtml($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
