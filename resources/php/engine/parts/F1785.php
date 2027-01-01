<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1785 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
do {
do {
$t0 = __loadI64($l2 + 16);
$l3 = $t0;
$t1 = __loadI64($l2 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$t2 = ($l5 !== 0);
if ($t2) { break 1; }
$l6 = 0;
break 2;
} while (false);
$l7 = ($l0 + 8) & 0xFFFFFFFF;
$t3 = __loadI64($l1 + 240);
$l3 = $t3;
$l6 = 0;
$t4 = __loadI32($l2);
$l8 = ($l4) ? $l2 : $t4;
$l9 = ($l5 & 0xFFFFFFFF);
$l10 = ($l9 + 4294967295) & 0xFFFFFFFF;
$t5 = __loadI328U((($l8 + $l10) & 0xFFFFFFFF));
$l11 = $t5 & 255;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l3 === 0);
if ($t6) { break 2; }
do {
do {
$t7 = __loadI32($l1 + 232);
$l4 = ($t7 + $l2) & 0xFFFFFFFF;
$t8 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l12 = $t8;
$t9 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l13 = (int)(($l12 < -6917529027641081856));
$t10 = ((($l13) ? ((__shru64($l12, 56)) & 31) : $t9) !== $l5);
if ($t10) { break 1; }
$t11 = __loadI32($l4);
$l13 = ($l13) ? $l4 : $t11;
$t12 = __loadI328U((($l13 + $l10) & 0xFFFFFFFF));
$t13 = ($t12 !== $l11);
if ($t13) { break 1; }
$t14 = F21::run($l13, $l8, $l9);
$t15 = ($t14 === 0);
if ($t15) { break 2; }
} while (false);
$l3 = __add64($l3, -1);
$l2 = ($l2 + 80) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
__copy($__bloodpdfEngineM, $l7, $l4, 80);
F2072::run($l7);
$l6 = 1;
} while (false);
__storeI328($l0, $l6);
}
}
