<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2100 {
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
$l4 = ($__bloodpdfEngineG0 - 240) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
do {
do {
$t0 = __loadI64($l2 + 16);
$l5 = $t0;
$t1 = __loadI64($l2 + 8);
$l6 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t1;
$t2 = __ltu64($l6, 2);
if ($t2) { break 1; }
$t3 = __loadI64($l3 + 16);
$l5 = $t3;
$t4 = __loadI64($l3 + 8);
$l7 = (($l5 < -6917529027641081856)) ? ((__shru64($l5, 56)) & 31) : $t4;
$t5 = !__ltu64($l6, $l7);
if ($t5) { break 1; }
do {
$t6 = __loadI64($l1 + 16);
$l8 = $t6;
$t7 = __loadI64($l1 + 8);
$l9 = (($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t7;
$t8 = !__ltu64($l9, $l6);
if ($t8) { break 1; }
$t9 = __loadI64($l1 + 16);
$l5 = $t9;
__storeI64($l4 + 176, $l5);
$t10 = __loadI64($l1 + 8);
__storeI64($l4 + 168, $t10);
$t11 = __loadI64($l1);
__storeI64($l4 + 160, $t11);
do {
do {
$t12 = ($l5 > 0);
if ($t12) { break 1; }
$t13 = ($l5 !== -5764607523034234880);
if ($t13) { break 2; }
} while (false);
F179::run(($l4 + 160) & 0xFFFFFFFF);
$t14 = __loadI64($l4 + 176);
$l5 = $t14;
} while (false);
$t15 = __loadI64($l4 + 168);
$l10 = $t15;
$t16 = __loadI32($l4 + 164);
$l1 = $t16;
$t17 = __loadI32($l4 + 160);
$l2 = $t17;
break 6;
} while (false);
F2022::run(($l4 + 64) & 0xFFFFFFFF, $l1, 0, $l9, $l2);
do {
do {
$t18 = __loadI64($l4 + 64);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$t20 = __loadI64($l4 + 72);
$l11 = $t20;
$t21 = ($l11 !== $l9);
if ($t21) { break 2; }
} while (false);
$t22 = __loadI64($l1 + 16);
$l5 = $t22;
__storeI64($l4 + 152, $l5);
$t23 = __loadI64($l1 + 8);
__storeI64($l4 + 144, $t23);
$t24 = __loadI64($l1);
__storeI64($l4 + 136, $t24);
do {
do {
$t25 = ($l5 > 0);
if ($t25) { break 1; }
$t26 = ($l5 !== -5764607523034234880);
if ($t26) { break 2; }
} while (false);
F179::run(($l4 + 136) & 0xFFFFFFFF);
$t27 = __loadI64($l4 + 152);
$l5 = $t27;
} while (false);
$t28 = __loadI64($l4 + 144);
$l10 = $t28;
$t29 = __loadI32($l4 + 140);
$l1 = $t29;
$t30 = __loadI32($l4 + 136);
$l2 = $t30;
break 6;
} while (false);
__storeI64($l4 + 208, 0);
__storeI64($l4 + 216, 0);
__storeI64($l4 + 224, 0);
__storeI64($l4 + 232, 0);
$t31 = __ltu64(23, $l7);
if ($t31) { break 3; }
$t32 = !__ltu64($l9, 24);
if ($t32) { break 3; }
$l10 = __add64($l11, $l7);
$t33 = __ltu64(23, $l10);
if ($t33) { break 3; }
$t34 = __loadI32($l3);
$l12 = (($l5 < -6917529027641081856)) ? $l3 : $t34;
$t35 = __loadI32($l1);
$l13 = (($l8 < -6917529027641081856)) ? $l1 : $t35;
$l14 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t36 = ($l14 === 24);
if ($t36) { break 2; }
__storeI328((((($l4 + 112) & 0xFFFFFFFF) + $l14) & 0xFFFFFFFF), 0);
$l14 = ($l14 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t37 = __loadI64($l4 + 128);
__storeI64($l4 + 200, $t37);
$t38 = __loadI64($l4 + 120);
__storeI64($l4 + 192, $t38);
$t39 = __loadI64($l4 + 112);
__storeI64($l4 + 184, $t39);
F2017::run(($l4 + 184) & 0xFFFFFFFF, 0, $l13, $l9, 0, $l11);
F2017::run(($l4 + 184) & 0xFFFFFFFF, $l11, $l12, $l7, 0, $l7);
break 2;
} while (false);
F42::run(445056354);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l11, $l6);
F2022::run(($l4 + 48) & 0xFFFFFFFF, $l1, $l5, $l9, $l2);
$t40 = __loadI64($l4 + 56);
$t41 = __loadI64($l4 + 48);
$l11 = (($t41 === 0)) ? $l9 : $t40;
$l8 = __sub64($l11, $l5);
$t42 = __ltu64((__sub64(23, $l10)), $l8);
if ($t42) { break 2; }
F2017::run(($l4 + 184) & 0xFFFFFFFF, $l10, $l13, $l9, $l5, $l8);
$l10 = __add64($l8, $l10);
$t43 = ($l11 === $l9);
if ($t43) { break 3; }
do {
$t44 = __ltu64((__sub64(23, $l10)), $l7);
if ($t44) { break 1; }
F2017::run(($l4 + 184) & 0xFFFFFFFF, $l10, $l12, $l7, 0, $l7);
$l10 = __add64($l10, $l7);
continue 2;
} while (false);
break;
}
$l5 = $l11;
} while (false);
F520::run(($l4 + 80) & 0xFFFFFFFF, __add64($l9, $l7));
F118::run(($l4 + 208) & 0xFFFFFFFF);
$t45 = __loadI64($l4 + 104);
__storeI64($l4 + 232, $t45);
$t46 = __loadI64($l4 + 96);
__storeI64($l4 + 224, $t46);
$t47 = __loadI64($l4 + 88);
__storeI64($l4 + 216, $t47);
$t48 = __loadI64($l4 + 80);
__storeI64($l4 + 208, $t48);
$t49 = !__ltu64($l10, 25);
if ($t49) { break 2; }
F90::run(($l4 + 208) & 0xFFFFFFFF, ($l4 + 184) & 0xFFFFFFFF, $l10);
break 4;
} while (false);
F118::run(($l4 + 208) & 0xFFFFFFFF);
do {
$t50 = !__ltu64($l10, 25);
if ($t50) { break 1; }
F1443::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 184) & 0xFFFFFFFF, $l10, 890112709);
$t51 = __loadI64($l4 + 40);
$l5 = $t51;
$t52 = __loadI64($l4 + 32);
$l10 = $t52;
$t53 = __loadI32($l4 + 28);
$l1 = $t53;
$t54 = __loadI32($l4 + 24);
$l2 = $t54;
break 5;
} while (false);
F41::run(445056354, 176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(445056354, 189);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F520::run(($l4 + 80) & 0xFFFFFFFF, $l9);
F118::run(($l4 + 208) & 0xFFFFFFFF);
$t55 = __loadI64($l4 + 104);
__storeI64($l4 + 232, $t55);
$t56 = __loadI64($l4 + 96);
__storeI64($l4 + 224, $t56);
$t57 = __loadI64($l4 + 88);
__storeI64($l4 + 216, $t57);
$t58 = __loadI64($l4 + 80);
__storeI64($l4 + 208, $t58);
F2101::run(($l4 + 208) & 0xFFFFFFFF, $l1, 0, $l11);
F89::run(($l4 + 208) & 0xFFFFFFFF, $l3);
$l5 = __add64($l11, $l6);
} while (false);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
F2022::run(($l4 + 8) & 0xFFFFFFFF, $l1, $l5, $l9, $l2);
do {
do {
$t59 = __loadI64($l4 + 8);
$t60 = ($t59 === 0);
if ($t60) { break 1; }
$t61 = __loadI64($l4 + 16);
$l10 = $t61;
$t62 = ($l10 !== $l9);
if ($t62) { break 2; }
} while (false);
F2101::run(($l4 + 208) & 0xFFFFFFFF, $l1, $l5, __sub64($l9, $l5));
$t63 = __loadI64($l4 + 232);
$l10 = $t63;
$t64 = __loadI64($l4 + 216);
$l5 = $t64;
$t65 = __loadI32($l4 + 208);
$l1 = $t65;
$t66 = __ltu64((($l1) ? ((__ltu64($l10, $l5)) ? $l10 : $l5) : $l5), $l10);
if ($t66) { break 3; }
$t67 = __loadI64($l4 + 224);
$l9 = $t67;
$l5 = 0;
do {
do {
$t68 = ($l10 === 0);
if ($t68) { break 1; }
$l5 = $l9;
$l2 = $l1;
break 2;
} while (false);
$l2 = 0;
$t69 = ($l9 === 0);
if ($t69) { break 1; }
F70::run($l1);
} while (false);
$l1 = 0;
break 4;
} while (false);
F2101::run(($l4 + 208) & 0xFFFFFFFF, $l1, $l5, __sub64($l10, $l5));
F89::run(($l4 + 208) & 0xFFFFFFFF, $l3);
$l5 = __add64($l10, $l6);
continue 1;
}
} while (false);
F41::run(445056354, 257);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI32($l0, $l2);
__storeI32($l0 + 4, $l1);
__storeI64($l0 + 8, $l10);
__storeI64($l0 + 16, $l5);
$__bloodpdfEngineG0 = ($l4 + 240) & 0xFFFFFFFF;
}
}
