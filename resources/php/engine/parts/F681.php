<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F681 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l6 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$l7 = ($l0 + 8) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l4 + 16);
$l8 = $t0;
$t1 = __loadI64($l4 + 8);
$t2 = (((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t1) !== 0);
if ($t2) { break 1; }
$t3 = __loadI32($l3);
$l1 = $t3;
$l4 = ($l1 + 1) & 0xFFFFFFFF;
$t4 = ($l4 === 0);
if ($t4) { break 2; }
__storeI32($l3, $l4);
do {
$t5 = __loadI64($l5 + 16);
$l8 = $t5;
$t6 = __loadI64($l5 + 8);
$t7 = (((int)((((($l8 < -6917529027641081856)) ? ((__shru64($l8, 56)) & 31) : $t6) === 0))) === 0);
if ($t7) { break 1; }
__storeI64($l6 + 192, 0);
__storeI64($l6 + 184, 7);
__storeI32($l6 + 180, 0);
__storeI32($l6 + 176, 272572);
$l4 = ($l6 + 176) & 0xFFFFFFFF;
break 8;
} while (false);
__storeI64($l6 + 156, 0);
__storeI32($l6 + 152, 309776);
__storeI64($l6 + 164, 0);
__storeI32($l6 + 172, 0);
F300::run($l5, ($l6 + 152) & 0xFFFFFFFF);
$t8 = __loadI64($l6 + 160);
$l8 = $t8;
$t9 = __loadI64($l6 + 168);
$l9 = $t9;
$t10 = ($l9 > 0);
if ($t10) { break 5; }
break 6;
} while (false);
$t11 = F492::run($l1, $l4);
$l8 = $t11;
$t12 = (($l8 & 255) === 1);
if ($t12) { break 3; }
$t13 = __loadI32($l3);
$l5 = $t13;
$l10 = ($l5 + 1) & 0xFFFFFFFF;
$t14 = ($l10 === 0);
if ($t14) { break 2; }
__storeI32($l3, $l10);
$t15 = __loadI64($l4);
__storeI64($l6 + 80, $t15);
$t16 = __loadI64($l4 + 8);
__storeI64($l6 + 88, $t16);
$t17 = __loadI64($l4 + 16);
$l8 = $t17;
__storeI64($l6 + 96, $l8);
do {
do {
$t18 = ($l8 > 0);
if ($t18) { break 1; }
$t19 = ($l8 !== -5764607523034234880);
if ($t19) { break 2; }
} while (false);
F179::run(($l6 + 80) & 0xFFFFFFFF);
$t20 = __loadI64($l6 + 96);
$l8 = $t20;
} while (false);
$t21 = __loadI32($l6 + 80);
$t22 = __loadI32($l6 + 84);
$t23 = __loadI64($l6 + 88);
F403::run($l1, $t21, $t22, $t23, $l8, $l5);
$t24 = __loadI64($l4 + 16);
$l8 = $t24;
__storeI64($l6 + 72, $l8);
$t25 = __loadI64($l4 + 8);
__storeI64($l6 + 64, $t25);
$t26 = __loadI64($l4);
__storeI64($l6 + 56, $t26);
do {
do {
$t27 = ($l8 > 0);
if ($t27) { break 1; }
$t28 = ($l8 !== -5764607523034234880);
if ($t28) { break 2; }
} while (false);
F179::run(($l6 + 56) & 0xFFFFFFFF);
} while (false);
$t29 = __loadI32($l2);
$l3 = $t29;
do {
$t30 = __loadI64($l2 + 8);
$l8 = $t30;
$t31 = __loadI64($l2 + 16);
$l9 = $t31;
$t32 = __ltu64($l8, $l9);
if ($t32) { break 1; }
F68::run(($l6 + 40) & 0xFFFFFFFF, $l3, $l8, $l9, 24, 527275745);
$t33 = __loadI32($l6 + 40);
$l3 = $t33;
$t34 = __loadI64($l6 + 48);
$l9 = $t34;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l9);
__storeI32($l2, $l3);
} while (false);
$t35 = __loadI64($l4 + 16);
__storeI64($l7 + 16, $t35);
__storeI64($l2 + 8, __add64($l8, 1));
$t36 = __loadI64($l4);
__storeI64($l7, $t36);
$t37 = __loadI64($l4 + 8);
__storeI64($l7 + 8, $t37);
$l4 = ($l3 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t38 = __loadI64($l6 + 72);
__storeI64($l4 + 16, $t38);
$t39 = __loadI64($l6 + 64);
__storeI64($l4 + 8, $t39);
$t40 = __loadI64($l6 + 56);
__storeI64($l4, $t40);
do {
do {
$t41 = __loadI64($l0 + 24);
$l8 = $t41;
$t42 = ($l8 > 0);
if ($t42) { break 1; }
$t43 = ($l8 !== -5764607523034234880);
if ($t43) { break 2; }
} while (false);
F179::run($l7);
} while (false);
__storeI32($l0, $l5);
break 7;
} while (false);
F38::run(263637872, 9);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(263637872, 62);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = ((__shru64($l8, 32)) & 0xFFFFFFFF);
$t44 = __loadI64($l4 + 16);
__storeI64($l7 + 16, $t44);
$t45 = __loadI64($l4 + 8);
__storeI64($l7 + 8, $t45);
$t46 = __loadI64($l4);
__storeI64($l7, $t46);
do {
do {
$t47 = __loadI64($l0 + 24);
$l8 = $t47;
$t48 = ($l8 > 0);
if ($t48) { break 1; }
$t49 = ($l8 !== -5764607523034234880);
if ($t49) { break 2; }
} while (false);
F179::run($l7);
} while (false);
__storeI32($l0, $l2);
break 4;
} while (false);
$l11 = __add64($l8, 8);
$t50 = __ltu64($l9, $l11);
if ($t50) { break 1; }
$t51 = __loadI32($l6 + 152);
__storeI64((($t51 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF), 6876556200912052014);
__storeI64($l6 + 160, $l11);
$l4 = ($l6 + 152) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l6 + 216, $l9);
__storeI64($l6 + 208, $l8);
$t52 = __loadI64($l6 + 152);
__storeI64($l6 + 200, $t52);
F301::run(($l6 + 16) & 0xFFFFFFFF, (($l6 + 200) & 0xFFFFFFFF), 272571, 8, 527275745);
$t53 = __loadI64($l6 + 32);
__storeI64($l6 + 168, $t53);
$t54 = __loadI64($l6 + 24);
__storeI64($l6 + 160, $t54);
$t55 = __loadI64($l6 + 16);
__storeI64($l6 + 152, $t55);
$l4 = ($l6 + 152) & 0xFFFFFFFF;
} while (false);
F691::run($l1, $l4);
$t56 = __loadI64($l4 + 16);
$l8 = $t56;
__storeI64($l6 + 144, $l8);
$t57 = __loadI64($l4 + 8);
$l9 = $t57;
__storeI64($l6 + 136, $l9);
$t58 = __loadI64($l4);
$l11 = $t58;
__storeI64($l6 + 128, $l11);
__storeI64($l6 + 120, $l8);
__storeI64($l6 + 104, $l11);
__storeI64($l6 + 112, $l9);
do {
do {
$t59 = ($l8 > 0);
if ($t59) { break 1; }
$t60 = ($l8 !== -5764607523034234880);
if ($t60) { break 2; }
} while (false);
F179::run(($l6 + 104) & 0xFFFFFFFF);
} while (false);
$t61 = __loadI32($l2);
$l4 = $t61;
do {
$t62 = __loadI64($l2 + 8);
$l8 = $t62;
$t63 = __loadI64($l2 + 16);
$l9 = $t63;
$t64 = __ltu64($l8, $l9);
if ($t64) { break 1; }
F68::run($l6, $l4, $l8, $l9, 24, 527275745);
$t65 = __loadI32($l6);
$l4 = $t65;
$t66 = __loadI64($l6 + 8);
$l9 = $t66;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l9);
__storeI32($l2, $l4);
} while (false);
__storeI32($l0, $l1);
$t67 = __loadI64($l6 + 128);
__storeI64($l7, $t67);
$t68 = __loadI64($l6 + 136);
__storeI64($l7 + 8, $t68);
$t69 = __loadI64($l6 + 144);
__storeI64($l7 + 16, $t69);
__storeI64($l2 + 8, __add64($l8, 1));
$l4 = ($l4 + (__mul32((($l8 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF;
$t70 = __loadI64($l6 + 120);
__storeI64($l4 + 16, $t70);
$t71 = __loadI64($l6 + 112);
__storeI64($l4 + 8, $t71);
$t72 = __loadI64($l6 + 104);
__storeI64($l4, $t72);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 224) & 0xFFFFFFFF;
}
}
