<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F492 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
__storeI64($l5 + 24, $l4);
__storeI64($l5 + 16, $l3);
__storeI32($l5 + 12, $l2);
__storeI32($l5 + 8, $l1);
$l6 = (int)(($l4 < -6917529027641081856));
$l7 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l3;
$l8 = ($l7 & 0xFFFFFFFF);
$l9 = ($l0 + 3344) & 0xFFFFFFFF;
$l10 = ($l6) ? (($l5 + 8) & 0xFFFFFFFF) : $l1;
$t0 = __loadI32($l0 + 3344);
$l6 = $t0;
$t1 = __loadI64($l0 + 3352);
$l11 = $t1;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l11 === 0);
if ($t2) { break 2; }
do {
do {
$t3 = __loadI64((($l6 + 16) & 0xFFFFFFFF));
$l12 = $t3;
$t4 = __loadI64((($l6 + 8) & 0xFFFFFFFF));
$l0 = (int)(($l12 < -6917529027641081856));
$t5 = ((($l0) ? ((__shru64($l12, 56)) & 31) : $t4) !== $l7);
if ($t5) { break 1; }
$t6 = ($l7 === 0);
if ($t6) { break 2; }
$t7 = __loadI32($l6);
$t8 = F21::run(($l0) ? $l6 : $t7, $l10, $l8);
$t9 = ($t8 === 0);
if ($t9) { break 2; }
} while (false);
$l11 = __add64($l11, -1);
$l6 = ($l6 + 24) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t10 = ($l4 < 1);
if ($t10) { break 2; }
F64::run(($l5 + 8) & 0xFFFFFFFF);
break 2;
} while (false);
F346::run($l9, $l1, $l2, $l3, $l4);
} while (false);
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
}
}
