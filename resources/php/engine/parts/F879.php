<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F879 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l4 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
__storeI64($l4 + 140, 0);
__storeI32($l4 + 136, 1097345);
__storeI64($l4 + 148, 0);
__storeI32($l4 + 156, 0);
F193::run($l1, ($l4 + 136) & 0xFFFFFFFF);
F188::run(($l4 + 136) & 0xFFFFFFFF, 1054172, 3, 493310323);
__storeI64($l4 + 116, 0);
__storeI32($l4 + 112, 1097345);
__storeI64($l4 + 124, 0);
__storeI32($l4 + 132, 0);
F193::run($l1, ($l4 + 112) & 0xFFFFFFFF);
F188::run(($l4 + 112) & 0xFFFFFFFF, 1051657, 5, 493310323);
__storeI64($l4 + 92, 0);
__storeI32($l4 + 88, 1097345);
__storeI64($l4 + 100, 0);
__storeI32($l4 + 108, 0);
F193::run($l1, ($l4 + 88) & 0xFFFFFFFF);
F188::run(($l4 + 88) & 0xFFFFFFFF, 1055137, 6, 493310323);
__storeI64($l4 + 68, 0);
__storeI32($l4 + 64, 1097345);
__storeI64($l4 + 76, 0);
__storeI32($l4 + 84, 0);
F193::run($l1, ($l4 + 64) & 0xFFFFFFFF);
F188::run(($l4 + 64) & 0xFFFFFFFF, 1051826, 4, 493310323);
F874::run($l0, ($l4 + 136) & 0xFFFFFFFF);
F874::run($l0, ($l4 + 112) & 0xFFFFFFFF);
F874::run($l0, ($l4 + 88) & 0xFFFFFFFF);
F874::run($l0, ($l4 + 64) & 0xFFFFFFFF);
F880::run(($l4 + 8) & 0xFFFFFFFF, $l2);
$t0 = __loadI64($l4 + 24);
$l5 = $t0;
$t1 = __loadI32($l4 + 8);
$l1 = $t1;
do {
do {
do {
$t2 = __loadI64($l4 + 16);
$l6 = $t2;
$t3 = __ltu64(-5, (__add64($l6, -5)));
if ($t3) { break 1; }
F347::run($l1, $l6, $l5);
do {
$t4 = __loadI64($l4 + 80);
$t5 = ($t4 < 1);
if ($t5) { break 1; }
F64::run(($l4 + 64) & 0xFFFFFFFF);
} while (false);
do {
$t6 = __loadI64($l4 + 104);
$t7 = ($t6 < 1);
if ($t7) { break 1; }
F64::run(($l4 + 88) & 0xFFFFFFFF);
} while (false);
do {
$t8 = __loadI64($l4 + 128);
$t9 = ($t8 < 1);
if ($t9) { break 1; }
F64::run(($l4 + 112) & 0xFFFFFFFF);
} while (false);
$t10 = __loadI64($l4 + 152);
$t11 = ($t10 < 1);
if ($t11) { break 3; }
$l0 = ($l4 + 136) & 0xFFFFFFFF;
break 2;
} while (false);
F881::run(($l4 + 32) & 0xFFFFFFFF, $l6);
do {
do {
do {
do {
$t12 = __loadI64($l4 + 32);
$l7 = $t12;
$t13 = !__ltu64($l7, $l6);
if ($t13) { break 1; }
$t14 = __loadI64($l4 + 56);
$l8 = $t14;
$t15 = __loadI64($l4 + 48);
$l9 = $t15;
$t16 = __loadI64($l4 + 40);
$l10 = $t16;
F878::run($l0, ($l4 + 136) & 0xFFFFFFFF, ($l1 + (__mul32((($l7 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l3);
do {
$t17 = __loadI64($l4 + 152);
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F64::run(($l4 + 136) & 0xFFFFFFFF);
} while (false);
$t19 = !__ltu64($l10, $l6);
if ($t19) { break 2; }
F878::run($l0, ($l4 + 112) & 0xFFFFFFFF, ($l1 + (__mul32((($l10 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l3);
do {
$t20 = __loadI64($l4 + 128);
$t21 = ($t20 < 1);
if ($t21) { break 1; }
F64::run(($l4 + 112) & 0xFFFFFFFF);
} while (false);
$t22 = !__ltu64($l9, $l6);
if ($t22) { break 3; }
F878::run($l0, ($l4 + 88) & 0xFFFFFFFF, ($l1 + (__mul32((($l9 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l3);
do {
$t23 = __loadI64($l4 + 104);
$t24 = ($t23 < 1);
if ($t24) { break 1; }
F64::run(($l4 + 88) & 0xFFFFFFFF);
} while (false);
$t25 = !__ltu64($l8, $l6);
if ($t25) { break 4; }
F878::run($l0, ($l4 + 64) & 0xFFFFFFFF, ($l1 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l3);
F347::run($l1, $l6, $l5);
$t26 = __loadI64($l4 + 80);
$t27 = ($t26 < 1);
if ($t27) { break 6; }
$l0 = ($l4 + 64) & 0xFFFFFFFF;
break 5;
} while (false);
F48::run(246655161, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(246655161, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(246655161, 96);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(246655161, 103);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F64::run($l0);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 160) & 0xFFFFFFFF;
}
}
