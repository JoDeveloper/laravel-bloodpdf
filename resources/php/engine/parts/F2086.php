<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2086 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l4 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (__ltu64($l3, $l2)) ? $l3 : $l2;
$t0 = F2158::run($l1, $l2, $l5);
$l3 = $t0;
F520::run(($l4 + 64) & 0xFFFFFFFF, __add64($l2, 16));
do {
do {
$t1 = ($l3 === 0);
if ($t1) { break 1; }
$t2 = __ltu64($l2, $l3);
if ($t2) { break 2; }
F90::run(($l4 + 64) & 0xFFFFFFFF, $l1, $l3);
} while (false);
__storeI64($l4 + 56, 0);
__storeI64($l4 + 48, 3);
__storeI32($l4 + 44, 0);
__storeI32($l4 + 40, 262148);
$l3 = __add64($l3, 1);
$l3 = (__ltu64($l3, $l5)) ? $l5 : $l3;
F89::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 40) & 0xFFFFFFFF);
$l6 = 64;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t3 = !__ltu64($l3, $l2);
if ($t3) { break 1; }
$t4 = F2155::run($l1, $l2, $l3);
$l5 = $t4;
$t5 = ($l2 !== $l5);
if ($t5) { break 2; }
F90::run(($l4 + 64) & 0xFFFFFFFF, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l2, $l3));
} while (false);
$t6 = __loadI64($l4 + 88);
$l2 = $t6;
$t7 = __loadI64($l4 + 72);
$l3 = $t7;
$t8 = __loadI32($l4 + 64);
$l7 = $t8;
$t9 = __ltu64((($l7) ? ((__ltu64($l2, $l3)) ? $l2 : $l3) : $l3), $l2);
if ($t9) { break 7; }
$t10 = __loadI64($l4 + 80);
$l5 = $t10;
$l3 = 0;
$t11 = ($l2 === 0);
if ($t11) { break 2; }
$l3 = $l5;
$l1 = $l7;
break 3;
} while (false);
$l8 = (__ltu64($l6, (__sub64($l2, $l5)))) ? (__add64($l5, $l6)) : $l2;
$t12 = __ltu64($l8, $l5);
if ($t12) { break 3; }
$t13 = __ltu64($l2, $l8);
if ($t13) { break 3; }
$l7 = ($l1 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l9 = __sub64($l8, $l5);
F2046::run($l4, $l7, $l9);
do {
$t14 = __loadI64($l4);
$t15 = ($t14 !== 0);
if ($t15) { break 1; }
$t16 = __ltu64($l8, $l3);
if ($t16) { break 5; }
F90::run(($l4 + 64) & 0xFFFFFFFF, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l8, $l3));
$l6 = $l6 << ((((int)(__ltu64($l6, 65536)))) & 63);
$l3 = $l8;
continue 9;
} while (false);
do {
$t17 = __loadI64($l4 + 8);
$l10 = $t17;
$l11 = (__ltu64($l10, $l9)) ? $l10 : $l9;
$t18 = F2158::run($l7, $l9, $l11);
$l12 = $t18;
$l13 = __add64($l12, $l5);
$t19 = !__ltu64($l3, $l13);
if ($t19) { break 1; }
$t20 = __ltu64($l2, $l13);
if ($t20) { break 6; }
F90::run(($l4 + 64) & 0xFFFFFFFF, ($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF, __sub64($l13, $l3));
} while (false);
$t21 = !__ltu64($l8, $l2);
if ($t21) { break 7; }
$t22 = __ltu64($l10, $l9);
if ($t22) { break 7; }
$t23 = ($l12 === 0);
if ($t23) { break 7; }
$l6 = $l6 << ((((int)(__ltu64($l6, 65536)))) & 63);
$l3 = $l13;
continue 8;
} while (false);
$l1 = 0;
$t24 = ($l5 === 0);
if ($t24) { break 1; }
F70::run($l7);
} while (false);
__storeI64($l0 + 16, $l3);
__storeI64($l0 + 8, $l2);
__storeI32($l0, $l1);
$__bloodpdfEngineG0 = ($l4 + 96) & 0xFFFFFFFF;
return;
} while (false);
F41::run(189348183, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189348183, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189348183, 140);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(189348183, 205);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l4 + 32, 0);
__storeI64($l4 + 24, 3);
__storeI32($l4 + 20, 0);
__storeI32($l4 + 16, 262148);
$l3 = __add64($l12, 1);
$l3 = __add64(((__ltu64($l3, $l11)) ? $l11 : $l3), $l5);
$l6 = (__ltu64($l12, 256)) ? 64 : 256;
F89::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 16) & 0xFFFFFFFF);
continue 1;
}
} while (false);
F41::run(189348183, 26);
throw new \RuntimeException('wasm trap: unreachable');
}
}
