<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F687 {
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
$l14 = 0;
$l15 = 0;
$l3 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$t0 = __loadI64($l1 + 16);
$l4 = $t0;
$t1 = __loadI64($l1 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? ((__shru64($l4, 56)) & 31) : $t1;
$t2 = __loadI32($l1);
$l7 = ($l5) ? $l1 : $t2;
$l8 = 0;
$l9 = 16;
$l10 = 0;
$l11 = 0;
$l4 = 0;
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t3 = __ltu64($l6, $l4);
if ($t3) { break 2; }
do {
do {
$t4 = F1409::run($l1, $l4, $l2, 0);
$l12 = $t4;
$t5 = __ltu64($l12, $l6);
if ($t5) { break 1; }
$l5 = ($l4 & 0xFFFFFFFF);
do {
$t6 = ($l6 === $l4);
if ($t6) { break 1; }
$t7 = __loadI328S((($l7 + $l5) & 0xFFFFFFFF));
$t8 = (__s32($t7) <= __s32(4294967231));
if ($t8) { break 6; }
} while (false);
__storeI64($l3 + 128, -5764607523034234880);
__storeI32($l3 + 116, 0);
__storeI64($l3 + 120, __sub64($l6, $l4));
__storeI32($l3 + 112, ($l7 + $l5) & 0xFFFFFFFF);
F59::run(($l3 + 64) & 0xFFFFFFFF, ($l3 + 112) & 0xFFFFFFFF);
$t9 = __loadI64($l3 + 80);
$l4 = $t9;
__storeI64($l3 + 152, $l4);
$t10 = __loadI64($l3 + 72);
$l12 = $t10;
__storeI64($l3 + 144, $l12);
$t11 = __loadI64($l3 + 64);
__storeI64($l3 + 136, $t11);
$t12 = ((((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l12) | $l11) === 0);
if ($t12) { break 2; }
do {
$t13 = __ltu64($l11, $l8);
if ($t13) { break 1; }
F68::run(($l3 + 48) & 0xFFFFFFFF, $l10, $l11, $l8, 24, 2361527943);
$t14 = __loadI32($l3 + 48);
$l10 = $t14;
$t15 = __loadI64($l3 + 56);
$l8 = $t15;
} while (false);
$t16 = __loadI64($l3 + 136);
$l4 = $t16;
$t17 = __loadI64($l3 + 144);
$l12 = $t17;
$l5 = ($l10 + (__mul32((($l11 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t18 = __loadI64($l3 + 152);
__storeI64($l5 + 16, $t18);
__storeI64($l5 + 8, $l12);
__storeI64($l5, $l4);
$l11 = __add64($l11, 1);
break 4;
} while (false);
$t19 = __ltu64($l12, $l4);
if ($t19) { break 5; }
$l5 = ($l7 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t20 = __loadI328S($l5);
$t21 = (__s32($t20) <= __s32(4294967231));
if ($t21) { break 6; }
$t22 = __loadI328S((($l7 + (($l12 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t23 = (__s32($t22) <= __s32(4294967231));
if ($t23) { break 7; }
__storeI64($l3 + 104, -5764607523034234880);
__storeI32($l3 + 92, 0);
__storeI32($l3 + 88, $l5);
__storeI64($l3 + 96, __sub64($l12, $l4));
F59::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 88) & 0xFFFFFFFF);
$t24 = __loadI64($l3 + 40);
$l4 = $t24;
$t25 = __loadI64($l3 + 32);
$l13 = $t25;
$t26 = __loadI32($l3 + 28);
$l14 = $t26;
$t27 = __loadI32($l3 + 24);
$l15 = $t27;
do {
$t28 = __ltu64($l11, $l8);
if ($t28) { break 1; }
F68::run(($l3 + 8) & 0xFFFFFFFF, $l10, $l11, $l8, 24, 2361527943);
$t29 = __loadI32($l3 + 8);
$l10 = $t29;
$t30 = __loadI64($l3 + 16);
$l8 = $t30;
} while (false);
$l5 = ($l10 + $l9) & 0xFFFFFFFF;
__storeI64($l5, $l4);
__storeI64((($l5 + 4294967288) & 0xFFFFFFFF), $l13);
__storeI32((($l5 + 4294967284) & 0xFFFFFFFF), $l14);
__storeI32((($l5 + 4294967280) & 0xFFFFFFFF), $l15);
$l9 = ($l9 + 24) & 0xFFFFFFFF;
$l4 = __add64($l12, 1);
$l11 = __add64($l11, 1);
continue 2;
} while (false);
break;
}
$l11 = 0;
$t31 = ($l4 < 1);
if ($t31) { break 1; }
F61::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, $l8);
__storeI64($l0 + 8, $l11);
__storeI32($l0 + 4, 0);
__storeI32($l0, $l10);
$__bloodpdfEngineG0 = ($l3 + 160) & 0xFFFFFFFF;
return;
} while (false);
F46::run(1180763971, 39);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1180763971, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1180763971, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(1180763971, 28);
throw new \RuntimeException('wasm trap: unreachable');
}
}
