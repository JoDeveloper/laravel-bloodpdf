<?php
namespace JoDeveloper\LaravelPdf\Generated\Woff2;
final class F129 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfWoff2Ticks;
global $__bloodpdfWoff2M, $__bloodpdfWoff2N;
global $__bloodpdfWoff2G0;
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
$l16 = 0;
$l17 = 0;
$l4 = ($__bloodpdfWoff2G0 - 128) & 0xFFFFFFFF;
$__bloodpdfWoff2G0 = $l4;
do {
do {
do {
do {
do {
do {
$t0 = $l0;
if ($t0 === 0) { break 1; } elseif ($t0 === 1) { break 2; } elseif ($t0 === 2) { break 3; } else { break 4; }
} while (false);
__storeI32($l4 + 124, 0);
__storeI64($l4 + 116, 17179869184);
F123::run(($l4 + 72) & 0xFFFFFFFF, ($l4 + 116) & 0xFFFFFFFF);
$t1 = __loadI32($l1 + 836);
$l5 = $t1;
$t2 = __loadI32($l1 + 832);
$l6 = $t2;
$t3 = __loadI64($l4 + 72);
__storeI64($l1 + 832, $t3);
__storeI32($l4 + 124, 0);
__storeI64($l4 + 116, 17179869184);
F123::run(($l4 + 64) & 0xFFFFFFFF, ($l4 + 116) & 0xFFFFFFFF);
$t4 = __loadI32($l1 + 828);
$l7 = $t4;
$t5 = __loadI32($l1 + 824);
$l8 = $t5;
$t6 = __loadI64($l4 + 64);
__storeI64($l1 + 824, $t6);
$l9 = 842;
$l10 = 840;
$l11 = 844;
break 4;
} while (false);
__storeI32($l4 + 124, 0);
__storeI64($l4 + 116, 17179869184);
F123::run(($l4 + 88) & 0xFFFFFFFF, ($l4 + 116) & 0xFFFFFFFF);
$t7 = __loadI32($l1 + 860);
$l5 = $t7;
$t8 = __loadI32($l1 + 856);
$l6 = $t8;
$t9 = __loadI64($l4 + 88);
__storeI64($l1 + 856, $t9);
__storeI32($l4 + 124, 0);
__storeI64($l4 + 116, 17179869184);
F123::run(($l4 + 80) & 0xFFFFFFFF, ($l4 + 116) & 0xFFFFFFFF);
$t10 = __loadI32($l1 + 852);
$l7 = $t10;
$t11 = __loadI32($l1 + 848);
$l8 = $t11;
$t12 = __loadI64($l4 + 80);
__storeI64($l1 + 848, $t12);
$l9 = 866;
$l10 = 864;
$l11 = 868;
break 3;
} while (false);
__storeI32($l4 + 124, 0);
__storeI64($l4 + 116, 17179869184);
F123::run(($l4 + 104) & 0xFFFFFFFF, ($l4 + 116) & 0xFFFFFFFF);
$t13 = __loadI32($l1 + 884);
$l5 = $t13;
$t14 = __loadI32($l1 + 880);
$l6 = $t14;
$t15 = __loadI64($l4 + 104);
__storeI64($l1 + 880, $t15);
__storeI32($l4 + 124, 0);
__storeI64($l4 + 116, 17179869184);
F123::run(($l4 + 96) & 0xFFFFFFFF, ($l4 + 116) & 0xFFFFFFFF);
$t16 = __loadI32($l1 + 876);
$l7 = $t16;
$t17 = __loadI32($l1 + 872);
$l8 = $t17;
$t18 = __loadI64($l4 + 96);
__storeI64($l1 + 872, $t18);
$l9 = 890;
$l10 = 888;
$l11 = 892;
break 2;
} while (false);
$l11 = 4294967265;
__storeI32($l1 + 2752, 4294967265);
break 2;
} while (false);
$t19 = __loadI3216U((($l1 + $l11) & 0xFFFFFFFF));
$l11 = $t19;
do {
do {
$t20 = __loadI328U($l1 + 3192);
$t21 = ($t20 !== 1);
if ($t21) { break 1; }
$t22 = __loadI32($l1 + 2880);
$l12 = $t22;
break 2;
} while (false);
__storeI328($l1 + 3192, 1);
__storeI64($l1 + 2880, 0);
$l12 = 0;
} while (false);
do {
do {
$t23 = ($l12 > $l11);
if ($t23) { break 1; }
$t24 = ($l7 >= $l11);
if ($t24) { break 2; }
} while (false);
F23::run($l12, $l11, $l7, 1065128);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t25 = ($l12 !== $l11);
if ($t25) { break 1; }
$l11 = 1;
break 2;
} while (false);
$t26 = __loadI3216U((($l1 + $l10) & 0xFFFFFFFF));
$l13 = $t26;
$t27 = __loadI3216U((($l1 + $l9) & 0xFFFFFFFF));
$l14 = $t27;
$l15 = (((($l13 > $l14)) ? $l13 : $l14) + 376) & 0xFFFFFFFF;
$t28 = ($l11 << (2 & 31)) & 0xFFFFFFFF;
$l11 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
$l10 = ($t28 - $l11) & 0xFFFFFFFF;
$l9 = ($l8 + $l11) & 0xFFFFFFFF;
$t29 = __loadI32($l1 + 2884);
$l12 = $t29;
while (true) {
if ((++$__bloodpdfWoff2Ticks & 8191) === 0) __deadline();
do {
$l11 = ($l12 + $l15) & 0xFFFFFFFF;
$t30 = ($l5 >= $l11);
if ($t30) { break 1; }
do {
$t31 = F125::run($l1);
$t32 = $t31;
if ($t32) { break 1; }
$l11 = 4294967266;
break 4;
} while (false);
$t33 = __loadI32($l1 + 2884);
$l12 = $t33;
$l11 = ($l15 + $l12) & 0xFFFFFFFF;
} while (false);
do {
$t34 = ($l5 >= $l11);
if ($t34) { break 1; }
$l16 = (($l5 >> (1 & 31)) + $l5) & 0xFFFFFFFF;
F124::run(($l4 + 116) & 0xFFFFFFFF, (($l11 > $l16)) ? $l11 : $l16);
F123::run(($l4 + 56) & 0xFFFFFFFF, ($l4 + 116) & 0xFFFFFFFF);
$t35 = __loadI32($l4 + 56);
$l17 = $t35;
do {
do {
do {
do {
$t36 = __loadI32($l4 + 60);
$l16 = $t36;
$t37 = ($l16 < $l11);
if ($t37) { break 1; }
$t38 = ($l12 > $l16);
if ($t38) { break 2; }
$t39 = ($l12 > $l5);
if ($t39) { break 3; }
do {
$l11 = ($l12 << (2 & 31)) & 0xFFFFFFFF;
$t40 = ($l11 === 0);
if ($t40) { break 1; }
__copy($__bloodpdfWoff2M, $l17, $l6, $l11);
} while (false);
$t41 = ($l5 === 0);
if ($t41) { break 4; }
F24::run($l6, ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
break 4;
} while (false);
$l11 = 4294967274;
$t42 = ($l16 === 0);
if ($t42) { break 6; }
F24::run($l17, ($l16 << (2 & 31)) & 0xFFFFFFFF, 4);
break 6;
} while (false);
F23::run(0, $l12, $l16, 1188892);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F23::run(0, $l12, $l5, 1188908);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l16;
$l6 = $l17;
} while (false);
__storeI32($l4 + 116, 0);
$t43 = __loadI32($l1 + 2884);
$t44 = F118::run($l13, $l14, $l6, $l5, $t43, ($l4 + 116) & 0xFFFFFFFF, $l1, $l2, $l3);
$l11 = $t44;
$t45 = ($l11 !== 1);
if ($t45) { break 2; }
$t46 = __loadI32($l1 + 2884);
$l11 = $t46;
__storeI32($l9, $l11);
$t47 = __loadI32($l4 + 116);
$l12 = ($l11 + $t47) & 0xFFFFFFFF;
__storeI32($l1 + 2884, $l12);
$l11 = 1;
$t48 = __loadI32($l1 + 2880);
__storeI32($l1 + 2880, ($t48 + 1) & 0xFFFFFFFF);
$l9 = ($l9 + 4) & 0xFFFFFFFF;
$l10 = ($l10 + 4294967292) & 0xFFFFFFFF;
$t49 = $l10;
if ($t49) { continue 1; }
break;
}
} while (false);
do {
do {
do {
do {
do {
$t50 = $l0;
if ($t50 === 0) { break 1; } elseif ($t50 === 1) { break 2; } else { break 3; }
} while (false);
__storeI32($l4 + 124, 0);
__storeI64($l4 + 116, 17179869184);
F123::run(($l4 + 32) & 0xFFFFFFFF, ($l4 + 116) & 0xFFFFFFFF);
$t51 = __loadI32($l4 + 36);
$l12 = $t51;
$t52 = __loadI32($l4 + 32);
$l10 = $t52;
$t53 = __loadI32($l1 + 836);
$l9 = $t53;
__storeI32($l1 + 836, $l5);
$t54 = __loadI32($l1 + 832);
$l5 = $t54;
__storeI32($l1 + 832, $l6);
do {
$t55 = ($l9 === 0);
if ($t55) { break 1; }
F24::run($l5, ($l9 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
__storeI32($l4 + 124, 0);
__storeI64($l4 + 116, 17179869184);
F123::run(($l4 + 24) & 0xFFFFFFFF, ($l4 + 116) & 0xFFFFFFFF);
$t56 = __loadI32($l4 + 28);
$l5 = $t56;
$t57 = __loadI32($l4 + 24);
$l6 = $t57;
$t58 = __loadI32($l1 + 828);
$l9 = $t58;
__storeI32($l1 + 828, $l7);
$t59 = __loadI32($l1 + 824);
$l15 = $t59;
__storeI32($l1 + 824, $l8);
$t60 = $l9;
if ($t60) { break 3; }
break 4;
} while (false);
__storeI32($l4 + 124, 0);
__storeI64($l4 + 116, 17179869184);
F123::run(($l4 + 48) & 0xFFFFFFFF, ($l4 + 116) & 0xFFFFFFFF);
$t61 = __loadI32($l4 + 52);
$l12 = $t61;
$t62 = __loadI32($l4 + 48);
$l10 = $t62;
$t63 = __loadI32($l1 + 860);
$l9 = $t63;
__storeI32($l1 + 860, $l5);
$t64 = __loadI32($l1 + 856);
$l5 = $t64;
__storeI32($l1 + 856, $l6);
do {
$t65 = ($l9 === 0);
if ($t65) { break 1; }
F24::run($l5, ($l9 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
__storeI32($l4 + 124, 0);
__storeI64($l4 + 116, 17179869184);
F123::run(($l4 + 40) & 0xFFFFFFFF, ($l4 + 116) & 0xFFFFFFFF);
$t66 = __loadI32($l4 + 44);
$l5 = $t66;
$t67 = __loadI32($l4 + 40);
$l6 = $t67;
$t68 = __loadI32($l1 + 852);
$l9 = $t68;
__storeI32($l1 + 852, $l7);
$t69 = __loadI32($l1 + 848);
$l15 = $t69;
__storeI32($l1 + 848, $l8);
$t70 = $l9;
if ($t70) { break 2; }
break 3;
} while (false);
__storeI32($l4 + 124, 0);
__storeI64($l4 + 116, 17179869184);
F123::run(($l4 + 16) & 0xFFFFFFFF, ($l4 + 116) & 0xFFFFFFFF);
$t71 = __loadI32($l4 + 20);
$l12 = $t71;
$t72 = __loadI32($l4 + 16);
$l10 = $t72;
$t73 = __loadI32($l1 + 884);
$l9 = $t73;
__storeI32($l1 + 884, $l5);
$t74 = __loadI32($l1 + 880);
$l5 = $t74;
__storeI32($l1 + 880, $l6);
do {
$t75 = ($l9 === 0);
if ($t75) { break 1; }
F24::run($l5, ($l9 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
__storeI32($l4 + 124, 0);
__storeI64($l4 + 116, 17179869184);
F123::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 116) & 0xFFFFFFFF);
$t76 = __loadI32($l4 + 12);
$l5 = $t76;
$t77 = __loadI32($l4 + 8);
$l6 = $t77;
$t78 = __loadI32($l1 + 876);
$l9 = $t78;
__storeI32($l1 + 876, $l7);
$t79 = __loadI32($l1 + 872);
$l15 = $t79;
__storeI32($l1 + 872, $l8);
$t80 = ($l9 === 0);
if ($t80) { break 2; }
} while (false);
F24::run($l15, ($l9 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
do {
$t81 = ($l11 !== 1);
if ($t81) { break 1; }
__storeI328($l1 + 3192, 0);
} while (false);
do {
$t82 = ($l5 === 0);
if ($t82) { break 1; }
F24::run($l6, ($l5 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$t83 = ($l12 === 0);
if ($t83) { break 1; }
F24::run($l10, ($l12 << (2 & 31)) & 0xFFFFFFFF, 4);
} while (false);
$__bloodpdfWoff2G0 = ($l4 + 128) & 0xFFFFFFFF;
return $l11;
}
}
