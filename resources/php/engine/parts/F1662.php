<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1662 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l9 = ($__bloodpdfEngineG0 - 944) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
do {
$t0 = ($l8 > 255);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 8);
$l10 = $t1;
$t2 = (((int)(($l10 === 0))) === 0);
if ($t2) { break 2; }
} while (false);
$t3 = __loadI32($l1);
$t4 = __loadI64($l1 + 8);
$t5 = __loadI64($l1 + 16);
F154::run($t3, $t4, $t5);
break 2;
} while (false);
do {
$t6 = __loadI32($l1);
$l11 = $t6;
$t7 = F1663::run($l11, $l10, $l2, $l4, $l5, 0);
$t8 = $t7 & 1;
if ($t8) { break 1; }
__storeI64($l9 + 128, 0);
__storeI64($l9 + 120, 0);
__storeI64($l9 + 112, 0);
__storeI64($l9 + 144, 0);
__storeI64($l9 + 136, -4436860832214679552);
__storeI64($l9 + 152, 0);
__storeI32($l9 + 160, 0);
$t9 = F1664::run($l11, $l10, $l2, $l4, $l5, $l6, $l7, ($l9 + 112) & 0xFFFFFFFF, 0);
$l11 = $t9;
$t10 = __loadI32($l9 + 112);
$t11 = __loadI64($l9 + 128);
F1665::run($t10, $t11);
$t12 = $l11 & 1;
if ($t12) { break 1; }
F1666::run($l0, $l1, $l8);
break 2;
} while (false);
__storeI64($l9 + 912, 0);
__storeI64($l9 + 904, 0);
__storeI64($l9 + 896, 0);
__storeI64($l9 + 872, 0);
__storeI64($l9 + 880, 0);
__storeI64($l9 + 888, 0);
__storeI64($l9 + 848, 0);
__storeI64($l9 + 856, 0);
__storeI64($l9 + 864, 0);
__storeI64($l9 + 824, 0);
__storeI64($l9 + 832, 0);
__storeI64($l9 + 840, 0);
__storeI64($l9 + 800, 0);
__storeI64($l9 + 808, 0);
__storeI64($l9 + 816, 0);
F1667::run(($l9 + 776) & 0xFFFFFFFF, $l1, $l2, $l3, $l4, $l5, ($l9 + 896) & 0xFFFFFFFF, ($l9 + 872) & 0xFFFFFFFF, ($l9 + 848) & 0xFFFFFFFF, ($l9 + 824) & 0xFFFFFFFF, ($l9 + 800) & 0xFFFFFFFF, 0);
do {
$t13 = __loadI64($l9 + 912);
$t14 = ($t13 === 0);
if ($t14) { break 1; }
$t15 = __loadI6432U($l9 + 896);
F85::run($t15);
} while (false);
__storeI64($l9 + 768, 0);
__storeI64($l9 + 760, 0);
__storeI64($l9 + 752, 0);
do {
do {
do {
$t16 = __loadI64($l9 + 856);
$l10 = $t16;
$t17 = ($l10 !== 0);
if ($t17) { break 1; }
__storeI64($l9 + 56, 0);
__storeI64($l9 + 64, 0);
__storeI64($l9 + 72, 0);
__storeI64($l9 + 88, 0);
__storeI64($l9 + 80, -4436860832214679552);
__storeI64($l9 + 96, 0);
__storeI32($l9 + 104, 0);
$t18 = __loadI32($l9 + 776);
$t19 = __loadI64($l9 + 784);
$l12 = $t19;
$t20 = F1664::run((($l12 === 0)) ? 1298368 : $t18, $l12, $l2, $l4, $l5, $l6, $l7, ($l9 + 56) & 0xFFFFFFFF, 0);
$l1 = $t20;
$t21 = __loadI32($l9 + 56);
$t22 = __loadI64($l9 + 72);
F1665::run($t21, $t22);
$t23 = $l1 & 1;
if ($t23) { break 1; }
$t24 = __loadI64($l9 + 880);
$l3 = (int)(($t24 === 0));
break 2;
} while (false);
__storeI64($l9 + 744, 0);
__storeI64($l9 + 736, 0);
__storeI64($l9 + 728, 0);
$t25 = __loadI64($l9 + 776);
__storeI64($l9 + 32, $t25);
$t26 = __loadI64($l9 + 784);
__storeI64($l9 + 40, $t26);
$t27 = __loadI64($l9 + 792);
__storeI64($l9 + 48, $t27);
F1624::run(($l9 + 776) & 0xFFFFFFFF, ($l9 + 32) & 0xFFFFFFFF, (int)(($l10 !== 0)), $l2, $l3, $l4, $l5, ($l9 + 728) & 0xFFFFFFFF, ($l9 + 752) & 0xFFFFFFFF, 0);
do {
$t28 = __loadI64($l9 + 744);
$t29 = ($t28 === 0);
if ($t29) { break 1; }
$t30 = __loadI6432U($l9 + 728);
F85::run($t30);
} while (false);
$t31 = __loadI64($l9 + 880);
$l3 = (int)(($t31 === 0));
$t32 = ($l10 === 0);
if ($t32) { break 1; }
$l7 = 1;
$t33 = __loadI64($l9 + 832);
$l12 = $t33;
break 2;
} while (false);
do {
$t34 = __loadI64($l9 + 760);
$t35 = __loadI64($l9 + 832);
$l12 = $t35;
$t36 = (($t34 | $l12) === 0);
if ($t36) { break 1; }
$l7 = 1;
break 2;
} while (false);
$t37 = __loadI64($l9 + 808);
$l7 = (int)(($t37 !== 0));
$l12 = 0;
} while (false);
F1668::run($l0, ($l9 + 800) & 0xFFFFFFFF, $l8);
do {
do {
do {
do {
$t38 = ($l12 === 0);
if ($t38) { break 1; }
$l10 = 0;
F78::run(($l9 + 8) & 0xFFFFFFFF, 0, 0, 0, 184, $l12, 0, 2317311703);
__storeI64($l9 + 712, 0);
__storeI32($l9 + 708, 0);
$t39 = __loadI64($l9 + 24);
__storeI64($l9 + 720, $t39);
$t40 = __loadI64($l9 + 8);
__storeI6432($l9 + 704, $t40);
$t41 = __loadI64($l9 + 840);
$l13 = $t41;
$l5 = $l12;
$t42 = __loadI32($l9 + 824);
$l2 = $t42;
$l1 = $l2;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t43 = ($l5 === 0);
if ($t43) { break 2; }
__copy($__bloodpdfEngineM, ($l9 + 528) & 0xFFFFFFFF, $l1, 176);
$t44 = F283::run(($l9 + 704) & 0xFFFFFFFF, 184, 2317311703);
$l4 = $t44;
__storeI328($l4, 1);
__copy($__bloodpdfEngineM, ($l4 + 8) & 0xFFFFFFFF, ($l9 + 528) & 0xFFFFFFFF, 176);
$t45 = __loadI64($l9 + 712);
$l10 = __add64($t45, 1);
__storeI64($l9 + 712, $l10);
$l5 = __add64($l5, -1);
$l1 = ($l1 + 176) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t46 = __loadI64(0 + 1298136);
$l5 = $t46;
$l14 = $l5 & 4294967295;
__storeI64(0 + 1298136, ((($l14 === 4294967295)) ? 4294967295 : (__add64($l14, 1))) | ($l5 & -4294967296));
F1669::run($l2, ($l2) ? ((($l13 === 0)) ? $l12 : 0) : $l12, $l13);
__storeI6432(0 + 1298136, $l5);
$l5 = __add64($l12, -1);
$l1 = ((__mul32((($l12 & 0xFFFFFFFF)), 184)) + 4294967112) & 0xFFFFFFFF;
$l11 = ($l9 + 176) & 0xFFFFFFFF;
$t47 = __loadI64($l9 + 720);
$l12 = $t47;
$t48 = __loadI32($l9 + 704);
$l6 = $t48;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = ($l5 === -1);
if ($t49) { break 3; }
$t50 = !__ltu64($l5, $l10);
if ($t50) { break 4; }
do {
$t51 = ($l12 !== 0);
if ($t51) { break 1; }
__storeI64($l9 + 936, 0);
__storeI64($l9 + 928, $l10);
__storeI32($l9 + 924, 0);
__storeI32($l9 + 920, $l6);
F1670::run(($l9 + 920) & 0xFFFFFFFF, $l10, $l10, 2317311703);
$t52 = __loadI64($l9 + 936);
$l12 = $t52;
$t53 = __loadI64($l9 + 928);
$l10 = $t53;
$t54 = __loadI32($l9 + 920);
$l6 = $t54;
} while (false);
$l4 = ($l6 + $l1) & 0xFFFFFFFF;
$t55 = __loadI328U($l4);
$l2 = $t55;
__copy($__bloodpdfEngineM, ($l9 + 169) & 0xFFFFFFFF, ($l4 + 1) & 0xFFFFFFFF, 183);
__storeI328($l4, 0);
do {
$t56 = ($l2 === 0);
if ($t56) { break 1; }
__copy($__bloodpdfEngineM, ($l9 + 352) & 0xFFFFFFFF, $l11, 176);
do {
$t57 = __loadI328U($l9 + 454);
$t58 = ($t57 !== 11);
if ($t58) { break 1; }
F1671::run($l0);
} while (false);
F1672::run($l0, ($l9 + 352) & 0xFFFFFFFF, $l8);
} while (false);
$l5 = __add64($l5, -1);
$l1 = ($l1 + 4294967112) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t59 = __loadI32($l9 + 824);
$t60 = __loadI64($l9 + 840);
F1669::run($t59, 0, $t60);
break 3;
} while (false);
F1673::run($l6, $l10, $l12);
break 2;
} while (false);
F48::run(1158655851, 153);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t61 = __loadI64($l9 + 760);
$t62 = ($t61 === 0);
if ($t62) { break 1; }
F1674::run($l0, ($l9 + 752) & 0xFFFFFFFF, $l8);
break 2;
} while (false);
$t63 = __loadI32($l9 + 752);
$t64 = __loadI64($l9 + 768);
F1669::run($t63, 0, $t64);
} while (false);
do {
do {
$t65 = __loadI64($l9 + 856);
$t66 = ($t65 === 0);
if ($t66) { break 1; }
F1674::run($l0, ($l9 + 848) & 0xFFFFFFFF, $l8);
break 2;
} while (false);
$t67 = __loadI32($l9 + 848);
$t68 = __loadI64($l9 + 864);
F1669::run($t67, 0, $t68);
} while (false);
do {
$t69 = ($l7 === 0);
if ($t69) { break 1; }
F1671::run($l0);
} while (false);
F1666::run($l0, ($l9 + 776) & 0xFFFFFFFF, $l8);
do {
$t70 = $l3;
if ($t70) { break 1; }
F1671::run($l0);
F1668::run($l0, ($l9 + 872) & 0xFFFFFFFF, $l8);
break 2;
} while (false);
$t71 = __loadI32($l9 + 872);
$t72 = __loadI64($l9 + 880);
$t73 = __loadI64($l9 + 888);
F1675::run($t71, $t72, $t73);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 944) & 0xFFFFFFFF;
}
}
