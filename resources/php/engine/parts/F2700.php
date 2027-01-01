<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2700 {
public static function run($l0, $l1, $l2, $l3, $l4) {
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = 1;
if (((((($l4 + 11) & 0xFFFFFFFF) & 255) >= 205))) { goto B6; }
$l2 = $l3;
goto B5;
B6:
$l6 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
if (((($l4 & 255) > 223))) { goto B13; }
if ((!(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
$t3 = namespace\__loadI328S((($l1 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = (int)((($t3 >= 0x80000000 ? $t3 - 0x100000000 : $t3) > namespace\__s32(4294967231)));
$l2 = ($l5) ? $l6 : 2;
goto B5;
B13:
if ((!(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
$l7 = (namespace\__loadI328U((($l1 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
$l8 = $l4 & 255;
if ((($l7 < (((($l8 === 224)) ? 4294967200 : ((($l8 === 240)) ? 4294967184 : 4294967168)) & 176)))) { goto B25; }
if ((($l7 > (((($l8 === 237)) ? 4294967199 : ((($l8 === 244)) ? 4294967183 : 4294967231)) & 255)))) { goto B25; }
$l6 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
$t9 = namespace\__loadI328S((($l1 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t9 >= 0x80000000 ? $t9 - 0x100000000 : $t9) <= namespace\__s32(4294967231)))) { goto B36; }
$l2 = $l6;
goto B5;
B36:
if (((($l4 & 255) >= 240))) { goto B43; }
$l2 = 3;
$l5 = 0;
goto B5;
B43:
$l3 = (\is_int($v64 = $l3 + 3) ? $v64 : namespace\__add64($l3, 3));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B5; }
$t13 = namespace\__loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = (int)((($t13 >= 0x80000000 ? $t13 - 0x100000000 : $t13) > namespace\__s32(4294967231)));
$l2 = ($l5) ? $l3 : 4;
goto B5;
B25:
$l2 = $l6;
B5:
namespace\__storeI64($l0 + 8, $l2);
namespace\__storeI64($l0, $l5);
}
}
