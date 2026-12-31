<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F840 {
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
$l12 = 0;
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __loadI64($l0 + 8);
$l4 = $t0;
$t1 = __ltu64($l1, $l4);
if ($t1) { break 1; }
$t2 = __loadI32($l0);
$l5 = $t2;
do {
$t3 = __loadI64($l0 + 16);
$l6 = $t3;
$t4 = __ltu64($l4, $l6);
if ($t4) { break 1; }
F68::run(($l3 + 56) & 0xFFFFFFFF, $l5, $l4, $l6, 104, 4112080675);
$t5 = __loadI32($l3 + 56);
$l5 = $t5;
$t6 = __loadI64($l3 + 64);
$l6 = $t6;
__storeI64($l0, 0);
__storeI64($l0 + 16, $l6);
__storeI32($l0, $l5);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + (__mul32((($l4 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, $l2, 104);
__storeI64($l0 + 8, __add64($l4, 1));
break 2;
} while (false);
F138::run(($l3 + 32) & 0xFFFFFFFF, 0, 0, 0, 104, __add64($l4, 1), 0, 4112080675);
$t7 = __loadI32($l0);
$l7 = $t7;
$t8 = __loadI64($l3 + 48);
$l8 = $t8;
$t9 = __loadI32($l3 + 32);
$l9 = $t9;
__storeI64($l0, 0);
$t10 = __loadI64($l0 + 16);
$l10 = $t10;
__storeI64($l0 + 16, 0);
__storeI64($l0 + 8, 0);
__copy($__bloodpdfEngineM, ($l3 + 184) & 0xFFFFFFFF, $l2, 104);
$l11 = 1;
$l5 = $l7;
$l12 = 1;
$l6 = 0;
$l13 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t11 = ($l4 === $l13);
if ($t11) { break 1; }
__copy($__bloodpdfEngineM, ($l3 + 72) & 0xFFFFFFFF, $l5, 104);
do {
$t12 = ($l10 !== 0);
if ($t12) { break 1; }
F140::run(($l3 + 72) & 0xFFFFFFFF);
} while (false);
$t13 = ($l1 !== $l13);
if ($t13) { break 4; }
$l11 = 0;
$t14 = $l12 & 255;
if ($t14) { break 2; }
break 3;
} while (false);
__storeI328($l3 + 176, $l11);
do {
$t15 = (($l12 & 255) !== 1);
if ($t15) { break 1; }
F364::run(($l3 + 176) & 0xFFFFFFFF);
} while (false);
$t16 = __loadI64(0 + 437080);
$l13 = $t16;
$l1 = $l13 & 4294967295;
__storeI64(0 + 437080, ((($l1 === 4294967295)) ? 4294967295 : (__add64($l1, 1))) | ($l13 & -4294967296));
F142::run($l7, ($l7) ? ((($l10 === 0)) ? $l4 : 0) : $l4, $l10);
__storeI6432(0 + 437080, $l13);
$t17 = __loadI32($l0);
$t18 = __loadI64($l0 + 8);
$t19 = __loadI64($l0 + 16);
F142::run($t17, $t18, $t19);
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l9);
break 5;
} while (false);
do {
do {
$t20 = __ltu64($l6, $l8);
if ($t20) { break 1; }
$t21 = ($l6 === -1);
if ($t21) { break 2; }
F68::run(($l3 + 16) & 0xFFFFFFFF, $l9, $l6, $l8, 104, 4112080675);
$t22 = __loadI32($l3 + 16);
$l9 = $t22;
$t23 = __loadI64($l3 + 24);
$l8 = $t23;
} while (false);
__copy($__bloodpdfEngineM, ($l9 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, $l2, 104);
$l6 = __add64($l6, 1);
break 2;
} while (false);
F44::run(2056040337, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l12 = 0;
} while (false);
do {
do {
$t24 = __ltu64($l6, $l8);
if ($t24) { break 1; }
$t25 = ($l6 === -1);
if ($t25) { break 2; }
F68::run($l3, $l9, $l6, $l8, 104, 4112080675);
$t26 = __loadI32($l3);
$l9 = $t26;
$t27 = __loadI64($l3 + 8);
$l8 = $t27;
} while (false);
__copy($__bloodpdfEngineM, ($l9 + (__mul32((($l6 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF, 104);
$l13 = __add64($l13, 1);
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
continue 2;
} while (false);
break;
}
F44::run(2056040337, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l3 + 288) & 0xFFFFFFFF;
}
}
