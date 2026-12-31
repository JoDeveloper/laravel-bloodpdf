<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F460 {
public static function run($l0, $l1, $l2) {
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
$l3 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
$t0 = (($l2 & 1) === 0);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 616);
$l4 = $t1;
$t2 = ($l4 === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l1 + 600);
$l5 = $t3;
$t4 = __loadI64($l1 + 592);
$l5 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t4;
$t5 = __loadI64($l1 + 632);
$l6 = $t5;
$l7 = __sub64($l5, $l6);
F520::run(($l3 + 160) & 0xFFFFFFFF, __add64(((__ltu64($l5, $l7)) ? 0 : $l7), $l4));
$l8 = ($l1 + 584) & 0xFFFFFFFF;
do {
$t6 = !__ltu64($l6, $l5);
if ($t6) { break 1; }
$t7 = __loadI64($l1 + 600);
$l5 = $t7;
$t8 = __loadI64($l1 + 592);
$l9 = (int)(($l5 < -6917529027641081856));
$l4 = ($l9) ? ((__shru64($l5, 56)) & 31) : $t8;
$t9 = __loadI64($l1 + 632);
$l5 = $t9;
$t10 = __ltu64($l4, $l5);
if ($t10) { break 3; }
$t11 = __loadI32($l1 + 584);
$l9 = ($l9) ? $l8 : $t11;
$l10 = ($l5 & 0xFFFFFFFF);
do {
$t12 = ($l4 === $l5);
if ($t12) { break 1; }
$t13 = __loadI328S((($l9 + $l10) & 0xFFFFFFFF));
$t14 = (__s32($t13) <= __s32(4294967231));
if ($t14) { break 5; }
} while (false);
__storeI64($l3 + 48, -5764607523034234880);
__storeI32($l3 + 36, 0);
__storeI64($l3 + 40, __sub64($l4, $l5));
__storeI32($l3 + 32, ($l9 + $l10) & 0xFFFFFFFF);
F89::run(($l3 + 160) & 0xFFFFFFFF, ($l3 + 32) & 0xFFFFFFFF);
} while (false);
$t15 = __loadI32($l1 + 608);
$t16 = __loadI64($l1 + 616);
$l5 = $t16;
F90::run(($l3 + 160) & 0xFFFFFFFF, (($l5 === 0)) ? 437376 : $t15, $l5);
do {
$t17 = __loadI32($l1 + 608);
$t18 = ($t17 === 0);
if ($t18) { break 1; }
$t19 = __loadI64($l1 + 616);
$t20 = ($t19 === 0);
if ($t20) { break 1; }
__storeI64($l1 + 616, 0);
} while (false);
F567::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF);
$t21 = __loadI64($l3 + 24);
$l5 = $t21;
$t22 = __loadI64($l3 + 16);
$l4 = $t22;
$t23 = __loadI32($l3 + 8);
$l9 = $t23;
do {
$t24 = __loadI64($l1 + 600);
$t25 = ($t24 < 1);
if ($t25) { break 1; }
F61::run($l8);
} while (false);
__storeI64($l1 + 632, 0);
__storeI64($l1 + 600, $l5);
__storeI64($l1 + 592, $l4);
__storeI32($l1 + 588, 0);
__storeI32($l1 + 584, $l9);
} while (false);
$t26 = __loadI64($l1 + 584);
$l6 = $t26;
$t27 = __loadI64($l1 + 592);
$l4 = $t27;
__storeI64($l1 + 588, 0);
__storeI32($l1 + 584, 309776);
$t28 = __loadI64($l1 + 600);
$l5 = $t28;
__storeI64($l1 + 596, 0);
__storeI32($l1 + 604, 0);
__storeI64($l3 + 152, $l5);
__storeI64($l3 + 144, $l4);
__storeI64($l3 + 136, $l6);
F579::run(($l3 + 80) & 0xFFFFFFFF, $l1, ($l3 + 136) & 0xFFFFFFFF, $l2);
do {
do {
$t29 = __loadI64($l1 + 632);
$t30 = !__ltu64($t29, ((($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $l4));
if ($t30) { break 1; }
$l2 = ($l1 + 584) & 0xFFFFFFFF;
$t31 = __loadI64($l3 + 152);
__storeI64($l3 + 72, $t31);
$t32 = __loadI64($l3 + 144);
__storeI64($l3 + 64, $t32);
$t33 = __loadI64($l3 + 136);
__storeI64($l3 + 56, $t33);
do {
$t34 = __loadI64($l1 + 600);
$t35 = ($t34 < 1);
if ($t35) { break 1; }
F61::run($l2);
} while (false);
$t36 = __loadI64($l3 + 72);
__storeI64($l2 + 16, $t36);
$t37 = __loadI64($l3 + 64);
__storeI64($l2 + 8, $t37);
$t38 = __loadI64($l3 + 56);
__storeI64($l2, $t38);
break 2;
} while (false);
do {
$t39 = ($l5 < 1);
if ($t39) { break 1; }
F61::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
__storeI64($l1 + 632, 0);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l3 + 80) & 0xFFFFFFFF, 56);
$__bloodpdfEngineG0 = ($l3 + 192) & 0xFFFFFFFF;
return;
} while (false);
F41::run(2114635607, 36);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(2114635607, 36);
throw new \RuntimeException('wasm trap: unreachable');
}
}
