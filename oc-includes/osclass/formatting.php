<?php
/*
 * Copyright 2014 Osclass
 * Copyright 2026 Osclass by OsclassPoint.com
 *
 * Osclass maintained & developed by OsclassPoint.com
 * You may not use this file except in compliance with the License.
 * You may download copy of Osclass at
 *
 *     https://osclass-classifieds.com/download
 *
 * Do not edit or add to this file if you wish to upgrade Osclass to newer
 * versions in the future. Software is distributed on an "AS IS" basis, without
 * warranties or conditions of any kind, either express or implied. Do not remove
 * this NOTICE section as it contains license information and copyrights.
 */


/**
 * Escape all the values of an array.
 *
 * @param array $array Array used to apply addslashes.
 * @return array $array after apply addslashes.
 */
function add_slashes_extended($array) {
  foreach((array) $array as $k => $v) {
    if(is_array($v)) {
      $array[$k] = add_slashes_extended($v);
    } else {
      $array[$k] = addslashes($v);
    }
  }

  return $array;
}


/**
 * @param $string
 *
 * @return mixed|null|string|string[]
 */
function osc_sanitizeString($string) {
  if($string === '' || $string === null) {
    return '';
  }

  $original = $string;
  $string = ($string !== NULL ? strip_tags($string) : '');

  // text can be saved with HTML entities (e.g. "&amp;"): decode them, so they do not end up in the link as "amp", "quot" ...
  if(strpos($string, '&') !== false) {
    $string = html_entity_decode($string, ENT_QUOTES | (defined('ENT_HTML5') ? ENT_HTML5 : 0), 'UTF-8');
  }

  $string = preg_replace('/%([a-fA-F0-9][a-fA-F0-9])/', '--$1--', $string);
  $string = str_replace('%', '', $string);
  $string = preg_replace('/--([a-fA-F0-9][a-fA-F0-9])--/', '%$1', $string);

  // characters that separate words or numbers (205/55, 3+1, 36–210, a|b) become "-" instead of gluing them together
  $string = osc_slug_separators($string);

  $string = remove_accents($string);

  // Remove emoji
  $string = preg_replace('/\x{1F3F4}\x{E0067}\x{E0062}(?:\x{E0077}\x{E006C}\x{E0073}|\x{E0073}\x{E0063}\x{E0074}|\x{E0065}\x{E006E}\x{E0067})\x{E007F}|(?:\x{1F9D1}\x{1F3FF}\x{200D}\x{2764}(?:\x{FE0F}\x{200D}(?:\x{1F48B}\x{200D})?|\x{200D}(?:\x{1F48B}\x{200D})?)\x{1F9D1}|\x{1F469}\x{1F3FF}\x{200D}\x{1F91D}\x{200D}[\x{1F468}\x{1F469}]|\x{1FAF1}\x{1F3FF}\x{200D}\x{1FAF2})[\x{1F3FB}-\x{1F3FE}]|(?:\x{1F9D1}\x{1F3FE}\x{200D}\x{2764}(?:\x{FE0F}\x{200D}(?:\x{1F48B}\x{200D})?|\x{200D}(?:\x{1F48B}\x{200D})?)\x{1F9D1}|\x{1F469}\x{1F3FE}\x{200D}\x{1F91D}\x{200D}[\x{1F468}\x{1F469}]|\x{1FAF1}\x{1F3FE}\x{200D}\x{1FAF2})[\x{1F3FB}-\x{1F3FD}\x{1F3FF}]|(?:\x{1F9D1}\x{1F3FD}\x{200D}\x{2764}(?:\x{FE0F}\x{200D}(?:\x{1F48B}\x{200D})?|\x{200D}(?:\x{1F48B}\x{200D})?)\x{1F9D1}|\x{1F469}\x{1F3FD}\x{200D}\x{1F91D}\x{200D}[\x{1F468}\x{1F469}]|\x{1FAF1}\x{1F3FD}\x{200D}\x{1FAF2})[\x{1F3FB}\x{1F3FC}\x{1F3FE}\x{1F3FF}]|(?:\x{1F9D1}\x{1F3FC}\x{200D}\x{2764}(?:\x{FE0F}\x{200D}(?:\x{1F48B}\x{200D})?|\x{200D}(?:\x{1F48B}\x{200D})?)\x{1F9D1}|\x{1F469}\x{1F3FC}\x{200D}\x{1F91D}\x{200D}[\x{1F468}\x{1F469}]|\x{1FAF1}\x{1F3FC}\x{200D}\x{1FAF2})[\x{1F3FB}\x{1F3FD}-\x{1F3FF}]|(?:\x{1F9D1}\x{1F3FB}\x{200D}\x{2764}(?:\x{FE0F}\x{200D}(?:\x{1F48B}\x{200D})?|\x{200D}(?:\x{1F48B}\x{200D})?)\x{1F9D1}|\x{1F469}\x{1F3FB}\x{200D}\x{1F91D}\x{200D}[\x{1F468}\x{1F469}]|\x{1FAF1}\x{1F3FB}\x{200D}\x{1FAF2})[\x{1F3FC}-\x{1F3FF}]|\x{1F468}(?:\x{1F3FB}(?:\x{200D}(?:\x{2764}(?:\x{FE0F}\x{200D}(?:\x{1F48B}\x{200D}\x{1F468}[\x{1F3FB}-\x{1F3FF}]|\x{1F468}[\x{1F3FB}-\x{1F3FF}])|\x{200D}(?:\x{1F48B}\x{200D}\x{1F468}[\x{1F3FB}-\x{1F3FF}]|\x{1F468}[\x{1F3FB}-\x{1F3FF}]))|\x{1F91D}\x{200D}\x{1F468}[\x{1F3FC}-\x{1F3FF}]|[\x{2695}\x{2696}\x{2708}]\x{FE0F}|[\x{2695}\x{2696}\x{2708}]|[\x{1F33E}\x{1F373}\x{1F37C}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}]))?|[\x{1F3FC}-\x{1F3FF}]\x{200D}\x{2764}(?:\x{FE0F}\x{200D}(?:\x{1F48B}\x{200D}\x{1F468}[\x{1F3FB}-\x{1F3FF}]|\x{1F468}[\x{1F3FB}-\x{1F3FF}])|\x{200D}(?:\x{1F48B}\x{200D}\x{1F468}[\x{1F3FB}-\x{1F3FF}]|\x{1F468}[\x{1F3FB}-\x{1F3FF}]))|\x{200D}(?:\x{2764}(?:\x{FE0F}\x{200D}(?:\x{1F48B}\x{200D})?|\x{200D}(?:\x{1F48B}\x{200D})?)\x{1F468}|[\x{1F468}\x{1F469}]\x{200D}(?:\x{1F466}\x{200D}\x{1F466}|\x{1F467}\x{200D}[\x{1F466}\x{1F467}])|\x{1F466}\x{200D}\x{1F466}|\x{1F467}\x{200D}[\x{1F466}\x{1F467}]|[\x{1F33E}\x{1F373}\x{1F37C}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}])|\x{1F3FF}\x{200D}(?:\x{1F91D}\x{200D}\x{1F468}[\x{1F3FB}-\x{1F3FE}]|[\x{1F33E}\x{1F373}\x{1F37C}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}])|\x{1F3FE}\x{200D}(?:\x{1F91D}\x{200D}\x{1F468}[\x{1F3FB}-\x{1F3FD}\x{1F3FF}]|[\x{1F33E}\x{1F373}\x{1F37C}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}])|\x{1F3FD}\x{200D}(?:\x{1F91D}\x{200D}\x{1F468}[\x{1F3FB}\x{1F3FC}\x{1F3FE}\x{1F3FF}]|[\x{1F33E}\x{1F373}\x{1F37C}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}])|\x{1F3FC}\x{200D}(?:\x{1F91D}\x{200D}\x{1F468}[\x{1F3FB}\x{1F3FD}-\x{1F3FF}]|[\x{1F33E}\x{1F373}\x{1F37C}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}])|(?:\x{1F3FF}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FE}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FD}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FC}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{200D}[\x{2695}\x{2696}\x{2708}])\x{FE0F}|\x{200D}(?:[\x{1F468}\x{1F469}]\x{200D}[\x{1F466}\x{1F467}]|[\x{1F466}\x{1F467}])|\x{1F3FF}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FE}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FD}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FC}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FF}|\x{1F3FE}|\x{1F3FD}|\x{1F3FC}|\x{200D}[\x{2695}\x{2696}\x{2708}])?|(?:\x{1F469}(?:\x{1F3FB}\x{200D}\x{2764}(?:\x{FE0F}\x{200D}(?:\x{1F48B}\x{200D}[\x{1F468}\x{1F469}]|[\x{1F468}\x{1F469}])|\x{200D}(?:\x{1F48B}\x{200D}[\x{1F468}\x{1F469}]|[\x{1F468}\x{1F469}]))|[\x{1F3FC}-\x{1F3FF}]\x{200D}\x{2764}(?:\x{FE0F}\x{200D}(?:\x{1F48B}\x{200D}[\x{1F468}\x{1F469}]|[\x{1F468}\x{1F469}])|\x{200D}(?:\x{1F48B}\x{200D}[\x{1F468}\x{1F469}]|[\x{1F468}\x{1F469}])))|\x{1F9D1}[\x{1F3FB}-\x{1F3FF}]\x{200D}\x{1F91D}\x{200D}\x{1F9D1})[\x{1F3FB}-\x{1F3FF}]|\x{1F469}\x{200D}\x{1F469}\x{200D}(?:\x{1F466}\x{200D}\x{1F466}|\x{1F467}\x{200D}[\x{1F466}\x{1F467}])|\x{1F469}(?:\x{200D}(?:\x{2764}(?:\x{FE0F}\x{200D}(?:\x{1F48B}\x{200D}[\x{1F468}\x{1F469}]|[\x{1F468}\x{1F469}])|\x{200D}(?:\x{1F48B}\x{200D}[\x{1F468}\x{1F469}]|[\x{1F468}\x{1F469}]))|[\x{1F33E}\x{1F373}\x{1F37C}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}])|\x{1F3FF}\x{200D}[\x{1F33E}\x{1F373}\x{1F37C}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}]|\x{1F3FE}\x{200D}[\x{1F33E}\x{1F373}\x{1F37C}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}]|\x{1F3FD}\x{200D}[\x{1F33E}\x{1F373}\x{1F37C}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}]|\x{1F3FC}\x{200D}[\x{1F33E}\x{1F373}\x{1F37C}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}]|\x{1F3FB}\x{200D}[\x{1F33E}\x{1F373}\x{1F37C}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}])|\x{1F9D1}(?:\x{200D}(?:\x{1F91D}\x{200D}\x{1F9D1}|[\x{1F33E}\x{1F373}\x{1F37C}\x{1F384}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}])|\x{1F3FF}\x{200D}[\x{1F33E}\x{1F373}\x{1F37C}\x{1F384}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}]|\x{1F3FE}\x{200D}[\x{1F33E}\x{1F373}\x{1F37C}\x{1F384}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}]|\x{1F3FD}\x{200D}[\x{1F33E}\x{1F373}\x{1F37C}\x{1F384}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}]|\x{1F3FC}\x{200D}[\x{1F33E}\x{1F373}\x{1F37C}\x{1F384}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}]|\x{1F3FB}\x{200D}[\x{1F33E}\x{1F373}\x{1F37C}\x{1F384}\x{1F393}\x{1F3A4}\x{1F3A8}\x{1F3EB}\x{1F3ED}\x{1F4BB}\x{1F4BC}\x{1F527}\x{1F52C}\x{1F680}\x{1F692}\x{1F9AF}-\x{1F9B3}\x{1F9BC}\x{1F9BD}])|\x{1F469}\x{200D}\x{1F466}\x{200D}\x{1F466}|\x{1F469}\x{200D}\x{1F469}\x{200D}[\x{1F466}\x{1F467}]|\x{1F469}\x{200D}\x{1F467}\x{200D}[\x{1F466}\x{1F467}]|(?:\x{1F441}\x{FE0F}?\x{200D}\x{1F5E8}|\x{1F9D1}(?:\x{1F3FF}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FE}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FD}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FC}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FB}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{200D}[\x{2695}\x{2696}\x{2708}])|\x{1F469}(?:\x{1F3FF}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FE}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FD}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FC}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FB}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{200D}[\x{2695}\x{2696}\x{2708}])|\x{1F636}\x{200D}\x{1F32B}|\x{1F3F3}\x{FE0F}?\x{200D}\x{26A7}|\x{1F43B}\x{200D}\x{2744}|(?:[\x{1F3C3}\x{1F3C4}\x{1F3CA}\x{1F46E}\x{1F470}\x{1F471}\x{1F473}\x{1F477}\x{1F481}\x{1F482}\x{1F486}\x{1F487}\x{1F645}-\x{1F647}\x{1F64B}\x{1F64D}\x{1F64E}\x{1F6A3}\x{1F6B4}-\x{1F6B6}\x{1F926}\x{1F935}\x{1F937}-\x{1F939}\x{1F93D}\x{1F93E}\x{1F9B8}\x{1F9B9}\x{1F9CD}-\x{1F9CF}\x{1F9D4}\x{1F9D6}-\x{1F9DD}][\x{1F3FB}-\x{1F3FF}]|[\x{1F46F}\x{1F9DE}\x{1F9DF}])\x{200D}[\x{2640}\x{2642}]|[\x{26F9}\x{1F3CB}\x{1F3CC}\x{1F575}](?:[\x{FE0F}\x{1F3FB}-\x{1F3FF}]\x{200D}[\x{2640}\x{2642}]|\x{200D}[\x{2640}\x{2642}])|\x{1F3F4}\x{200D}\x{2620}|[\x{1F3C3}\x{1F3C4}\x{1F3CA}\x{1F46E}\x{1F470}\x{1F471}\x{1F473}\x{1F477}\x{1F481}\x{1F482}\x{1F486}\x{1F487}\x{1F645}-\x{1F647}\x{1F64B}\x{1F64D}\x{1F64E}\x{1F6A3}\x{1F6B4}-\x{1F6B6}\x{1F926}\x{1F935}\x{1F937}-\x{1F939}\x{1F93C}-\x{1F93E}\x{1F9B8}\x{1F9B9}\x{1F9CD}-\x{1F9CF}\x{1F9D4}\x{1F9D6}-\x{1F9DD}]\x{200D}[\x{2640}\x{2642}]|[\xA9\xAE\x{203C}\x{2049}\x{2122}\x{2139}\x{2194}-\x{2199}\x{21A9}\x{21AA}\x{231A}\x{231B}\x{2328}\x{23CF}\x{23ED}-\x{23EF}\x{23F1}\x{23F2}\x{23F8}-\x{23FA}\x{24C2}\x{25AA}\x{25AB}\x{25B6}\x{25C0}\x{25FB}\x{25FC}\x{25FE}\x{2600}-\x{2604}\x{260E}\x{2611}\x{2614}\x{2615}\x{2618}\x{2620}\x{2622}\x{2623}\x{2626}\x{262A}\x{262E}\x{262F}\x{2638}-\x{263A}\x{2640}\x{2642}\x{2648}-\x{2653}\x{265F}\x{2660}\x{2663}\x{2665}\x{2666}\x{2668}\x{267B}\x{267E}\x{267F}\x{2692}\x{2694}-\x{2697}\x{2699}\x{269B}\x{269C}\x{26A0}\x{26A7}\x{26AA}\x{26B0}\x{26B1}\x{26BD}\x{26BE}\x{26C4}\x{26C8}\x{26CF}\x{26D1}\x{26D3}\x{26E9}\x{26F0}-\x{26F5}\x{26F7}\x{26F8}\x{26FA}\x{2702}\x{2708}\x{2709}\x{270F}\x{2712}\x{2714}\x{2716}\x{271D}\x{2721}\x{2733}\x{2734}\x{2744}\x{2747}\x{2763}\x{27A1}\x{2934}\x{2935}\x{2B05}-\x{2B07}\x{2B1B}\x{2B1C}\x{2B55}\x{3030}\x{303D}\x{3297}\x{3299}\x{1F004}\x{1F170}\x{1F171}\x{1F17E}\x{1F17F}\x{1F202}\x{1F237}\x{1F321}\x{1F324}-\x{1F32C}\x{1F336}\x{1F37D}\x{1F396}\x{1F397}\x{1F399}-\x{1F39B}\x{1F39E}\x{1F39F}\x{1F3CD}\x{1F3CE}\x{1F3D4}-\x{1F3DF}\x{1F3F5}\x{1F3F7}\x{1F43F}\x{1F4FD}\x{1F549}\x{1F54A}\x{1F56F}\x{1F570}\x{1F573}\x{1F576}-\x{1F579}\x{1F587}\x{1F58A}-\x{1F58D}\x{1F5A5}\x{1F5A8}\x{1F5B1}\x{1F5B2}\x{1F5BC}\x{1F5C2}-\x{1F5C4}\x{1F5D1}-\x{1F5D3}\x{1F5DC}-\x{1F5DE}\x{1F5E1}\x{1F5E3}\x{1F5E8}\x{1F5EF}\x{1F5F3}\x{1F5FA}\x{1F6CB}\x{1F6CD}-\x{1F6CF}\x{1F6E0}-\x{1F6E5}\x{1F6E9}\x{1F6F0}\x{1F6F3}])\x{FE0F}|\x{1F441}\x{FE0F}?\x{200D}\x{1F5E8}|\x{1F9D1}(?:\x{1F3FF}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FE}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FD}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FC}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FB}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{200D}[\x{2695}\x{2696}\x{2708}])|\x{1F469}(?:\x{1F3FF}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FE}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FD}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FC}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{1F3FB}\x{200D}[\x{2695}\x{2696}\x{2708}]|\x{200D}[\x{2695}\x{2696}\x{2708}])|\x{1F3F3}\x{FE0F}?\x{200D}\x{1F308}|\x{1F469}\x{200D}\x{1F467}|\x{1F469}\x{200D}\x{1F466}|\x{1F636}\x{200D}\x{1F32B}|\x{1F3F3}\x{FE0F}?\x{200D}\x{26A7}|\x{1F635}\x{200D}\x{1F4AB}|\x{1F62E}\x{200D}\x{1F4A8}|\x{1F415}\x{200D}\x{1F9BA}|\x{1FAF1}(?:\x{1F3FF}|\x{1F3FE}|\x{1F3FD}|\x{1F3FC}|\x{1F3FB})?|\x{1F9D1}(?:\x{1F3FF}|\x{1F3FE}|\x{1F3FD}|\x{1F3FC}|\x{1F3FB})?|\x{1F469}(?:\x{1F3FF}|\x{1F3FE}|\x{1F3FD}|\x{1F3FC}|\x{1F3FB})?|\x{1F43B}\x{200D}\x{2744}|(?:[\x{1F3C3}\x{1F3C4}\x{1F3CA}\x{1F46E}\x{1F470}\x{1F471}\x{1F473}\x{1F477}\x{1F481}\x{1F482}\x{1F486}\x{1F487}\x{1F645}-\x{1F647}\x{1F64B}\x{1F64D}\x{1F64E}\x{1F6A3}\x{1F6B4}-\x{1F6B6}\x{1F926}\x{1F935}\x{1F937}-\x{1F939}\x{1F93D}\x{1F93E}\x{1F9B8}\x{1F9B9}\x{1F9CD}-\x{1F9CF}\x{1F9D4}\x{1F9D6}-\x{1F9DD}][\x{1F3FB}-\x{1F3FF}]|[\x{1F46F}\x{1F9DE}\x{1F9DF}])\x{200D}[\x{2640}\x{2642}]|[\x{26F9}\x{1F3CB}\x{1F3CC}\x{1F575}](?:[\x{FE0F}\x{1F3FB}-\x{1F3FF}]\x{200D}[\x{2640}\x{2642}]|\x{200D}[\x{2640}\x{2642}])|\x{1F3F4}\x{200D}\x{2620}|\x{1F1FD}\x{1F1F0}|\x{1F1F6}\x{1F1E6}|\x{1F1F4}\x{1F1F2}|\x{1F408}\x{200D}\x{2B1B}|\x{2764}(?:\x{FE0F}\x{200D}[\x{1F525}\x{1FA79}]|\x{200D}[\x{1F525}\x{1FA79}])|\x{1F441}\x{FE0F}?|\x{1F3F3}\x{FE0F}?|[\x{1F3C3}\x{1F3C4}\x{1F3CA}\x{1F46E}\x{1F470}\x{1F471}\x{1F473}\x{1F477}\x{1F481}\x{1F482}\x{1F486}\x{1F487}\x{1F645}-\x{1F647}\x{1F64B}\x{1F64D}\x{1F64E}\x{1F6A3}\x{1F6B4}-\x{1F6B6}\x{1F926}\x{1F935}\x{1F937}-\x{1F939}\x{1F93C}-\x{1F93E}\x{1F9B8}\x{1F9B9}\x{1F9CD}-\x{1F9CF}\x{1F9D4}\x{1F9D6}-\x{1F9DD}]\x{200D}[\x{2640}\x{2642}]|\x{1F1FF}[\x{1F1E6}\x{1F1F2}\x{1F1FC}]|\x{1F1FE}[\x{1F1EA}\x{1F1F9}]|\x{1F1FC}[\x{1F1EB}\x{1F1F8}]|\x{1F1FB}[\x{1F1E6}\x{1F1E8}\x{1F1EA}\x{1F1EC}\x{1F1EE}\x{1F1F3}\x{1F1FA}]|\x{1F1FA}[\x{1F1E6}\x{1F1EC}\x{1F1F2}\x{1F1F3}\x{1F1F8}\x{1F1FE}\x{1F1FF}]|\x{1F1F9}[\x{1F1E6}\x{1F1E8}\x{1F1E9}\x{1F1EB}-\x{1F1ED}\x{1F1EF}-\x{1F1F4}\x{1F1F7}\x{1F1F9}\x{1F1FB}\x{1F1FC}\x{1F1FF}]|\x{1F1F8}[\x{1F1E6}-\x{1F1EA}\x{1F1EC}-\x{1F1F4}\x{1F1F7}-\x{1F1F9}\x{1F1FB}\x{1F1FD}-\x{1F1FF}]|\x{1F1F7}[\x{1F1EA}\x{1F1F4}\x{1F1F8}\x{1F1FA}\x{1F1FC}]|\x{1F1F5}[\x{1F1E6}\x{1F1EA}-\x{1F1ED}\x{1F1F0}-\x{1F1F3}\x{1F1F7}-\x{1F1F9}\x{1F1FC}\x{1F1FE}]|\x{1F1F3}[\x{1F1E6}\x{1F1E8}\x{1F1EA}-\x{1F1EC}\x{1F1EE}\x{1F1F1}\x{1F1F4}\x{1F1F5}\x{1F1F7}\x{1F1FA}\x{1F1FF}]|\x{1F1F2}[\x{1F1E6}\x{1F1E8}-\x{1F1ED}\x{1F1F0}-\x{1F1FF}]|\x{1F1F1}[\x{1F1E6}-\x{1F1E8}\x{1F1EE}\x{1F1F0}\x{1F1F7}-\x{1F1FB}\x{1F1FE}]|\x{1F1F0}[\x{1F1EA}\x{1F1EC}-\x{1F1EE}\x{1F1F2}\x{1F1F3}\x{1F1F5}\x{1F1F7}\x{1F1FC}\x{1F1FE}\x{1F1FF}]|\x{1F1EF}[\x{1F1EA}\x{1F1F2}\x{1F1F4}\x{1F1F5}]|\x{1F1EE}[\x{1F1E8}-\x{1F1EA}\x{1F1F1}-\x{1F1F4}\x{1F1F6}-\x{1F1F9}]|\x{1F1ED}[\x{1F1F0}\x{1F1F2}\x{1F1F3}\x{1F1F7}\x{1F1F9}\x{1F1FA}]|\x{1F1EC}[\x{1F1E6}\x{1F1E7}\x{1F1E9}-\x{1F1EE}\x{1F1F1}-\x{1F1F3}\x{1F1F5}-\x{1F1FA}\x{1F1FC}\x{1F1FE}]|\x{1F1EB}[\x{1F1EE}-\x{1F1F0}\x{1F1F2}\x{1F1F4}\x{1F1F7}]|\x{1F1EA}[\x{1F1E6}\x{1F1E8}\x{1F1EA}\x{1F1EC}\x{1F1ED}\x{1F1F7}-\x{1F1FA}]|\x{1F1E9}[\x{1F1EA}\x{1F1EC}\x{1F1EF}\x{1F1F0}\x{1F1F2}\x{1F1F4}\x{1F1FF}]|\x{1F1E8}[\x{1F1E6}\x{1F1E8}\x{1F1E9}\x{1F1EB}-\x{1F1EE}\x{1F1F0}-\x{1F1F5}\x{1F1F7}\x{1F1FA}-\x{1F1FF}]|\x{1F1E7}[\x{1F1E6}\x{1F1E7}\x{1F1E9}-\x{1F1EF}\x{1F1F1}-\x{1F1F4}\x{1F1F6}-\x{1F1F9}\x{1F1FB}\x{1F1FC}\x{1F1FE}\x{1F1FF}]|\x{1F1E6}[\x{1F1E8}-\x{1F1EC}\x{1F1EE}\x{1F1F1}\x{1F1F2}\x{1F1F4}\x{1F1F6}-\x{1F1FA}\x{1F1FC}\x{1F1FD}\x{1F1FF}]|[#\*0-9]\x{FE0F}?\x{20E3}|\x{1F93C}[\x{1F3FB}-\x{1F3FF}]|\x{2764}\x{FE0F}?|[\x{1F3C3}\x{1F3C4}\x{1F3CA}\x{1F46E}\x{1F470}\x{1F471}\x{1F473}\x{1F477}\x{1F481}\x{1F482}\x{1F486}\x{1F487}\x{1F645}-\x{1F647}\x{1F64B}\x{1F64D}\x{1F64E}\x{1F6A3}\x{1F6B4}-\x{1F6B6}\x{1F926}\x{1F935}\x{1F937}-\x{1F939}\x{1F93D}\x{1F93E}\x{1F9B8}\x{1F9B9}\x{1F9CD}-\x{1F9CF}\x{1F9D4}\x{1F9D6}-\x{1F9DD}][\x{1F3FB}-\x{1F3FF}]|[\x{26F9}\x{1F3CB}\x{1F3CC}\x{1F575}][\x{FE0F}\x{1F3FB}-\x{1F3FF}]?|\x{1F3F4}|[\x{270A}\x{270B}\x{1F385}\x{1F3C2}\x{1F3C7}\x{1F442}\x{1F443}\x{1F446}-\x{1F450}\x{1F466}\x{1F467}\x{1F46B}-\x{1F46D}\x{1F472}\x{1F474}-\x{1F476}\x{1F478}\x{1F47C}\x{1F483}\x{1F485}\x{1F48F}\x{1F491}\x{1F4AA}\x{1F57A}\x{1F595}\x{1F596}\x{1F64C}\x{1F64F}\x{1F6C0}\x{1F6CC}\x{1F90C}\x{1F90F}\x{1F918}-\x{1F91F}\x{1F930}-\x{1F934}\x{1F936}\x{1F977}\x{1F9B5}\x{1F9B6}\x{1F9BB}\x{1F9D2}\x{1F9D3}\x{1F9D5}\x{1FAC3}-\x{1FAC5}\x{1FAF0}\x{1FAF2}-\x{1FAF6}][\x{1F3FB}-\x{1F3FF}]|[\x{261D}\x{270C}\x{270D}\x{1F574}\x{1F590}][\x{FE0F}\x{1F3FB}-\x{1F3FF}]|[\x{261D}\x{270A}-\x{270D}\x{1F385}\x{1F3C2}\x{1F3C7}\x{1F408}\x{1F415}\x{1F43B}\x{1F442}\x{1F443}\x{1F446}-\x{1F450}\x{1F466}\x{1F467}\x{1F46B}-\x{1F46D}\x{1F472}\x{1F474}-\x{1F476}\x{1F478}\x{1F47C}\x{1F483}\x{1F485}\x{1F48F}\x{1F491}\x{1F4AA}\x{1F574}\x{1F57A}\x{1F590}\x{1F595}\x{1F596}\x{1F62E}\x{1F635}\x{1F636}\x{1F64C}\x{1F64F}\x{1F6C0}\x{1F6CC}\x{1F90C}\x{1F90F}\x{1F918}-\x{1F91F}\x{1F930}-\x{1F934}\x{1F936}\x{1F93C}\x{1F977}\x{1F9B5}\x{1F9B6}\x{1F9BB}\x{1F9D2}\x{1F9D3}\x{1F9D5}\x{1FAC3}-\x{1FAC5}\x{1FAF0}\x{1FAF2}-\x{1FAF6}]|[\x{1F3C3}\x{1F3C4}\x{1F3CA}\x{1F46E}\x{1F470}\x{1F471}\x{1F473}\x{1F477}\x{1F481}\x{1F482}\x{1F486}\x{1F487}\x{1F645}-\x{1F647}\x{1F64B}\x{1F64D}\x{1F64E}\x{1F6A3}\x{1F6B4}-\x{1F6B6}\x{1F926}\x{1F935}\x{1F937}-\x{1F939}\x{1F93D}\x{1F93E}\x{1F9B8}\x{1F9B9}\x{1F9CD}-\x{1F9CF}\x{1F9D4}\x{1F9D6}-\x{1F9DD}]|[\x{1F46F}\x{1F9DE}\x{1F9DF}]|[\xA9\xAE\x{203C}\x{2049}\x{2122}\x{2139}\x{2194}-\x{2199}\x{21A9}\x{21AA}\x{231A}\x{231B}\x{2328}\x{23CF}\x{23ED}-\x{23EF}\x{23F1}\x{23F2}\x{23F8}-\x{23FA}\x{24C2}\x{25AA}\x{25AB}\x{25B6}\x{25C0}\x{25FB}\x{25FC}\x{25FE}\x{2600}-\x{2604}\x{260E}\x{2611}\x{2614}\x{2615}\x{2618}\x{2620}\x{2622}\x{2623}\x{2626}\x{262A}\x{262E}\x{262F}\x{2638}-\x{263A}\x{2640}\x{2642}\x{2648}-\x{2653}\x{265F}\x{2660}\x{2663}\x{2665}\x{2666}\x{2668}\x{267B}\x{267E}\x{267F}\x{2692}\x{2694}-\x{2697}\x{2699}\x{269B}\x{269C}\x{26A0}\x{26A7}\x{26AA}\x{26B0}\x{26B1}\x{26BD}\x{26BE}\x{26C4}\x{26C8}\x{26CF}\x{26D1}\x{26D3}\x{26E9}\x{26F0}-\x{26F5}\x{26F7}\x{26F8}\x{26FA}\x{2702}\x{2708}\x{2709}\x{270F}\x{2712}\x{2714}\x{2716}\x{271D}\x{2721}\x{2733}\x{2734}\x{2744}\x{2747}\x{2763}\x{27A1}\x{2934}\x{2935}\x{2B05}-\x{2B07}\x{2B1B}\x{2B1C}\x{2B55}\x{3030}\x{303D}\x{3297}\x{3299}\x{1F004}\x{1F170}\x{1F171}\x{1F17E}\x{1F17F}\x{1F202}\x{1F237}\x{1F321}\x{1F324}-\x{1F32C}\x{1F336}\x{1F37D}\x{1F396}\x{1F397}\x{1F399}-\x{1F39B}\x{1F39E}\x{1F39F}\x{1F3CD}\x{1F3CE}\x{1F3D4}-\x{1F3DF}\x{1F3F5}\x{1F3F7}\x{1F43F}\x{1F4FD}\x{1F549}\x{1F54A}\x{1F56F}\x{1F570}\x{1F573}\x{1F576}-\x{1F579}\x{1F587}\x{1F58A}-\x{1F58D}\x{1F5A5}\x{1F5A8}\x{1F5B1}\x{1F5B2}\x{1F5BC}\x{1F5C2}-\x{1F5C4}\x{1F5D1}-\x{1F5D3}\x{1F5DC}-\x{1F5DE}\x{1F5E1}\x{1F5E3}\x{1F5E8}\x{1F5EF}\x{1F5F3}\x{1F5FA}\x{1F6CB}\x{1F6CD}-\x{1F6CF}\x{1F6E0}-\x{1F6E5}\x{1F6E9}\x{1F6F0}\x{1F6F3}]|[\x{23E9}-\x{23EC}\x{23F0}\x{23F3}\x{25FD}\x{2693}\x{26A1}\x{26AB}\x{26C5}\x{26CE}\x{26D4}\x{26EA}\x{26FD}\x{2705}\x{2728}\x{274C}\x{274E}\x{2753}-\x{2755}\x{2757}\x{2795}-\x{2797}\x{27B0}\x{27BF}\x{2B50}\x{1F0CF}\x{1F18E}\x{1F191}-\x{1F19A}\x{1F201}\x{1F21A}\x{1F22F}\x{1F232}-\x{1F236}\x{1F238}-\x{1F23A}\x{1F250}\x{1F251}\x{1F300}-\x{1F320}\x{1F32D}-\x{1F335}\x{1F337}-\x{1F37C}\x{1F37E}-\x{1F384}\x{1F386}-\x{1F393}\x{1F3A0}-\x{1F3C1}\x{1F3C5}\x{1F3C6}\x{1F3C8}\x{1F3C9}\x{1F3CF}-\x{1F3D3}\x{1F3E0}-\x{1F3F0}\x{1F3F8}-\x{1F407}\x{1F409}-\x{1F414}\x{1F416}-\x{1F43A}\x{1F43C}-\x{1F43E}\x{1F440}\x{1F444}\x{1F445}\x{1F451}-\x{1F465}\x{1F46A}\x{1F479}-\x{1F47B}\x{1F47D}-\x{1F480}\x{1F484}\x{1F488}-\x{1F48E}\x{1F490}\x{1F492}-\x{1F4A9}\x{1F4AB}-\x{1F4FC}\x{1F4FF}-\x{1F53D}\x{1F54B}-\x{1F54E}\x{1F550}-\x{1F567}\x{1F5A4}\x{1F5FB}-\x{1F62D}\x{1F62F}-\x{1F634}\x{1F637}-\x{1F644}\x{1F648}-\x{1F64A}\x{1F680}-\x{1F6A2}\x{1F6A4}-\x{1F6B3}\x{1F6B7}-\x{1F6BF}\x{1F6C1}-\x{1F6C5}\x{1F6D0}-\x{1F6D2}\x{1F6D5}-\x{1F6D7}\x{1F6DD}-\x{1F6DF}\x{1F6EB}\x{1F6EC}\x{1F6F4}-\x{1F6FC}\x{1F7E0}-\x{1F7EB}\x{1F7F0}\x{1F90D}\x{1F90E}\x{1F910}-\x{1F917}\x{1F920}-\x{1F925}\x{1F927}-\x{1F92F}\x{1F93A}\x{1F93F}-\x{1F945}\x{1F947}-\x{1F976}\x{1F978}-\x{1F9B4}\x{1F9B7}\x{1F9BA}\x{1F9BC}-\x{1F9CC}\x{1F9D0}\x{1F9E0}-\x{1F9FF}\x{1FA70}-\x{1FA74}\x{1FA78}-\x{1FA7C}\x{1FA80}-\x{1FA86}\x{1FA90}-\x{1FAAC}\x{1FAB0}-\x{1FABA}\x{1FAC0}-\x{1FAC2}\x{1FAD0}-\x{1FAD9}\x{1FAE0}-\x{1FAE7}]/u', '', $string);

  //$string = strtolower($string);
  // @TODO  retrieve $arr_stop_words from Locale user custom list. as editable in /oc-admin/index.php?page=languages
  //    and do a
  //    str_replace($arr_stop_words, '', $string);
  $string = preg_replace('/&.+?;/', '', $string);
  $string = str_replace(array('.','\'','--'), '-', $string);
  $string = preg_replace('/\s+/', '-', $string);
  $string = preg_replace('|[\p{Ps}\p{Pe}\p{Pi}\p{Pf}\p{Po}\p{S}\p{Z}\p{C}\p{No}]+|u', '', $string);

  if(is_utf8($string)) {
    if(!defined('OSC_FORCE_DISABLE_URL_ENCODING') || (defined('OSC_FORCE_DISABLE_URL_ENCODING') && OSC_FORCE_DISABLE_URL_ENCODING != true)) {
      $string = urlencode($string);
    }

    // mdash & ndash
    $string = str_replace(array('%e2%80%93', '%e2%80%94'), '-', strtolower($string));
  }

  $string = preg_replace('/-+/', '-', $string);
  $string = trim($string, '-');

  // plugins can adjust the result
  if(function_exists('osc_apply_filter')) {
    $string = osc_apply_filter('sanitize_string', $string, $original);
  }

  return $string;
}


/**
 * @param string      $string
 * @param string|null $locale language of the text, e.g. de_DE (default: the current language of the site)
 *
 * @return mixed|null|string|string[]
 */
function remove_accents($string, $locale = null) {
  if($string === '' || $string === null) {
    return '';
  }

  if(!preg_match('/[\x80-\xff]/' , $string)) {
    return $string;
  }

  if(is_utf8($string)) {
    // Euro and Pound signs, as before
    $string = str_replace(array(chr(226).chr(130).chr(172), chr(194).chr(163)), array('E', ''), $string);

    // letters of every alphabet that can be written with Latin letters, with the rules of each language
    $string = osc_slug_transliterate($string, $locale);

  } else {

    // Assume ISO-8859-1 if not UTF-8
    $chars['in'] = chr(128).chr(131).chr(138).chr(142).chr(154).chr(158)
      .chr(159).chr(162).chr(165).chr(181).chr(192).chr(193).chr(194)
      .chr(195).chr(196).chr(197).chr(199).chr(200).chr(201).chr(202)
      .chr(203).chr(204).chr(205).chr(206).chr(207).chr(209).chr(210)
      .chr(211).chr(212).chr(213).chr(214).chr(216).chr(217).chr(218)
      .chr(219).chr(220).chr(221).chr(224).chr(225).chr(226).chr(227)
      .chr(228).chr(229).chr(231).chr(232).chr(233).chr(234).chr(235)
      .chr(236).chr(237).chr(238).chr(239).chr(241).chr(242).chr(243)
      .chr(244).chr(245).chr(246).chr(248).chr(249).chr(250).chr(251)
      .chr(252).chr(253).chr(255);

    $chars['out'] = 'EfSZszYcYuAAAAAACEEEEIIIINOOOOOOUUUUYaaaaaaceeeeiiiinoooooouuuuyy';

    $string = strtr($string, $chars['in'], $chars['out']);
    $double_chars['in'] = array(chr(140), chr(156), chr(198), chr(208), chr(222), chr(223), chr(230), chr(240), chr(254));
    $double_chars['out'] = array('OE', 'oe', 'AE', 'DH', 'TH', 'ss', 'ae', 'dh', 'th');
    $string = str_replace($double_chars['in'], $double_chars['out'], $string);
  }

  $string = strtolower(htmlentities($string));
  $string = preg_replace('#&([a-z])(?:acute|cedil|caron|circ|grave|orn|ring|slash|th|tilde|uml);#', '$1', $string);
  $string = preg_replace('#&([a-z]{2})(?:lig);#', '$1', $string);
  $string = preg_replace('#&[^;]+;#', '', $string);

  return $string;
}


/**
 * @param $string
 *
 * @return false|int
 */
function is_utf8($string) {
  return preg_match('%^(?:
      [\x09\x0A\x0D\x20-\x7E]      # ASCII
    | [\xC2-\xDF][\x80-\xBF]       # non-overlong 2-byte
    |  \xE0[\xA0-\xBF][\x80-\xBF]    # excluding overlongs
    | [\xE1-\xEC\xEE\xEF][\x80-\xBF]{2}  # straight 3-byte
    |  \xED[\x80-\x9F][\x80-\xBF]    # excluding surrogates
    |  \xF0[\x90-\xBF][\x80-\xBF]{2}   # planes 1-3
    | [\xF1-\xF3][\x80-\xBF]{3}      # planes 4-15
    |  \xF4[\x80-\x8F][\x80-\xBF]{2}   # plane 16
  )*$%xs', $string);
}

/*
 * Links (slugs) in every language: separators, letters of every alphabet that can be written
 * with Latin letters and the rules of each language.
 * Contributed by Ioan D. (tanu.ro), December 2026.
 */

/**
 * Characters that separate words or numbers become "-" before a link is made, so that
 * "205/55", "3+1", "36–210" or "a|b" do not end up glued together ("20555", "31", "36210", "ab").
 * Special spaces (no-break space, ideographic space ...) become normal spaces.
 *
 * @param string $string
 *
 * @return string
 */
function osc_slug_separators($string) {
  static $ascii = array(
    '/' => '-', '\\' => '-', '+' => '-', '|' => '-', ':' => '-', ';' => '-', ',' => '-', '=' => '-',
    '(' => '-', ')' => '-', '[' => '-', ']' => '-', '{' => '-', '}' => '-', '<' => '-', '>' => '-'
  );
  static $utf8 = array(
    "\xC2\xA0" => ' ', "\xE2\x80\x80" => ' ', "\xE2\x80\x81" => ' ', "\xE2\x80\x82" => ' ', "\xE2\x80\x83" => ' ',
    "\xE2\x80\x84" => ' ', "\xE2\x80\x85" => ' ', "\xE2\x80\x86" => ' ', "\xE2\x80\x87" => ' ', "\xE2\x80\x88" => ' ',
    "\xE2\x80\x89" => ' ', "\xE2\x80\x8A" => ' ', "\xE2\x80\xAF" => ' ', "\xE2\x81\x9F" => ' ', "\xE3\x80\x80" => ' ',
    "\xE2\x80\x90" => '-', "\xE2\x80\x91" => '-', "\xE2\x80\x92" => '-', "\xE2\x80\x93" => '-', "\xE2\x80\x94" => '-',
    "\xE2\x80\x95" => '-', "\xE2\x88\x92" => '-', "\xC3\x97" => 'x'
  );

  $string = strtr((string)$string, $ascii);
  if(preg_match('/[\x80-\xff]/', $string) && is_utf8($string)) {
    $string = strtr($string, $utf8);
  }

  return $string;
}


/**
 * Transliterate a text to Latin letters (ASCII), for links.
 *
 * All alphabets that can be written with Latin letters are converted: Latin letters with accents,
 * Cyrillic, Greek, Armenian, Georgian and Korean (Hangul). Where a language writes a letter
 * differently, the rule of that language is used (German ä = ae, Danish å = aa, Ukrainian и = y ...).
 * Chinese, Japanese, Arabic, Persian, Hebrew, Thai, Indian and the other scripts are kept as they
 * are: they stay readable in the browser and in search engines.
 *
 * @param string      $string UTF-8 text
 * @param string|null $locale language of the text, e.g. de_DE (default: the current language of the site)
 *
 * @return string
 */
function osc_slug_transliterate($string, $locale = null) {
  $string = (string)$string;
  if($string === '' || !preg_match('/[\x80-\xff]/', $string) || !preg_match('//u', $string)) {
    return $string;
  }

  if($locale === null) {
    $locale = '';
    if(function_exists('osc_current_user_locale') && class_exists('Session')) {
      try {
        $locale = (string)osc_current_user_locale();
      } catch(Exception $e) {
        $locale = '';
      }
    }
  }
  $lang = strtolower((string)current(preg_split('/[_\-]/', (string)$locale)));

  // letters typed as a base letter followed by a separate accent mark (only when the intl extension is installed)
  if(class_exists('Normalizer')) {
    $normalized = Normalizer::normalize($string, Normalizer::FORM_C);
    if(is_string($normalized) && $normalized !== '') {
      $string = $normalized;
    }
  }

  // rules that depend on the neighbouring letters
  if(preg_match('/[\x{0370}-\x{03FF}\x{1F00}-\x{1FFF}]/u', $string)) {
    $string = osc_slug_greek($string);
  }
  if(preg_match('/[\x{0531}-\x{058F}]/u', $string)) {
    $string = osc_slug_armenian($string);
  }
  if(preg_match('/[\x{AC00}-\x{D7A3}]/u', $string)) {
    $string = osc_slug_korean($string);
  }
  if($lang === 'uk') {
    // Ukrainian (official transliteration, 2010): є ї й ю я at the start of a word, зг = zgh
    $string = preg_replace(
      array('/(?<!\p{L})Є/u', '/(?<!\p{L})є/u', '/(?<!\p{L})Ї/u', '/(?<!\p{L})ї/u', '/(?<!\p{L})Й/u', '/(?<!\p{L})й/u', '/(?<!\p{L})Ю/u', '/(?<!\p{L})ю/u', '/(?<!\p{L})Я/u', '/(?<!\p{L})я/u', '/(?<=[Зз])Г/u', '/(?<=[Зз])г/u'),
      array('Ye', 'ye', 'Yi', 'yi', 'Y', 'y', 'Yu', 'yu', 'Ya', 'ya', 'Gh', 'gh'),
      $string
    );
  } else if($lang === 'bg') {
    // Bulgarian (official transliteration, 2009): -ия at the end of a word = -ia
    $string = preg_replace(array('/ИЯ(?!\p{L})/u', '/Ия(?!\p{L})/u', '/ия(?!\p{L})/u'), array('IA', 'Ia', 'ia'), $string);
  }

  $string = strtr($string, osc_slug_letters($lang));

  // accent marks left alone after a Latin letter
  if(preg_match('/[\x{0300}-\x{036F}]/u', $string)) {
    $string = preg_replace('/(?<=[A-Za-z])[\x{0300}-\x{036F}]+/u', '', $string);
  }

  return $string;
}


/**
 * Greek (ELOT 743): diphthongs and letter pairs, before the single letters are converted.
 * ου = ou, αυ/ευ/ηυ = av/ev/iv (af/ef/if before θ κ ξ π σ τ φ χ ψ and at the end of a word),
 * γγ = ng, γξ = nx, γχ = nch, μπ at the start of a word = b.
 *
 * @param string $string
 *
 * @return string
 */
function osc_slug_greek($string) {
  static $diaeresis = array('ΐ' => 'i', 'Ϊ' => 'I', 'Ϋ' => 'Y', 'ΰ' => 'y', 'ϊ' => 'i', 'ϋ' => 'y', 'ῒ' => 'i', 'ΐ' => 'i', 'ῗ' => 'i', 'ῢ' => 'y', 'ΰ' => 'y', 'ῧ' => 'y');
  static $plain = array(
    'Ά' => 'Α', 'Έ' => 'Ε', 'Ή' => 'Η', 'Ί' => 'Ι', 'Ό' => 'Ο', 'Ύ' => 'Υ', 'Ώ' => 'Ω', 'ά' => 'α', 'έ' => 'ε', 'ή' => 'η',
    'ί' => 'ι', 'ό' => 'ο', 'ύ' => 'υ', 'ώ' => 'ω', 'ἀ' => 'α', 'ἁ' => 'α', 'ἂ' => 'α', 'ἃ' => 'α', 'ἄ' => 'α', 'ἅ' => 'α',
    'ἆ' => 'α', 'ἇ' => 'α', 'Ἀ' => 'Α', 'Ἁ' => 'Α', 'Ἂ' => 'Α', 'Ἃ' => 'Α', 'Ἄ' => 'Α', 'Ἅ' => 'Α', 'Ἆ' => 'Α', 'Ἇ' => 'Α',
    'ἐ' => 'ε', 'ἑ' => 'ε', 'ἒ' => 'ε', 'ἓ' => 'ε', 'ἔ' => 'ε', 'ἕ' => 'ε', 'Ἐ' => 'Ε', 'Ἑ' => 'Ε', 'Ἒ' => 'Ε', 'Ἓ' => 'Ε',
    'Ἔ' => 'Ε', 'Ἕ' => 'Ε', 'ἠ' => 'η', 'ἡ' => 'η', 'ἢ' => 'η', 'ἣ' => 'η', 'ἤ' => 'η', 'ἥ' => 'η', 'ἦ' => 'η', 'ἧ' => 'η',
    'Ἠ' => 'Η', 'Ἡ' => 'Η', 'Ἢ' => 'Η', 'Ἣ' => 'Η', 'Ἤ' => 'Η', 'Ἥ' => 'Η', 'Ἦ' => 'Η', 'Ἧ' => 'Η', 'ἰ' => 'ι', 'ἱ' => 'ι',
    'ἲ' => 'ι', 'ἳ' => 'ι', 'ἴ' => 'ι', 'ἵ' => 'ι', 'ἶ' => 'ι', 'ἷ' => 'ι', 'Ἰ' => 'Ι', 'Ἱ' => 'Ι', 'Ἲ' => 'Ι', 'Ἳ' => 'Ι',
    'Ἴ' => 'Ι', 'Ἵ' => 'Ι', 'Ἶ' => 'Ι', 'Ἷ' => 'Ι', 'ὀ' => 'ο', 'ὁ' => 'ο', 'ὂ' => 'ο', 'ὃ' => 'ο', 'ὄ' => 'ο', 'ὅ' => 'ο',
    'Ὀ' => 'Ο', 'Ὁ' => 'Ο', 'Ὂ' => 'Ο', 'Ὃ' => 'Ο', 'Ὄ' => 'Ο', 'Ὅ' => 'Ο', 'ὐ' => 'υ', 'ὑ' => 'υ', 'ὒ' => 'υ', 'ὓ' => 'υ',
    'ὔ' => 'υ', 'ὕ' => 'υ', 'ὖ' => 'υ', 'ὗ' => 'υ', 'Ὑ' => 'Υ', 'Ὓ' => 'Υ', 'Ὕ' => 'Υ', 'Ὗ' => 'Υ', 'ὠ' => 'ω', 'ὡ' => 'ω',
    'ὢ' => 'ω', 'ὣ' => 'ω', 'ὤ' => 'ω', 'ὥ' => 'ω', 'ὦ' => 'ω', 'ὧ' => 'ω', 'Ὠ' => 'Ω', 'Ὡ' => 'Ω', 'Ὢ' => 'Ω', 'Ὣ' => 'Ω',
    'Ὤ' => 'Ω', 'Ὥ' => 'Ω', 'Ὦ' => 'Ω', 'Ὧ' => 'Ω', 'ὰ' => 'α', 'ά' => 'α', 'ὲ' => 'ε', 'έ' => 'ε', 'ὴ' => 'η', 'ή' => 'η',
    'ὶ' => 'ι', 'ί' => 'ι', 'ὸ' => 'ο', 'ό' => 'ο', 'ὺ' => 'υ', 'ύ' => 'υ', 'ὼ' => 'ω', 'ώ' => 'ω', 'ᾀ' => 'α', 'ᾁ' => 'α',
    'ᾂ' => 'α', 'ᾃ' => 'α', 'ᾄ' => 'α', 'ᾅ' => 'α', 'ᾆ' => 'α', 'ᾇ' => 'α', 'ᾈ' => 'Α', 'ᾉ' => 'Α', 'ᾊ' => 'Α', 'ᾋ' => 'Α',
    'ᾌ' => 'Α', 'ᾍ' => 'Α', 'ᾎ' => 'Α', 'ᾏ' => 'Α', 'ᾐ' => 'η', 'ᾑ' => 'η', 'ᾒ' => 'η', 'ᾓ' => 'η', 'ᾔ' => 'η', 'ᾕ' => 'η',
    'ᾖ' => 'η', 'ᾗ' => 'η', 'ᾘ' => 'Η', 'ᾙ' => 'Η', 'ᾚ' => 'Η', 'ᾛ' => 'Η', 'ᾜ' => 'Η', 'ᾝ' => 'Η', 'ᾞ' => 'Η', 'ᾟ' => 'Η',
    'ᾠ' => 'ω', 'ᾡ' => 'ω', 'ᾢ' => 'ω', 'ᾣ' => 'ω', 'ᾤ' => 'ω', 'ᾥ' => 'ω', 'ᾦ' => 'ω', 'ᾧ' => 'ω', 'ᾨ' => 'Ω', 'ᾩ' => 'Ω',
    'ᾪ' => 'Ω', 'ᾫ' => 'Ω', 'ᾬ' => 'Ω', 'ᾭ' => 'Ω', 'ᾮ' => 'Ω', 'ᾯ' => 'Ω', 'ᾰ' => 'α', 'ᾱ' => 'α', 'ᾲ' => 'α', 'ᾳ' => 'α',
    'ᾴ' => 'α', 'ᾶ' => 'α', 'ᾷ' => 'α', 'Ᾰ' => 'Α', 'Ᾱ' => 'Α', 'Ὰ' => 'Α', 'Ά' => 'Α', 'ᾼ' => 'Α', 'ι' => 'ι', 'ῂ' => 'η',
    'ῃ' => 'η', 'ῄ' => 'η', 'ῆ' => 'η', 'ῇ' => 'η', 'Ὲ' => 'Ε', 'Έ' => 'Ε', 'Ὴ' => 'Η', 'Ή' => 'Η', 'ῌ' => 'Η', 'ῐ' => 'ι',
    'ῑ' => 'ι', 'ῖ' => 'ι', 'Ῐ' => 'Ι', 'Ῑ' => 'Ι', 'Ὶ' => 'Ι', 'Ί' => 'Ι', 'ῠ' => 'υ', 'ῡ' => 'υ', 'ῤ' => 'ρ', 'ῥ' => 'ρ',
    'ῦ' => 'υ', 'Ῠ' => 'Υ', 'Ῡ' => 'Υ', 'Ὺ' => 'Υ', 'Ύ' => 'Υ', 'Ῥ' => 'Ρ', 'ῲ' => 'ω', 'ῳ' => 'ω', 'ῴ' => 'ω', 'ῶ' => 'ω',
    'ῷ' => 'ω', 'Ὸ' => 'Ο', 'Ό' => 'Ο', 'Ὼ' => 'Ω', 'Ώ' => 'Ω', 'ῼ' => 'Ω'
  );

  // a vowel with diaeresis (ϊ, ϋ) never forms a diphthong
  $string = strtr($string, $diaeresis);
  // accents and breathings do not change the letter
  $string = strtr($string, $plain);

  $string = preg_replace_callback('/([αεηΑΕΗ])[υΥ](?=(.?))/su', 'osc_slug_greek_u', $string);
  $string = preg_replace(array('/Ο[υΥ]/u', '/ο[υΥ]/u'), array('Ou', 'ou'), $string);
  $string = preg_replace(array('/Γ[γΓ]/u', '/γ[γΓ]/u', '/Γ[ξΞ]/u', '/γ[ξΞ]/u', '/Γ[χΧ]/u', '/γ[χΧ]/u'), array('Ng', 'ng', 'Nx', 'nx', 'Nch', 'nch'), $string);
  $string = preg_replace(array('/(?<!\p{L})Μ[πΠ]/u', '/(?<!\p{L})μ[πΠ]/u'), array('B', 'b'), $string);

  return $string;
}


/**
 * @param array $m
 *
 * @return string
 */
function osc_slug_greek_u($m) {
  static $first = array('α' => 'a', 'ε' => 'e', 'η' => 'i', 'Α' => 'A', 'Ε' => 'E', 'Η' => 'I');
  $next = $m[2];
  $voiceless = ($next === '' || !preg_match('/\p{L}/u', $next) || strpos('θκξπστφχψςΘΚΞΠΣΤΦΧΨ', $next) !== false);

  return $first[$m[1]] . ($voiceless ? 'f' : 'v');
}


/**
 * Armenian: ու = u; և, ե and ո at the start of a word = yev, ye, vo.
 *
 * @param string $string
 *
 * @return string
 */
function osc_slug_armenian($string) {
  return preg_replace(
    array('/ու/u', '/Ու/u', '/ՈՒ/u', '/(?<!\p{L})և/u', '/(?<!\p{L})Ե/u', '/(?<!\p{L})ե/u', '/(?<!\p{L})Ո/u', '/(?<!\p{L})ո/u'),
    array('u', 'U', 'U', 'yev', 'Ye', 'ye', 'Vo', 'vo'),
    $string
  );
}


/**
 * Korean (Hangul): Revised Romanization, with the main sound changes between syllables
 * (한국어 = hangugeo, 신라 = silla, 종로 = jongno, 국물 = gungmul).
 *
 * @param string $string
 *
 * @return string
 */
function osc_slug_korean($string) {
  return preg_replace_callback('/[\x{AC00}-\x{D7A3}]+/u', 'osc_slug_korean_word', $string);
}


/**
 * @param array $match
 *
 * @return string
 */
function osc_slug_korean_word($match) {
  static $first = array('g', 'kk', 'n', 'd', 'tt', 'r', 'm', 'b', 'pp', 's', 'ss', '', 'j', 'jj', 'ch', 'k', 't', 'p', 'h');
  static $vowel = array('a', 'ae', 'ya', 'yae', 'eo', 'e', 'yeo', 'ye', 'o', 'wa', 'wae', 'oe', 'yo', 'u', 'wo', 'we', 'wi', 'yu', 'eu', 'ui', 'i');
  static $last = array('', 'k', 'k', 'k', 'n', 'n', 'n', 't', 'l', 'k', 'm', 'l', 'l', 'l', 'p', 'l', 'm', 'p', 'p', 't', 't', 'ng', 't', 't', 'k', 't', 'p', 't');
  // final consonant before a syllable that starts with a vowel: the part that stays, the part that moves to the next syllable
  static $move = array(1 => array('', 'g'), 2 => array('', 'kk'), 3 => array('k', 's'), 4 => array('', 'n'), 5 => array('n', 'j'), 6 => array('', 'n'), 7 => array('', 'd'),
    8 => array('', 'r'), 9 => array('l', 'g'), 10 => array('l', 'm'), 11 => array('l', 'b'), 12 => array('l', 's'), 13 => array('l', 't'), 14 => array('l', 'p'), 15 => array('', 'r'),
    16 => array('', 'm'), 17 => array('', 'b'), 18 => array('p', 's'), 19 => array('', 's'), 20 => array('', 'ss'), 21 => array('ng', ''), 22 => array('', 'j'), 23 => array('', 'ch'),
    24 => array('', 'k'), 25 => array('', 't'), 26 => array('', 'p'), 27 => array('', ''));
  static $k_group = array(1, 2, 3, 9, 24);
  static $p_group = array(14, 17, 18, 26);
  static $t_group = array(7, 19, 20, 22, 23, 25, 27);

  $word = $match[0];
  $syllables = array();
  for($i = 0, $n = strlen($word); $i + 2 < $n; $i += 3) {
    $code = (((ord($word[$i]) & 0x0F) << 12) | ((ord($word[$i + 1]) & 0x3F) << 6) | (ord($word[$i + 2]) & 0x3F)) - 0xAC00;
    $syllables[] = array((int)floor($code / 588), (int)floor(($code % 588) / 28), $code % 28);
  }

  $out = '';
  $start = null;
  $count = count($syllables);
  for($k = 0; $k < $count; $k++) {
    $l = $syllables[$k][0];
    $v = $syllables[$k][1];
    $t = $syllables[$k][2];
    $out .= ($start !== null ? $start : $first[$l]) . $vowel[$v];
    $start = null;
    if($t === 0) {
      continue;
    }

    $next = ($k + 1 < $count) ? $syllables[$k + 1][0] : -1;
    if($next === 11) {
      // next syllable starts with a vowel
      $out .= $move[$t][0];
      $start = $move[$t][1];
    } else if($next === 5) {
      // next syllable starts with ㄹ
      if($t === 4 || $t === 8) {
        $out .= 'l';
        $start = 'l';
      } else if($t === 16 || $t === 21) {
        $out .= $last[$t];
        $start = 'n';
      } else if(in_array($t, $k_group, true)) {
        $out .= 'ng';
        $start = 'n';
      } else if(in_array($t, $p_group, true)) {
        $out .= 'm';
        $start = 'n';
      } else {
        $out .= $last[$t];
      }
    } else if($next === 2 || $next === 6) {
      // next syllable starts with ㄴ or ㅁ
      if($t === 8 && $next === 2) {
        $out .= 'l';
        $start = 'l';
      } else if(in_array($t, $k_group, true)) {
        $out .= 'ng';
      } else if(in_array($t, $t_group, true)) {
        $out .= 'n';
      } else if(in_array($t, $p_group, true)) {
        $out .= 'm';
      } else {
        $out .= $last[$t];
      }
    } else {
      $out .= $last[$t];
    }
  }

  return $out;
}


/**
 * Letters of the alphabets that can be written with Latin letters, and the rules of the
 * languages that write some of them differently.
 *
 * @param string $lang language code (de, da, uk ...)
 *
 * @return array
 */
function osc_slug_letters($lang = '') {
  static $cache = array();
  if(isset($cache[$lang])) {
    return $cache[$lang];
  }

  static $alias = array('nb' => 'da', 'nn' => 'da', 'no' => 'da', 'bs' => 'sr', 'gsw' => 'de');
  static $rules = array(
    // German
    'de' => array(
      'Ä' => 'Ae', 'ä' => 'ae', 'Ö' => 'Oe', 'ö' => 'oe', 'Ü' => 'Ue', 'ü' => 'ue'
    ),
    // Danish and Norwegian
    'da' => array(
      'Æ' => 'Ae', 'æ' => 'ae', 'Ø' => 'Oe', 'ø' => 'oe', 'Å' => 'Aa', 'å' => 'aa'
    ),
    // Serbian and Bosnian
    'sr' => array(
      'Đ' => 'Dj', 'đ' => 'dj', 'Ђ' => 'Dj', 'ђ' => 'dj', 'Ж' => 'Z', 'ж' => 'z', 'Ћ' => 'C', 'ћ' => 'c',
      'Ц' => 'C', 'ц' => 'c', 'Ч' => 'C', 'ч' => 'c', 'Џ' => 'Dz', 'џ' => 'dz', 'Ш' => 'S', 'ш' => 's',
      'Х' => 'H', 'х' => 'h'
    ),
    // Ukrainian (official, 2010)
    'uk' => array(
      'Г' => 'H', 'г' => 'h', 'И' => 'Y', 'и' => 'y', 'Й' => 'I', 'й' => 'i', 'Є' => 'Ie', 'є' => 'ie',
      'Ї' => 'I', 'ї' => 'i', 'Ю' => 'Iu', 'ю' => 'iu', 'Я' => 'Ia', 'я' => 'ia'
    ),
    // Belarusian
    'be' => array(
      'Г' => 'H', 'г' => 'h', 'Ў' => 'W', 'ў' => 'w'
    ),
    // Bulgarian (official, 2009)
    'bg' => array(
      'Ъ' => 'A', 'ъ' => 'a', 'Щ' => 'Sht', 'щ' => 'sht', 'Ь' => 'Y', 'ь' => 'y', 'Х' => 'H', 'х' => 'h'
    ),
    // Macedonian
    'mk' => array(
      'Ж' => 'Zh', 'ж' => 'zh', 'Ц' => 'C', 'ц' => 'c', 'Џ' => 'Dzh', 'џ' => 'dzh', 'Х' => 'H', 'х' => 'h'
    ),
    // Kazakh
    'kk' => array(
      'Х' => 'H', 'х' => 'h', 'Ғ' => 'G', 'ғ' => 'g', 'Ң' => 'N', 'ң' => 'n'
    ),
    // Kyrgyz
    'ky' => array(
      'Ж' => 'J', 'ж' => 'j'
    ),
    // Mongolian
    'mn' => array(
      'Ж' => 'J', 'ж' => 'j'
    ),
    // Uzbek
    'uz' => array(
      'Х' => 'X', 'х' => 'x', 'Ў' => 'O', 'ў' => 'o', 'Ғ' => 'G', 'ғ' => 'g', 'Ж' => 'J', 'ж' => 'j'
    ),
    // Bashkir
    'ba' => array(
      'Ҫ' => 'Th', 'ҫ' => 'th'
    )
  );
  static $letters = array(
    // Latin letters with accents and other Latin letters (all European, Vietnamese, African, ... languages)
    'ª' => 'a', 'µ' => 'u', 'º' => 'o', 'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A',
    'Å' => 'A', 'Æ' => 'Ae', 'Ç' => 'C', 'È' => 'E', 'É' => 'E', 'Ê' => 'E', 'Ë' => 'E', 'Ì' => 'I',
    'Í' => 'I', 'Î' => 'I', 'Ï' => 'I', 'Ð' => 'D', 'Ñ' => 'N', 'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O',
    'Õ' => 'O', 'Ö' => 'O', 'Ø' => 'O', 'Ù' => 'U', 'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U', 'Ý' => 'Y',
    'Þ' => 'Th', 'ß' => 'ss', 'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a',
    'æ' => 'ae', 'ç' => 'c', 'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i',
    'î' => 'i', 'ï' => 'i', 'ð' => 'd', 'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o',
    'ö' => 'o', 'ø' => 'o', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ý' => 'y', 'þ' => 'th',
    'ÿ' => 'y', 'Ā' => 'A', 'ā' => 'a', 'Ă' => 'A', 'ă' => 'a', 'Ą' => 'A', 'ą' => 'a', 'Ć' => 'C',
    'ć' => 'c', 'Ĉ' => 'C', 'ĉ' => 'c', 'Ċ' => 'C', 'ċ' => 'c', 'Č' => 'C', 'č' => 'c', 'Ď' => 'D',
    'ď' => 'd', 'Đ' => 'D', 'đ' => 'd', 'Ē' => 'E', 'ē' => 'e', 'Ĕ' => 'E', 'ĕ' => 'e', 'Ė' => 'E',
    'ė' => 'e', 'Ę' => 'E', 'ę' => 'e', 'Ě' => 'E', 'ě' => 'e', 'Ĝ' => 'G', 'ĝ' => 'g', 'Ğ' => 'G',
    'ğ' => 'g', 'Ġ' => 'G', 'ġ' => 'g', 'Ģ' => 'G', 'ģ' => 'g', 'Ĥ' => 'H', 'ĥ' => 'h', 'Ħ' => 'H',
    'ħ' => 'h', 'Ĩ' => 'I', 'ĩ' => 'i', 'Ī' => 'I', 'ī' => 'i', 'Ĭ' => 'I', 'ĭ' => 'i', 'Į' => 'I',
    'į' => 'i', 'İ' => 'I', 'ı' => 'i', 'Ĳ' => 'Ij', 'ĳ' => 'ij', 'Ĵ' => 'J', 'ĵ' => 'j', 'Ķ' => 'K',
    'ķ' => 'k', 'ĸ' => 'q', 'Ĺ' => 'L', 'ĺ' => 'l', 'Ļ' => 'L', 'ļ' => 'l', 'Ľ' => 'L', 'ľ' => 'l',
    'Ŀ' => 'L', 'ŀ' => 'l', 'Ł' => 'L', 'ł' => 'l', 'Ń' => 'N', 'ń' => 'n', 'Ņ' => 'N', 'ņ' => 'n',
    'Ň' => 'N', 'ň' => 'n', 'ŉ' => 'n', 'Ŋ' => 'N', 'ŋ' => 'n', 'Ō' => 'O', 'ō' => 'o', 'Ŏ' => 'O',
    'ŏ' => 'o', 'Ő' => 'O', 'ő' => 'o', 'Œ' => 'Oe', 'œ' => 'oe', 'Ŕ' => 'R', 'ŕ' => 'r', 'Ŗ' => 'R',
    'ŗ' => 'r', 'Ř' => 'R', 'ř' => 'r', 'Ś' => 'S', 'ś' => 's', 'Ŝ' => 'S', 'ŝ' => 's', 'Ş' => 'S',
    'ş' => 's', 'Š' => 'S', 'š' => 's', 'Ţ' => 'T', 'ţ' => 't', 'Ť' => 'T', 'ť' => 't', 'Ŧ' => 'T',
    'ŧ' => 't', 'Ũ' => 'U', 'ũ' => 'u', 'Ū' => 'U', 'ū' => 'u', 'Ŭ' => 'U', 'ŭ' => 'u', 'Ů' => 'U',
    'ů' => 'u', 'Ű' => 'U', 'ű' => 'u', 'Ų' => 'U', 'ų' => 'u', 'Ŵ' => 'W', 'ŵ' => 'w', 'Ŷ' => 'Y',
    'ŷ' => 'y', 'Ÿ' => 'Y', 'Ź' => 'Z', 'ź' => 'z', 'Ż' => 'Z', 'ż' => 'z', 'Ž' => 'Z', 'ž' => 'z',
    'ſ' => 's', 'ƀ' => 'b', 'Ɓ' => 'B', 'Ƃ' => 'B', 'ƃ' => 'b', 'Ƅ' => '', 'ƅ' => '', 'Ɔ' => 'O',
    'Ƈ' => 'C', 'ƈ' => 'c', 'Ɖ' => 'D', 'Ɗ' => 'D', 'Ƌ' => 'D', 'ƌ' => 'd', 'ƍ' => 'd', 'Ǝ' => 'E',
    'Ə' => 'E', 'Ɛ' => 'E', 'Ƒ' => 'F', 'ƒ' => 'f', 'Ɠ' => 'G', 'Ɣ' => 'G', 'ƕ' => 'hv', 'Ɩ' => 'I',
    'Ɨ' => 'I', 'Ƙ' => 'K', 'ƙ' => 'k', 'ƚ' => 'l', 'ƛ' => 'l', 'Ɯ' => 'M', 'Ɲ' => 'N', 'ƞ' => 'n',
    'Ɵ' => 'O', 'Ơ' => 'O', 'ơ' => 'o', 'Ƣ' => 'Oi', 'ƣ' => 'oi', 'Ƥ' => 'P', 'ƥ' => 'p', 'Ʀ' => 'R',
    'Ƨ' => '', 'ƨ' => '', 'Ʃ' => 'Sh', 'ƪ' => 'sh', 'ƫ' => 't', 'Ƭ' => 'T', 'ƭ' => 't', 'Ʈ' => 'T',
    'Ư' => 'U', 'ư' => 'u', 'Ʊ' => 'U', 'Ʋ' => 'V', 'Ƴ' => 'Y', 'ƴ' => 'y', 'Ƶ' => 'Z', 'ƶ' => 'z',
    'Ʒ' => 'Z', 'Ƹ' => 'Z', 'ƹ' => 'z', 'ƺ' => 'z', 'ƻ' => '', 'Ƽ' => '', 'ƽ' => '', 'ƾ' => '',
    'ƿ' => 'w', 'ǀ' => 'c', 'ǁ' => 'x', 'ǂ' => 'c', 'ǃ' => 'q', 'Ǆ' => 'Dz', 'ǅ' => 'Dz', 'ǆ' => 'dz',
    'Ǉ' => 'Lj', 'ǈ' => 'Lj', 'ǉ' => 'lj', 'Ǌ' => 'Nj', 'ǋ' => 'Nj', 'ǌ' => 'nj', 'Ǎ' => 'A', 'ǎ' => 'a',
    'Ǐ' => 'I', 'ǐ' => 'i', 'Ǒ' => 'O', 'ǒ' => 'o', 'Ǔ' => 'U', 'ǔ' => 'u', 'Ǖ' => 'U', 'ǖ' => 'u',
    'Ǘ' => 'U', 'ǘ' => 'u', 'Ǚ' => 'U', 'ǚ' => 'u', 'Ǜ' => 'U', 'ǜ' => 'u', 'ǝ' => 'e', 'Ǟ' => 'A',
    'ǟ' => 'a', 'Ǡ' => 'A', 'ǡ' => 'a', 'Ǣ' => 'Ae', 'ǣ' => 'ae', 'Ǥ' => 'G', 'ǥ' => 'g', 'Ǧ' => 'G',
    'ǧ' => 'g', 'Ǩ' => 'K', 'ǩ' => 'k', 'Ǫ' => 'O', 'ǫ' => 'o', 'Ǭ' => 'O', 'ǭ' => 'o', 'Ǯ' => 'Z',
    'ǯ' => 'z', 'ǰ' => 'j', 'Ǳ' => 'Dz', 'ǲ' => 'Dz', 'ǳ' => 'dz', 'Ǵ' => 'G', 'ǵ' => 'g', 'Ƕ' => 'Hw',
    'Ƿ' => 'W', 'Ǹ' => 'N', 'ǹ' => 'n', 'Ǻ' => 'A', 'ǻ' => 'a', 'Ǽ' => 'Ae', 'ǽ' => 'ae', 'Ǿ' => 'O',
    'ǿ' => 'o', 'Ȁ' => 'A', 'ȁ' => 'a', 'Ȃ' => 'A', 'ȃ' => 'a', 'Ȅ' => 'E', 'ȅ' => 'e', 'Ȇ' => 'E',
    'ȇ' => 'e', 'Ȉ' => 'I', 'ȉ' => 'i', 'Ȋ' => 'I', 'ȋ' => 'i', 'Ȍ' => 'O', 'ȍ' => 'o', 'Ȏ' => 'O',
    'ȏ' => 'o', 'Ȑ' => 'R', 'ȑ' => 'r', 'Ȓ' => 'R', 'ȓ' => 'r', 'Ȕ' => 'U', 'ȕ' => 'u', 'Ȗ' => 'U',
    'ȗ' => 'u', 'Ș' => 'S', 'ș' => 's', 'Ț' => 'T', 'ț' => 't', 'Ȝ' => 'Y', 'ȝ' => 'y', 'Ȟ' => 'H',
    'ȟ' => 'h', 'Ƞ' => 'N', 'ȡ' => 'd', 'Ȣ' => 'Ou', 'ȣ' => 'ou', 'Ȥ' => 'Z', 'ȥ' => 'z', 'Ȧ' => 'A',
    'ȧ' => 'a', 'Ȩ' => 'E', 'ȩ' => 'e', 'Ȫ' => 'O', 'ȫ' => 'o', 'Ȭ' => 'O', 'ȭ' => 'o', 'Ȯ' => 'O',
    'ȯ' => 'o', 'Ȱ' => 'O', 'ȱ' => 'o', 'Ȳ' => 'Y', 'ȳ' => 'y', 'ȴ' => 'l', 'ȵ' => 'n', 'ȶ' => 't',
    'ȷ' => 'j', 'ȸ' => 'db', 'ȹ' => 'qp', 'Ⱥ' => 'A', 'Ȼ' => 'C', 'ȼ' => 'c', 'Ƚ' => 'L', 'Ⱦ' => 'T',
    'ȿ' => 's', 'ɀ' => 'z', 'Ɂ' => '', 'ɂ' => '', 'Ƀ' => 'B', 'Ʉ' => 'U', 'Ʌ' => 'V', 'Ɇ' => 'E',
    'ɇ' => 'e', 'Ɉ' => 'J', 'ɉ' => 'j', 'Ɋ' => 'Q', 'ɋ' => 'q', 'Ɍ' => 'R', 'ɍ' => 'r', 'Ɏ' => 'Y',
    'ɏ' => 'y', 'ɐ' => 'a', 'ɑ' => 'a', 'ɒ' => 'a', 'ɓ' => 'b', 'ɔ' => 'o', 'ɕ' => 'c', 'ɖ' => 'd',
    'ɗ' => 'd', 'ɘ' => 'e', 'ə' => 'e', 'ɚ' => 'e', 'ɛ' => 'e', 'ɜ' => 'e', 'ɝ' => 'e', 'ɞ' => 'e',
    'ɟ' => 'j', 'ɠ' => 'g', 'ɡ' => 'g', 'ɢ' => 'g', 'ɣ' => 'g', 'ɤ' => 'o', 'ɥ' => 'h', 'ɦ' => 'h',
    'ɧ' => 'h', 'ɨ' => 'i', 'ɩ' => 'i', 'ɪ' => 'i', 'ɫ' => 'l', 'ɬ' => 'l', 'ɭ' => 'l', 'ɮ' => 'l',
    'ɯ' => 'm', 'ɰ' => 'm', 'ɱ' => 'm', 'ɲ' => 'n', 'ɳ' => 'n', 'ɴ' => 'n', 'ɵ' => 'o', 'ɶ' => 'oe',
    'ɷ' => 'o', 'ɸ' => 'f', 'ɹ' => 'r', 'ɺ' => 'r', 'ɻ' => 'r', 'ɼ' => 'r', 'ɽ' => 'r', 'ɾ' => 'r',
    'ɿ' => 'r', 'ʀ' => 'r', 'ʁ' => 'r', 'ʂ' => 's', 'ʃ' => 'sh', 'ʄ' => 'j', 'ʅ' => '', 'ʆ' => 'sh',
    'ʇ' => 't', 'ʈ' => 't', 'ʉ' => 'u', 'ʊ' => 'u', 'ʋ' => 'v', 'ʌ' => 'v', 'ʍ' => 'w', 'ʎ' => 'y',
    'ʏ' => 'y', 'ʐ' => 'z', 'ʑ' => 'z', 'ʒ' => 'z', 'ʓ' => 'z', 'ʔ' => '', 'ʕ' => '', 'ʖ' => '',
    'ʗ' => 'c', 'ʘ' => '', 'ʙ' => 'b', 'ʚ' => 'e', 'ʛ' => 'g', 'ʜ' => 'h', 'ʝ' => 'j', 'ʞ' => 'k',
    'ʟ' => 'l', 'ʠ' => 'q', 'ʡ' => '', 'ʢ' => '', 'ʣ' => 'dz', 'ʤ' => 'dz', 'ʥ' => 'dz', 'ʦ' => 'ts',
    'ʧ' => 'ts', 'ʨ' => 'tc', 'ʩ' => 'fn', 'ʪ' => 'ls', 'ʫ' => 'lz', 'ʬ' => '', 'ʭ' => '', 'ʮ' => 'h',
    'ʯ' => 'h', 'ʰ' => 'h', 'ʱ' => '', 'ʲ' => 'j', 'ʳ' => 'r', 'ʴ' => '', 'ʵ' => '', 'ʶ' => '',
    'ʷ' => 'w', 'ʸ' => 'y', 'ʹ' => '', 'ʺ' => '', 'ʻ' => '', 'ʼ' => '', 'ʽ' => '', 'ʾ' => '',
    'ʿ' => '', 'ˀ' => '', 'ˁ' => '', 'ˆ' => '', 'ˇ' => '', 'ˈ' => '', 'ˉ' => '', 'ˊ' => '',
    'ˋ' => '', 'ˌ' => '', 'ˍ' => '', 'ˎ' => '', 'ˏ' => '', 'ː' => '', 'ˑ' => '', 'ˠ' => '',
    'ˡ' => 'l', 'ˢ' => 's', 'ˣ' => 'x', 'ˤ' => '', 'ˬ' => '', 'ˮ' => '', 'ᴀ' => 'a', 'ᴁ' => 'ae',
    'ᴂ' => 'ae', 'ᴃ' => 'b', 'ᴄ' => 'c', 'ᴅ' => 'd', 'ᴆ' => 'd', 'ᴇ' => 'e', 'ᴈ' => 'e', 'ᴉ' => 'i',
    'ᴊ' => 'j', 'ᴋ' => 'k', 'ᴌ' => 'l', 'ᴍ' => 'm', 'ᴎ' => 'n', 'ᴏ' => 'o', 'ᴐ' => 'o', 'ᴑ' => 'o',
    'ᴒ' => 'o', 'ᴓ' => 'o', 'ᴔ' => 'oe', 'ᴕ' => 'ou', 'ᴘ' => 'p', 'ᴙ' => 'r', 'ᴚ' => 'r', 'ᴛ' => 't',
    'ᴜ' => 'u', 'ᴝ' => 'u', 'ᴟ' => 'm', 'ᴠ' => 'v', 'ᴡ' => 'w', 'ᴢ' => 'z', 'ᴣ' => 'z', 'ᴥ' => '',
    'ᵫ' => 'ue', 'ᵬ' => 'b', 'ᵭ' => 'd', 'ᵮ' => 'f', 'ᵯ' => 'm', 'ᵰ' => 'n', 'ᵱ' => 'p', 'ᵲ' => 'r',
    'ᵳ' => 'r', 'ᵴ' => 's', 'ᵵ' => 't', 'ᵶ' => 'z', 'ᵷ' => 'g', 'ᵹ' => 'g', 'ᵺ' => 'th', 'ᵻ' => 'i',
    'ᵼ' => 'i', 'ᵽ' => 'p', 'ᵾ' => 'u', 'ᵿ' => 'u', 'Ḁ' => 'A', 'ḁ' => 'a', 'Ḃ' => 'B', 'ḃ' => 'b',
    'Ḅ' => 'B', 'ḅ' => 'b', 'Ḇ' => 'B', 'ḇ' => 'b', 'Ḉ' => 'C', 'ḉ' => 'c', 'Ḋ' => 'D', 'ḋ' => 'd',
    'Ḍ' => 'D', 'ḍ' => 'd', 'Ḏ' => 'D', 'ḏ' => 'd', 'Ḑ' => 'D', 'ḑ' => 'd', 'Ḓ' => 'D', 'ḓ' => 'd',
    'Ḕ' => 'E', 'ḕ' => 'e', 'Ḗ' => 'E', 'ḗ' => 'e', 'Ḙ' => 'E', 'ḙ' => 'e', 'Ḛ' => 'E', 'ḛ' => 'e',
    'Ḝ' => 'E', 'ḝ' => 'e', 'Ḟ' => 'F', 'ḟ' => 'f', 'Ḡ' => 'G', 'ḡ' => 'g', 'Ḣ' => 'H', 'ḣ' => 'h',
    'Ḥ' => 'H', 'ḥ' => 'h', 'Ḧ' => 'H', 'ḧ' => 'h', 'Ḩ' => 'H', 'ḩ' => 'h', 'Ḫ' => 'H', 'ḫ' => 'h',
    'Ḭ' => 'I', 'ḭ' => 'i', 'Ḯ' => 'I', 'ḯ' => 'i', 'Ḱ' => 'K', 'ḱ' => 'k', 'Ḳ' => 'K', 'ḳ' => 'k',
    'Ḵ' => 'K', 'ḵ' => 'k', 'Ḷ' => 'L', 'ḷ' => 'l', 'Ḹ' => 'L', 'ḹ' => 'l', 'Ḻ' => 'L', 'ḻ' => 'l',
    'Ḽ' => 'L', 'ḽ' => 'l', 'Ḿ' => 'M', 'ḿ' => 'm', 'Ṁ' => 'M', 'ṁ' => 'm', 'Ṃ' => 'M', 'ṃ' => 'm',
    'Ṅ' => 'N', 'ṅ' => 'n', 'Ṇ' => 'N', 'ṇ' => 'n', 'Ṉ' => 'N', 'ṉ' => 'n', 'Ṋ' => 'N', 'ṋ' => 'n',
    'Ṍ' => 'O', 'ṍ' => 'o', 'Ṏ' => 'O', 'ṏ' => 'o', 'Ṑ' => 'O', 'ṑ' => 'o', 'Ṓ' => 'O', 'ṓ' => 'o',
    'Ṕ' => 'P', 'ṕ' => 'p', 'Ṗ' => 'P', 'ṗ' => 'p', 'Ṙ' => 'R', 'ṙ' => 'r', 'Ṛ' => 'R', 'ṛ' => 'r',
    'Ṝ' => 'R', 'ṝ' => 'r', 'Ṟ' => 'R', 'ṟ' => 'r', 'Ṡ' => 'S', 'ṡ' => 's', 'Ṣ' => 'S', 'ṣ' => 's',
    'Ṥ' => 'S', 'ṥ' => 's', 'Ṧ' => 'S', 'ṧ' => 's', 'Ṩ' => 'S', 'ṩ' => 's', 'Ṫ' => 'T', 'ṫ' => 't',
    'Ṭ' => 'T', 'ṭ' => 't', 'Ṯ' => 'T', 'ṯ' => 't', 'Ṱ' => 'T', 'ṱ' => 't', 'Ṳ' => 'U', 'ṳ' => 'u',
    'Ṵ' => 'U', 'ṵ' => 'u', 'Ṷ' => 'U', 'ṷ' => 'u', 'Ṹ' => 'U', 'ṹ' => 'u', 'Ṻ' => 'U', 'ṻ' => 'u',
    'Ṽ' => 'V', 'ṽ' => 'v', 'Ṿ' => 'V', 'ṿ' => 'v', 'Ẁ' => 'W', 'ẁ' => 'w', 'Ẃ' => 'W', 'ẃ' => 'w',
    'Ẅ' => 'W', 'ẅ' => 'w', 'Ẇ' => 'W', 'ẇ' => 'w', 'Ẉ' => 'W', 'ẉ' => 'w', 'Ẋ' => 'X', 'ẋ' => 'x',
    'Ẍ' => 'X', 'ẍ' => 'x', 'Ẏ' => 'Y', 'ẏ' => 'y', 'Ẑ' => 'Z', 'ẑ' => 'z', 'Ẓ' => 'Z', 'ẓ' => 'z',
    'Ẕ' => 'Z', 'ẕ' => 'z', 'ẖ' => 'h', 'ẗ' => 't', 'ẘ' => 'w', 'ẙ' => 'y', 'ẚ' => 'a', 'ẛ' => 's',
    'ẜ' => 's', 'ẝ' => 's', 'ẞ' => 'Ss', 'ẟ' => 'd', 'Ạ' => 'A', 'ạ' => 'a', 'Ả' => 'A', 'ả' => 'a',
    'Ấ' => 'A', 'ấ' => 'a', 'Ầ' => 'A', 'ầ' => 'a', 'Ẩ' => 'A', 'ẩ' => 'a', 'Ẫ' => 'A', 'ẫ' => 'a',
    'Ậ' => 'A', 'ậ' => 'a', 'Ắ' => 'A', 'ắ' => 'a', 'Ằ' => 'A', 'ằ' => 'a', 'Ẳ' => 'A', 'ẳ' => 'a',
    'Ẵ' => 'A', 'ẵ' => 'a', 'Ặ' => 'A', 'ặ' => 'a', 'Ẹ' => 'E', 'ẹ' => 'e', 'Ẻ' => 'E', 'ẻ' => 'e',
    'Ẽ' => 'E', 'ẽ' => 'e', 'Ế' => 'E', 'ế' => 'e', 'Ề' => 'E', 'ề' => 'e', 'Ể' => 'E', 'ể' => 'e',
    'Ễ' => 'E', 'ễ' => 'e', 'Ệ' => 'E', 'ệ' => 'e', 'Ỉ' => 'I', 'ỉ' => 'i', 'Ị' => 'I', 'ị' => 'i',
    'Ọ' => 'O', 'ọ' => 'o', 'Ỏ' => 'O', 'ỏ' => 'o', 'Ố' => 'O', 'ố' => 'o', 'Ồ' => 'O', 'ồ' => 'o',
    'Ổ' => 'O', 'ổ' => 'o', 'Ỗ' => 'O', 'ỗ' => 'o', 'Ộ' => 'O', 'ộ' => 'o', 'Ớ' => 'O', 'ớ' => 'o',
    'Ờ' => 'O', 'ờ' => 'o', 'Ở' => 'O', 'ở' => 'o', 'Ỡ' => 'O', 'ỡ' => 'o', 'Ợ' => 'O', 'ợ' => 'o',
    'Ụ' => 'U', 'ụ' => 'u', 'Ủ' => 'U', 'ủ' => 'u', 'Ứ' => 'U', 'ứ' => 'u', 'Ừ' => 'U', 'ừ' => 'u',
    'Ử' => 'U', 'ử' => 'u', 'Ữ' => 'U', 'ữ' => 'u', 'Ự' => 'U', 'ự' => 'u', 'Ỳ' => 'Y', 'ỳ' => 'y',
    'Ỵ' => 'Y', 'ỵ' => 'y', 'Ỷ' => 'Y', 'ỷ' => 'y', 'Ỹ' => 'Y', 'ỹ' => 'y', 'Ỻ' => 'Ll', 'ỻ' => 'll',
    'Ỽ' => 'V', 'ỽ' => 'v', 'Ỿ' => 'Y', 'ỿ' => 'y', 'Ⱡ' => 'L', 'ⱡ' => 'l', 'Ɫ' => 'L', 'Ᵽ' => 'P',
    'Ɽ' => 'R', 'ⱥ' => 'a', 'ⱦ' => 't', 'Ⱨ' => 'H', 'ⱨ' => 'h', 'Ⱪ' => 'K', 'ⱪ' => 'k', 'Ⱬ' => 'Z',
    'ⱬ' => 'z', 'Ɑ' => 'A', 'Ɱ' => 'M', 'Ɐ' => 'A', 'Ɒ' => 'A', 'ⱱ' => 'v', 'Ⱳ' => 'W', 'ⱳ' => 'w',
    'ⱴ' => 'v', 'ⱸ' => 'e', 'ⱹ' => 'r', 'ⱺ' => 'o', 'ⱻ' => 'e', 'Ȿ' => 'S', 'Ɀ' => 'Z', 'Ꜣ' => 'A',
    'ꜣ' => 'a', 'Ꜥ' => '', 'ꜥ' => '', 'Ꜧ' => 'H', 'ꜧ' => 'h', 'Ꜩ' => 'Tz', 'ꜩ' => 'tz', 'Ꜫ' => '',
    'ꜫ' => '', 'Ꜭ' => '', 'ꜭ' => '', 'Ꜯ' => '', 'ꜯ' => '', 'ꜰ' => 'f', 'ꜱ' => 's', 'Ꜳ' => 'Aa',
    'ꜳ' => 'aa', 'Ꜵ' => 'Ao', 'ꜵ' => 'ao', 'Ꜷ' => 'Au', 'ꜷ' => 'au', 'Ꜹ' => 'Av', 'ꜹ' => 'av', 'Ꜻ' => 'Av',
    'ꜻ' => 'av', 'Ꜽ' => 'Ay', 'ꜽ' => 'ay', 'Ꜿ' => 'C', 'ꜿ' => 'c', 'Ꝁ' => 'K', 'ꝁ' => 'k', 'Ꝃ' => 'K',
    'ꝃ' => 'k', 'Ꝅ' => 'K', 'ꝅ' => 'k', 'Ꝇ' => 'L', 'ꝇ' => 'l', 'Ꝉ' => 'L', 'ꝉ' => 'l', 'Ꝋ' => 'O',
    'ꝋ' => 'o', 'Ꝍ' => 'O', 'ꝍ' => 'o', 'Ꝏ' => 'Oo', 'ꝏ' => 'oo', 'Ꝑ' => 'P', 'ꝑ' => 'p', 'Ꝓ' => 'P',
    'ꝓ' => 'p', 'Ꝕ' => 'P', 'ꝕ' => 'p', 'Ꝗ' => 'Q', 'ꝗ' => 'q', 'Ꝙ' => 'Q', 'ꝙ' => 'q', 'Ꝛ' => 'R',
    'ꝛ' => 'r', 'Ꝝ' => 'R', 'ꝝ' => 'r', 'Ꝟ' => 'V', 'ꝟ' => 'v', 'Ꝡ' => 'Vy', 'ꝡ' => 'vy', 'Ꝣ' => 'Z',
    'ꝣ' => 'z', 'Ꝥ' => 'Th', 'ꝥ' => 'th', 'Ꝧ' => 'Th', 'ꝧ' => 'th', 'Ꝩ' => 'V', 'ꝩ' => 'v', 'Ꝫ' => 'Et',
    'ꝫ' => 'et', 'Ꝭ' => 'Is', 'ꝭ' => 'is', 'Ꝯ' => 'Con', 'ꝯ' => 'con', 'ꝱ' => 'd', 'ꝲ' => 'l', 'ꝳ' => 'm',
    'ꝴ' => 'n', 'ꝵ' => 'r', 'ꝶ' => 'r', 'ꝷ' => 't', 'ꝸ' => 'um', 'Ꝺ' => 'D', 'ꝺ' => 'd', 'Ꝼ' => 'F',
    'ꝼ' => 'f', 'Ᵹ' => 'G', 'Ꝿ' => 'G', 'ꝿ' => 'g', 'Ꞁ' => 'L', 'ꞁ' => 'l', 'Ꞃ' => 'R', 'ꞃ' => 'r',
    'Ꞅ' => 'S', 'ꞅ' => 's', 'Ꞇ' => 'T', 'ꞇ' => 't', 'Ꞌ' => '', 'ꞌ' => '', 'Ɥ' => 'H', 'ꞎ' => 'l',
    'Ꞑ' => 'N', 'ꞑ' => 'n', 'Ꞓ' => 'C', 'ꞓ' => 'c', 'ꞔ' => 'c', 'ꞕ' => 'h', 'Ꞗ' => 'B', 'ꞗ' => 'b',
    'Ꞙ' => 'F', 'ꞙ' => 'f', 'Ꞡ' => 'G', 'ꞡ' => 'g', 'Ꞣ' => 'K', 'ꞣ' => 'k', 'Ꞥ' => 'N', 'ꞥ' => 'n',
    'Ꞧ' => 'R', 'ꞧ' => 'r', 'Ꞩ' => 'S', 'ꞩ' => 's', 'Ɦ' => 'H', 'Ɜ' => 'E', 'Ɡ' => 'G', 'Ɬ' => 'L',
    'Ɪ' => 'I', 'ꞯ' => 'q', 'Ʞ' => 'K', 'Ʇ' => 'T', 'Ʝ' => 'J', 'Ꭓ' => 'X', 'Ꞵ' => 'B', 'ꞵ' => 'b',
    'Ꞷ' => 'O', 'ꞷ' => 'o', 'Ꞹ' => 'U', 'ꞹ' => 'u', 'Ꞻ' => '', 'ꞻ' => '', 'Ꞽ' => '', 'ꞽ' => '',
    'Ꞿ' => '', 'ꞿ' => '', 'Ꞔ' => 'C', 'Ʂ' => 'S', 'Ᶎ' => 'Z', 'Ꟈ' => 'D', 'ꟈ' => 'd', 'Ꟊ' => 'S',
    'ꟊ' => 's', 'Ꟑ' => 'G', 'ꟑ' => 'g', 'ꟓ' => 'th', 'ꟕ' => 'w', 'ꟺ' => 'm', 'ꬰ' => 'a', 'ꬱ' => 'a',
    'ꬲ' => 'e', 'ꬳ' => 'e', 'ꬴ' => 'e', 'ꬵ' => 'f', 'ꬶ' => 'g', 'ꬷ' => 'l', 'ꬸ' => 'l', 'ꬹ' => 'l',
    'ꬺ' => 'm', 'ꬻ' => 'n', 'ꬼ' => 'ng', 'ꬽ' => 'o', 'ꬾ' => 'o', 'ꬿ' => 'o', 'ꭀ' => 'oe', 'ꭁ' => 'oe',
    'ꭂ' => 'oe', 'ꭃ' => 'o', 'ꭄ' => 'o', 'ꭆ' => 'r', 'ꭇ' => 'r', 'ꭈ' => 'r', 'ꭉ' => 'r', 'ꭊ' => 'r',
    'ꭋ' => 'r', 'ꭌ' => 'r', 'ꭎ' => 'u', 'ꭏ' => 'u', 'ꭒ' => 'u', 'ꭓ' => 'x', 'ꭔ' => 'x', 'ꭕ' => 'x',
    'ꭖ' => 'x', 'ꭗ' => 'x', 'ꭘ' => 'x', 'ꭙ' => 'x', 'ꭚ' => 'y', 'ꭢ' => 'oe', 'ꭤ' => 'a', 'ꭦ' => 'dz',
    'ꭧ' => 'ts', 'ꭨ' => 'r', 'ﬀ' => 'ff', 'ﬁ' => 'fi', 'ﬂ' => 'fl', 'ﬃ' => 'ffi', 'ﬄ' => 'ffl', 'ﬅ' => 'st',
    'ﬆ' => 'st',
    // fullwidth Latin letters and digits (Chinese, Japanese and Korean keyboards)
    '０' => '0', '１' => '1', '２' => '2', '３' => '3', '４' => '4', '５' => '5', '６' => '6', '７' => '7',
    '８' => '8', '９' => '9', 'Ａ' => 'A', 'Ｂ' => 'B', 'Ｃ' => 'C', 'Ｄ' => 'D', 'Ｅ' => 'E', 'Ｆ' => 'F',
    'Ｇ' => 'G', 'Ｈ' => 'H', 'Ｉ' => 'I', 'Ｊ' => 'J', 'Ｋ' => 'K', 'Ｌ' => 'L', 'Ｍ' => 'M', 'Ｎ' => 'N',
    'Ｏ' => 'O', 'Ｐ' => 'P', 'Ｑ' => 'Q', 'Ｒ' => 'R', 'Ｓ' => 'S', 'Ｔ' => 'T', 'Ｕ' => 'U', 'Ｖ' => 'V',
    'Ｗ' => 'W', 'Ｘ' => 'X', 'Ｙ' => 'Y', 'Ｚ' => 'Z', 'ａ' => 'a', 'ｂ' => 'b', 'ｃ' => 'c', 'ｄ' => 'd',
    'ｅ' => 'e', 'ｆ' => 'f', 'ｇ' => 'g', 'ｈ' => 'h', 'ｉ' => 'i', 'ｊ' => 'j', 'ｋ' => 'k', 'ｌ' => 'l',
    'ｍ' => 'm', 'ｎ' => 'n', 'ｏ' => 'o', 'ｐ' => 'p', 'ｑ' => 'q', 'ｒ' => 'r', 'ｓ' => 's', 'ｔ' => 't',
    'ｕ' => 'u', 'ｖ' => 'v', 'ｗ' => 'w', 'ｘ' => 'x', 'ｙ' => 'y', 'ｚ' => 'z',
    // Cyrillic (Russian, Ukrainian, Belarusian, Bulgarian, Serbian, Macedonian, Kazakh, Kyrgyz, Tajik, Tatar, Mongolian ...)
    'Ѐ' => 'E', 'Ё' => 'Yo', 'Ђ' => 'Dj', 'Ѓ' => 'Gj', 'Є' => 'Ye', 'Ѕ' => 'Dz', 'І' => 'I', 'Ї' => 'Yi',
    'Ј' => 'J', 'Љ' => 'Lj', 'Њ' => 'Nj', 'Ћ' => 'C', 'Ќ' => 'Kj', 'Ѝ' => 'I', 'Ў' => 'U', 'Џ' => 'Dz',
    'А' => 'A', 'Б' => 'B', 'В' => 'V', 'Г' => 'G', 'Д' => 'D', 'Е' => 'E', 'Ж' => 'Zh', 'З' => 'Z',
    'И' => 'I', 'Й' => 'Y', 'К' => 'K', 'Л' => 'L', 'М' => 'M', 'Н' => 'N', 'О' => 'O', 'П' => 'P',
    'Р' => 'R', 'С' => 'S', 'Т' => 'T', 'У' => 'U', 'Ф' => 'F', 'Х' => 'Kh', 'Ц' => 'Ts', 'Ч' => 'Ch',
    'Ш' => 'Sh', 'Щ' => 'Shch', 'Ъ' => '', 'Ы' => 'Y', 'Ь' => '', 'Э' => 'E', 'Ю' => 'Yu', 'Я' => 'Ya',
    'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ж' => 'zh', 'з' => 'z',
    'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o', 'п' => 'p',
    'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'kh', 'ц' => 'ts', 'ч' => 'ch',
    'ш' => 'sh', 'щ' => 'shch', 'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
    'ѐ' => 'e', 'ё' => 'yo', 'ђ' => 'dj', 'ѓ' => 'gj', 'є' => 'ye', 'ѕ' => 'dz', 'і' => 'i', 'ї' => 'yi',
    'ј' => 'j', 'љ' => 'lj', 'њ' => 'nj', 'ћ' => 'c', 'ќ' => 'kj', 'ѝ' => 'i', 'ў' => 'u', 'џ' => 'dz',
    'Ѡ' => 'O', 'ѡ' => 'o', 'Ѣ' => 'E', 'ѣ' => 'e', 'Ѥ' => 'Ye', 'ѥ' => 'ye', 'Ѧ' => 'Ya', 'ѧ' => 'ya',
    'Ѩ' => 'Ya', 'ѩ' => 'ya', 'Ѫ' => 'U', 'ѫ' => 'u', 'Ѭ' => 'Yu', 'ѭ' => 'yu', 'Ѯ' => 'Ks', 'ѯ' => 'ks',
    'Ѱ' => 'Ps', 'ѱ' => 'ps', 'Ѳ' => 'F', 'ѳ' => 'f', 'Ѵ' => 'I', 'ѵ' => 'i', 'Ѷ' => 'I', 'ѷ' => 'i',
    'Ѹ' => 'U', 'ѹ' => 'u', 'Ѻ' => 'O', 'ѻ' => 'o', 'Ѽ' => 'O', 'ѽ' => 'o', 'Ѿ' => 'Ot', 'ѿ' => 'ot',
    'Ҁ' => 'Q', 'ҁ' => 'q', 'Ҋ' => 'I', 'ҋ' => 'i', 'Ҍ' => '', 'ҍ' => '', 'Ҏ' => 'R', 'ҏ' => 'r',
    'Ґ' => 'G', 'ґ' => 'g', 'Ғ' => 'Gh', 'ғ' => 'gh', 'Ҕ' => 'Gh', 'ҕ' => 'gh', 'Җ' => 'Zh', 'җ' => 'zh',
    'Ҙ' => 'Dh', 'ҙ' => 'dh', 'Қ' => 'Q', 'қ' => 'q', 'Ҝ' => 'K', 'ҝ' => 'k', 'Ҟ' => 'K', 'ҟ' => 'k',
    'Ҡ' => 'Q', 'ҡ' => 'q', 'Ң' => 'Ng', 'ң' => 'ng', 'Ҥ' => 'Ng', 'ҥ' => 'ng', 'Ҧ' => 'Ph', 'ҧ' => 'ph',
    'Ҩ' => 'O', 'ҩ' => 'o', 'Ҫ' => 'S', 'ҫ' => 's', 'Ҭ' => 'T', 'ҭ' => 't', 'Ү' => 'U', 'ү' => 'u',
    'Ұ' => 'U', 'ұ' => 'u', 'Ҳ' => 'H', 'ҳ' => 'h', 'Ҵ' => 'Tc', 'ҵ' => 'tc', 'Ҷ' => 'J', 'ҷ' => 'j',
    'Ҹ' => 'Ch', 'ҹ' => 'ch', 'Һ' => 'H', 'һ' => 'h', 'Ҽ' => 'Ch', 'ҽ' => 'ch', 'Ҿ' => 'Ch', 'ҿ' => 'ch',
    'Ӏ' => '', 'Ӂ' => 'Z', 'ӂ' => 'z', 'Ӄ' => 'Q', 'ӄ' => 'q', 'Ӆ' => 'L', 'ӆ' => 'l', 'Ӈ' => 'Ng',
    'ӈ' => 'ng', 'Ӊ' => 'N', 'ӊ' => 'n', 'Ӌ' => 'Ch', 'ӌ' => 'ch', 'Ӎ' => 'M', 'ӎ' => 'm', 'ӏ' => '',
    'Ӑ' => 'A', 'ӑ' => 'a', 'Ӓ' => 'A', 'ӓ' => 'a', 'Ӕ' => 'Ae', 'ӕ' => 'ae', 'Ӗ' => 'E', 'ӗ' => 'e',
    'Ә' => 'A', 'ә' => 'a', 'Ӛ' => 'A', 'ӛ' => 'a', 'Ӝ' => 'Zh', 'ӝ' => 'zh', 'Ӟ' => 'Z', 'ӟ' => 'z',
    'Ӡ' => 'Dz', 'ӡ' => 'dz', 'Ӣ' => 'I', 'ӣ' => 'i', 'Ӥ' => 'I', 'ӥ' => 'i', 'Ӧ' => 'O', 'ӧ' => 'o',
    'Ө' => 'O', 'ө' => 'o', 'Ӫ' => 'O', 'ӫ' => 'o', 'Ӭ' => 'E', 'ӭ' => 'e', 'Ӯ' => 'U', 'ӯ' => 'u',
    'Ӱ' => 'U', 'ӱ' => 'u', 'Ӳ' => 'U', 'ӳ' => 'u', 'Ӵ' => 'Ch', 'ӵ' => 'ch', 'Ӷ' => 'G', 'ӷ' => 'g',
    'Ӹ' => 'Y', 'ӹ' => 'y', 'Ӻ' => 'Gh', 'ӻ' => 'gh', 'Ӽ' => 'H', 'ӽ' => 'h', 'Ӿ' => 'H', 'ӿ' => 'h',
    'Ԁ' => 'D', 'ԁ' => 'd', 'Ԃ' => 'Dj', 'ԃ' => 'dj', 'Ԅ' => 'Zj', 'ԅ' => 'zj', 'Ԇ' => 'Dz', 'ԇ' => 'dz',
    'Ԉ' => 'Lj', 'ԉ' => 'lj', 'Ԋ' => 'Nj', 'ԋ' => 'nj', 'Ԍ' => 'Sj', 'ԍ' => 'sj', 'Ԏ' => 'Tj', 'ԏ' => 'tj',
    'Ԑ' => 'E', 'ԑ' => 'e', 'Ԓ' => 'L', 'ԓ' => 'l', 'Ԕ' => 'Lh', 'ԕ' => 'lh', 'Ԗ' => 'Rh', 'ԗ' => 'rh',
    'Ԙ' => 'Yae', 'ԙ' => 'yae', 'Ԛ' => 'Q', 'ԛ' => 'q', 'Ԝ' => 'W', 'ԝ' => 'w', 'Ԟ' => 'Q', 'ԟ' => 'q',
    'Ԡ' => 'L', 'ԡ' => 'l', 'Ԣ' => 'N', 'ԣ' => 'n', 'Ԥ' => 'P', 'ԥ' => 'p', 'Ԧ' => 'H', 'ԧ' => 'h',
    'Ԩ' => 'N', 'ԩ' => 'n', 'Ԫ' => 'Dzh', 'ԫ' => 'dzh', 'Ԭ' => 'Dch', 'ԭ' => 'dch', 'Ԯ' => 'L', 'ԯ' => 'l',
    // Greek (ELOT 743), including polytonic letters
    'Ͱ' => 'H', 'ͱ' => 'h', 'Ͳ' => 'Ss', 'ͳ' => 'ss', 'Ͷ' => 'W', 'ͷ' => 'w', 'ͺ' => '', 'ͻ' => 's',
    'ͼ' => 's', 'ͽ' => 's', 'Ϳ' => 'J', 'Ά' => 'A', 'Έ' => 'E', 'Ή' => 'I', 'Ί' => 'I', 'Ό' => 'O',
    'Ύ' => 'Y', 'Ώ' => 'O', 'ΐ' => 'i', 'Α' => 'A', 'Β' => 'V', 'Γ' => 'G', 'Δ' => 'D', 'Ε' => 'E',
    'Ζ' => 'Z', 'Η' => 'I', 'Θ' => 'Th', 'Ι' => 'I', 'Κ' => 'K', 'Λ' => 'L', 'Μ' => 'M', 'Ν' => 'N',
    'Ξ' => 'X', 'Ο' => 'O', 'Π' => 'P', 'Ρ' => 'R', 'Σ' => 'S', 'Τ' => 'T', 'Υ' => 'Y', 'Φ' => 'F',
    'Χ' => 'Ch', 'Ψ' => 'Ps', 'Ω' => 'O', 'Ϊ' => 'I', 'Ϋ' => 'Y', 'ά' => 'a', 'έ' => 'e', 'ή' => 'i',
    'ί' => 'i', 'ΰ' => 'y', 'α' => 'a', 'β' => 'v', 'γ' => 'g', 'δ' => 'd', 'ε' => 'e', 'ζ' => 'z',
    'η' => 'i', 'θ' => 'th', 'ι' => 'i', 'κ' => 'k', 'λ' => 'l', 'μ' => 'm', 'ν' => 'n', 'ξ' => 'x',
    'ο' => 'o', 'π' => 'p', 'ρ' => 'r', 'ς' => 's', 'σ' => 's', 'τ' => 't', 'υ' => 'y', 'φ' => 'f',
    'χ' => 'ch', 'ψ' => 'ps', 'ω' => 'o', 'ϊ' => 'i', 'ϋ' => 'y', 'ό' => 'o', 'ύ' => 'y', 'ώ' => 'o',
    'Ϗ' => 'Kai', 'ϐ' => 'v', 'ϑ' => 'th', 'ϒ' => 'Y', 'ϓ' => 'Y', 'ϔ' => 'Y', 'ϕ' => 'f', 'ϖ' => 'p',
    'ϗ' => 'kai', 'Ϙ' => 'Q', 'ϙ' => 'q', 'Ϛ' => 'St', 'ϛ' => 'st', 'Ϝ' => 'W', 'ϝ' => 'w', 'Ϟ' => 'Q',
    'ϟ' => 'q', 'Ϡ' => 'Ss', 'ϡ' => 'ss', 'Ϣ' => 'Sh', 'ϣ' => 'sh', 'Ϥ' => 'F', 'ϥ' => 'f', 'Ϧ' => 'Kh',
    'ϧ' => 'kh', 'Ϩ' => 'H', 'ϩ' => 'h', 'Ϫ' => 'J', 'ϫ' => 'j', 'Ϭ' => 'Ch', 'ϭ' => 'ch', 'Ϯ' => 'Ti',
    'ϯ' => 'ti', 'ϰ' => 'k', 'ϱ' => 'r', 'ϲ' => 's', 'ϳ' => 'j', 'ϴ' => 'Th', 'ϵ' => 'e', 'Ϸ' => 'S',
    'ϸ' => 's', 'Ϲ' => 'S', 'Ϻ' => 'S', 'ϻ' => 's', 'ϼ' => 'r', 'Ͻ' => 'S', 'Ͼ' => 'S', 'Ͽ' => 'S',
    'ἀ' => 'a', 'ἁ' => 'a', 'ἂ' => 'a', 'ἃ' => 'a', 'ἄ' => 'a', 'ἅ' => 'a', 'ἆ' => 'a', 'ἇ' => 'a',
    'Ἀ' => 'A', 'Ἁ' => 'A', 'Ἂ' => 'A', 'Ἃ' => 'A', 'Ἄ' => 'A', 'Ἅ' => 'A', 'Ἆ' => 'A', 'Ἇ' => 'A',
    'ἐ' => 'e', 'ἑ' => 'e', 'ἒ' => 'e', 'ἓ' => 'e', 'ἔ' => 'e', 'ἕ' => 'e', 'Ἐ' => 'E', 'Ἑ' => 'E',
    'Ἒ' => 'E', 'Ἓ' => 'E', 'Ἔ' => 'E', 'Ἕ' => 'E', 'ἠ' => 'i', 'ἡ' => 'i', 'ἢ' => 'i', 'ἣ' => 'i',
    'ἤ' => 'i', 'ἥ' => 'i', 'ἦ' => 'i', 'ἧ' => 'i', 'Ἠ' => 'I', 'Ἡ' => 'I', 'Ἢ' => 'I', 'Ἣ' => 'I',
    'Ἤ' => 'I', 'Ἥ' => 'I', 'Ἦ' => 'I', 'Ἧ' => 'I', 'ἰ' => 'i', 'ἱ' => 'i', 'ἲ' => 'i', 'ἳ' => 'i',
    'ἴ' => 'i', 'ἵ' => 'i', 'ἶ' => 'i', 'ἷ' => 'i', 'Ἰ' => 'I', 'Ἱ' => 'I', 'Ἲ' => 'I', 'Ἳ' => 'I',
    'Ἴ' => 'I', 'Ἵ' => 'I', 'Ἶ' => 'I', 'Ἷ' => 'I', 'ὀ' => 'o', 'ὁ' => 'o', 'ὂ' => 'o', 'ὃ' => 'o',
    'ὄ' => 'o', 'ὅ' => 'o', 'Ὀ' => 'O', 'Ὁ' => 'O', 'Ὂ' => 'O', 'Ὃ' => 'O', 'Ὄ' => 'O', 'Ὅ' => 'O',
    'ὐ' => 'y', 'ὑ' => 'y', 'ὒ' => 'y', 'ὓ' => 'y', 'ὔ' => 'y', 'ὕ' => 'y', 'ὖ' => 'y', 'ὗ' => 'y',
    'Ὑ' => 'Y', 'Ὓ' => 'Y', 'Ὕ' => 'Y', 'Ὗ' => 'Y', 'ὠ' => 'o', 'ὡ' => 'o', 'ὢ' => 'o', 'ὣ' => 'o',
    'ὤ' => 'o', 'ὥ' => 'o', 'ὦ' => 'o', 'ὧ' => 'o', 'Ὠ' => 'O', 'Ὡ' => 'O', 'Ὢ' => 'O', 'Ὣ' => 'O',
    'Ὤ' => 'O', 'Ὥ' => 'O', 'Ὦ' => 'O', 'Ὧ' => 'O', 'ὰ' => 'a', 'ά' => 'a', 'ὲ' => 'e', 'έ' => 'e',
    'ὴ' => 'i', 'ή' => 'i', 'ὶ' => 'i', 'ί' => 'i', 'ὸ' => 'o', 'ό' => 'o', 'ὺ' => 'y', 'ύ' => 'y',
    'ὼ' => 'o', 'ώ' => 'o', 'ᾀ' => 'a', 'ᾁ' => 'a', 'ᾂ' => 'a', 'ᾃ' => 'a', 'ᾄ' => 'a', 'ᾅ' => 'a',
    'ᾆ' => 'a', 'ᾇ' => 'a', 'ᾈ' => 'A', 'ᾉ' => 'A', 'ᾊ' => 'A', 'ᾋ' => 'A', 'ᾌ' => 'A', 'ᾍ' => 'A',
    'ᾎ' => 'A', 'ᾏ' => 'A', 'ᾐ' => 'i', 'ᾑ' => 'i', 'ᾒ' => 'i', 'ᾓ' => 'i', 'ᾔ' => 'i', 'ᾕ' => 'i',
    'ᾖ' => 'i', 'ᾗ' => 'i', 'ᾘ' => 'I', 'ᾙ' => 'I', 'ᾚ' => 'I', 'ᾛ' => 'I', 'ᾜ' => 'I', 'ᾝ' => 'I',
    'ᾞ' => 'I', 'ᾟ' => 'I', 'ᾠ' => 'o', 'ᾡ' => 'o', 'ᾢ' => 'o', 'ᾣ' => 'o', 'ᾤ' => 'o', 'ᾥ' => 'o',
    'ᾦ' => 'o', 'ᾧ' => 'o', 'ᾨ' => 'O', 'ᾩ' => 'O', 'ᾪ' => 'O', 'ᾫ' => 'O', 'ᾬ' => 'O', 'ᾭ' => 'O',
    'ᾮ' => 'O', 'ᾯ' => 'O', 'ᾰ' => 'a', 'ᾱ' => 'a', 'ᾲ' => 'a', 'ᾳ' => 'a', 'ᾴ' => 'a', 'ᾶ' => 'a',
    'ᾷ' => 'a', 'Ᾰ' => 'A', 'Ᾱ' => 'A', 'Ὰ' => 'A', 'Ά' => 'A', 'ᾼ' => 'A', 'ι' => 'i', 'ῂ' => 'i',
    'ῃ' => 'i', 'ῄ' => 'i', 'ῆ' => 'i', 'ῇ' => 'i', 'Ὲ' => 'E', 'Έ' => 'E', 'Ὴ' => 'I', 'Ή' => 'I',
    'ῌ' => 'I', 'ῐ' => 'i', 'ῑ' => 'i', 'ῒ' => 'i', 'ΐ' => 'i', 'ῖ' => 'i', 'ῗ' => 'i', 'Ῐ' => 'I',
    'Ῑ' => 'I', 'Ὶ' => 'I', 'Ί' => 'I', 'ῠ' => 'y', 'ῡ' => 'y', 'ῢ' => 'y', 'ΰ' => 'y', 'ῤ' => 'r',
    'ῥ' => 'r', 'ῦ' => 'y', 'ῧ' => 'y', 'Ῠ' => 'Y', 'Ῡ' => 'Y', 'Ὺ' => 'Y', 'Ύ' => 'Y', 'Ῥ' => 'R',
    'ῲ' => 'o', 'ῳ' => 'o', 'ῴ' => 'o', 'ῶ' => 'o', 'ῷ' => 'o', 'Ὸ' => 'O', 'Ό' => 'O', 'Ὼ' => 'O',
    'Ώ' => 'O', 'ῼ' => 'O',
    // Armenian (BGN/PCGN)
    'Ա' => 'A', 'Բ' => 'B', 'Գ' => 'G', 'Դ' => 'D', 'Ե' => 'E', 'Զ' => 'Z', 'Է' => 'E', 'Ը' => 'Y',
    'Թ' => 'T', 'Ժ' => 'Zh', 'Ի' => 'I', 'Լ' => 'L', 'Խ' => 'Kh', 'Ծ' => 'Ts', 'Կ' => 'K', 'Հ' => 'H',
    'Ձ' => 'Dz', 'Ղ' => 'Gh', 'Ճ' => 'Ch', 'Մ' => 'M', 'Յ' => 'Y', 'Ն' => 'N', 'Շ' => 'Sh', 'Ո' => 'O',
    'Չ' => 'Ch', 'Պ' => 'P', 'Ջ' => 'J', 'Ռ' => 'R', 'Ս' => 'S', 'Վ' => 'V', 'Տ' => 'T', 'Ր' => 'R',
    'Ց' => 'Ts', 'Ւ' => 'V', 'Փ' => 'P', 'Ք' => 'K', 'Օ' => 'O', 'Ֆ' => 'F', 'ՙ' => '', 'ՠ' => 'a',
    'ա' => 'a', 'բ' => 'b', 'գ' => 'g', 'դ' => 'd', 'ե' => 'e', 'զ' => 'z', 'է' => 'e', 'ը' => 'y',
    'թ' => 't', 'ժ' => 'zh', 'ի' => 'i', 'լ' => 'l', 'խ' => 'kh', 'ծ' => 'ts', 'կ' => 'k', 'հ' => 'h',
    'ձ' => 'dz', 'ղ' => 'gh', 'ճ' => 'ch', 'մ' => 'm', 'յ' => 'y', 'ն' => 'n', 'շ' => 'sh', 'ո' => 'o',
    'չ' => 'ch', 'պ' => 'p', 'ջ' => 'j', 'ռ' => 'r', 'ս' => 's', 'վ' => 'v', 'տ' => 't', 'ր' => 'r',
    'ց' => 'ts', 'ւ' => 'v', 'փ' => 'p', 'ք' => 'k', 'օ' => 'o', 'ֆ' => 'f', 'և' => 'ev', 'ֈ' => 'y',
    'ﬓ' => 'mn', 'ﬔ' => 'me', 'ﬕ' => 'mi', 'ﬖ' => 'vn', 'ﬗ' => 'mkh',
    // Georgian (national system, 2002), all four scripts
    'Ⴀ' => 'A', 'Ⴁ' => 'B', 'Ⴂ' => 'G', 'Ⴃ' => 'D', 'Ⴄ' => 'E', 'Ⴅ' => 'V', 'Ⴆ' => 'Z', 'Ⴇ' => 'T',
    'Ⴈ' => 'I', 'Ⴉ' => 'K', 'Ⴊ' => 'L', 'Ⴋ' => 'M', 'Ⴌ' => 'N', 'Ⴍ' => 'O', 'Ⴎ' => 'P', 'Ⴏ' => 'Zh',
    'Ⴐ' => 'R', 'Ⴑ' => 'S', 'Ⴒ' => 'T', 'Ⴓ' => 'U', 'Ⴔ' => 'P', 'Ⴕ' => 'K', 'Ⴖ' => 'Gh', 'Ⴗ' => 'Q',
    'Ⴘ' => 'Sh', 'Ⴙ' => 'Ch', 'Ⴚ' => 'Ts', 'Ⴛ' => 'Dz', 'Ⴜ' => 'Ts', 'Ⴝ' => 'Ch', 'Ⴞ' => 'Kh', 'Ⴟ' => 'J',
    'Ⴠ' => 'H', 'Ⴡ' => 'E', 'Ⴢ' => 'Y', 'Ⴣ' => 'W', 'Ⴤ' => 'Q', 'Ⴥ' => 'O', 'Ⴧ' => 'Y', 'Ⴭ' => 'E',
    'ა' => 'a', 'ბ' => 'b', 'გ' => 'g', 'დ' => 'd', 'ე' => 'e', 'ვ' => 'v', 'ზ' => 'z', 'თ' => 't',
    'ი' => 'i', 'კ' => 'k', 'ლ' => 'l', 'მ' => 'm', 'ნ' => 'n', 'ო' => 'o', 'პ' => 'p', 'ჟ' => 'zh',
    'რ' => 'r', 'ს' => 's', 'ტ' => 't', 'უ' => 'u', 'ფ' => 'p', 'ქ' => 'k', 'ღ' => 'gh', 'ყ' => 'q',
    'შ' => 'sh', 'ჩ' => 'ch', 'ც' => 'ts', 'ძ' => 'dz', 'წ' => 'ts', 'ჭ' => 'ch', 'ხ' => 'kh', 'ჯ' => 'j',
    'ჰ' => 'h', 'ჱ' => 'e', 'ჲ' => 'y', 'ჳ' => 'w', 'ჴ' => 'q', 'ჵ' => 'o', 'ჶ' => 'f', 'ჷ' => 'y',
    'ჸ' => '', 'ჹ' => 'g', 'ჺ' => '', 'ჼ' => 'n', 'ჽ' => 'e', 'ჾ' => '', 'ჿ' => 'w', 'Ა' => 'A',
    'Ბ' => 'B', 'Გ' => 'G', 'Დ' => 'D', 'Ე' => 'E', 'Ვ' => 'V', 'Ზ' => 'Z', 'Თ' => 'T', 'Ი' => 'I',
    'Კ' => 'K', 'Ლ' => 'L', 'Მ' => 'M', 'Ნ' => 'N', 'Ო' => 'O', 'Პ' => 'P', 'Ჟ' => 'Zh', 'Რ' => 'R',
    'Ს' => 'S', 'Ტ' => 'T', 'Უ' => 'U', 'Ფ' => 'P', 'Ქ' => 'K', 'Ღ' => 'Gh', 'Ყ' => 'Q', 'Შ' => 'Sh',
    'Ჩ' => 'Ch', 'Ც' => 'Ts', 'Ძ' => 'Dz', 'Წ' => 'Ts', 'Ჭ' => 'Ch', 'Ხ' => 'Kh', 'Ჯ' => 'J', 'Ჰ' => 'H',
    'Ჱ' => 'E', 'Ჲ' => 'Y', 'Ჳ' => 'W', 'Ჴ' => 'Q', 'Ჵ' => 'O', 'Ჶ' => 'F', 'Ჷ' => 'Y', 'Ჸ' => '',
    'Ჹ' => 'G', 'Ჺ' => '', 'Ჽ' => 'E', 'Ჾ' => '', 'Ჿ' => 'W', 'ⴀ' => 'a', 'ⴁ' => 'b', 'ⴂ' => 'g',
    'ⴃ' => 'd', 'ⴄ' => 'e', 'ⴅ' => 'v', 'ⴆ' => 'z', 'ⴇ' => 't', 'ⴈ' => 'i', 'ⴉ' => 'k', 'ⴊ' => 'l',
    'ⴋ' => 'm', 'ⴌ' => 'n', 'ⴍ' => 'o', 'ⴎ' => 'p', 'ⴏ' => 'zh', 'ⴐ' => 'r', 'ⴑ' => 's', 'ⴒ' => 't',
    'ⴓ' => 'u', 'ⴔ' => 'p', 'ⴕ' => 'k', 'ⴖ' => 'gh', 'ⴗ' => 'q', 'ⴘ' => 'sh', 'ⴙ' => 'ch', 'ⴚ' => 'ts',
    'ⴛ' => 'dz', 'ⴜ' => 'ts', 'ⴝ' => 'ch', 'ⴞ' => 'kh', 'ⴟ' => 'j', 'ⴠ' => 'h', 'ⴡ' => 'e', 'ⴢ' => 'y',
    'ⴣ' => 'w', 'ⴤ' => 'q', 'ⴥ' => 'o', 'ⴧ' => 'y', 'ⴭ' => 'e'
  );

  $code = isset($alias[$lang]) ? $alias[$lang] : $lang;
  $cache[$lang] = isset($rules[$code]) ? array_merge($letters, $rules[$code]) : $letters;

  return $cache[$lang];
}
