<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1481 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0.0;
$l25 = 0.0;
$l26 = 0.0;
$l27 = 0;
$l28 = 0;
$l13 = ($__bloodpdfEngineG0 - 320) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
__storeI64($l13 + 192, 0);
__storeI64($l13 + 184, 0);
__storeI64($l13 + 176, 0);
__storeI64($l13 + 168, 0);
do {
do {
$t0 = __loadI64($l1 + 264);
$l14 = $t0;
$l15 = $l3;
$t1 = !__ltu64($l15, $l14);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
$l16 = ($t2 + (__mul32($l3, 2936))) & 0xFFFFFFFF;
F148::run(($l13 + 288) & 0xFFFFFFFF, $l16, $l6);
F149::run(($l13 + 256) & 0xFFFFFFFF, $l16);
F150::run(($l13 + 224) & 0xFFFFFFFF, $l16, $l6);
$t3 = __loadF64($l13 + 304);
$l17 = $t3;
$t4 = __loadF64($l13 + 288);
$l18 = $t4;
$t5 = __loadF64($l13 + 256);
$l19 = $t5;
$t6 = __loadF64($l13 + 272);
$l20 = $t6;
$t7 = __loadF64($l13 + 312);
$l21 = $t7;
$t8 = __loadF64($l13 + 296);
$l22 = $t8;
$t9 = __loadF64($l13 + 280);
$l23 = $t9;
$t10 = __loadF64($l13 + 264);
$l24 = $t10;
$l25 = (($l21 + $l22) + $l23) + $l24;
do {
do {
$t11 = (($l9 & 255) === 0);
if ($t11) { break 1; }
$l6 = 0.0;
$l10 = $l10 - $l25;
$t12 = ($l10 < (0.0));
if ($t12) { break 2; }
$t13 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807));
if ($t13) { break 2; }
$l6 = (($l10 > (0.0))) ? $l10 : (0.0);
break 2;
} while (false);
F197::run(($l13 + 16) & 0xFFFFFFFF, ($l16 + 1320) & 0xFFFFFFFF, $l6);
do {
$t14 = __loadI64($l13 + 16);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
$t16 = __loadI328U((($l16 + 2853) & 0xFFFFFFFF));
$t17 = __loadI64($l13 + 24);
$t18 = F151::run($t16, \unpack('e', \pack('q', $t17))[1], $l22, $l21, $l24, $l23);
$t19 = F945::run($l16, $t18, $l6, $l22, $l21, $l24, $l23);
$l6 = $t19;
break 2;
} while (false);
$l26 = 0.0;
$t20 = __loadF64($l13 + 248);
$t21 = __loadF64($l13 + 232);
$l10 = (($l6 - $l25) - $t20) - $t21;
$l10 = (($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0);
do {
$t22 = __loadI64($l5 + 16);
$l27 = $t22;
$t23 = __loadI64($l5 + 8);
$t24 = (((($l27 < -6917529027641081856)) ? ((__shru64($l27, 56)) & 31) : $t23) === 0);
if ($t24) { break 1; }
F152::run(($l13 + 32) & 0xFFFFFFFF, $l2, $l5, $l16);
$t25 = __loadF64($l13 + 40);
$l26 = $t25;
} while (false);
$t26 = F54::run($l26, $l10);
$t27 = F945::run($l16, $t26, $l6, $l22, $l21, $l24, $l23);
$l6 = $t27;
} while (false);
do {
do {
$t28 = __loadI64($l5 + 16);
$l27 = $t28;
$t29 = __loadI64($l5 + 8);
$t30 = (((int)((((($l27 < -6917529027641081856)) ? ((__shru64($l27, 56)) & 31) : $t29) === 0))) === 0);
if ($t30) { break 1; }
$l23 = 0.0;
$l16 = 0;
$l27 = 0;
$l28 = 0;
$l5 = 0;
break 2;
} while (false);
__storeI64($l13 + 216, 0);
__storeI64($l13 + 208, 0);
__storeI64($l13 + 200, 0);
F1142::run(($l13 + 200) & 0xFFFFFFFF, $l2, $l5, $l16, $l3, $l4, $l8);
F1126::run(($l13 + 168) & 0xFFFFFFFF, $l1, $l2, ($l13 + 200) & 0xFFFFFFFF, $l23 + $l21, $l19 + $l18, $l6, $l3, 437376, 0);
$t31 = __loadF64($l13 + 192);
$l23 = $t31;
$t32 = __loadI64($l13 + 184);
$l28 = $t32;
$t33 = __loadI64($l13 + 176);
$l27 = $t33;
$t34 = __loadI32($l13 + 172);
$l16 = $t34;
$t35 = __loadI32($l13 + 168);
$l5 = $t35;
F142::run(0, 0, 0);
$t36 = __loadI64($l1 + 264);
$l14 = $t36;
} while (false);
$t37 = !__ltu64($l15, $l14);
if ($t37) { break 2; }
$l21 = (($l18 + $l17) + $l19) + $l20;
do {
do {
$t38 = (($l11 & 255) === 0);
if ($t38) { break 1; }
$l18 = 0.0;
$l19 = $l12 - $l21;
$t39 = ($l19 < (0.0));
if ($t39) { break 2; }
$t40 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l19))[1]) & 9223372036854775807));
if ($t40) { break 2; }
$l18 = (($l19 > (0.0))) ? $l19 : (0.0);
break 2;
} while (false);
$t41 = __loadI32($l1 + 256);
$l9 = ($t41 + (__mul32($l3, 2936))) & 0xFFFFFFFF;
F197::run($l13, ($l9 + 1344) & 0xFFFFFFFF, $l7);
do {
$t42 = __loadI64($l13);
$t43 = ($t42 !== 1);
if ($t43) { break 1; }
$t44 = __loadI328U((($l9 + 2853) & 0xFFFFFFFF));
$t45 = __loadI64($l13 + 8);
$t46 = F1056::run($t44, \unpack('e', \pack('q', $t45))[1], $l18, $l17, $l19, $l20);
$t47 = F1103::run($l9, $t46, $l7, $l18, $l17, $l19, $l20);
$l18 = $t47;
break 2;
} while (false);
do {
do {
$t48 = (((int)(($l6 > (0.0)))) === 0);
if ($t48) { break 1; }
$t49 = __loadF64($l9 + 2752);
$l10 = $t49;
$t50 = ($l10 > (0.001));
if ($t50) { break 2; }
} while (false);
$t51 = F1103::run($l9, $l23, $l7, $l18, $l17, $l19, $l20);
$l18 = $t51;
break 2;
} while (false);
$t52 = F55::run($l23, __fdiv($l6, $l10));
$t53 = F1103::run($l9, $t52, $l7, $l18, $l17, $l19, $l20);
$l18 = $t53;
} while (false);
$t54 = __loadI64($l13 + 312);
__storeI64($l13 + 128, $t54);
$t55 = __loadI64($l13 + 304);
__storeI64($l13 + 120, $t55);
$t56 = __loadI64($l13 + 296);
__storeI64($l13 + 112, $t56);
$t57 = __loadI64($l13 + 288);
__storeI64($l13 + 104, $t57);
$t58 = __loadI64($l13 + 256);
__storeI64($l13 + 136, $t58);
$t59 = __loadI64($l13 + 264);
__storeI64($l13 + 144, $t59);
$t60 = __loadI64($l13 + 272);
__storeI64($l13 + 152, $t60);
$t61 = __loadI64($l13 + 280);
__storeI64($l13 + 160, $t61);
$t62 = __loadI64($l13 + 224);
__storeI64($l13 + 72, $t62);
$t63 = __loadI64($l13 + 232);
__storeI64($l13 + 80, $t63);
$t64 = __loadI64($l13 + 240);
__storeI64($l13 + 88, $t64);
$t65 = __loadI64($l13 + 248);
__storeI64($l13 + 96, $t65);
$t66 = F252::run(($l1 + 1880) & 0xFFFFFFFF, ($l13 + 72) & 0xFFFFFFFF);
__storeI32($l0 + 88, $t66);
__storeI32($l0 + 84, $l3);
__storeI32($l0 + 80, 0);
__storeI64($l0 + 56, -4167731427214848790);
__storeI64($l0, 0);
__storeI64($l0 + 8, 0);
__storeI32($l0 + 100, 0);
__storeI64($l0 + 92, 4294967295);
__storeF64($l0 + 24, $l21 + $l18);
__storeF64($l0 + 16, $l25 + $l6);
__storeI64($l0 + 72, -4167731427214848790);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 48, $l28);
__storeI64($l0 + 40, $l27);
__storeI32($l0 + 36, $l16);
__storeI32($l0 + 32, $l5);
F960::run($l1, $l2, $l0);
$__bloodpdfEngineG0 = ($l13 + 320) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1146320617, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1146320617, 160);
throw new \RuntimeException('wasm trap: unreachable');
}
}
