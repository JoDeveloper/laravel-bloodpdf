<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F702 {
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
$l2 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
do {
do {
do {
$t0 = __loadI64($l0 + 216);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$l3 = __add64($l1, -1);
$l4 = __shru64($l3, 9);
$l5 = (int)(($l1 === 0));
F1927::run($l0, ($l5) ? 0 : (__add64($l4, 1)));
do {
$t2 = $l5;
if ($t2) { break 1; }
$l3 = __sub64($l1, ($l3 & -512));
$t3 = __ltu64($l1, $l3);
if ($t3) { break 3; }
$t4 = __loadI64($l0 + 8);
$l6 = $t4;
$t5 = !__ltu64($l4, $l6);
if ($t5) { break 4; }
$t6 = __loadI32($l0);
$l5 = $t6;
$l7 = ($l4 & 0xFFFFFFFF);
do {
$t7 = __loadI64($l0 + 16);
$t8 = ($t7 !== 0);
if ($t8) { break 1; }
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l6);
__storeI32($l2 + 12, 0);
__storeI32($l2 + 8, $l5);
F107::run(($l2 + 8) & 0xFFFFFFFF, $l6, $l6, 3597915761);
$t9 = __loadI32($l2 + 8);
$l5 = $t9;
$t10 = __loadI64($l2 + 16);
$l4 = $t10;
$t11 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t11);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l5);
} while (false);
$l5 = ((($l5 + (__mul32($l7, 24))) & 0xFFFFFFFF) + 8) & 0xFFFFFFFF;
$t12 = __loadI64($l5);
$t13 = !__ltu64($l3, $t12);
if ($t13) { break 1; }
__storeI64($l5, $l3);
} while (false);
__storeI64($l0 + 216, $l1);
$t14 = __loadI64($l0 + 104);
$l3 = $t14;
$l4 = __add64($l3, -1);
$t15 = __loadI32($l0 + 96);
$l5 = ((((__mul32((($l3 & 0xFFFFFFFF)), 12)) + $t15) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
$l7 = ($l1 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l4 === -1);
if ($t16) { break 2; }
$t17 = __loadI32($l5);
$t18 = ($t17 < $l7);
if ($t18) { break 2; }
__storeI64($l0 + 104, $l4);
$l5 = ($l5 + 4294967284) & 0xFFFFFFFF;
$l4 = __add64($l4, -1);
continue 1;
}
} while (false);
$t19 = __loadI64($l0 + 152);
$l1 = $t19;
$l4 = __add64($l1, -1);
$t20 = __loadI32($l0 + 144);
$l5 = ((((__mul32((($l1 & 0xFFFFFFFF)), 12)) + $t20) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t21 = ($l4 === -1);
if ($t21) { break 2; }
$t22 = __loadI32($l5);
$t23 = ($t22 < $l7);
if ($t23) { break 2; }
__storeI64($l0 + 152, $l4);
$l5 = ($l5 + 4294967284) & 0xFFFFFFFF;
$l4 = __add64($l4, -1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1798957880, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1798957880, 40);
throw new \RuntimeException('wasm trap: unreachable');
}
}
