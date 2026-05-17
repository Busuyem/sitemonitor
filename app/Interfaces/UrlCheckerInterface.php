<?php

namespace App\Interfaces;

use App\DTOs\UrlCheckResult;

interface UrlCheckerInterface
{
    public function check(string $url): UrlCheckResult;
}
