<?php
const DEPARTMENTS = ['Software Engineering', 'Computer Science', 'Information Technology'];

function searchTerm($value, int $maxLength = 100): string
{
    if (!is_string($value) || strlen($value) > $maxLength || preg_match('//u', $value) !== 1) return '';
    return trim($value);
}

function departmentFilter($value): string
{
    return in_array($value, DEPARTMENTS, true) ? $value : '';
}

function searchScope($value): string
{
    return $value === 'name' ? 'name' : 'all';
}

// A small Boolean grammar for this exercise: words, leading + or -, trailing *.
function validBooleanQuery(string $query): bool
{
    return preg_match('/\A[+-]?[\p{L}\p{N}]+\*?(?:\s+[+-]?[\p{L}\p{N}]+\*?)*\z/u', $query) === 1;
}
