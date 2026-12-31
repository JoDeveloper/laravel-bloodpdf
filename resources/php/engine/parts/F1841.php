<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1841 {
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
F1751::run($l0, ($l5) ? 0 : (__add64($l4, 1)));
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
__storeI64($l2 + 8, 0);
__storeI64($l2 + 24, 0);
__storeI64($l2 + 16, $l6);
__storeI32($l2 + 8, $l5);
F226::run(($l2 + 8) & 0xFFFFFFFF, $l6, $l6, 3597915761);
$t9 = __loadI32($l2 + 8);
$l5 = $t9;
__storeI32($l0, $l5);
$t10 = __loadI64($l2 + 16);
__storeI64($l0 + 8, $t10);
$t11 = __loadI64($l2 + 24);
__storeI64($l0 + 16, $t11);
} while (false);
$l5 = ($l5 + (__mul32($l7, 24))) & 0xFFFFFFFF;
$t12 = __loadI32($l5);
$t13 = ($t12 === 0);
if ($t13) { break 1; }
$t14 = __loadI64($l5 + 8);
$t15 = !__ltu64($l3, $t14);
if ($t15) { break 1; }
__storeI64($l5 + 8, $l3);
} while (false);
__storeI64($l0 + 216, $l1);
$t16 = __loadI32($l0 + 96);
$l7 = $t16;
$l5 = ($l1 & 0xFFFFFFFF);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t17 = __loadI64($l0 + 104);
$l1 = $t17;
$t18 = ($l1 === 0);
if ($t18) { break 2; }
$t19 = __loadI32((((($l7 + (__mul32((($l1 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF));
$t20 = ($t19 < $l5);
if ($t20) { break 2; }
$l1 = __add64($l1, -1);
$t21 = __loadI64($l0 + 104);
$l4 = $t21;
$t22 = __loadI32($l0 + 96);
$t23 = ($t22 === 0);
if ($t23) { continue 1; }
$t24 = !__ltu64($l1, $l4);
if ($t24) { continue 1; }
__storeI64($l0 + 104, $l1);
continue 1;
}
} while (false);
$t25 = __loadI32($l0 + 144);
$l7 = $t25;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = __loadI64($l0 + 152);
$l1 = $t26;
$t27 = ($l1 === 0);
if ($t27) { break 2; }
$t28 = __loadI32((((($l7 + (__mul32((($l1 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF));
$t29 = ($t28 < $l5);
if ($t29) { break 2; }
$l1 = __add64($l1, -1);
$t30 = __loadI64($l0 + 152);
$l4 = $t30;
$t31 = __loadI32($l0 + 144);
$t32 = ($t31 === 0);
if ($t32) { continue 1; }
$t33 = !__ltu64($l1, $l4);
if ($t33) { continue 1; }
__storeI64($l0 + 152, $l1);
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l2 + 32) & 0xFFFFFFFF;
return;
} while (false);
F38::run(1798957880, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1798957880, 40);
throw new \RuntimeException('wasm trap: unreachable');
}
}
