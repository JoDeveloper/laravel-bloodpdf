<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1347 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
do {
$t0 = !__ltu64(23, $l4);
if ($t0) { break 1; }
F2118::run($l0, $l1, $l2, $l3, $l4);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t1 = __loadI64($l0 + 16);
$l6 = $t1;
$t2 = __loadI64($l0 + 8);
$l7 = $t2;
$t3 = (((($l6 < -6917529027641081856)) ? ((__shru64($l6, 56)) & 31) : $l7) === 0);
if ($t3) { break 1; }
$t4 = __ltu64($l4, 17);
if ($t4) { break 3; }
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l8 === 24);
if ($t5) { break 3; }
__storeI328((((($l5 + 144) & 0xFFFFFFFF) + $l8) & 0xFFFFFFFF), 0);
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
__storeI64($l5 + 208, $l3);
__storeI64($l5 + 200, $l2);
__storeI64($l5 + 192, $l1);
F803::run(($l5 + 24) & 0xFFFFFFFF, ($l5 + 192) & 0xFFFFFFFF, $l4, 1829779277);
$t6 = __loadI64($l5 + 40);
$l4 = $t6;
__storeI64($l5 + 112, $l4);
$t7 = __loadI64($l5 + 32);
$l1 = $t7;
__storeI64($l5 + 104, $l1);
$t8 = __loadI32($l5 + 28);
$l9 = $t8;
__storeI32($l5 + 100, $l9);
$t9 = __loadI32($l5 + 24);
$l8 = $t9;
__storeI32($l5 + 96, $l8);
do {
$t10 = ((int)(($l6 !== (PHP_INT_MIN)))) & ((int)((($l6 | $l7) !== 0)));
if ($t10) { break 1; }
$t11 = __ltu64(-6917529027641081857, $l4);
if ($t11) { break 1; }
__storeI64($l0 + 16, $l4);
__storeI64($l0 + 8, $l1);
__storeI32($l0 + 4, $l9);
__storeI32($l0, $l8);
break 8;
} while (false);
do {
$l9 = (int)(($l4 < -6917529027641081856));
$l1 = ($l9) ? ((__shru64($l4, 56)) & 31) : $l1;
$t12 = ($l1 === 0);
if ($t12) { break 1; }
$l9 = ($l9) ? (($l5 + 96) & 0xFFFFFFFF) : $l8;
$t13 = __loadI32($l0);
$l8 = $t13;
do {
$t14 = __ltu64($l6, $l7);
if ($t14) { break 1; }
$t15 = __ltu64((__sub64($l6, $l7)), $l1);
if ($t15) { break 1; }
$t16 = ($l6 < 1);
if ($t16) { break 1; }
$t17 = ($l8 === 0);
if ($t17) { break 1; }
do {
$l10 = ($l1 & 0xFFFFFFFF);
$t18 = ($l10 === 0);
if ($t18) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l9, $l10);
} while (false);
__storeI64($l0 + 8, __add64($l1, $l7));
break 2;
} while (false);
__storeI64($l5 + 280, $l6);
__storeI64($l5 + 272, $l7);
__storeI32($l5 + 264, $l8);
$t19 = __loadI32($l0 + 4);
__storeI32($l5 + 268, $t19);
F265::run($l5, (($l5 + 264) & 0xFFFFFFFF), $l9, $l1, 1829779277);
$t20 = __loadI32($l5);
$l8 = $t20;
$t21 = __loadI32($l5 + 4);
$l9 = $t21;
$t22 = __loadI64($l5 + 8);
$l6 = $t22;
$t23 = __loadI64($l5 + 16);
__storeI64($l0 + 16, $t23);
__storeI64($l0 + 8, $l6);
__storeI32($l0 + 4, $l9);
__storeI32($l0, $l8);
} while (false);
$t24 = ($l4 < 1);
if ($t24) { break 7; }
$t25 = __loadI64($l5 + 112);
$t26 = ($t25 < 1);
if ($t26) { break 7; }
F61::run(($l5 + 96) & 0xFFFFFFFF);
break 7;
} while (false);
__storeI64($l5 + 160, $l3);
__storeI64($l5 + 152, $l2);
__storeI64($l5 + 128, $l2);
__storeI6432($l5 + 120, $l1);
__storeI6432($l5 + 124, __shru64($l1, 32));
$t27 = __loadI64($l5 + 159);
__storeI64($l5 + 136, (__shru64($t27, 8)) | -7566047373982433280);
$t28 = (($l1 & 192) === 128);
if ($t28) { break 2; }
do {
$t29 = ($l4 === 23);
if ($t29) { break 1; }
$t30 = __loadI328S((((($l5 + 120) & 0xFFFFFFFF) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t31 = (__s32($t30) <= __s32(4294967231));
if ($t31) { break 4; }
} while (false);
$t32 = __loadI32($l0);
$l8 = $t32;
do {
$t33 = __ltu64($l6, $l7);
if ($t33) { break 1; }
$t34 = __ltu64((__sub64($l6, $l7)), $l4);
if ($t34) { break 1; }
$t35 = ($l6 < 1);
if ($t35) { break 1; }
$t36 = ($l8 === 0);
if ($t36) { break 1; }
do {
$l9 = ($l4 & 0xFFFFFFFF);
$t37 = ($l9 === 0);
if ($t37) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l5 + 120) & 0xFFFFFFFF, $l9);
} while (false);
__storeI64($l0 + 8, __add64($l7, $l4));
break 7;
} while (false);
__storeI64($l5 + 256, $l6);
__storeI64($l5 + 248, $l7);
__storeI32($l5 + 240, $l8);
$t38 = __loadI32($l0 + 4);
__storeI32($l5 + 244, $t38);
F265::run(($l5 + 72) & 0xFFFFFFFF, (($l5 + 240) & 0xFFFFFFFF), (($l5 + 120) & 0xFFFFFFFF), $l4, 1829779277);
$t39 = __loadI64($l5 + 80);
$l4 = $t39;
$t40 = __loadI32($l5 + 72);
$l8 = $t40;
$t41 = __loadI32($l5 + 76);
$l9 = $t41;
$t42 = __loadI64($l5 + 88);
__storeI64($l0 + 16, $t42);
__storeI32($l0 + 4, $l9);
__storeI32($l0, $l8);
__storeI64($l0 + 8, $l4);
$t43 = __loadI64($l5 + 136);
$t44 = ($t43 < 1);
if ($t44) { break 6; }
F61::run(($l5 + 120) & 0xFFFFFFFF);
break 6;
} while (false);
__storeI64($l5 + 184, -8070450532247928832);
__storeI64($l5 + 176, $l2);
__storeI6432($l5 + 168, $l1);
__storeI6432($l5 + 172, __shru64($l1, 32));
$t45 = (($l1 & 192) === 128);
if ($t45) { break 4; }
do {
$t46 = ($l4 === 16);
if ($t46) { break 1; }
$t47 = __loadI328S((((($l5 + 168) & 0xFFFFFFFF) + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t48 = (__s32($t47) <= __s32(4294967231));
if ($t48) { break 4; }
$t49 = ($l4 === 0);
if ($t49) { break 6; }
} while (false);
$t50 = __loadI32($l0);
$l8 = $t50;
do {
$t51 = __ltu64($l6, $l7);
if ($t51) { break 1; }
$t52 = __ltu64((__sub64($l6, $l7)), $l4);
if ($t52) { break 1; }
$t53 = ($l6 < 1);
if ($t53) { break 1; }
$t54 = ($l8 === 0);
if ($t54) { break 1; }
do {
$l9 = ($l4 & 0xFFFFFFFF);
$t55 = ($l9 === 0);
if ($t55) { break 1; }
__copy($__bloodpdfEngineM, ($l8 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, ($l5 + 168) & 0xFFFFFFFF, $l9);
} while (false);
__storeI64($l0 + 8, __add64($l7, $l4));
break 6;
} while (false);
__storeI64($l5 + 232, $l6);
__storeI64($l5 + 224, $l7);
__storeI32($l5 + 216, $l8);
$t56 = __loadI32($l0 + 4);
__storeI32($l5 + 220, $t56);
F265::run(($l5 + 48) & 0xFFFFFFFF, (($l5 + 216) & 0xFFFFFFFF), (($l5 + 168) & 0xFFFFFFFF), $l4, 1829779277);
$t57 = __loadI32($l5 + 48);
$l8 = $t57;
$t58 = __loadI32($l5 + 52);
$l9 = $t58;
$t59 = __loadI64($l5 + 56);
$l4 = $t59;
$t60 = __loadI64($l5 + 64);
__storeI64($l0 + 16, $t60);
__storeI64($l0 + 8, $l4);
__storeI32($l0 + 4, $l9);
__storeI32($l0, $l8);
$t61 = __loadI64($l5 + 184);
$t62 = ($t61 < 1);
if ($t62) { break 5; }
F61::run(($l5 + 168) & 0xFFFFFFFF);
break 5;
} while (false);
F46::run(914889638, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(914889638, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(914889638, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F46::run(914889638, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l5 + 288) & 0xFFFFFFFF;
}
}
