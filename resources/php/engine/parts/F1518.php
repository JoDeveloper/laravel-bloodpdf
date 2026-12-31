<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1518 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l13 = 0;
$l14 = 0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l22 = 0.0;
$l23 = 0.0;
$l24 = 0;
$l25 = 0;
$l13 = ($__bloodpdfEngineG0 - 3264) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l13;
__storeI64($l13 + 160, 0);
__storeI64($l13 + 152, 0);
__storeI64($l13 + 144, 0);
__storeI64($l13 + 136, 0);
do {
do {
$t0 = __loadI64($l1 + 264);
$t1 = !__ltu64($l3, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 256);
$l14 = ($t2 + (__mul32($l3, 2936))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l13 + 328) & 0xFFFFFFFF, $l14, 2936);
F167::run(($l13 + 328) & 0xFFFFFFFF);
F148::run(($l13 + 296) & 0xFFFFFFFF, ($l13 + 328) & 0xFFFFFFFF, $l6);
F149::run(($l13 + 264) & 0xFFFFFFFF, ($l13 + 328) & 0xFFFFFFFF);
F150::run(($l13 + 232) & 0xFFFFFFFF, ($l13 + 328) & 0xFFFFFFFF, $l6);
$t3 = __loadF64($l13 + 312);
$l15 = $t3;
$t4 = __loadF64($l13 + 296);
$l16 = $t4;
$t5 = __loadF64($l13 + 264);
$l17 = $t5;
$t6 = __loadF64($l13 + 280);
$l18 = $t6;
$t7 = __loadF64($l13 + 320);
$l19 = $t7;
$t8 = __loadF64($l13 + 304);
$l20 = $t8;
$t9 = __loadF64($l13 + 288);
$l21 = $t9;
$t10 = __loadF64($l13 + 272);
$l22 = $t10;
$l23 = (($l19 + $l20) + $l21) + $l22;
do {
do {
$t11 = (($l9 & 255) === 0);
if ($t11) { break 1; }
$l6 = 0.0;
$l10 = $l10 - $l23;
$t12 = ($l10 < (0.0));
if ($t12) { break 2; }
$t13 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807));
if ($t13) { break 2; }
$l6 = (($l10 > (0.0))) ? $l10 : (0.0);
break 2;
} while (false);
F197::run(($l13 + 24) & 0xFFFFFFFF, ($l13 + 1648) & 0xFFFFFFFF, $l6);
do {
$t14 = __loadI64($l13 + 24);
$t15 = ($t14 !== 1);
if ($t15) { break 1; }
$t16 = __loadI328U($l13 + 3181);
$t17 = __loadI64($l13 + 32);
$t18 = F151::run($t16, \unpack('e', \pack('q', $t17))[1], $l20, $l19, $l22, $l21);
$t19 = F945::run(($l13 + 328) & 0xFFFFFFFF, $t18, $l6, $l20, $l19, $l22, $l21);
$l6 = $t19;
break 2;
} while (false);
do {
$t20 = __loadI64($l5 + 16);
$l24 = $t20;
$t21 = __loadI64($l5 + 8);
$t22 = (((int)((((($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $t21) === 0))) === 0);
if ($t22) { break 1; }
$l6 = 0.0;
break 2;
} while (false);
F152::run(($l13 + 192) & 0xFFFFFFFF, $l2, $l5, ($l13 + 328) & 0xFFFFFFFF);
$l10 = $l6 - $l23;
$t23 = __loadF64($l13 + 200);
$t24 = F54::run((($l10 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l10))[1]) & 9223372036854775807))) ? (0.0) : $l10) : (0.0), $t23);
$t25 = F945::run(($l13 + 328) & 0xFFFFFFFF, $t24, $l6, $l20, $l19, $l22, $l21);
$l6 = $t25;
} while (false);
do {
do {
$t26 = __loadI64($l5 + 16);
$l24 = $t26;
$t27 = __loadI64($l5 + 8);
$t28 = (((int)((((($l24 < -6917529027641081856)) ? ((__shru64($l24, 56)) & 31) : $t27) === 0))) === 0);
if ($t28) { break 1; }
$l21 = 0.0;
$l5 = 0;
$l24 = 0;
$l25 = 0;
$l4 = 0;
break 2;
} while (false);
__storeI64($l13 + 184, 0);
__storeI64($l13 + 176, 0);
__storeI64($l13 + 168, 0);
$t29 = __loadI64($l1 + 1512);
$t30 = !__ltu64($l4, $t29);
if ($t30) { break 3; }
$t31 = __loadI32($l1 + 1504);
$t32 = __loadI32((($t31 + (__mul32($l4, 28))) & 0xFFFFFFFF) + 20);
F1142::run(($l13 + 168) & 0xFFFFFFFF, $l2, $l5, $l14, $l3, $t32, $l8);
$t33 = __loadI64($l13 + 184);
__storeI64($l13 + 208, $t33);
$t34 = __loadI64($l13 + 176);
__storeI64($l13 + 200, $t34);
$t35 = __loadI64($l13 + 168);
__storeI64($l13 + 192, $t35);
$l10 = $l17 + $l16;
$l21 = $l21 + $l19;
$l19 = 1.0;
do {
$t36 = ($l6 < (1.0));
if ($t36) { break 1; }
$l24 = \unpack('q', \pack('e', $l6))[1];
$t37 = __ltu64(9218868437227405312, ($l24 & 9223372036854775807));
if ($t37) { break 1; }
$l19 = (($l6 > (1.0))) ? $l6 : (\unpack('e', \pack('q', ($l24 & 4607182418800017408)))[1]);
} while (false);
F1523::run(($l13 + 136) & 0xFFFFFFFF, $l1, $l2, ($l13 + 192) & 0xFFFFFFFF, $l21, $l10, $l19, $l3);
$t38 = __loadI32($l13 + 136);
$l5 = $t38;
$t39 = __loadI32($l13 + 140);
$l4 = $t39;
$t40 = __loadI64($l13 + 144);
$l24 = $t40;
$t41 = __loadI64($l13 + 152);
$l25 = $t41;
$t42 = __loadF64($l13 + 160);
$l21 = $t42;
F142::run(0, 0, 0);
} while (false);
$l19 = (($l16 + $l15) + $l17) + $l18;
do {
do {
$t43 = (($l11 & 255) === 0);
if ($t43) { break 1; }
$l16 = 0.0;
F918::run(($l13 + 328) & 0xFFFFFFFF);
$l17 = $l12 - $l19;
$t44 = ($l17 < (0.0));
if ($t44) { break 2; }
$t45 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l17))[1]) & 9223372036854775807));
if ($t45) { break 2; }
$l16 = (($l17 > (0.0))) ? $l17 : (0.0);
break 2;
} while (false);
F197::run(($l13 + 8) & 0xFFFFFFFF, ($l13 + 1672) & 0xFFFFFFFF, $l7);
do {
$t46 = __loadI64($l13 + 8);
$t47 = ($t46 !== 1);
if ($t47) { break 1; }
$t48 = __loadI328U($l13 + 3181);
$t49 = __loadI64($l13 + 16);
$t50 = F1056::run($t48, \unpack('e', \pack('q', $t49))[1], $l16, $l15, $l17, $l18);
$t51 = F1103::run(($l13 + 328) & 0xFFFFFFFF, $t50, $l7, $l16, $l15, $l17, $l18);
$l16 = $t51;
F918::run(($l13 + 328) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
$t52 = (((int)(($l6 > (0.0)))) === 0);
if ($t52) { break 1; }
$t53 = __loadF64($l13 + 3080);
$t54 = ($t53 > (0.001));
if ($t54) { break 2; }
} while (false);
$t55 = F1103::run(($l13 + 328) & 0xFFFFFFFF, $l21, $l7, $l16, $l15, $l17, $l18);
$l16 = $t55;
F918::run(($l13 + 328) & 0xFFFFFFFF);
break 2;
} while (false);
$t56 = F1102::run(($l13 + 328) & 0xFFFFFFFF, $l6, ($l13 + 296) & 0xFFFFFFFF, ($l13 + 264) & 0xFFFFFFFF);
$t57 = F1103::run(($l13 + 328) & 0xFFFFFFFF, $t56, $l7, $l16, $l15, $l17, $l18);
$l16 = $t57;
F918::run(($l13 + 328) & 0xFFFFFFFF);
} while (false);
$t58 = __loadI64($l13 + 320);
__storeI64($l13 + 96, $t58);
$t59 = __loadI64($l13 + 312);
__storeI64($l13 + 88, $t59);
$t60 = __loadI64($l13 + 304);
__storeI64($l13 + 80, $t60);
$t61 = __loadI64($l13 + 296);
__storeI64($l13 + 72, $t61);
$t62 = __loadI64($l13 + 264);
__storeI64($l13 + 104, $t62);
$t63 = __loadI64($l13 + 272);
__storeI64($l13 + 112, $t63);
$t64 = __loadI64($l13 + 280);
__storeI64($l13 + 120, $t64);
$t65 = __loadI64($l13 + 288);
__storeI64($l13 + 128, $t65);
$t66 = __loadI64($l13 + 232);
__storeI64($l13 + 40, $t66);
$t67 = __loadI64($l13 + 240);
__storeI64($l13 + 48, $t67);
$t68 = __loadI64($l13 + 248);
__storeI64($l13 + 56, $t68);
$t69 = __loadI64($l13 + 256);
__storeI64($l13 + 64, $t69);
$t70 = F252::run(($l1 + 1880) & 0xFFFFFFFF, ($l13 + 40) & 0xFFFFFFFF);
__storeI32($l0 + 88, $t70);
__storeI32($l0 + 84, $l3);
__storeI32($l0 + 80, 0);
__storeI64($l0 + 56, -4167731427214848790);
__storeI64($l0, 0);
__storeI64($l0 + 8, 0);
__storeI32($l0 + 100, 0);
__storeI64($l0 + 92, 4294967295);
__storeF64($l0 + 24, $l19 + $l16);
__storeF64($l0 + 16, $l23 + $l6);
__storeI64($l0 + 72, -4167731427214848790);
__storeI64($l0 + 64, 0);
__storeI64($l0 + 48, $l25);
__storeI64($l0 + 40, $l24);
__storeI32($l0 + 36, $l4);
__storeI32($l0 + 32, $l5);
F960::run($l1, $l2, $l0);
$__bloodpdfEngineG0 = ($l13 + 3264) & 0xFFFFFFFF;
return;
} while (false);
F41::run(1354896484, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1354896484, 116);
throw new \RuntimeException('wasm trap: unreachable');
}
}
