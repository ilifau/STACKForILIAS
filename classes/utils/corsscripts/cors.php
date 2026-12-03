<?php
// This file is part of Stack - http://stack.maths.ed.ac.uk//
//
// Stack is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Stack is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Stack.  If not, see <http://www.gnu.org/licenses/>.

// This is a dirty hack trying to remove the need to configure webservers
// to set the correct CORS headers for the few scripts in this directory that need them.

// We cannot have moodle internal in this script.
// @codingStandardsIgnoreStart

// fau: resolve the requested name including subdirectories (e.g. "ascii/..."),
// keep it inside this directory and deliver only .js and .css files.
$scriptname = urldecode((string) ($_GET['name'] ?? ''));

$base_path = realpath(__DIR__);
$full_path = false;

if ($scriptname !== '' && !str_contains($scriptname, "\0")) {
    $full_path = realpath($base_path . DIRECTORY_SEPARATOR . $scriptname);
}

$content_types = [
    'js' => 'text/javascript;charset=UTF-8',
    'css' => 'text/css;charset=UTF-8',
];

$extension = $full_path === false ? '' : pathinfo($full_path, PATHINFO_EXTENSION);

if ($full_path === false
    || !str_starts_with($full_path, $base_path . DIRECTORY_SEPARATOR)
    || !is_file($full_path)
    || !isset($content_types[$extension])) {
    // Give the same error in all cases to stop people from trying to figure out
    // whether a given file exists, even when placed in a bad place.
    header('HTTP/1.0 404 Not Found');
    header('Content-Type: text/plain;charset=UTF-8');
    header('Access-Control-Allow-Origin: *');
    die("No such script here.");
}

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header('HTTP/1.0 204 OK');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET');
    header('Access-Control-Allow-Headers: *');
    header('Access-Control-Max-Age: 86400');
    header('Connection: keep-alive');
} else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    header('HTTP/1.0 200 OK');
    header('Content-Type: ' . $content_types[$extension]);
    header('Cache-Control: public, max-age=31104000, immutable');
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Headers: *');
    echo(file_get_contents($full_path));
}
// fau.

// @codingStandardsIgnoreEnd
