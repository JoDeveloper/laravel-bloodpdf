<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2746 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__bloodpdfEngineG0 - 720) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
__fill($__bloodpdfEngineM, ($l7 + 376) & 0xFFFFFFFF, 0, 344);
__fill($__bloodpdfEngineM, ($l7 + 16) & 0xFFFFFFFF, 0, 352);
__storeI64($l7 + 8, $l5);
__storeI64($l7 + 368, $l4);
$l8 = 1;
$l5 = ($l6 << (1 & 63)) & 9007199254740990;
$l9 = (int)((($l6 ^ \PHP_INT_MIN) < (4503599627370496 ^ \PHP_INT_MIN)));
$l10 = (($l9) ? $l5 : ($l5 | 9007199254740992)) | 1;
$l11 = ($l9) ? -1075 : (__add64(((($l6 >> 52) & 4095)), -1076));
$t0 = F2733::run(($l7 + 368) & 0xFFFFFFFF, 1, 19, $l0, $l1, $l2, $l3, ($l7 + 8) & 0xFFFFFFFF, $l7);
$l5 = $t0;
do {
do {
if (($addr = $l7 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$t2 = ($l4 < 1);
if ($t2) { break 1; }
$t3 = F2734::run(($l7 + 368) & 0xFFFFFFFF, 44, $l5, $l4);
$l5 = $t3;
__storeI64($l7 + 16, $l10);
break 2;
} while (false);
__storeI64($l7 + 16, $l10);
$t4 = ($l4 > -1);
if ($t4) { break 1; }
$t5 = F2734::run(($l7 + 16) & 0xFFFFFFFF, 44, 1, (\is_int($v64 = 0 - $l4) ? $v64 : __sub64(0, $l4)));
$l8 = $t5;
} while (false);
do {
do {
$t6 = F2736::run(($l7 + 368) & 0xFFFFFFFF, 44, $l5, $l4, ($l7 + 16) & 0xFFFFFFFF, $l8, $l11);
$l0 = __s8_32($t6 & 255);
$t7 = (($l0 >= 0x80000000 ? $l0 - 0x100000000 : $l0) > __s32(0));
if ($t7) { break 1; }
$t8 = $l0;
if ($t8) { break 2; }
$t9 = (((($l6 & 0xFFFFFFFF)) & 1) === 0);
if ($t9) { break 2; }
} while (false);
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : __add64($l6, 1));
} while (false);
$__bloodpdfEngineG0 = ($l7 + 720) & 0xFFFFFFFF;
return $l6;
}
}
