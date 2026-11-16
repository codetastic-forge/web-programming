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
        if ($category['category_id'] == $category_id) {
            return true;
        } elseif (is_null($category['category_id'])) {
            return 'This category does not exist';
        }
    }
    return false;
}

function is_tag_id(array $tags_to_verify, array $tag_id_list): bool
{

    // Validate tag IDs across two arrays.
    $number_of_tags = 0;
    foreach ($tags_to_verify as $key => $my_tag_id) {
        $current_tag_id = $tag_id_list[$key];
        
        // If a tag matches, that means tags are available.
        if ($current_tag_id == $my_tag_id) {
            $number_of_tags++;
        }
    }

    if ($number_of_tags == count($tags_to_verify)) {
        return true;
    } else {
        return false;
    }
}