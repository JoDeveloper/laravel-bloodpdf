<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F158 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l18 = 0;
$l6 = ($__bloodpdfEngineG0 - 288) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = __loadI32($l0 + 24);
$t1 = __loadI64($l0 + 32);
$l7 = $t1;
$l8 = (int)(($l7 !== 0));
$l9 = ($l8) ? $t0 : 437376;
$t2 = __loadI328U($l0 + 96);
$l10 = $l8 & $t2;
$l11 = (($l6 + 144) & 0xFFFFFFFF) | 4;
$l12 = (($l6 + 192) & 0xFFFFFFFF) | 4;
$l13 = (($l6 + 216) & 0xFFFFFFFF) | 4;
$l14 = $l2;
$l0 = $l1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
do {
$t3 = ($l14 === 0);
if ($t3) { break 1; }
F1148::run(($l6 + 80) & 0xFFFFFFFF, $l0);
$t4 = __loadI64($l6 + 88);
$l15 = $t4;
$t5 = __loadI64($l6 + 80);
$l16 = $t5;
$t6 = !__ltu64($l16, $l15);
if ($t6) { break 5; }
do {
$t7 = F1149::run($l0, $l16, $l15);
$l8 = $t7 & 255;
$t8 = ($l8 === 0);
if ($t8) { break 1; }
__storeI64($l13, 0);
__storeI64($l13 + 8, 0);
__storeI32($l13 + 16, 0);
__storeI32($l6 + 216, 309776);
do {
$t9 = F1150::run($l9, $l7, ($l6 + 216) & 0xFFFFFFFF, 0, 0, $l8, $l3, $l4, 0, $l5);
$l15 = $t9;
$t10 = (($l15 & 255) !== 1);
if ($t10) { break 1; }
$l0 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
break 9;
} while (false);
do {
$t11 = ($l8 !== 2);
if ($t11) { break 1; }
__storeI64($l12, 0);
__storeI64($l12 + 8, 0);
__storeI32($l12 + 16, 0);
__storeI32($l6 + 192, 309776);
$t12 = F1150::run($l9, $l7, ($l6 + 192) & 0xFFFFFFFF, 0, 0, 3, $l3, $l4, 0, $l5);
$l15 = $t12;
$t13 = (($l15 & 255) !== 1);
if ($t13) { break 1; }
$l0 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
break 9;
} while (false);
$t14 = $l10;
if ($t14) { break 6; }
F717::run(($l6 + 56) & 0xFFFFFFFF, $l0);
__storeI32($l6 + 172, 0);
$t15 = __loadI64($l6 + 72);
$l14 = $t15;
__storeI64($l6 + 184, $l14);
$t16 = __loadI64($l6 + 64);
__storeI64($l6 + 176, $t16);
$t17 = __loadI32($l6 + 56);
__storeI32($l6 + 168, $t17);
$t18 = F1913::run(($l6 + 168) & 0xFFFFFFFF, $l3, $l4);
$l0 = $t18;
$t19 = ($l14 < 1);
if ($t19) { break 8; }
F61::run(($l6 + 168) & 0xFFFFFFFF);
break 8;
} while (false);
do {
$t20 = F1150::run($l9, $l7, $l0, $l16, $l15, 0, $l3, $l4, 0, $l5);
$l15 = $t20;
$t21 = (($l15 & 255) !== 1);
if ($t21) { break 1; }
$l0 = ((__shru64($l15, 32)) & 0xFFFFFFFF);
break 8;
} while (false);
F717::run(($l6 + 32) & 0xFFFFFFFF, $l0);
__storeI32($l6 + 268, 0);
$t22 = __loadI64($l6 + 48);
$l15 = $t22;
__storeI64($l6 + 280, $l15);
$t23 = __loadI64($l6 + 40);
$l16 = $t23;
__storeI64($l6 + 272, $l16);
$t24 = __loadI32($l6 + 32);
$l8 = $t24;
__storeI32($l6 + 264, $l8);
$l17 = (int)(($l15 < -6917529027641081856));
$l18 = ($l17) ? ((__shru64($l15, 56)) & 31) : $l16;
$l16 = __add64($l18, -5);
$t25 = __ltu64(10, $l16);
if ($t25) { break 3; }
$l8 = ($l17) ? (($l6 + 264) & 0xFFFFFFFF) : $l8;
do {
do {
do {
do {
do {
do {
do {
do {
$t26 = ($l16 & 0xFFFFFFFF);
if ($t26 === 0) { break 1; } elseif ($t26 === 1) { break 5; } elseif ($t26 === 2) { break 4; } elseif ($t26 === 3) { break 11; } elseif ($t26 === 4) { break 7; } elseif ($t26 === 5) { break 11; } elseif ($t26 === 6) { break 2; } elseif ($t26 === 7) { break 6; } elseif ($t26 === 8) { break 11; } elseif ($t26 === 9) { break 11; } elseif ($t26 === 10) { break 3; } else { break 1; }
} while (false);
$t27 = __loadI6432U((($l8 + 1) & 0xFFFFFFFF));
$t28 = __loadI6432U($l8);
$t29 = ((($t27 << (32 & 63)) | $t28) !== 8315172586450151796);
if ($t29) { break 10; }
break 7;
} while (false);
do {
$t30 = __loadI328U($l8);
$l17 = $t30;
$t31 = ($l17 === 99);
if ($t31) { break 1; }
$t32 = ($l17 !== 116);
if ($t32) { break 10; }
$t33 = F20::run($l8, 267615, 11);
$t34 = $t33;
if ($t34) { break 10; }
break 7;
} while (false);
$t35 = F20::run($l8, 263351, 11);
$t36 = $t35;
if ($t36) { break 9; }
break 6;
} while (false);
$t37 = F20::run($l8, 267651, 15);
$t38 = $t37;
if ($t38) { break 8; }
break 5;
} while (false);
$t39 = __loadI6432U((($l8 + 3) & 0xFFFFFFFF));
$t40 = __loadI6432U($l8);
$t41 = ((($t39 << (32 & 63)) | $t40) !== 8243110633239048035);
if ($t41) { break 7; }
break 4;
} while (false);
$t42 = __loadI6432U((($l8 + 2) & 0xFFFFFFFF));
$t43 = __loadI6432U($l8);
$t44 = ((($t42 << (32 & 63)) | $t43) !== 7813572100453398899);
if ($t44) { break 6; }
break 3;
} while (false);
$t45 = F20::run($l8, 265388, 12);
$t46 = ($t45 === 0);
if ($t46) { break 2; }
break 5;
} while (false);
$t47 = F20::run($l8, 272483, 9);
$t48 = $t47;
if ($t48) { break 4; }
} while (false);
$l17 = 1;
do {
$t49 = F718::run(($l6 + 264) & 0xFFFFFFFF);
$t50 = $t49 & 1;
if ($t50) { break 1; }
$t51 = F719::run(($l6 + 264) & 0xFFFFFFFF);
$t52 = $t51 & 1;
if ($t52) { break 3; }
$l17 = 3;
do {
$t53 = ($l18 === 12);
if ($t53) { break 1; }
$t54 = ($l18 !== 6);
if ($t54) { break 2; }
$t55 = F20::run($l8, 268204, 6);
$t56 = $t55;
if ($t56) { break 2; }
break 4;
} while (false);
$t57 = F20::run($l8, 265388, 12);
$t58 = ($t57 === 0);
if ($t58) { break 3; }
} while (false);
__storeI64($l11, 0);
__storeI64($l11 + 8, 0);
__storeI32($l11 + 16, 0);
__storeI32($l6 + 144, 309776);
$t59 = F1150::run($l9, $l7, ($l6 + 144) & 0xFFFFFFFF, 0, 0, $l17, $l3, $l4, 0, $l5);
$l16 = $t59;
$t60 = (($l16 & 255) !== 1);
if ($t60) { break 2; }
$l0 = ((__shru64($l16, 32)) & 0xFFFFFFFF);
$t61 = ($l15 < 1);
if ($t61) { break 7; }
F61::run(($l6 + 264) & 0xFFFFFFFF);
break 7;
} while (false);
__storeI64($l6 + 124, 0);
__storeI32($l6 + 120, 309776);
__storeI64($l6 + 132, 0);
__storeI32($l6 + 140, 0);
do {
$t62 = F1150::run($l9, $l7, ($l6 + 120) & 0xFFFFFFFF, 0, 0, 3, $l3, $l4, 0, $l5);
$l14 = $t62;
$t63 = (($l14 & 255) !== 1);
if ($t63) { break 1; }
$l0 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
break 7;
} while (false);
__storeI64($l6 + 100, 0);
__storeI32($l6 + 96, 309776);
__storeI64($l6 + 108, 0);
__storeI32($l6 + 116, 0);
do {
$t64 = F1150::run($l9, $l7, ($l6 + 96) & 0xFFFFFFFF, 0, 0, 0, $l3, $l4, 0, $l5);
$l14 = $t64;
$t65 = (($l14 & 255) !== 1);
if ($t65) { break 1; }
$l0 = ((__shru64($l14, 32)) & 0xFFFFFFFF);
break 7;
} while (false);
do {
do {
$t66 = (((int)(($l2 === 0))) === 0);
if ($t66) { break 1; }
$l14 = 0;
$l15 = 10;
$l0 = 269565;
break 2;
} while (false);
F717::run(($l6 + 8) & 0xFFFFFFFF, $l1);
$t67 = __loadI64($l6 + 24);
$l14 = $t67;
$t68 = __loadI64($l6 + 16);
$l15 = $t68;
$t69 = __loadI32($l6 + 8);
$l0 = $t69;
} while (false);
__storeI64($l6 + 248, $l15);
__storeI32($l6 + 244, 0);
__storeI32($l6 + 240, $l0);
__storeI64($l6 + 256, $l14);
$t70 = F1913::run(($l6 + 240) & 0xFFFFFFFF, $l3, $l4);
$l0 = $t70;
$t71 = ($l14 < 1);
if ($t71) { break 6; }
F61::run(($l6 + 240) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t72 = $l10;
if ($t72) { break 1; }
$t73 = F1913::run(($l6 + 264) & 0xFFFFFFFF, $l3, $l4);
$l0 = $t73;
$t74 = ($l15 < 1);
if ($t74) { break 6; }
F61::run(($l6 + 264) & 0xFFFFFFFF);
break 6;
} while (false);
$t75 = ($l15 > 0);
if ($t75) { break 2; }
break 3;
} while (false);
$t76 = ($l15 < 1);
if ($t76) { break 2; }
} while (false);
F61::run(($l6 + 264) & 0xFFFFFFFF);
} while (false);
$l14 = __add64($l14, -1);
$l0 = ($l0 + 24) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$__bloodpdfEngineG0 = ($l6 + 288) & 0xFFFFFFFF;
return $l0;
}
}
