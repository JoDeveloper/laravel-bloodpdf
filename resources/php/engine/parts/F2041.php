<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2041 {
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
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
__storeI64($l4 + 56, 0);
__storeI64($l4 + 48, 0);
__storeI64($l4 + 40, 0);
__storeI64($l4 + 32, 0);
do {
$t0 = __loadI64($l0 + 1168);
$t1 = !__ltu64($l1, $t0);
if ($t1) { break 1; }
$t2 = __loadI64($l0 + 1216);
$t3 = !__ltu64($l1, $t2);
if ($t3) { break 1; }
$t4 = __loadI32($l2);
$l6 = ($t4 + 48) & 0xFFFFFFFF;
$t5 = __loadI64($l2 + 8);
$l7 = $t5;
$l8 = ($l1 & 0xFFFFFFFF);
$l9 = -1;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = __add64($l9, 1);
$t6 = ($l7 === $l9);
if ($t6) { break 2; }
$t7 = __loadI32($l6);
$l10 = $t7;
$l11 = ($l6 + 80) & 0xFFFFFFFF;
$l6 = $l11;
$t8 = ($l10 !== $l8);
if ($t8) { continue 1; }
break;
}
$t9 = __loadI648U((($l11 + 4294967168) & 0xFFFFFFFF) + 76);
$l5 = ($t9 << (8 & 63)) | 1;
break 2;
} while (false);
$t10 = __ltu64(253, $l7);
if ($t10) { break 1; }
do {
do {
$t11 = __loadI32($l0 + 1160);
$t12 = __loadI3216U((($t11 + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t12;
$t13 = ($l6 !== 65535);
if ($t13) { break 1; }
$l5 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
break 2;
} while (false);
do {
do {
$t14 = __loadI3216U($l0 + 768);
$l10 = $t14;
$t15 = ($l10 === 0);
if ($t15) { break 1; }
__storeI64($l4 + 80, 0);
__storeI64($l4 + 72, 0);
__storeI64($l4 + 64, 0);
$t16 = F2043::run($l0, $l6, 0.0, 0.0, __fdiv((1000.0), ((float)$l10)), 1.0, 0.0, 0.0, -1.0, 0, ($l4 + 64) & 0xFFFFFFFF);
$t17 = $t16 & 1;
if ($t17) { break 2; }
$t18 = __loadI64($l4 + 80);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$t20 = __loadI6432U($l4 + 64);
F85::run($t20);
} while (false);
$l5 = 0;
break 3;
} while (false);
$t21 = __loadI64($l4 + 80);
$l13 = $t21;
$t22 = __loadI64($l4 + 72);
$l5 = $t22;
$t23 = __loadI32($l4 + 68);
$l12 = $t23;
$t24 = __loadI32($l4 + 64);
$l11 = $t24;
} while (false);
do {
do {
do {
do {
$t25 = __loadI64($l3);
$l14 = $t25;
$l9 = __add64($l14, $l5);
$t26 = __ltu64($l9, $l14);
if ($t26) { break 1; }
__storeI64($l3, $l9);
do {
$t27 = __ltu64($l9, 65537);
if ($t27) { break 1; }
$l5 = 0;
$t28 = ($l13 === 0);
if ($t28) { break 6; }
F85::run($l11);
break 6;
} while (false);
$t29 = __loadI64($l0 + 1192);
$t30 = !__ltu64($l1, $t29);
if ($t30) { break 2; }
$t31 = __loadI32($l0 + 1184);
$t32 = __loadI3216U((($t31 + (($l8 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t32;
$t33 = $l10;
$l10 = (int)(($l10 !== 65535));
$l15 = ($l10) ? $t33 : 0;
do {
$t34 = ($l6 === 65535);
if ($t34) { break 1; }
$t35 = $l10;
if ($t35) { break 1; }
$t36 = F279::run($l0, $l6);
$l15 = $t36;
} while (false);
do {
do {
$l6 = (int)(($l5 === 0));
$t37 = ($l6 === 0);
if ($t37) { break 1; }
$l9 = 0;
$l1 = 0;
break 2;
} while (false);
$l10 = ((($l6) ? 1298624 : $l11) + 4294967240) & 0xFFFFFFFF;
$l16 = 1000000000.0;
$l17 = -1000000000.0;
$l9 = 0;
$l18 = -1000000000.0;
$l19 = 1000000000.0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l20 = $l17;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = ($l10 + (__mul32((($l9 & 0xFFFFFFFF)), 56))) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t38 = ($l5 === $l9);
if ($t38) { break 4; }
$l9 = __add64($l9, 1);
do {
$l6 = ($l6 + 56) & 0xFFFFFFFF;
$t39 = __loadI328U($l6);
$t40 = $t39;
if ($t40 === 0) { break 1; } elseif ($t40 === 1) { break 1; } elseif ($t40 === 2) { break 3; } elseif ($t40 === 3) { continue 2; } else { break 1; }
} while (false);
break;
}
$t41 = __loadF64($l6 + 16);
$l17 = $t41;
$l16 = (($l17 < $l16)) ? $l17 : $l16;
$t42 = __loadF64($l6 + 8);
$l21 = $t42;
$l18 = (($l21 > $l18)) ? $l21 : $l18;
$l19 = (($l21 < $l19)) ? $l21 : $l19;
$t43 = ($l17 > $l20);
if ($t43) { continue 4; }
continue 2;
} while (false);
break;
}
$t44 = __loadF64($l6 + 48);
$l22 = $t44;
$t45 = __loadF64($l6 + 32);
$l17 = $t45;
$t46 = __loadF64($l6 + 16);
$l21 = $t46;
$l16 = (($l21 < $l16)) ? $l21 : $l16;
$l16 = (($l17 < $l16)) ? $l17 : $l16;
$l16 = (($l22 < $l16)) ? $l22 : $l16;
$t47 = __loadF64($l6 + 40);
$l23 = $t47;
$t48 = __loadF64($l6 + 24);
$l24 = $t48;
$t49 = __loadF64($l6 + 8);
$l25 = $t49;
$l18 = (($l25 > $l18)) ? $l25 : $l18;
$l18 = (($l24 > $l18)) ? $l24 : $l18;
$l18 = (($l23 > $l18)) ? $l23 : $l18;
$l19 = (($l25 < $l19)) ? $l25 : $l19;
$l19 = (($l24 < $l19)) ? $l24 : $l19;
$l19 = (($l23 < $l19)) ? $l23 : $l19;
$l21 = (($l21 > $l20)) ? $l21 : $l20;
$l17 = (($l17 > $l21)) ? $l17 : $l21;
$t50 = (((int)(($l22 > $l17))) === 0);
if ($t50) { continue 2; }
$l17 = $l22;
continue 2;
} while (false);
break;
}
$l9 = 0;
$l1 = 0;
$t51 = ($l19 > $l18);
if ($t51) { break 1; }
$l1 = (((__sat_s32((\ceil(($l20 + (64.0))))))) << (32 & 63)) | ((__sat_s32((\ceil(($l18 + (64.0)))))));
$l9 = (((__sat_s32((\floor(($l16 + (-64.0))))))) << (32 & 63)) | ((__sat_s32((\floor(($l19 + (-64.0)))))));
} while (false);
$l10 = ($l7 & 0xFFFFFFFF);
do {
$t52 = __loadI32($l0 + 1208);
$t53 = __loadI32((($t52 + (($l8 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l6 = $t53;
$t54 = $l6;
if ($t54) { break 1; }
$t55 = __loadI328U($l0 + 1611);
$l6 = ($t55) ? 8203 : 0;
} while (false);
$l3 = ($l10 + 1) & 0xFFFFFFFF;
$l10 = ($l4 + 40) & 0xFFFFFFFF;
do {
$t56 = ((($l6 + 1) & 0xFFFFFFFF) > 1);
if ($t56) { break 1; }
__storeI64($l4 + 44, 0);
__storeI32($l4 + 40, 1097345);
__storeI64($l4 + 52, 0);
break 4;
} while (false);
do {
$t57 = (($l6 & 3221225472) !== 1073741824);
if ($t57) { break 1; }
do {
$t58 = __loadI64($l0 + 1336);
$l6 = $l6 & 1073741823;
$t59 = !__ltu64($l6, $t58);
if ($t59) { break 1; }
$t60 = __loadI32($l0 + 1328);
$l6 = ($t60 + (__mul32($l6, 24))) & 0xFFFFFFFF;
$t61 = __loadI64($l6 + 16);
__storeI64($l10 + 16, $t61);
$t62 = __loadI64($l6 + 8);
__storeI64($l10 + 8, $t62);
$t63 = __loadI64($l6);
__storeI64($l10, $t63);
$l0 = 0;
do {
$t64 = __loadI64($l4 + 56);
$l7 = $t64;
$t65 = ($l7 > 0);
if ($t65) { break 1; }
$t66 = ($l7 !== -5764607523034234880);
if ($t66) { break 7; }
} while (false);
F73::run($l10);
break 6;
} while (false);
__storeI64($l4 + 44, 0);
__storeI32($l4 + 40, 1097345);
__storeI64($l4 + 52, 0);
break 4;
} while (false);
do {
$t67 = (__s32($l6) > __s32(4294967295));
if ($t67) { break 1; }
__storeI64($l4 + 104, 0);
__storeI64($l4 + 96, 0);
__storeI64($l4 + 88, 0);
F2044::run(($l4 + 88) & 0xFFFFFFFF, ($l6 >> (15 & 31)) & 32767);
F2044::run(($l4 + 88) & 0xFFFFFFFF, $l6 & 32767);
F267::run(($l4 + 8) & 0xFFFFFFFF, ($l4 + 88) & 0xFFFFFFFF);
$l0 = 0;
__storeI32($l4 + 44, 0);
$t68 = __loadI64($l4 + 24);
__storeI64($l4 + 56, $t68);
$t69 = __loadI64($l4 + 16);
__storeI64($l4 + 48, $t69);
$t70 = __loadI32($l4 + 8);
__storeI32($l4 + 40, $t70);
break 5;
} while (false);
__storeI64($l4 + 44, 0);
__storeI32($l4 + 40, 1097345);
__storeI64($l4 + 52, 0);
__storeI32($l4 + 60, 0);
$l0 = (($l6 < 1114112)) ? $l6 : 0;
break 4;
} while (false);
F45::run(1330070139, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1330070139, 87);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l0 = 0;
__storeI32($l4 + 60, 0);
} while (false);
$t71 = F283::run($l2, 80, 2660140279);
$l6 = $t71;
__storeI328($l6 + 76, $l3);
__storeI32($l6 + 48, $l8);
__storeI64($l6 + 64, $l1);
__storeI64($l6 + 56, $l9);
__storeI32($l6 + 52, $l15 & 65535);
__storeI32($l6 + 72, $l0);
__storeI64($l6 + 16, $l13);
__storeI64($l6 + 8, $l5);
__storeI32($l6 + 4, $l12);
__storeI32($l6, $l11);
$t72 = __loadI64($l10);
__storeI64($l6 + 24, $t72);
$t73 = __loadI64($l10 + 8);
__storeI64($l6 + 32, $t73);
$t74 = __loadI64($l10 + 16);
__storeI64($l6 + 40, $t74);
$t75 = __loadI64($l2 + 8);
__storeI64($l2 + 8, __add64($t75, 1));
$l5 = (($l3 & 255) << (8 & 63)) | 1;
} while (false);
$__bloodpdfEngineG0 = ($l4 + 112) & 0xFFFFFFFF;
return $l5;
}
}
