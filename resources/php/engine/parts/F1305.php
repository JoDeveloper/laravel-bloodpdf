<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1305 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
$l6 = 0.0;
$l7 = 0;
$l6 = 0.0;
if (((F82::run($l2)) & 1)) { goto B4; }
if ((($l1 < 14))) { goto B8; }
$t3 = namespace\__loadI64($l0 + 32);
$l7 = ($l1 + 4294967282) & 0xFFFFFFFF;
if ((!(($l7 ^ \PHP_INT_MIN) < ($t3 ^ \PHP_INT_MIN)))) { goto B8; }
$l6 = $l3;
if ((($l3 <= (0.0)))) { goto B16; }
$l6 = (namespace\__fdiv((\floor((($l3 * (133.33333333333334)) + (5.0E-5)))), (100.0))) * (0.75);
B16:
$l1 = ((namespace\__loadI32($l0 + 24)) + ((($l7 * 1624) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = (F79::run($l1, $l2));
if (((((F1303::run($l1, $l5)) & 1) === 0))) { goto B25; }
$l0 = (F1016::run($l1, $l2, $l0, $l5));
B25:
if (($l4 & 1)) { goto B32; }
$s0 = (F1306::run($l1, $l0, (\floor((($l6 * (85.33333333333333)) + (1.0E-9)))) * (0.01171875)));
return $s0;
B32:
$t13 = namespace\__loadI3216U((($l1 + 768) & 0xFFFFFFFF));
$t14 = F912::run($l3, $t13);
$t15 = F1307::run($l1, $l0);
$s0 = $t14 * ((float)($t15 & 65535));
return $s0;
B8:
$t16 = F1308::run((((($l1 + 4294967295) & 0xFFFFFFFF) < 13)) ? $l1 : 0, $l2);
$l6 = $l3 * (namespace\__fdiv(((float)($t16 & 65535)), (1000.0)));
B4:
return $l6;
}
}
