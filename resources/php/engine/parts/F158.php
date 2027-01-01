<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F158 {
public static function run($l0, $l1, $l2) {
$l6 = 0;
$l7 = 0;
$l3 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? (((($l3 >> 56) & 255)) & 31) : $t1;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B3; }
$t3 = namespace\__loadI32($l1);
$l6 = ($l4) ? $l1 : $t3;
$l7 = ($l6 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l1 = (namespace\__loadI328S($l7));
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) <= namespace\__s32(4294967295)))) { goto B12; }
$l3 = 1;
$l4 = $l1;
goto B11;
B12:
if (((($l1 & 4294967264) !== 4294967232))) { goto B24; }
$l3 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B24; }
$t8 = namespace\__loadI328U((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = ((($l1 & 31) << (6 & 31)) & 0xFFFFFFFF) | ($t8 & 63);
$l3 = 2;
goto B11;
B24:
if (((($l1 & 4294967280) !== 4294967264))) { goto B35; }
$l3 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if ((!(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B35; }
$t11 = namespace\__loadI328U((($l7 + 1) & 0xFFFFFFFF));
$t12 = namespace\__loadI328U((($l6 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = (((($t11 & 63) << (6 & 31)) & 0xFFFFFFFF) | ((($l1 & 15) << (12 & 31)) & 0xFFFFFFFF)) | ($t12 & 63);
$l3 = 3;
goto B11;
B35:
$l3 = 1;
$l4 = 65533;
if (((($l1 & 4294967288) !== 4294967280))) { goto B11; }
$l2 = (\is_int($v64 = $l2 + 3) ? $v64 : namespace\__add64($l2, 3));
if ((!(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B11; }
$t15 = namespace\__loadI328U((($l7 + 1) & 0xFFFFFFFF));
$t16 = namespace\__loadI328U((($l7 + 2) & 0xFFFFFFFF));
$t17 = namespace\__loadI328U((($l6 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l4 = ((((($t15 & 63) << (12 & 31)) & 0xFFFFFFFF) | ((($l1 & 7) << (18 & 31)) & 0xFFFFFFFF)) | ((($t16 & 63) << (6 & 31)) & 0xFFFFFFFF)) | ($t17 & 63);
$l3 = 4;
B11:
namespace\__storeI64($l0 + 8, $l3);
namespace\__storeI32($l0, $l4);
return;
B3:
namespace\f48(1740201006, 4);
namespace\__trap();
}
}
