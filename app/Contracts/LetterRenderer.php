<?php

namespace App\Contracts;

interface LetterRenderer
{
    /**
     * Render a letter PDF and return raw binary PDF bytes.
     *
     * @param  array<string, mixed>  $letterData
     */
    public function render(array $letterData): string;
}
