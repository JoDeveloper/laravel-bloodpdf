<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2206 {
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
$l3 = ($__bloodpdfEngineG0 - 208) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l1 + 712);
$l4 = $t0;
$t1 = ($l4 === 0);
if ($t1) { break 1; }
do {
$t2 = $l2 & 1;
if ($t2) { break 1; }
__storeI328($l0, 0);
break 9;
} while (false);
$t3 = __loadI64($l1 + 688);
$t4 = __loadI64($l1 + 672);
$t5 = __add64($l4, $t3);
$l4 = $t4;
$t6 = __loadI64($l1 + 664);
$l4 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t6;
$t7 = __loadI64($l1 + 752);
$l5 = $t7;
$l6 = __sub64($l4, $l5);
F97::run(($l3 + 184) & 0xFFFFFFFF, __add64($t5, ((__ltu64($l4, $l6)) ? 0 : $l6)));
$l7 = ($l1 + 656) & 0xFFFFFFFF;
do {
$t8 = !__ltu64($l5, $l4);
if ($t8) { break 1; }
$t9 = __loadI64($l1 + 672);
$l4 = $t9;
$t10 = __loadI64($l1 + 664);
$l8 = (int)(($l4 < -6917529027641081856));
$l5 = ($l8) ? ((__shru64($l4, 56)) & 31) : $t10;
$t11 = __loadI64($l1 + 752);
$l4 = $t11;
$t12 = __ltu64($l5, $l4);
if ($t12) { break 5; }
$t13 = __loadI32($l1 + 656);
$l8 = ($l8) ? $l7 : $t13;
$l9 = ($l4 & 0xFFFFFFFF);
do {
$t14 = ($l5 === $l4);
if ($t14) { break 1; }
$t15 = __loadI328S((($l8 + $l9) & 0xFFFFFFFF));
$t16 = (__s32($t15) <= __s32(4294967231));
if ($t16) { break 7; }
} while (false);
F98::run(($l3 + 184) & 0xFFFFFFFF, ($l8 + $l9) & 0xFFFFFFFF, __sub64($l5, $l4));
} while (false);
do {
$t17 = __loadI64($l1 + 672);
$t18 = ($t17 < 1);
if ($t18) { break 1; }
F64::run($l7);
} while (false);
__storeI64($l1 + 660, 0);
__storeI32($l1 + 656, 1097345);
__storeI64($l1 + 668, 0);
__storeI32($l1 + 676, 0);
do {
$t19 = __loadI64($l1 + 688);
$l4 = $t19;
$t20 = ($l4 === 0);
if ($t20) { break 1; }
$t21 = __loadI32($l1 + 680);
F214::run(($l3 + 184) & 0xFFFFFFFF, $t21, $l4);
$t22 = __loadI64($l1 + 688);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
__storeI64($l1 + 688, 0);
} while (false);
$l7 = ($l1 + 704) & 0xFFFFFFFF;
$t24 = __loadI32($l1 + 704);
$t25 = __loadI64($l1 + 712);
$l4 = $t25;
F214::run(($l3 + 184) & 0xFFFFFFFF, (($l4 === 0)) ? 1298624 : $t24, $l4);
do {
$t26 = __loadI64($l1 + 720);
$t27 = ($t26 === 0);
if ($t27) { break 1; }
$t28 = __loadI6432U($l7);
F85::run($t28);
} while (false);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
$t29 = __loadI64($l3 + 184);
__storeI64($l3 + 56, $t29);
$t30 = __loadI64($l3 + 192);
__storeI64($l3 + 64, $t30);
$t31 = __loadI64($l3 + 200);
__storeI64($l3 + 72, $t31);
F2207::run($l1, ($l3 + 56) & 0xFFFFFFFF);
break 2;
} while (false);
$t32 = (($l2 & 1) === 0);
if ($t32) { break 2; }
} while (false);
$t33 = __loadI64($l1 + 688);
$l5 = $t33;
$t34 = ($l5 === 0);
if ($t34) { break 1; }
$t35 = __loadI64($l1 + 672);
$l4 = $t35;
$t36 = __loadI64($l1 + 664);
$l4 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $t36;
$t37 = __loadI64($l1 + 752);
$l6 = $t37;
$l10 = __sub64($l4, $l6);
F97::run(($l3 + 160) & 0xFFFFFFFF, __add64(((__ltu64($l4, $l10)) ? 0 : $l10), $l5));
$l8 = ($l1 + 656) & 0xFFFFFFFF;
do {
$t38 = !__ltu64($l6, $l4);
if ($t38) { break 1; }
$t39 = __loadI64($l1 + 672);
$l4 = $t39;
$t40 = __loadI64($l1 + 664);
$l7 = (int)(($l4 < -6917529027641081856));
$l5 = ($l7) ? ((__shru64($l4, 56)) & 31) : $t40;
$t41 = __loadI64($l1 + 752);
$l4 = $t41;
$t42 = __ltu64($l5, $l4);
if ($t42) { break 5; }
$t43 = __loadI32($l1 + 656);
$l7 = ($l7) ? $l8 : $t43;
$l9 = ($l4 & 0xFFFFFFFF);
do {
$t44 = ($l5 === $l4);
if ($t44) { break 1; }
$t45 = __loadI328S((($l7 + $l9) & 0xFFFFFFFF));
$t46 = (__s32($t45) <= __s32(4294967231));
if ($t46) { break 7; }
} while (false);
F98::run(($l3 + 160) & 0xFFFFFFFF, ($l7 + $l9) & 0xFFFFFFFF, __sub64($l5, $l4));
} while (false);
$t47 = __loadI32($l1 + 680);
$t48 = __loadI64($l1 + 688);
$l4 = $t48;
F214::run(($l3 + 160) & 0xFFFFFFFF, (($l4 === 0)) ? 1298624 : $t47, $l4);
do {
$t49 = __loadI64($l1 + 688);
$t50 = ($t49 === 0);
if ($t50) { break 1; }
__storeI64($l1 + 688, 0);
} while (false);
F267::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 160) & 0xFFFFFFFF);
$t51 = __loadI64($l3 + 24);
$l4 = $t51;
$t52 = __loadI64($l3 + 16);
$l5 = $t52;
$t53 = __loadI32($l3 + 8);
$l7 = $t53;
do {
$t54 = __loadI64($l1 + 672);
$t55 = ($t54 < 1);
if ($t55) { break 1; }
F64::run($l8);
} while (false);
__storeI64($l1 + 752, 0);
__storeI64($l1 + 672, $l4);
__storeI64($l1 + 664, $l5);
__storeI32($l1 + 660, 0);
__storeI32($l1 + 656, $l7);
} while (false);
$t56 = __loadI64($l1 + 656);
$l6 = $t56;
$t57 = __loadI64($l1 + 664);
$l5 = $t57;
__storeI64($l1 + 660, 0);
__storeI32($l1 + 656, 1097345);
$t58 = __loadI64($l1 + 672);
$l4 = $t58;
__storeI64($l1 + 668, 0);
__storeI32($l1 + 676, 0);
__storeI64($l3 + 152, $l4);
__storeI64($l3 + 144, $l5);
__storeI64($l3 + 136, $l6);
F678::run(($l3 + 80) & 0xFFFFFFFF, $l1, ($l3 + 136) & 0xFFFFFFFF, $l2);
do {
do {
$t59 = __loadI64($l1 + 752);
$t60 = !__ltu64($t59, ((($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5));
if ($t60) { break 1; }
$l2 = ($l1 + 656) & 0xFFFFFFFF;
$t61 = __loadI64($l3 + 152);
__storeI64($l3 + 48, $t61);
$t62 = __loadI64($l3 + 144);
__storeI64($l3 + 40, $t62);
$t63 = __loadI64($l3 + 136);
__storeI64($l3 + 32, $t63);
do {
$t64 = __loadI64($l1 + 672);
$t65 = ($t64 < 1);
if ($t65) { break 1; }
F64::run($l2);
} while (false);
$t66 = __loadI64($l3 + 48);
__storeI64($l2 + 16, $t66);
$t67 = __loadI64($l3 + 40);
__storeI64($l2 + 8, $t67);
$t68 = __loadI64($l3 + 32);
__storeI64($l2, $t68);
break 2;
} while (false);
do {
$t69 = ($l4 < 1);
if ($t69) { break 1; }
F64::run(($l3 + 136) & 0xFFFFFFFF);
} while (false);
__storeI64($l1 + 752, 0);
} while (false);
__copy($__bloodpdfEngineM, $l0, ($l3 + 80) & 0xFFFFFFFF, 56);
break 5;
} while (false);
F48::run(2114635607, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(2114635607, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2114635607, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F52::run(2114635607, 125);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l3 + 208) & 0xFFFFFFFF;
}
}
