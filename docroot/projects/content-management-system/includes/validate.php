<?php

function is_number(int $number, int $min = 0, int $max = 100): bool
{
    return ($number >= $min and $number <= $max);
}

function is_text(string $text, int $min = 0, int $max = 1000)
{
    $length = mb_strlen($text);
    return ($length >= $min and $length <= $max);
}


function is_member_id(int $member_id, array $member_list): bool
{
    foreach ($member_list as $member) {
        if ($member['id'] == $member_id) {
            return true;
        }
    }
    return false;
}

function is_category_id(int $category_id, array $category_list): bool
{
    foreach ($category_list as $category) {
        if ($category['id'] == $category_id) {
            return true;
        }
    }
    return false;
}