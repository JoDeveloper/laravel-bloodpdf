<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2180 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l7 = ($__bloodpdfEngineG0 - 1424) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t0 = ($l8 === 352);
if ($t0) { break 2; }
__storeI64((((($l7 + 352) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF), 0);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 1072) & 0xFFFFFFFF, ($l7 + 352) & 0xFFFFFFFF, 352);
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = ($l8 === 352);
if ($t1) { break 2; }
__storeI64((($l7 + $l8) & 0xFFFFFFFF), 0);
$l8 = ($l8 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__copy($__bloodpdfEngineM, ($l7 + 720) & 0xFFFFFFFF, $l7, 352);
__storeI64($l7 + 712, $l5);
__storeI64($l7 + 1072, $l4);
$l5 = __shru64($l6, 52);
$l8 = (int)(($l5 === 0));
$l9 = ($l8) ? -1075 : (__add64($l5, -1076));
$l10 = 1;
$l11 = (($l8) ? 1 : 9007199254740993) | (($l6 << (1 & 63)) & 9007199254740990);
$t2 = F2170::run(($l7 + 1072) & 0xFFFFFFFF, 1, 19, $l0, $l1, $l2, $l3, ($l7 + 712) & 0xFFFFFFFF, ($l7 + 704) & 0xFFFFFFFF);
$l5 = $t2;
do {
do {
$t3 = __loadI64($l7 + 712);
$l4 = $t3;
$t4 = ($l4 < 1);
if ($t4) { break 1; }
$t5 = F2173::run(($l7 + 1072) & 0xFFFFFFFF, 44, $l5, $l4);
$l5 = $t5;
__storeI64($l7 + 720, $l11);
break 2;
} while (false);
__storeI64($l7 + 720, $l11);
$t6 = ($l4 > -1);
if ($t6) { break 1; }
$t7 = F2173::run(($l7 + 720) & 0xFFFFFFFF, 44, 1, __sub64(0, $l4));
$l10 = $t7;
} while (false);
do {
do {
$t8 = F2174::run(($l7 + 1072) & 0xFFFFFFFF, 44, $l5, $l4, ($l7 + 720) & 0xFFFFFFFF, 44, $l10, $l9);
$l8 = __s8_32($t8 & 255);
$t9 = (__s32($l8) > __s32(0));
if ($t9) { break 1; }
$t10 = $l8;
if ($t10) { break 2; }
$t11 = (((($l6 & 0xFFFFFFFF)) & 1) === 0);
if ($t11) { break 2; }
} while (false);
$l6 = __add64($l6, 1);
} while (false);
$__bloodpdfEngineG0 = ($l7 + 1424) & 0xFFFFFFFF;
return $l6;
}
}
