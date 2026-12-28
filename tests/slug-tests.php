<?php
/*
 * Link (slug) tests for oc-includes/osclass/formatting.php
 * Run from the package folder: php tests/slug-tests.php
 * Each test: site language, listing title, expected link, made as in osc_item_url():
 * osc_sanitizeString(str_replace(',', '-', $title))
 */
error_reporting(E_ALL);
require dirname(__FILE__) . '/../oc-includes/osclass/formatting.php';

if(!class_exists('Session')) {
  class Session {}
}
if(!function_exists('osc_current_user_locale')) {
  function osc_current_user_locale() {
    return $GLOBALS['slug_test_locale'];
  }
}

$tests = array(
  array('ro_RO', 'Apartament în București, Ștefan cel Mare', 'apartament-in-bucuresti-stefan-cel-mare'),
  array('ro_RO', 'Țuică, şarpe şi ţară (litere cu sedilă)', 'tuica-sarpe-si-tara-litere-cu-sedila'),
  array('ro_RO', 'Anvelope 205/55 R16', 'anvelope-205-55-r16'),
  array('ro_RO', 'Casă/Vilă de vânzare', 'casa-vila-de-vanzare'),
  array('ro_RO', 'Vila S+P+E în Câmpulung, apartament 3+1', 'vila-s-p-e-in-campulung-apartament-3-1'),
  array('ro_RO', 'Spații de închiriat | 36–210 mp | Cluj', 'spatii-de-inchiriat-36-210-mp-cluj'),
  array('ro_RO', 'Închirieri Auto Bucuresti – Otopeni | Masini Moderne &amp; Conditii Flexibile', 'inchirieri-auto-bucuresti-otopeni-masini-moderne-conditii-flexibile'),
  array('ro_RO', 'Apartament 1,5 camere, 10:30 vizionare, 2×3 m', 'apartament-1-5-camere-10-30-vizionare-2x3-m'),
  array('de_DE', 'Schöne Wohnung, Straße in Düsseldorf', 'schoene-wohnung-strasse-in-duesseldorf'),
  array('de_AT', 'Wohnung in Österreich, Grüße aus Wörgl', 'wohnung-in-oesterreich-gruesse-aus-woergl'),
  array('da_DK', 'Lejlighed på Østerbro, Århus', 'lejlighed-paa-oesterbro-aarhus'),
  array('nb_NO', 'Leilighet i Tromsø, Bærum', 'leilighet-i-tromsoe-baerum'),
  array('sv_SE', 'Lägenhet i Göteborg, Malmö', 'lagenhet-i-goteborg-malmo'),
  array('fi_FI', 'Asunto Järvenpäässä', 'asunto-jarvenpaassa'),
  array('is_IS', 'Íbúð í Þorlákshöfn, Garðabær', 'ibud-i-thorlakshofn-gardabaer'),
  array('pl_PL', 'Mieszkanie w Łodzi, Gdańsk, Żółć', 'mieszkanie-w-lodzi-gdansk-zolc'),
  array('cs_CZ', 'Byt v Brně, Ústí nad Labem, Říčany', 'byt-v-brne-usti-nad-labem-ricany'),
  array('hu_HU', 'Eladó lakás Győrben, Pécs', 'elado-lakas-gyorben-pecs'),
  array('tr_TR', 'Kadıköy\'de satılık daire, Şişli, 3+1', 'kadikoyde-satilik-daire-sisli-3-1'),
  array('az_AZ', 'Bakıda mənzil, Gəncə', 'bakida-menzil-gence'),
  array('vi_VN', 'Căn hộ đẹp ở Hà Nội, Đà Nẵng', 'can-ho-dep-o-ha-noi-da-nang'),
  array('fr_FR', 'Appartement à Besançon, cœur de ville', 'appartement-a-besancon-coeur-de-ville'),
  array('es_ES', 'Piso en España, Cádiz', 'piso-en-espana-cadiz'),
  array('pt_BR', 'Apartamento em São Paulo, Fortaleza', 'apartamento-em-sao-paulo-fortaleza'),
  array('hr_HR', 'Stan u Đakovu, Čakovec', 'stan-u-dakovu-cakovec'),
  array('sr_RS', 'Стан у Београду, Ћуприја, Ђурђево, Чачак', 'stan-u-beogradu-cuprija-djurdjevo-cacak'),
  array('bs_BA', 'Stan u Đakovici, Žepče', 'stan-u-djakovici-zepce'),
  array('bg_BG', 'Апартамент в Търговище, България, София', 'apartament-v-targovishte-balgaria-sofia'),
  array('mk_MK', 'Стан во Скопје, Ѓорче Петров, Кичево', 'stan-vo-skopje-gjorche-petrov-kichevo'),
  array('ru_RU', 'Квартира в Ярославле, Щёлково, Хабаровск', 'kvartira-v-yaroslavle-shchyolkovo-khabarovsk'),
  array('uk_UA', 'Квартира у Києві, Львів, Ялта, Згурівка, Їжакевич', 'kvartyra-u-kyievi-lviv-yalta-zghurivka-yizhakevych'),
  array('be_BY', 'Кватэра ў Мінску, Магілёў, Гомель', 'kvatera-w-minsku-mahilyow-homel'),
  array('kk_KZ', 'Алматыдағы пәтер, Қарағанды, Өскемен', 'almatydagy-pater-qaragandy-oskemen'),
  array('ky_KG', 'Бишкектеги үй, Жалал-Абад', 'bishkektegi-uy-jalal-abad'),
  array('mn_MN', 'Улаанбаатар хотод байр, Өлгий', 'ulaanbaatar-khotod-bayr-olgiy'),
  array('uz_UZ', 'Тошкентда уй, Хоразм, Ўзбекистон', 'toshkentda-uy-xorazm-ozbekiston'),
  array('tg_TJ', 'Хонаи истиқоматӣ дар Душанбе, Хуҷанд', 'khonai-istiqomati-dar-dushanbe-khujand'),
  array('el_GR', 'Διαμέρισμα στη Θεσσαλονίκη, Λουτράκι, Γλυφάδα', 'diamerisma-sti-thessaloniki-loutraki-glyfada'),
  array('el_GR', 'Ευκαρπία, Αύρα, Μπαλί, Άγγελος, Ταΰγετος', 'efkarpia-avra-bali-angelos-taygetos'),
  array('hy_AM', 'Բնակարան Երևանում, Եղվարդ, Ուջան, Օշական', 'bnakaran-yerevanum-yeghvard-ujan-oshakan'),
  array('ka_GE', 'ბინა თბილისში, ქუთაისი, ბათუმი', 'bina-tbilisshi-kutaisi-batumi'),
  array('ko_KR', '서울 아파트 매매, 한국어, 신라, 종로, 부산', 'seoul-apateu-maemae-hangugeo-silla-jongno-busan'),
  array('ja_JP', '東京のマンション ２ＬＤＫ', '%e6%9d%b1%e4%ba%ac%e3%81%ae%e3%83%9e%e3%83%b3%e3%82%b7%e3%83%a7%e3%83%b3-2ldk'),
  array('zh_CN', '北京公寓出租', '%e5%8c%97%e4%ba%ac%e5%85%ac%e5%af%93%e5%87%ba%e7%a7%9f'),
  array('ar_SA', 'شقة للبيع في دبي', '%d8%b4%d9%82%d8%a9-%d9%84%d9%84%d8%a8%d9%8a%d8%b9-%d9%81%d9%8a-%d8%af%d8%a8%d9%8a'),
  array('he_IL', 'דירה למכירה בתל אביב', '%d7%93%d7%99%d7%a8%d7%94-%d7%9c%d7%9e%d7%9b%d7%99%d7%a8%d7%94-%d7%91%d7%aa%d7%9c-%d7%90%d7%91%d7%99%d7%91'),
  array('th_TH', 'คอนโดในกรุงเทพ', '%e0%b8%84%e0%b8%ad%e0%b8%99%e0%b9%82%e0%b8%94%e0%b9%83%e0%b8%99%e0%b8%81%e0%b8%a3%e0%b8%b8%e0%b8%87%e0%b9%80%e0%b8%97%e0%b8%9e'),
  array('hi_IN', 'दिल्ली में फ्लैट', '%e0%a4%a6%e0%a4%bf%e0%a4%b2%e0%a5%8d%e0%a4%b2%e0%a5%80-%e0%a4%ae%e0%a5%87%e0%a4%82-%e0%a4%ab%e0%a5%8d%e0%a4%b2%e0%a5%88%e0%a4%9f'),
  array('yo_NG', 'Ilé tó ṣe é gbé ní Èkó', 'ile-to-se-e-gbe-ni-eko'),
  array('ha_NG', 'Gidan sayarwa a Ƙano, ɗaki', 'gidan-sayarwa-a-kano-daki'),
  array('en_US', 'Car & Van – 2015 model / 1.6 TDI (diesel)', 'car-van-2015-model-1-6-tdi-diesel'),
);

$ok = 0;
foreach($tests as $t) {
  $GLOBALS['slug_test_locale'] = $t[0];
  $link = osc_sanitizeString(str_replace(',', '-', $t[1]));
  $pass = ($link === $t[2]);
  $ok += $pass ? 1 : 0;
  echo ($pass ? 'OK    ' : 'FAIL  '), $t[0], '  ', $t[1], "\n      ", $link, ($pass ? '' : '   (expected: ' . $t[2] . ')'), "\n";
}
echo "\n", $ok, ' / ', count($tests), " OK\n";