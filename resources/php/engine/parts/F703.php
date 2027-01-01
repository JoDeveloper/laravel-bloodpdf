<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F703 {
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
$l3 = ($__bloodpdfEngineG0 - 272) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __loadI64($l0 + 8);
$l4 = $t0;
$t1 = __ltu64($l1, $l4);
if ($t1) { break 1; }
F409::run($l0, $l2);
break 2;
} while (false);
F78::run(($l3 + 8) & 0xFFFFFFFF, 0, 0, 0, 104, __add64($l4, 1), 0, 4112080675);
$t2 = __loadI32($l0);
$l5 = $t2;
$t3 = __loadI64($l3 + 8);
$l6 = $t3;
$t4 = __loadI64($l3 + 24);
$l7 = $t4;
__storeI64($l0, 0);
$t5 = __loadI64($l0 + 16);
$l8 = $t5;
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__storeI64($l3 + 256, 0);
__storeI32($l3 + 252, 0);
__storeI64($l3 + 264, $l7);
__storeI6432($l3 + 248, $l6);
__copy($__bloodpdfEngineM, ($l3 + 144) & 0xFFFFFFFF, $l2, 104);
$l9 = 1;
$l10 = $l5;
$l6 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l4 === $l6);
if ($t6) { break 2; }
__copy($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, $l10, 104);
do {
$t7 = ($l8 !== 0);
if ($t7) { break 1; }
F332::run(($l3 + 32) & 0xFFFFFFFF);
} while (false);
do {
$t8 = ($l1 !== $l6);
if ($t8) { break 1; }
$l11 = $l9 & 255;
$l9 = 0;
$t9 = ($l11 === 0);
if ($t9) { break 1; }
F409::run(($l3 + 248) & 0xFFFFFFFF, $l2);
} while (false);
$l6 = __add64($l6, 1);
$l10 = ($l10 + 104) & 0xFFFFFFFF;
F409::run(($l3 + 248) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
continue 1;
}
} while (false);
__storeI328($l3 + 136, $l9);
do {
$t10 = (($l9 & 255) !== 1);
if ($t10) { break 1; }
F574::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
$t11 = __loadI64(0 + 1298392);
$l6 = $t11;
$l1 = $l6 & 4294967295;
__storeI64(0 + 1298392, ((($l1 === 4294967295)) ? 4294967295 : (__add64($l1, 1))) | ($l6 & -4294967296));
F154::run($l5, ($l5) ? ((($l8 === 0)) ? $l4 : 0) : $l4, $l8);
__storeI6432(0 + 1298392, $l6);
$t12 = __loadI32($l0);
$t13 = __loadI64($l0 + 8);
$t14 = __loadI64($l0 + 16);
F154::run($t12, $t13, $t14);
$t15 = __loadI64($l3 + 264);
__storeI64($l0 + 16, $t15);
$t16 = __loadI64($l3 + 256);
__storeI64($l0 + 8, $t16);
$t17 = __loadI64($l3 + 248);
__storeI64($l0, $t17);
} while (false);
$__bloodpdfEngineG0 = ($l3 + 272) & 0xFFFFFFFF;
}
}
