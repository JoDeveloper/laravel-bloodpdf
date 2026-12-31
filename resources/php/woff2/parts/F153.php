<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F153 {
public static function run($l0) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l1 = ($__bloodpdfWoff2G0 - 80) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l1;
F132::run($l0);
__storeI32($l1 + 76, 0);
__storeI64($l1 + 68, 4294967296);
F64::run(($l1 + 56) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
$t0 = __loadI32($l0 + 820);
$l2 = $t0;
$t1 = __loadI32($l0 + 816);
$l3 = $t1;
$t2 = __loadI64($l1 + 56);
__storeI64($l0 + 816, $t2);
do {
$t3 = ($l2 === 0);
if ($t3) { break 1; }
F24::run($l3, $l2, 1);
} while (false);
__storeI32($l1 + 76, 0);
__storeI64($l1 + 68, 17179869184);
F123::run(($l1 + 48) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
$t4 = __loadI32($l0 + 748);
$l2 = $t4;
$t5 = __loadI32($l0 + 744);
$l3 = $t5;
$t6 = __loadI64($l1 + 48);
__storeI64($l0 + 744, $t6);
do {
$t7 = ($l2 === 0);
if ($t7) { break 1; }
F24::run($l3, ($l2 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
__storeI32($l1 + 76, 0);
__storeI64($l1 + 68, 17179869184);
F123::run(($l1 + 40) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
$t8 = __loadI32($l0 + 756);
$l2 = $t8;
$t9 = __loadI32($l0 + 752);
$l3 = $t9;
$t10 = __loadI64($l1 + 40);
__storeI64($l0 + 752, $t10);
do {
$t11 = ($l2 === 0);
if ($t11) { break 1; }
F24::run($l3, ($l2 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
__storeI32($l1 + 76, 0);
__storeI64($l1 + 68, 17179869184);
F123::run(($l1 + 32) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
$t12 = __loadI32($l0 + 908);
$l2 = $t12;
$t13 = __loadI32($l0 + 904);
$l3 = $t13;
$t14 = __loadI64($l1 + 32);
__storeI64($l0 + 904, $t14);
do {
$t15 = ($l2 === 0);
if ($t15) { break 1; }
F24::run($l3, ($l2 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
__storeI32($l1 + 76, 0);
__storeI64($l1 + 68, 4294967296);
F64::run(($l1 + 24) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
$t16 = __loadI32($l0 + 916);
$l2 = $t16;
$t17 = __loadI32($l0 + 912);
$l3 = $t17;
$t18 = __loadI64($l1 + 24);
__storeI64($l0 + 912, $t18);
do {
$t19 = ($l2 === 0);
if ($t19) { break 1; }
F24::run($l3, $l2, 1);
} while (false);
do {
$t20 = __loadI32($l0 + 180);
$l2 = $t20;
$t21 = ($l2 === 0);
if ($t21) { break 1; }
$l4 = ($l0 + (__mul32(((($l2 < 15)) ? $l2 : 15), 12))) & 0xFFFFFFFF;
$l2 = $l0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
__storeI32($l1 + 76, 0);
__storeI64($l1 + 68, 4294967296);
F64::run(($l1 + 16) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
$t22 = __loadI32((($l2 + 8) & 0xFFFFFFFF));
$l5 = $t22;
$l3 = ($l2 + 4) & 0xFFFFFFFF;
$t23 = __loadI32($l3);
$l6 = $t23;
$t24 = __loadI64($l1 + 16);
__storeI64($l3, $t24);
$t25 = __loadI32($l2);
$l3 = $t25;
__storeI32($l2, 0);
do {
$t26 = $l3;
if ($t26) { break 1; }
$t27 = ($l5 === 0);
if ($t27) { break 1; }
F24::run($l6, $l5, 1);
} while (false);
$l2 = ($l2 + 12) & 0xFFFFFFFF;
$t28 = ($l2 !== $l4);
if ($t28) { continue 1; }
break;
}
} while (false);
__storeI64($l0 + 180, 0);
__storeI32($l1 + 76, 0);
__storeI64($l1 + 68, 4294967296);
F64::run(($l1 + 8) & 0xFFFFFFFF, ($l1 + 68) & 0xFFFFFFFF);
$t29 = __loadI32($l0 + 536);
$l3 = $t29;
$t30 = __loadI32($l0 + 532);
$l5 = $t30;
$t31 = __loadI64($l1 + 8);
__storeI64($l0 + 532, $t31);
$t32 = __loadI32($l0 + 528);
$l2 = $t32;
__storeI32($l0 + 528, 0);
do {
$t33 = $l2;
if ($t33) { break 1; }
$t34 = ($l3 === 0);
if ($t34) { break 1; }
F24::run($l5, $l3, 1);
} while (false);
__storeI32($l1 + 76, 0);
__storeI64($l1 + 68, 17179869184);
F123::run($l1, ($l1 + 68) & 0xFFFFFFFF);
$t35 = __loadI32($l0 + 544);
$l2 = $t35;
$t36 = __loadI32($l0 + 540);
$l3 = $t36;
$t37 = __loadI64($l1);
__storeI64($l0 + 540, $t37);
do {
$t38 = ($l2 === 0);
if ($t38) { break 1; }
F24::run($l3, ($l2 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
do {
$t39 = __loadI32($l0 + 820);
$l2 = $t39;
$t40 = ($l2 === 0);
if ($t40) { break 1; }
$t41 = __loadI32($l0 + 816);
F24::run($t41, $l2, 1);
} while (false);
F154::run(($l0 + 824) & 0xFFFFFFFF);
F154::run(($l0 + 848) & 0xFFFFFFFF);
F154::run(($l0 + 872) & 0xFFFFFFFF);
do {
$t42 = __loadI32($l0 + 748);
$l2 = $t42;
$t43 = ($l2 === 0);
if ($t43) { break 1; }
$t44 = __loadI32($l0 + 744);
F24::run($t44, ($l2 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
do {
$t45 = __loadI32($l0 + 756);
$l2 = $t45;
$t46 = ($l2 === 0);
if ($t46) { break 1; }
$t47 = __loadI32($l0 + 752);
F24::run($t47, ($l2 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
do {
$t48 = __loadI32($l0 + 900);
$l2 = $t48;
$t49 = ($l2 === 0);
if ($t49) { break 1; }
$t50 = __loadI32($l0 + 896);
F24::run($t50, $l2, 1);
} while (false);
do {
$t51 = __loadI32($l0 + 908);
$l2 = $t51;
$t52 = ($l2 === 0);
if ($t52) { break 1; }
$t53 = __loadI32($l0 + 904);
F24::run($t53, ($l2 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
do {
$t54 = __loadI32($l0 + 916);
$l2 = $t54;
$t55 = ($l2 === 0);
if ($t55) { break 1; }
$t56 = __loadI32($l0 + 912);
F24::run($t56, $l2, 1);
} while (false);
$l2 = 0;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$l3 = ($l0 + $l2) & 0xFFFFFFFF;
$t57 = __loadI32($l3);
$t58 = $t57;
if ($t58) { break 1; }
$t59 = __loadI32((($l3 + 8) & 0xFFFFFFFF));
$l5 = $t59;
$t60 = ($l5 === 0);
if ($t60) { break 1; }
$t61 = __loadI32((($l3 + 4) & 0xFFFFFFFF));
F24::run($t61, $l5, 1);
} while (false);
$l2 = ($l2 + 12) & 0xFFFFFFFF;
$t62 = ($l2 !== 180);
if ($t62) { continue 1; }
break;
}
do {
$t63 = __loadI32($l0 + 528);
$t64 = $t63;
if ($t64) { break 1; }
$t65 = __loadI32($l0 + 536);
$l2 = $t65;
$t66 = ($l2 === 0);
if ($t66) { break 1; }
$t67 = __loadI32($l0 + 532);
F24::run($t67, $l2, 1);
} while (false);
do {
$t68 = __loadI32($l0 + 544);
$l2 = $t68;
$t69 = ($l2 === 0);
if ($t69) { break 1; }
$t70 = __loadI32($l0 + 540);
F24::run($t70, ($l2 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
do {
$t71 = __loadI32($l0 + 924);
$l2 = $t71;
$t72 = ($l2 === 0);
if ($t72) { break 1; }
$t73 = __loadI32($l0 + 920);
F24::run($t73, $l2, 1);
} while (false);
do {
$t74 = __loadI32($l0 + 932);
$l2 = $t74;
$t75 = ($l2 === 0);
if ($t75) { break 1; }
$t76 = __loadI32($l0 + 928);
F24::run($t76, $l2, 1);
} while (false);
$__bloodpdfWoff2G0 = ($l1 + 80) & 0xFFFFFFFF;
}
}
