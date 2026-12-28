# Osclass – correct links (slugs) in every language

A drop-in replacement for `oc-includes/osclass/formatting.php` in **Osclass 8.4.0 and 8.4.1** (the file is the same in both versions).

It makes the links of listings, categories and pages readable in every language that can be written with Latin letters, and it stops Osclass from gluing words and numbers together.

Made by **Ioan D.** for [tanu.ro](https://tanu.ro), a free classifieds site in Romania, where it runs on the live site.

## Before and after

| Site language | Title | Osclass 8.4.0 / 8.4.1 | With this file |
|---|---|---|---|
| Romanian | Apartament în București, Ștefan cel Mare | `apartament-in-bucure%c8%99ti-%c8%98tefan-cel-mare` | `apartament-in-bucuresti-stefan-cel-mare` |
| Romanian | Anvelope 205/55 R16 | `anvelope-20555-r16` | `anvelope-205-55-r16` |
| Romanian | Spații de închiriat \| 36–210 mp \| Cluj | `spa%c8%9bii-de-inchiriat-36210-mp-cluj` | `spatii-de-inchiriat-36-210-mp-cluj` |
| Romanian | `Apartament &quot;Lux&quot; în Cluj` (saved with HTML entities) | `apartament-quotluxquot-in-cluj` | `apartament-lux-in-cluj` |
| German | Schöne Wohnung, Straße in Düsseldorf | `schone-wohnung-strase-in-dusseldorf` | `schoene-wohnung-strasse-in-duesseldorf` |
| Danish | Lejlighed på Østerbro, Århus | `lejlighed-pa-osterbro-arhus` | `lejlighed-paa-oesterbro-aarhus` |
| Turkish | Kadıköy'de satılık daire, Şişli, 3+1 | `kadikoyde-satilik-daire-sisli-31` | `kadikoyde-satilik-daire-sisli-3-1` |
| Russian | Квартира в Ярославле, Щёлково, Хабаровск | `kvartira-v-jaroslavle-shhjolkovo-habarovsk` | `kvartira-v-yaroslavle-shchyolkovo-khabarovsk` |
| Kazakh | Алматыдағы пәтер, Қарағанды, Өскемен | `almatyda%d2%93y-p%d3%99ter-%d2%9aara%d2%93andy-%d3%a8skemen` | `almatydagy-pater-qaragandy-oskemen` |
| Greek | Ευκαρπία, Αύρα, Μπαλί, Άγγελος, Ταΰγετος | `eykarpia-ayra-mpali-aggelos-ta%ce%b0getos` | `efkarpia-avra-bali-angelos-taygetos` |
| Korean | 서울 아파트 매매 | `%ec%84%9c%ec%9a%b8-%ec%95%84%ed%8c%8c%ed%8a%b8-%eb%a7%a4%eb%a7%a4` | `seoul-apateu-maemae` |

Every link is made as in `osc_item_url()`: `osc_sanitizeString(str_replace(',', '-', $title))`, with the site language set. More examples in [tests/results.txt](tests/results.txt).

## What it fixes

1. Letters of every alphabet that can be written with Latin letters are converted correctly: Latin letters with accents (Romanian ș ț, German, Danish, Norwegian, Icelandic, Vietnamese, Azerbaijani, African languages ...), Cyrillic, Greek (ELOT 743), Armenian, Georgian and Korean.
2. The same letter is written differently in different languages, so the rule of the site language is used: German ä = ae, Swedish ä = a, Danish å = aa, Ukrainian и = y, Bulgarian ъ = a, Serbian ћ = c, Macedonian ѓ = gj, Kazakh қ = q ...
3. Chinese, Japanese, Arabic, Persian, Hebrew, Thai, Indian and the other scripts keep their own letters in the link, exactly as before (they stay readable in browsers and search engines). Fullwidth Latin letters and digits typed on Asian keyboards become normal ones.
4. Characters that separate words or numbers are no longer removed: 205/55 → `205-55`, 3+1 → `3-1`, 36–210 → `36-210`, 10:30 → `10-30`, a|b → `a-b`, 2×3 → `2x3` (Osclass makes `20555`, `31`, `36210`, `1030`, `ab`, `23`).
5. Text saved with HTML entities no longer leaves `amp`, `quot` ... in links (`Casă &amp; grădină` gave `casa-amp-gradina`).
6. Special spaces (no-break space, ideographic space) separate words like normal spaces.
7. A filter, `sanitize_string`, lets a plugin adjust the result without editing core files:

```php
osc_add_filter('sanitize_string', 'my_function'); // my_function($slug, $original_text)
```

## Install

Replace `oc-includes/osclass/formatting.php` with [the file from this repository](oc-includes/osclass/formatting.php). It is the Osclass 8.4.0 file with these changes only ([formatting-8.4.0.diff](formatting-8.4.0.diff)).

- No database changes.
- Old links keep working: Osclass already redirects (301) an old listing link to the current one, so search engines move to the new links by themselves.
- Slugs already saved in the database are not changed; new ones use the new rules.
- After an Osclass update, check whether `formatting.php` changed in the new version. If it did not, copy this file again.

## Results

- Letters of all 179 languages of the Unicode CLDR list that are written with Latin, Cyrillic, Greek, Armenian, Georgian or Korean letters: Osclass 8.4.0 leaves codes or drops letters in 55 of them; with this file in none. Apostrophe-like letters (ь, ъ, ʼ ...) are dropped on purpose, as in every transliteration standard. The other 56 languages keep their letters.
- 16,408 real listing titles of tanu.ro (Romanian): the links stay the same, except 733 titles (4.5%) where Osclass glued words or numbers together or left `amp` in the link.
- Speed: 7.3 microseconds per link (Osclass 8.4.0: 9.2), measured on PHP 8.3 with 50,000 links. One table, no extra PHP extension needed.
- `php tests/slug-tests.php`: 51 examples in 45 languages, all pass.

## Compatibility

- Same functions as before: `osc_sanitizeString()` and `remove_accents()` (with a new optional `$locale` parameter; default: the current language of the site).
- New functions: `osc_slug_transliterate()`, `osc_slug_separators()`, `osc_slug_letters()`, `osc_slug_greek()`, `osc_slug_armenian()`, `osc_slug_korean()`.
- Written without features newer than PHP 5.6; tested on PHP 8.3. When the intl extension is installed, letters typed as a letter + a separate accent mark are joined first (Normalizer); without intl everything else works the same.
- Letters that Osclass already converted and now give a different result:
  - ß = ss (was s), Þ þ = th (was removed), Ð ð = d (was e), ĸ = q (was k);
  - German, Danish and Norwegian sites use their own rules (ä = ae, ø = oe, å = aa);
  - Cyrillic uses the common readable form (я = ya, ю = yu, ё = yo, х = kh, ц = ts, щ = shch; was ja, ju, jo, h, c, shh), Ukrainian і = i (was j), Serbian ћ = c, ђ = dj (was t, dz);
  - Greek diphthongs follow ELOT 743 (ου = ou, αυ = av/af, μπ at the start = b; was oy, ay, mp).

## Files

| File | |
|---|---|
| `oc-includes/osclass/formatting.php` | the new file |
| `formatting-8.4.0.diff` | the changes compared to the original Osclass 8.4.0 file |
| `tests/slug-tests.php` | the tests – run: `php tests/slug-tests.php` |
| `tests/results.txt` | before/after for every example and the language check |

## More

The story behind this file, together with the Osclass 8.4.1 security update: [Osclass 8.4.1: critical vulnerability reported by tanu.ro](https://tanu.ro/blog/articol/osclass-8-4-1-critical-vulnerability-reported-by-tanu-ro/).

## License

Osclass is released under the Apache License 2.0. `formatting.php` in this repository is the Osclass 8.4.0 file with the changes listed in `formatting-8.4.0.diff`, under the same license.
