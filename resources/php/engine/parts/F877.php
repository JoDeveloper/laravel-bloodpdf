<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F877 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$t0 = __loadI64($l3 + 16);
$l4 = $t0;
$t1 = __loadI64($l3 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t1;
$l7 = ($l6 & 0xFFFFFFFF);
$t2 = __loadI32($l3);
$l5 = ($l5) ? $l3 : $t2;
$l8 = ($l0 + 8) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t3 = (((int)(($l2 === 0))) === 0);
if ($t3) { break 1; }
$l1 = 0;
break 3;
} while (false);
do {
do {
$t4 = __loadI64((($l1 + 16) & 0xFFFFFFFF));
$l4 = $t4;
$t5 = __loadI64((($l1 + 8) & 0xFFFFFFFF));
$l3 = (int)(($l4 < -6917529027641081856));
$t6 = ((($l3) ? ((__shru64($l4, 56)) & 31) : $t5) !== $l6);
if ($t6) { break 1; }
$t7 = ($l6 === 0);
if ($t7) { break 2; }
$t8 = __loadI32($l1);
$t9 = F20::run(($l3) ? $l1 : $t8, $l5, $l7);
$t10 = ($t9 === 0);
if ($t10) { break 2; }
} while (false);
$l2 = __add64($l2, -1);
$l1 = ($l1 + 48) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
$t11 = __loadI64($l1 + 40);
__storeI64($l8 + 16, $t11);
$t12 = __loadI64($l1 + 32);
__storeI64($l8 + 8, $t12);
$t13 = __loadI64($l1 + 24);
__storeI64($l8, $t13);
$l1 = 1;
do {
$t14 = __loadI64($l0 + 24);
$l2 = $t14;
$t15 = ($l2 > 0);
if ($t15) { break 1; }
$t16 = ($l2 !== -5764607523034234880);
if ($t16) { break 2; }
} while (false);
F179::run($l8);
} while (false);
__storeI328($l0, $l1);
}
}
