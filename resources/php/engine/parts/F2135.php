<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2135 {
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
$l14 = 0;
$l4 = ($__bloodpdfEngineG0 - 192) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = __sub64($l3, $l2);
$l6 = ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t0 = __loadI32($l0);
$l7 = $t0;
$l8 = (($l4 + 168) & 0xFFFFFFFF);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t1 = __ltu64($l5, 24);
if ($t1) { break 2; }
$t2 = !__ltu64($l2, 330);
if ($t2) { break 3; }
F803::run(($l4 + 24) & 0xFFFFFFFF, $l6, 23, 1509466665);
$t3 = __loadI64($l4 + 40);
$l9 = $t3;
__storeI64($l4 + 136, $l9);
$t4 = __loadI64($l4 + 32);
$l10 = $t4;
__storeI64($l4 + 128, $l10);
$t5 = __loadI32($l4 + 28);
$l11 = $t5;
__storeI32($l4 + 124, $l11);
$t6 = __loadI32($l4 + 24);
$l12 = $t6;
__storeI32($l4 + 120, $l12);
do {
do {
$t7 = __loadI64($l0 + 16);
$l13 = $t7;
$t8 = __loadI64($l0 + 8);
$l14 = $t8;
$t9 = ((int)(($l13 !== (PHP_INT_MIN)))) & ((int)((($l13 | $l14) !== 0)));
if ($t9) { break 1; }
$t10 = __ltu64(-6917529027641081857, $l9);
if ($t10) { break 1; }
__storeI64($l0 + 16, $l9);
__storeI64($l0 + 8, $l10);
__storeI32($l0 + 4, $l11);
__storeI32($l0, $l12);
$l7 = $l12;
break 2;
} while (false);
do {
$l11 = (int)(($l9 < -6917529027641081856));
$l10 = ($l11) ? ((__shru64($l9, 56)) & 31) : $l10;
$t11 = ($l10 === 0);
if ($t11) { break 1; }
$l12 = ($l11) ? (($l4 + 120) & 0xFFFFFFFF) : $l12;
do {
$t12 = __ltu64($l13, $l14);
if ($t12) { break 1; }
$t13 = __ltu64((__sub64($l13, $l14)), $l10);
if ($t13) { break 1; }
$t14 = ($l13 < 1);
if ($t14) { break 1; }
$t15 = ($l7 === 0);
if ($t15) { break 1; }
do {
$l11 = ($l10 & 0xFFFFFFFF);
$t16 = ($l11 === 0);
if ($t16) { break 1; }
__copy($__bloodpdfEngineM, ($l7 + (($l14 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l12, $l11);
} while (false);
__storeI64($l0 + 8, __add64($l14, $l10));
break 2;
} while (false);
__storeI64($l4 + 184, $l13);
__storeI64($l4 + 176, $l14);
__storeI32($l4 + 168, $l7);
$t17 = __loadI32($l0 + 4);
__storeI32($l4 + 172, $t17);
F265::run($l4, $l8, $l12, $l10, 1509466665);
$t18 = __loadI32($l4);
$l7 = $t18;
$t19 = __loadI32($l4 + 4);
$l12 = $t19;
$t20 = __loadI64($l4 + 8);
$l13 = $t20;
$t21 = __loadI64($l4 + 16);
__storeI64($l0 + 16, $t21);
__storeI64($l0 + 8, $l13);
__storeI32($l0 + 4, $l12);
__storeI32($l0, $l7);
} while (false);
$t22 = ($l9 < 1);
if ($t22) { break 1; }
$t23 = __loadI64($l4 + 136);
$t24 = ($t23 < 1);
if ($t24) { break 1; }
F61::run(($l4 + 120) & 0xFFFFFFFF);
} while (false);
$l2 = __add64($l2, 23);
$l5 = __add64($l5, -23);
$l6 = ($l6 + 23) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t25 = !__ltu64($l2, $l3);
if ($t25) { break 1; }
$t26 = !__ltu64($l3, 353);
if ($t26) { break 3; }
F803::run(($l4 + 72) & 0xFFFFFFFF, ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l5, 1509466665);
$t27 = __loadI64($l4 + 88);
$l9 = $t27;
__storeI64($l4 + 112, $l9);
$t28 = __loadI64($l4 + 80);
$l13 = $t28;
__storeI64($l4 + 104, $l13);
$t29 = __loadI32($l4 + 76);
$l12 = $t29;
__storeI32($l4 + 100, $l12);
$t30 = __loadI32($l4 + 72);
$l6 = $t30;
__storeI32($l4 + 96, $l6);
do {
$t31 = __loadI64($l0 + 16);
$l2 = $t31;
$t32 = __loadI64($l0 + 8);
$l5 = $t32;
$t33 = ((int)(($l2 !== (PHP_INT_MIN)))) & ((int)((($l2 | $l5) !== 0)));
if ($t33) { break 1; }
$t34 = __ltu64(-6917529027641081857, $l9);
if ($t34) { break 1; }
__storeI64($l0 + 16, $l9);
__storeI64($l0 + 8, $l13);
__storeI32($l0 + 4, $l12);
__storeI32($l0, $l6);
break 2;
} while (false);
do {
$l12 = (int)(($l9 < -6917529027641081856));
$l13 = ($l12) ? ((__shru64($l9, 56)) & 31) : $l13;
$t35 = ($l13 === 0);
if ($t35) { break 1; }
$l12 = ($l12) ? (($l4 + 96) & 0xFFFFFFFF) : $l6;
$t36 = __loadI32($l0);
$l6 = $t36;
do {
$t37 = __ltu64($l2, $l5);
if ($t37) { break 1; }
$t38 = __ltu64((__sub64($l2, $l5)), $l13);
if ($t38) { break 1; }
$t39 = ($l2 < 1);
if ($t39) { break 1; }
$t40 = ($l6 === 0);
if ($t40) { break 1; }
do {
$l11 = ($l13 & 0xFFFFFFFF);
$t41 = ($l11 === 0);
if ($t41) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + (($l5 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l12, $l11);
} while (false);
__storeI64($l0 + 8, __add64($l5, $l13));
break 2;
} while (false);
__storeI64($l4 + 160, $l2);
__storeI64($l4 + 152, $l5);
__storeI32($l4 + 144, $l6);
$t42 = __loadI32($l0 + 4);
__storeI32($l4 + 148, $t42);
F265::run(($l4 + 48) & 0xFFFFFFFF, (($l4 + 144) & 0xFFFFFFFF), $l12, $l13, 1509466665);
$t43 = __loadI32($l4 + 48);
$l6 = $t43;
$t44 = __loadI32($l4 + 52);
$l12 = $t44;
$t45 = __loadI64($l4 + 56);
$l2 = $t45;
$t46 = __loadI64($l4 + 64);
__storeI64($l0 + 16, $t46);
__storeI64($l0 + 8, $l2);
__storeI32($l0 + 4, $l12);
__storeI32($l0, $l6);
} while (false);
$t47 = ($l9 < 1);
if ($t47) { break 1; }
$t48 = __loadI64($l4 + 112);
$t49 = ($t48 < 1);
if ($t49) { break 1; }
F61::run(($l4 + 96) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l4 + 192) & 0xFFFFFFFF;
return;
} while (false);
F41::run(754733332, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(754733332, 35);
throw new \RuntimeException('wasm trap: unreachable');
}
}
