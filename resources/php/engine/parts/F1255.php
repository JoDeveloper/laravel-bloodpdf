<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1255 {
public static function run($l0, $l1) {
$l2 = 0;
$l3 = 0;
if ((((7 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B9; }
if ((!(($l1 ^ \PHP_INT_MIN) < (3 ^ \PHP_INT_MIN)))) { goto B8; }
goto B3;
B9:
$l2 = (namespace\__loadI328U($l0));
if ((($l2 !== 137))) { goto B7; }
if ((((namespace\__loadI328U((($l0 + 1) & 0xFFFFFFFF))) !== 80))) { goto B20; }
if ((((namespace\__loadI328U((($l0 + 2) & 0xFFFFFFFF))) !== 78))) { goto B20; }
if ((((namespace\__loadI328U((($l0 + 3) & 0xFFFFFFFF))) !== 71))) { goto B20; }
$s0 = 1;
return $s0;
B20:
if ((((53 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B3; }
$l2 = 137;
goto B6;
B8:
$l2 = (namespace\__loadI328U($l0));
B7:
if (((($l2 & 255) !== 255))) { goto B41; }
if ((((namespace\__loadI328U((($l0 + 1) & 0xFFFFFFFF))) !== 216))) { goto B44; }
$l3 = 2;
goto B4;
B44:
if ((((53 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B3; }
$l2 = 255;
goto B6;
B41:
if ((!((53 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B6; }
if (((($l2 & 255) !== 66))) { goto B5; }
if ((((namespace\__loadI328U((($l0 + 1) & 0xFFFFFFFF))) !== 77))) { goto B3; }
$s0 = 3;
return $s0;
B6:
if ((!((13 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B3; }
B5:
$l3 = 0;
if (((($l2 & 255) !== 71))) { goto B4; }
if ((((namespace\__loadI328U((($l0 + 1) & 0xFFFFFFFF))) !== 73))) { goto B4; }
if ((((namespace\__loadI328U((($l0 + 2) & 0xFFFFFFFF))) !== 70))) { goto B4; }
$s0 = (((namespace\__loadI328U((($l0 + 3) & 0xFFFFFFFF))) === 56)) ? 4 : 0;
return $s0;
B4:
$s0 = $l3;
return $s0;
B3:
return 0;
}
}
