<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1834 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l1 = 0;
$l2 = 0;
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
$l1 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
do {
do {
do {
$t0 = __loadI328U($l0 + 497);
$t1 = ($t0 === 0);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 80);
$l2 = $t2;
__storeI64($l0 + 80, 0);
$t3 = __loadI64($l0 + 88);
$l3 = $t3;
__storeI64($l0 + 88, 0);
$t4 = __loadI64($l0 + 96);
$l4 = $t4;
__storeI64($l0 + 96, 0);
__storeI64($l1 + 152, 0);
__storeI64($l1 + 160, 0);
__storeI64($l1 + 168, 0);
__storeI64($l1 + 176, 0);
$l5 = ($l2 + 24) & 0xFFFFFFFF;
$t5 = __loadI32($l0 + 104);
$l6 = $t5;
$l7 = 0;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t6 = ($l3 === $l7);
if ($t6) { break 2; }
$t7 = __loadI64($l0 + 304);
$l9 = $t7;
$t8 = __loadI32($l5);
$l10 = $t8;
$l11 = $l10;
$t9 = !__ltu64($l11, $l9);
if ($t9) { break 4; }
$t10 = __loadI32($l0 + 296);
$l12 = $t10;
do {
$t11 = __loadI64($l0 + 312);
$t12 = ($t11 !== 0);
if ($t12) { break 1; }
__storeI64($l1 + 184, 0);
__storeI64($l1 + 200, 0);
__storeI64($l1 + 192, $l9);
__storeI32($l1 + 184, $l12);
F1835::run(($l1 + 184) & 0xFFFFFFFF, $l9, $l9);
$t13 = __loadI32($l1 + 184);
$l12 = $t13;
__storeI32($l0 + 296, $l12);
$t14 = __loadI64($l1 + 192);
__storeI64($l0 + 304, $t14);
$t15 = __loadI64($l1 + 200);
__storeI64($l0 + 312, $t15);
} while (false);
$l12 = ($l12 + (($l10 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
__storeI3216($l12 + 4, ($l7 & 0xFFFFFFFF));
__storeI32($l12, $l6);
F93::run(($l1 + 152) & 0xFFFFFFFF, $l11);
F88::run(($l1 + 152) & 0xFFFFFFFF, 32);
F93::run(($l1 + 152) & 0xFFFFFFFF, $l8);
F88::run(($l1 + 152) & 0xFFFFFFFF, 10);
$t16 = __loadI64((($l5 + 4294967280) & 0xFFFFFFFF));
$l11 = __add64((__add64($t16, $l8)), 1);
$t17 = __ltu64($l11, $l8);
if ($t17) { break 5; }
$l7 = __add64($l7, 1);
$l5 = ($l5 + 32) & 0xFFFFFFFF;
$l8 = $l11;
continue 1;
}
} while (false);
__storeI64($l1 + 144, 0);
__storeI64($l1 + 136, 0);
__storeI64($l1 + 128, 0);
__storeI64($l1 + 120, 0);
__storeI64($l1 + 80, 0);
__storeI64($l1 + 72, 17);
__storeI32($l1 + 68, 0);
__storeI32($l1 + 64, 305876);
F89::run(($l1 + 120) & 0xFFFFFFFF, ($l1 + 64) & 0xFFFFFFFF);
F93::run(($l1 + 120) & 0xFFFFFFFF, $l3);
__storeI64($l1 + 56, 0);
__storeI64($l1 + 48, 8);
__storeI32($l1 + 44, 0);
__storeI32($l1 + 40, 304049);
F89::run(($l1 + 120) & 0xFFFFFFFF, ($l1 + 40) & 0xFFFFFFFF);
$t18 = __loadI64($l1 + 176);
F93::run(($l1 + 120) & 0xFFFFFFFF, $t18);
$l7 = $l3;
$l5 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l7 === 0);
if ($t19) { break 2; }
$t20 = __loadI64($l5 + 24);
__storeI64($l1 + 112, $t20);
$t21 = __loadI64($l5 + 16);
__storeI64($l1 + 104, $t21);
$t22 = __loadI64($l5 + 8);
__storeI64($l1 + 96, $t22);
$t23 = __loadI64($l5);
__storeI64($l1 + 88, $t23);
do {
$t24 = ($l4 !== 0);
if ($t24) { break 1; }
F663::run(($l1 + 88) & 0xFFFFFFFF);
} while (false);
$t25 = __loadI32($l1 + 88);
$t26 = __loadI64($l1 + 96);
$l8 = $t26;
F90::run(($l1 + 152) & 0xFFFFFFFF, (($l8 === 0)) ? 437376 : $t25, $l8);
F118::run(($l1 + 88) & 0xFFFFFFFF);
F88::run(($l1 + 152) & 0xFFFFFFFF, 10);
$l7 = __add64($l7, -1);
$l5 = ($l5 + 32) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t27 = __loadI64(0 + 437080);
$l7 = $t27;
$l8 = $l7 & 4294967295;
__storeI64(0 + 437080, ((($l8 === 4294967295)) ? 4294967295 : (__add64($l8, 1))) | ($l7 & -4294967296));
F664::run($l2, ($l2) ? ((($l4 === 0)) ? $l3 : 0) : $l3, $l4);
__storeI6432(0 + 437080, $l7);
F120::run(($l1 + 24) & 0xFFFFFFFF, ($l1 + 120) & 0xFFFFFFFF);
$t28 = __loadI64($l1 + 32);
$l7 = $t28;
$t29 = __loadI32($l1 + 24);
$l5 = $t29;
F120::run(($l1 + 8) & 0xFFFFFFFF, ($l1 + 152) & 0xFFFFFFFF);
$t30 = __loadI32($l1 + 8);
$t31 = __loadI64($l1 + 16);
$t32 = F523::run($l0, $l5, $l7, $t30, $t31, 1);
F118::run(($l1 + 120) & 0xFFFFFFFF);
F118::run(($l1 + 152) & 0xFFFFFFFF);
} while (false);
F519::run($l0);
$__bloodpdfEngineG0 = ($l1 + 208) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1577328733, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(1577328733, 57);
throw new \RuntimeException('wasm trap: unreachable');
}
}
