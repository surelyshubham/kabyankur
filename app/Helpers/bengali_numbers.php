<?php
declare(strict_types=1);

/**
 * English <-> Bengali Numeral Converter
 */
function en2bn_num(string|int|float $input): string
{
    $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
    return str_replace($en, $bn, (string)$input);
}

function bn2en_num(string $input): string
{
    $bn = ['০', '১', '২', '৩', '৪', '৫', '৬', '৭', '৮', '৯'];
    $en = ['0', '1', '2', '3', '4', '5', '6', '7', '8', '9'];
    return str_replace($bn, $en, $input);
}

function format_num_lang(string|int|float $input): string
{
    return Language::current() === 'bn' ? en2bn_num($input) : (string)$input;
}
