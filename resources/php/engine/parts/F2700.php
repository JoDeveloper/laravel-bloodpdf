<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2700 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l5 = 1;
do {
do {
$t0 = (((($l4 + 11) & 0xFFFFFFFF) & 255) >= 205);
if ($t0) { break 1; }
$l2 = $l3;
break 2;
} while (false);
$l6 = (\is_int($v64 = $l3 + 1) ? $v64 : __add64($l3, 1));
do {
$t1 = (($l4 & 255) > 223);
if ($t1) { break 1; }
$t2 = !(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t2) { break 2; }
$t3 = __loadI328S((($l1 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = (int)((($t3 >= 0x80000000 ? $t3 - 0x100000000 : $t3) > __s32(4294967231)));
$l2 = ($l5) ? $l6 : 2;
break 2;
} while (false);
$t4 = !(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t4) { break 1; }
do {
$t5 = __loadI328U((($l1 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l7 = $t5;
$l8 = $l4 & 255;
$t6 = ($l7 < (((($l8 === 224)) ? 4294967200 : ((($l8 === 240)) ? 4294967184 : 4294967168)) & 176));
if ($t6) { break 1; }
$t7 = ($l7 > (((($l8 === 237)) ? 4294967199 : ((($l8 === 244)) ? 4294967183 : 4294967231)) & 255));
if ($t7) { break 1; }
$l6 = (\is_int($v64 = $l3 + 2) ? $v64 : __add64($l3, 2));
$t8 = !(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
do {
$t9 = __loadI328S((($l1 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t10 = (($t9 >= 0x80000000 ? $t9 - 0x100000000 : $t9) <= __s32(4294967231));
if ($t10) { break 1; }
$l2 = $l6;
break 3;
} while (false);
do {
$t11 = (($l4 & 255) >= 240);
if ($t11) { break 1; }
$l2 = 3;
$l5 = 0;
break 3;
} while (false);
$l3 = (\is_int($v64 = $l3 + 3) ? $v64 : __add64($l3, 3));
$t12 = !(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
$t13 = __loadI328S((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = (int)((($t13 >= 0x80000000 ? $t13 - 0x100000000 : $t13) > __s32(4294967231)));
$l2 = ($l5) ? $l3 : 4;
break 2;
} while (false);
$l2 = $l6;
} while (false);
__storeI64($l0 + 8, $l2);
__storeI64($l0, $l5);
}
}
