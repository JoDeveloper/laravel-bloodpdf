<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1279 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0.0;
$l12 = ($__bloodpdfEngineG0 - 6928) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
do {
do {
do {
$t0 = (($l5 & 1) === 0);
if ($t0) { break 1; }
F145::run(($l12 + 40) & 0xFFFFFFFF, $l0, $l3);
$t1 = __loadI64($l12 + 40);
$l13 = $t1;
$t2 = (($l13 & 255) === 1);
if ($t2) { break 2; }
break 3;
} while (false);
F146::run(($l12 + 56) & 0xFFFFFFFF, $l0, $l3);
$t3 = __loadI64($l12 + 56);
$l13 = $t3;
$t4 = (($l13 & 255) !== 1);
if ($t4) { break 2; }
F1138::run($l0, $l3);
} while (false);
$l14 = __shru64($l13, 32);
$l15 = ($l14 & 0xFFFFFFFF);
$t5 = F1128::run($l0, $l15, $l3, $l10);
$t6 = $t5 & 1;
if ($t6) { break 1; }
do {
do {
do {
do {
do {
do {
do {
do {
$t7 = __loadI64($l0 + 264);
$t8 = !__ltu64($l14, $t7);
if ($t8) { break 1; }
$t9 = __loadI32($l0 + 256);
__copy($__bloodpdfEngineM, ($l12 + 376) & 0xFFFFFFFF, ($t9 + (__mul32($l15, 2936))) & 0xFFFFFFFF, 2936);
F167::run(($l12 + 376) & 0xFFFFFFFF);
__copy($__bloodpdfEngineM, ($l12 + 3992) & 0xFFFFFFFF, ($l12 + 376) & 0xFFFFFFFF, 2936);
$t10 = __loadI328U($l12 + 6892);
$t11 = ($t10 !== 1);
if ($t11) { break 2; }
$t12 = __loadI328U($l12 + 6843);
$t13 = ($t12 === 20);
if ($t13) { break 3; }
$l16 = ($l12 + 200) & 0xFFFFFFFF;
$l17 = ($l12 + 3456) & 0xFFFFFFFF;
$t14 = __loadI64($l2 + 8);
$l18 = $t14;
$l13 = -1;
$t15 = __loadI64($l12 + 6040);
$l19 = $t15;
$t16 = __loadI32($l12 + 6032);
$l20 = $t16;
$l5 = $l20;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l13 = __add64($l13, 1);
$t17 = ($l19 === $l13);
if ($t17) { break 2; }
$t18 = __loadI328U($l5);
$l21 = $t18;
$l5 = ($l5 + 112) & 0xFFFFFFFF;
$t19 = ($l21 !== 15);
if ($t19) { continue 1; }
break;
}
F1130::run($l0, $l1, $l2, ($l12 + 376) & 0xFFFFFFFF, $l15, $l4, $l3, $l6, $l10, $l11);
F918::run(($l12 + 376) & 0xFFFFFFFF);
$t20 = __loadI64($l0 + 264);
$t21 = !__ltu64($l14, $t20);
if ($t21) { break 5; }
$t22 = __loadI32($l0 + 256);
F1280::run($l2, $l18, ($t22 + (__mul32($l15, 2936))) & 0xFFFFFFFF, $l6, $l8, $l9);
break 10;
} while (false);
F1113::run(($l12 + 16) & 0xFFFFFFFF, $l0, ($l12 + 376) & 0xFFFFFFFF, (($l19 === 0)) ? 437376 : $l20, $l19, $l3);
$t23 = __loadI64($l12 + 32);
$l13 = $t23;
__storeI64($l12 + 3984, $l13);
$t24 = __loadI64($l12 + 24);
$l19 = $t24;
__storeI64($l12 + 3976, $l19);
$t25 = __loadI64($l12 + 16);
__storeI64($l12 + 3968, $t25);
do {
do {
$t26 = (((($l13 < -6917529027641081856)) ? ((__shru64($l13, 56)) & 31) : $l19) === 0);
if ($t26) { break 1; }
$t27 = F248::run(($l12 + 3992) & 0xFFFFFFFF, $l6);
$l5 = $t27;
F918::run(($l12 + 376) & 0xFFFFFFFF);
$l21 = 0;
do {
$t28 = (($l5 & 1) === 0);
if ($t28) { break 1; }
F1131::run($l17, $l0, $l1, $l2, $l15, $l4, $l6, $l10);
$l21 = 1;
} while (false);
__storeI328($l12 + 3448, $l21);
F1132::run(($l12 + 3936) & 0xFFFFFFFF, $l0, $l1, $l4);
$t29 = __loadI64($l0 + 264);
$t30 = !__ltu64($l14, $t29);
if ($t30) { break 7; }
$t31 = __loadI64($l0 + 1512);
$t32 = !__ltu64($l3, $t31);
if ($t32) { break 8; }
$t33 = __loadI32($l0 + 256);
$t34 = __loadI32($l0 + 1504);
$t35 = __loadI32((($t34 + (__mul32($l3, 28))) & 0xFFFFFFFF) + 20);
$t36 = __loadF64($l12 + 3936);
$t37 = __loadF64($l12 + 3944);
$t38 = __loadF64($l12 + 3952);
$t39 = __loadF64($l12 + 3960);
F1133::run($l2, $l1, ($l12 + 3968) & 0xFFFFFFFF, ($t33 + (__mul32($l15, 2936))) & 0xFFFFFFFF, $l15, $t35, $l10, 0, 0, $t36, $t37, $t38, $t39, $l11);
do {
$t40 = ($l13 < 1);
if ($t40) { break 1; }
F61::run(($l12 + 3968) & 0xFFFFFFFF);
} while (false);
$t41 = (($l5 & 1) === 0);
if ($t41) { break 2; }
__copy($__bloodpdfEngineM, ($l12 + 3696) & 0xFFFFFFFF, $l17, 240);
F1135::run($l2, $l17);
F61::run(($l12 + 3768) & 0xFFFFFFFF);
break 2;
} while (false);
do {
$t42 = ($l13 < 1);
if ($t42) { break 1; }
F61::run(($l12 + 3968) & 0xFFFFFFFF);
} while (false);
$t43 = F1129::run(($l12 + 3992) & 0xFFFFFFFF);
$l5 = $t43;
F918::run(($l12 + 376) & 0xFFFFFFFF);
$t44 = (($l5 & 1) === 0);
if ($t44) { break 1; }
F1101::run(($l12 + 3344) & 0xFFFFFFFF, $l0, $l1, $l15, $l6, $l7, 0);
$t45 = __loadI32($l12 + 3432);
F233::run(($l12 + 3312) & 0xFFFFFFFF, $t45, ($l0 + 1880) & 0xFFFFFFFF);
$t46 = __loadI64($l0 + 264);
$t47 = !__ltu64($l14, $t46);
if ($t47) { break 8; }
$t48 = __loadF64($l12 + 3312);
$l7 = $t48;
$t49 = __loadF64($l12 + 3368);
$l22 = $t49;
$t50 = __loadF64($l12 + 3328);
$l23 = $t50;
$t51 = __loadF64($l12 + 3360);
$t52 = __loadF64($l12 + 3336);
$t53 = __loadF64($l12 + 3320);
$l24 = ($t51 + $t52) + $t53;
$t54 = __loadI32($l0 + 256);
$l5 = ($t54 + (__mul32($l15, 2936))) & 0xFFFFFFFF;
$t55 = __loadI32($l5 + 1848);
$t56 = __loadI64((($l5 + 1856) & 0xFFFFFFFF));
$t57 = __loadI3216U($l5 + 2828);
$t58 = __loadI328U($l5 + 2865);
$t59 = F158::run($l1, $t55, $t56, $t57, $t58, 100.0);
$l3 = $t59;
F1132::run(($l12 + 3312) & 0xFFFFFFFF, $l0, $l1, $l4);
$t60 = F1140::run(($l12 + 3344) & 0xFFFFFFFF);
$l21 = $t60;
$l7 = $l23 + ($l22 + $l7);
__storeF64($l12 + 160, $l7);
__storeI328($l12 + 144, 8);
__storeI32($l12 + 152, $l21);
F1124::run(($l12 + 72) & 0xFFFFFFFF, $l5);
$t61 = F159::run($l1, $l3, $l5);
$l22 = $t61;
$t62 = __loadF64($l12 + 3336);
$l23 = $t62;
$t63 = __loadF64($l12 + 3328);
$l25 = $t63;
$t64 = __loadF64($l12 + 3320);
$l26 = $t64;
$t65 = __loadF64($l12 + 3312);
$l27 = $t65;
$t66 = __loadI64($l10 + 16);
__storeI64($l16 + 16, $t66);
$t67 = __loadI64($l10 + 8);
__storeI64($l16 + 8, $t67);
$t68 = __loadI64($l10);
__storeI64($l16, $t68);
do {
do {
$t69 = __loadI64($l12 + 216);
$l13 = $t69;
$t70 = ($l13 > 0);
if ($t70) { break 1; }
$t71 = ($l13 !== -5764607523034234880);
if ($t71) { break 2; }
} while (false);
F179::run($l16);
} while (false);
__storeF64($l12 + 264, $l27);
__storeF64($l12 + 224, $l24);
__storeI32($l12 + 352, $l3);
__storeI64($l12 + 344, -1);
__storeI328($l12 + 372, 0);
__storeF64($l12 + 256, $l22);
__storeF64($l12 + 248, $l7);
__storeI64($l12 + 240, 0);
__storeF64($l12 + 272, $l26);
__storeF64($l12 + 232, $l7);
__storeF64($l12 + 280, $l25);
__storeF64($l12 + 288, $l23);
__fill($__bloodpdfEngineM, ($l12 + 296) & 0xFFFFFFFF, 0, 48);
__storeI64($l12 + 364, -1);
__storeI64($l12 + 356, -4294967296);
$t72 = __loadI32($l2);
$l5 = $t72;
do {
$t73 = __loadI64($l2 + 16);
$l13 = $t73;
$t74 = __ltu64($l18, $l13);
if ($t74) { break 1; }
F68::run($l12, $l5, $l18, $l13, 304, 1295121219);
$t75 = __loadI32($l12);
$l5 = $t75;
$t76 = __loadI64($l12 + 8);
$l13 = $t76;
__storeI64($l2, 0);
__storeI64($l2 + 16, $l13);
__storeI32($l2, $l5);
} while (false);
__copy($__bloodpdfEngineM, ($l5 + (__mul32((($l18 & 0xFFFFFFFF)), 304))) & 0xFFFFFFFF, ($l12 + 72) & 0xFFFFFFFF, 304);
__storeI328($l11, 1);
__storeI64($l2 + 8, __add64($l18, 1));
} while (false);
$t77 = __loadI64($l0 + 264);
$t78 = !__ltu64($l14, $t77);
if ($t78) { break 8; }
$t79 = __loadI32($l0 + 256);
F1280::run($l2, $l18, ($t79 + (__mul32($l15, 2936))) & 0xFFFFFFFF, $l6, $l8, $l9);
break 9;
} while (false);
F41::run(647560609, 32);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F918::run(($l12 + 376) & 0xFFFFFFFF);
break 7;
} while (false);
F918::run(($l12 + 376) & 0xFFFFFFFF);
break 6;
} while (false);
F41::run(647560609, 85);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(647560609, 138);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(647560609, 146);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(647560609, 202);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(647560609, 268);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$__bloodpdfEngineG0 = ($l12 + 6928) & 0xFFFFFFFF;
}
}
