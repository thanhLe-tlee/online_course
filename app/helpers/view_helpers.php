<?php
/**
 * Shared view helpers
 * Loaded once from the front controller and reused across templates.
 */

if (!function_exists('course_initial')) {
    function course_initial($title)
    {
        $title = trim((string) $title);
        return $title !== '' ? strtoupper(substr($title, 0, 1)) : 'C';
    }
}

if (!function_exists('course_thumb')) {
    function course_thumb(array $course)
    {
        $path = isset($course['thumbnail_url']) ? trim((string) $course['thumbnail_url']) : '';
        if ($path === '') {
            return BASE_URL . '/images/course.svg';
        }

        return BASE_URL . '/' . ltrim($path, '/');
    }
}

if (!function_exists('build_page_url')) {
    function build_page_url($page, $sort, $categoryName)
    {
        $params = [];
        if (!empty($sort)) {
            $params['sort'] = $sort;
        }
        if ((int) $page > 1) {
            $params['page'] = (int) $page;
        }

        return route_url('courses/byCategory/' . $categoryName, $params);
    }
}

if (!function_exists('get_google_maps_embed_url')) {
    function get_google_maps_embed_url($address, $mapLink)
    {
        if (!empty($mapLink)) {
            $separator = strpos($mapLink, '?') !== false ? '&' : '?';
            return $mapLink . $separator . 'output=embed';
        }

        if (empty($address)) {
            return null;
        }

        return 'https://www.google.com/maps?q=' . urlencode($address) . '&output=embed';
    }
}
?>