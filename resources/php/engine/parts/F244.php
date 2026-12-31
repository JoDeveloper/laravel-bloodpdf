<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F244 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
$t0 = __loadI64($l2 + 16);
$l4 = $t0;
$t1 = __loadI64($l2 + 8);
$l5 = $t1;
$l6 = (int)(($l4 < -6917529027641081856));
$l7 = ($l6) ? ((__shru64($l4, 56)) & 31) : ((__ltu64($l5, 65535)) ? $l5 : 65535);
$t2 = ($l7 === 0);
if ($t2) { break 1; }
$t3 = __loadI32($l2);
$l2 = ($l6) ? $l2 : $t3;
$t4 = __loadI64($l0 + 88);
$l8 = $t4;
$t5 = __loadI64($l0 + 80);
$l9 = $t5;
$l6 = ($l9 & 0xFFFFFFFF);
$l4 = $l7;
$l5 = $l9;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l4 === 0);
if ($t6) { break 2; }
$t7 = __loadI32($l0 + 72);
$l10 = $t7;
$t8 = __loadI328U($l2);
$l11 = $t8;
do {
$t9 = __ltu64($l5, $l8);
if ($t9) { break 1; }
F68::run(($l3 + 16) & 0xFFFFFFFF, $l10, $l5, $l8, 1, 207963299);
$t10 = __loadI32($l3 + 16);
$l10 = $t10;
$t11 = __loadI64($l3 + 24);
$l8 = $t11;
__storeI64($l0 + 72, 0);
__storeI64($l0 + 88, $l8);
__storeI32($l0 + 72, $l10);
} while (false);
$l5 = __add64($l5, 1);
__storeI64($l0 + 80, $l5);
__storeI328((($l10 + $l6) & 0xFFFFFFFF), $l11);
$l4 = __add64($l4, -1);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
$l6 = ($l6 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t12 = __loadI32($l0 + 96);
$l2 = $t12;
$l6 = ($l7 & 0xFFFFFFFF);
$l10 = ($l9 & 0xFFFFFFFF);
do {
$t13 = __loadI64($l0 + 104);
$l4 = $t13;
$t14 = __loadI64($l0 + 112);
$l5 = $t14;
$t15 = __ltu64($l4, $l5);
if ($t15) { break 1; }
F68::run($l3, $l2, $l4, $l5, 12, 207963299);
$t16 = __loadI32($l3);
$l2 = $t16;
$t17 = __loadI64($l3 + 8);
$l5 = $t17;
__storeI64($l0 + 96, 0);
__storeI64($l0 + 112, $l5);
__storeI32($l0 + 96, $l2);
} while (false);
__storeI64($l0 + 104, __add64($l4, 1));
$l2 = ($l2 + (__mul32((($l4 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
__storeI3216($l2 + 8, $l6);
__storeI32($l2 + 4, $l10);
__storeI32($l2, $l1);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
