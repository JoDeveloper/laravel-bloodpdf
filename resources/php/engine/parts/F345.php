<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F345 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$t0 = __loadI64($l1 + 16);
$l3 = $t0;
$t1 = __loadI64($l1 + 8);
$l4 = (int)(($l3 < -6917529027641081856));
$l5 = ($l4) ? ((__shru64($l3, 56)) & 31) : $t1;
$l6 = ($l5 & 0xFFFFFFFF);
$t2 = __loadI32($l1);
$l7 = ($l4) ? $l1 : $t2;
$t3 = __loadI32($l0);
$l4 = $t3;
$t4 = __loadI64($l0 + 8);
$l3 = $t4;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l3 === 0);
if ($t5) { break 2; }
do {
$t6 = __loadI64((($l4 + 16) & 0xFFFFFFFF));
$l8 = $t6;
$t7 = __loadI64((($l4 + 8) & 0xFFFFFFFF));
$l9 = (int)(($l8 < -6917529027641081856));
$t8 = ((($l9) ? ((__shru64($l8, 56)) & 31) : $t7) !== $l5);
if ($t8) { break 1; }
$t9 = ($l5 === 0);
if ($t9) { break 4; }
$t10 = __loadI32($l4);
$t11 = F21::run(($l9) ? $l4 : $t10, $l7, $l6);
$t12 = ($t11 === 0);
if ($t12) { break 4; }
} while (false);
$l3 = __add64($l3, -1);
$l4 = ($l4 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t13 = __loadI64($l1 + 16);
$l3 = $t13;
__storeI64($l2 + 24, $l3);
$t14 = __loadI64($l1 + 8);
__storeI64($l2 + 16, $t14);
$t15 = __loadI64($l1);
__storeI64($l2 + 8, $t15);
do {
do {
$t16 = ($l3 > 0);
if ($t16) { break 1; }
$t17 = ($l3 !== -5764607523034234880);
if ($t17) { break 2; }
} while (false);
F73::run(($l2 + 8) & 0xFFFFFFFF);
$t18 = __loadI64($l2 + 24);
$l3 = $t18;
} while (false);
$t19 = __loadI32($l2 + 8);
$t20 = __loadI32($l2 + 12);
$t21 = __loadI64($l2 + 16);
F346::run($l0, $t19, $t20, $t21, $l3);
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
}
}
