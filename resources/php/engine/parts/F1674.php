<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1674 {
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
$l3 = ($__bloodpdfEngineG0 - 432) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
$t0 = ($l2 > 255);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 8);
$l4 = $t1;
$t2 = (((int)(($l4 === 0))) === 0);
if ($t2) { break 2; }
} while (false);
$t3 = __loadI32($l1);
$t4 = __loadI64($l1 + 8);
$t5 = __loadI64($l1 + 16);
F1669::run($t3, $t4, $t5);
break 2;
} while (false);
F78::run(($l3 + 8) & 0xFFFFFFFF, 0, 0, 0, 184, $l4, 0, 1136573449);
__storeI64($l3 + 392, 0);
__storeI32($l3 + 388, 0);
$t6 = __loadI64($l3 + 24);
__storeI64($l3 + 400, $t6);
$t7 = __loadI64($l3 + 8);
__storeI6432($l3 + 384, $t7);
$t8 = __loadI64($l1 + 16);
$l5 = $t8;
$l6 = $l4;
$t9 = __loadI32($l1);
$l7 = $t9;
$l1 = $l7;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t10 = ($l6 === 0);
if ($t10) { break 2; }
__copy($__bloodpdfEngineM, ($l3 + 208) & 0xFFFFFFFF, $l1, 176);
do {
$t11 = ($l5 !== 0);
if ($t11) { break 1; }
F2469::run(($l3 + 208) & 0xFFFFFFFF);
} while (false);
$t12 = F283::run(($l3 + 384) & 0xFFFFFFFF, 184, 1136573449);
$l9 = $t12;
__storeI328($l9, 1);
__copy($__bloodpdfEngineM, ($l9 + 8) & 0xFFFFFFFF, ($l3 + 208) & 0xFFFFFFFF, 176);
$t13 = __loadI64($l3 + 392);
$l8 = __add64($t13, 1);
__storeI64($l3 + 392, $l8);
$l6 = __add64($l6, -1);
$l1 = ($l1 + 176) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t14 = __loadI64(0 + 1298136);
$l6 = $t14;
$l10 = $l6 & 4294967295;
__storeI64(0 + 1298136, ((($l10 === 4294967295)) ? 4294967295 : (__add64($l10, 1))) | ($l6 & -4294967296));
F1669::run($l7, ($l7) ? ((($l5 === 0)) ? $l4 : 0) : $l4, $l5);
__storeI6432(0 + 1298136, $l6);
$l6 = __add64($l4, -1);
$l1 = ((__mul32((($l4 & 0xFFFFFFFF)), 184)) + 4294967112) & 0xFFFFFFFF;
$t15 = __loadI64($l3 + 400);
$l5 = $t15;
$t16 = __loadI32($l3 + 384);
$l11 = $t16;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t17 = ($l6 === -1);
if ($t17) { break 1; }
$t18 = __ltu64($l6, $l8);
if ($t18) { break 2; }
F48::run(568286724, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F1673::run($l11, $l8, $l5);
break 3;
} while (false);
do {
$t19 = ($l5 !== 0);
if ($t19) { break 1; }
__storeI64($l3 + 424, 0);
__storeI64($l3 + 416, $l8);
__storeI32($l3 + 412, 0);
__storeI32($l3 + 408, $l11);
F1670::run(($l3 + 408) & 0xFFFFFFFF, $l8, $l8, 1136573449);
$t20 = __loadI64($l3 + 424);
$l5 = $t20;
$t21 = __loadI64($l3 + 416);
$l8 = $t21;
$t22 = __loadI32($l3 + 408);
$l11 = $t22;
} while (false);
$l9 = ($l11 + $l1) & 0xFFFFFFFF;
$t23 = __loadI328U($l9);
$l7 = $t23;
__storeI328($l9, 0);
do {
$t24 = ($l7 === 0);
if ($t24) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 32) & 0xFFFFFFFF, ($l9 + 8) & 0xFFFFFFFF, 176);
F1672::run($l0, ($l3 + 32) & 0xFFFFFFFF, $l2);
} while (false);
$l6 = __add64($l6, -1);
$l1 = ($l1 + 4294967112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l3 + 432) & 0xFFFFFFFF;
}
}
