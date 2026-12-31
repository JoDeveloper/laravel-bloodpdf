<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F548 {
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l28 = 0;
$l29 = 0;
$l9 = ($__bloodpdfEngineG0 - 224) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
__storeI64($l9 + 216, 0);
__storeI64($l9 + 208, 0);
__storeI64($l9 + 200, 0);
__storeI64($l9 + 192, 0);
$l10 = (__ltu64(1, $l5)) ? $l5 : 1;
$l11 = ($l1 + 1360) & 0xFFFFFFFF;
$l12 = ($l4 & 0xFFFFFFFF);
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
do {
do {
$t0 = ($l5 === $l3);
if ($t0) { break 1; }
$t1 = __loadI64($l1 + 1512);
$t2 = __loadI32((($l2 + (((($l5 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l16 = $t2;
$l17 = $l16;
$t3 = !__ltu64($l17, $t1);
if ($t3) { break 2; }
$l5 = __add64($l5, 1);
do {
do {
$t4 = __loadI32($l1 + 1504);
$t5 = __loadI328U((($t4 + (__mul32($l16, 28))) & 0xFFFFFFFF) + 26);
$t6 = ($t5 + 4294967295) & 0xFFFFFFFF;
if ($t6 === 0) { break 2; } elseif ($t6 === 1) { break 1; } else { continue 7; }
} while (false);
do {
$t7 = __ltu64($l14, $l15);
if ($t7) { break 1; }
F68::run(($l9 + 104) & 0xFFFFFFFF, $l13, $l14, $l15, 4, 1133354655);
$t8 = __loadI32($l9 + 104);
$l13 = $t8;
$t9 = __loadI64($l9 + 112);
$l15 = $t9;
} while (false);
__storeI32((($l13 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
$l14 = __add64($l14, 1);
continue 6;
} while (false);
F189::run(($l9 + 80) & 0xFFFFFFFF, $l11, $l16);
$t10 = __loadI64($l9 + 96);
$l18 = $t10;
__storeI64($l9 + 184, $l18);
$t11 = __loadI64($l9 + 88);
$l19 = $t11;
__storeI64($l9 + 176, $l19);
$t12 = __loadI32($l9 + 84);
__storeI32($l9 + 172, $t12);
$t13 = __loadI32($l9 + 80);
$l20 = $t13;
__storeI32($l9 + 168, $l20);
do {
$t14 = F980::run(($l9 + 168) & 0xFFFFFFFF);
$t15 = (($t14 & 1) === 0);
if ($t15) { break 1; }
$t16 = ($l18 < 1);
if ($t16) { continue 6; }
F61::run(($l9 + 168) & 0xFFFFFFFF);
continue 6;
} while (false);
$l21 = 0;
do {
$t17 = __loadI64($l1 + 1344);
$t18 = !__ltu64($l17, $t17);
if ($t18) { break 1; }
$t19 = __loadI32($l1 + 1336);
$t20 = __loadI32((($t19 + (($l16 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l21 = $t20;
} while (false);
$t21 = __loadI64($l1 + 264);
$t22 = !__ltu64($l21, $t21);
if ($t22) { break 3; }
do {
$t23 = __loadI32($l1 + 256);
$l22 = ($t23 + (__mul32($l21, 2936))) & 0xFFFFFFFF;
$t24 = __loadI328U($l22 + 2851);
$t25 = ($t24 !== 20);
if ($t25) { break 1; }
$t26 = ($l18 < 1);
if ($t26) { continue 6; }
F61::run(($l9 + 168) & 0xFFFFFFFF);
continue 6;
} while (false);
do {
$t27 = __loadI328U($l22 + 2852);
$t28 = (($t27 & 6) !== 2);
if ($t28) { break 1; }
$t29 = ($l18 < 1);
if ($t29) { continue 6; }
F61::run(($l9 + 168) & 0xFFFFFFFF);
continue 6;
} while (false);
$l21 = 0;
do {
$l23 = (int)(($l18 < -6917529027641081856));
$t30 = ((($l23) ? ((__shru64($l18, 56)) & 31) : $l19) !== 2);
if ($t30) { break 1; }
do {
$l21 = ($l23) ? (($l9 + 168) & 0xFFFFFFFF) : $l20;
$t31 = __loadI3216U($l21);
$t32 = ($t31 !== 25716);
if ($t32) { break 1; }
$t33 = ($l18 < 1);
if ($t33) { break 6; }
F61::run(($l9 + 168) & 0xFFFFFFFF);
break 6;
} while (false);
$t34 = __loadI3216U($l21);
$l21 = (int)(($t34 === 26740));
} while (false);
do {
$t35 = ($l18 < 1);
if ($t35) { break 1; }
F61::run(($l9 + 168) & 0xFFFFFFFF);
} while (false);
$t36 = $l21;
if ($t36) { break 4; }
$t37 = __loadI328U($l22 + 2851);
$t38 = ($t37 === 14);
if ($t38) { break 4; }
do {
$t39 = __ltu64($l14, $l15);
if ($t39) { break 1; }
F68::run(($l9 + 64) & 0xFFFFFFFF, $l13, $l14, $l15, 4, 1133354655);
$t40 = __loadI32($l9 + 64);
$l13 = $t40;
$t41 = __loadI64($l9 + 72);
$l15 = $t41;
} while (false);
__storeI32((($l13 + (((($l14 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l16);
$l14 = __add64($l14, 1);
continue 5;
} while (false);
do {
do {
do {
$t42 = ($l14 === 0);
if ($t42) { break 1; }
$t43 = __loadI32($l6);
$t44 = __loadI64($l6 + 8);
F1406::run($l1, $l13, $l14, $l4, $t43, $t44, ($l9 + 192) & 0xFFFFFFFF, $l7, $l8, ($l9 + 200) & 0xFFFFFFFF);
$t45 = (((int)(($l15 === 0))) === 0);
if ($t45) { break 2; }
break 3;
} while (false);
$t46 = ($l15 === 0);
if ($t46) { break 2; }
} while (false);
F70::run($l13);
} while (false);
$t47 = __loadI32($l6);
$l16 = $t47;
$t48 = __loadI64($l6 + 8);
$l5 = $t48;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t49 = ($l5 === 0);
if ($t49) { break 2; }
do {
$t50 = __loadI3216U($l16);
$l1 = $t50;
$t51 = ($l1 === 0);
if ($t51) { break 1; }
__storeI3216($l16, ($l1 + 4294967295) & 0xFFFFFFFF);
} while (false);
$l5 = __add64($l5, -1);
$l16 = ($l16 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t52 = __loadI64($l9 + 216);
__storeI64($l0 + 16, $t52);
$t53 = __loadI64($l9 + 208);
__storeI64($l0 + 8, $t53);
$t54 = __loadI64($l9 + 200);
__storeI64($l0, $t54);
$__bloodpdfEngineG0 = ($l9 + 224) & 0xFFFFFFFF;
return;
} while (false);
F41::run(566677327, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(566677327, 65);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$t55 = ($l14 === 0);
if ($t55) { break 1; }
$t56 = __loadI32($l6);
$t57 = __loadI64($l6 + 8);
F1406::run($l1, $l13, $l14, $l4, $t56, $t57, ($l9 + 192) & 0xFFFFFFFF, $l7, $l8, ($l9 + 200) & 0xFFFFFFFF);
} while (false);
__storeI64($l9 + 160, 0);
__storeI64($l9 + 152, 7);
__storeI32($l9 + 148, 0);
__storeI32($l9 + 144, 267602);
$t58 = F1386::run($l11, $l16, ($l9 + 144) & 0xFFFFFFFF, 1);
$l21 = $t58;
__storeI64($l9 + 136, 0);
__storeI64($l9 + 128, 7);
__storeI32($l9 + 124, 0);
__storeI32($l9 + 120, 267583);
$l24 = (($l21 > 1)) ? $l21 : 1;
$l25 = 1;
do {
$t59 = F1407::run($l11, $l16, ($l9 + 120) & 0xFFFFFFFF);
$l14 = $t59;
$t60 = (($l14 & 255) !== 1);
if ($t60) { break 1; }
$l25 = $l10;
$l14 = __shru64($l14, 32);
$t61 = ($l14 === 0);
if ($t61) { break 1; }
$l25 = ((__s32((($l14 & 0xFFFFFFFF))) > __s32(0))) ? $l14 : 1;
} while (false);
$l17 = $l24;
$t62 = __loadI64($l6 + 8);
$l18 = $t62;
$t63 = __loadI64($l9 + 192);
$l14 = $t63;
$l19 = (__ltu64($l14, $l18)) ? $l18 : $l14;
$t64 = __loadI32($l6);
$l20 = $t64;
$l21 = ($l20 + (((($l14 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
do {
do {
do {
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
do {
$t65 = ($l19 === $l14);
if ($t65) { break 1; }
$t66 = __loadI3216U($l21);
$t67 = $t66;
if ($t67) { break 2; }
$l19 = $l14;
} while (false);
$l26 = __add64($l19, $l17);
$l21 = (int)(__ltu64($l26, $l19));
do {
$t68 = __ltu64($l25, 2);
if ($t68) { break 1; }
$t69 = $l21;
if ($t69) { break 4; }
$t70 = !__ltu64($l18, $l26);
if ($t70) { break 7; }
$t71 = __ltu64($l26, $l18);
if ($t71) { break 5; }
$t72 = __loadI32($l6);
$l21 = $t72;
do {
$t73 = __loadI64($l6 + 8);
$l14 = $t73;
$l27 = (__ltu64($l14, $l26)) ? $l26 : $l14;
$t74 = ($l27 === 0);
if ($t74) { break 1; }
$t75 = __loadI64($l6 + 16);
$l28 = $t75;
$t76 = !__ltu64($l28, $l27);
if ($t76) { break 1; }
$l29 = $l28 << (1 & 63);
F138::run(($l9 + 40) & 0xFFFFFFFF, $l21, $l14, $l28, 2, (($l28 < 1)) ? $l27 : ((__ltu64($l29, $l27)) ? $l27 : $l29), 0, 949438365);
$t77 = __loadI32($l9 + 40);
$l21 = $t77;
$t78 = __loadI64($l9 + 56);
__storeI64($l6 + 16, $t78);
__storeI64($l6 + 8, $l14);
__storeI32($l6, $l21);
} while (false);
do {
do {
do {
$t79 = ($l21 === 0);
if ($t79) { break 1; }
$t80 = __ltu64($l18, $l14);
if ($t80) { break 2; }
} while (false);
$t81 = __loadI64($l6 + 8);
$l18 = $t81;
break 2;
} while (false);
__storeI64($l6 + 8, $l18);
} while (false);
$l14 = (__ltu64($l26, $l18)) ? $l18 : $l26;
$l21 = ((($l18 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF;
$t82 = __loadI32($l6);
$l20 = $t82;
$t83 = __loadI64($l6 + 16);
$l27 = $t83;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t84 = ($l14 !== $l18);
if ($t84) { break 1; }
$l18 = $l14;
break 9;
} while (false);
do {
$t85 = __ltu64($l18, $l27);
if ($t85) { break 1; }
F68::run(($l9 + 24) & 0xFFFFFFFF, $l20, $l18, $l27, 2, 1133354655);
$t86 = __loadI32($l9 + 24);
$l20 = $t86;
$t87 = __loadI64($l9 + 32);
$l27 = $t87;
__storeI64($l6, 0);
__storeI64($l6 + 16, $l27);
__storeI32($l6, $l20);
} while (false);
__storeI3216((($l20 + $l21) & 0xFFFFFFFF), 0);
$l18 = __add64($l18, 1);
__storeI64($l6 + 8, $l18);
$l21 = ($l21 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t88 = $l21;
if ($t88) { break 5; }
break 7;
} while (false);
$l21 = ($l21 + 2) & 0xFFFFFFFF;
$l14 = __add64($l14, 1);
continue 1;
}
} while (false);
F38::run(566677327, 194);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(474719182, 11);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(566677327, 254);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l14 = __sub64($l18, $l19);
$l14 = (__ltu64($l18, $l14)) ? 0 : $l14;
$l21 = ($l20 + (((($l19 & 0xFFFFFFFF)) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l23 = (((__ltu64($l25, 65535)) ? $l25 : 65535) & 0xFFFFFFFF);
$l20 = $l23 & 65535;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t89 = ($l17 === 0);
if ($t89) { break 2; }
$t90 = ($l14 === 0);
if ($t90) { break 3; }
do {
$t91 = __loadI3216U($l21);
$t92 = ($t91 >= $l20);
if ($t92) { break 1; }
__storeI3216($l21, $l23);
} while (false);
$l17 = __add64($l17, -1);
$l14 = __add64($l14, -1);
$l21 = ($l21 + 2) & 0xFFFFFFFF;
continue 1;
}
} while (false);
do {
$t93 = __loadI64($l7);
$t94 = !__ltu64($t93, $l26);
if ($t94) { break 1; }
__storeI64($l7, $l26);
} while (false);
$l20 = (($l24 < 65535)) ? $l24 : 65535;
$l23 = (((__ltu64($l25, 65535)) ? $l25 : 65535) & 0xFFFFFFFF);
$t95 = __loadI328U($l22 + 2874);
$l22 = $t95;
$l24 = ($l19 & 0xFFFFFFFF);
$t96 = __loadI32($l9 + 200);
$l21 = $t96;
do {
$t97 = __loadI64($l9 + 208);
$l17 = $t97;
$t98 = __loadI64($l9 + 216);
$l14 = $t98;
$t99 = __ltu64($l17, $l14);
if ($t99) { break 1; }
F68::run(($l9 + 8) & 0xFFFFFFFF, $l21, $l17, $l14, 28, 1133354655);
__storeI64($l9 + 200, 0);
$t100 = __loadI32($l9 + 8);
$l21 = $t100;
__storeI32($l9 + 200, $l21);
$t101 = __loadI64($l9 + 16);
__storeI64($l9 + 216, $t101);
} while (false);
$l21 = ($l21 + (__mul32((($l17 & 0xFFFFFFFF)), 28))) & 0xFFFFFFFF;
__storeI328($l21 + 25, 0);
__storeI328($l21 + 24, $l22);
__storeI3216($l21 + 22, $l23);
__storeI3216($l21 + 20, $l20);
$l14 = 0;
__storeI64($l21 + 12, 0);
__storeI32($l21 + 8, $l12);
__storeI32($l21 + 4, $l24);
__storeI32($l21, $l16);
__storeI64($l9 + 208, __add64($l17, 1));
__storeI64($l9 + 192, $l26);
continue 2;
} while (false);
break;
}
F41::run(566677327, 238);
throw new \RuntimeException('wasm trap: unreachable');
}
}
