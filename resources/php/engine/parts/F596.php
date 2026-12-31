<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F596 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l7 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l7;
$t0 = __loadF64($l2 + 216);
$l8 = $t0;
do {
do {
$t1 = __loadI328U($l2 + 276);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
$t3 = __loadF64($l2 + 224);
$l9 = $t3;
break 2;
} while (false);
$l8 = (($l8 <= (0.0))) ? (0.0) : (\ceil(($l8 + (-1.0E-6))));
$t4 = __loadF64($l2 + 224);
$l10 = $t4;
$l9 = (($l10 <= (0.0))) ? (0.0) : (\ceil(($l10 + (-1.0E-6))));
} while (false);
$l10 = 0.0;
$t5 = __loadI32((($l1 + 24) & 0xFFFFFFFF));
$t6 = __loadI64((($l1 + 32) & 0xFFFFFFFF));
$t7 = __loadF64($l2 + 232);
$l11 = $t7;
$t8 = __loadF64($l2 + 240);
$t9 = (($l11 <= (0.0))) ? (0.0) : (\floor(($l11 + (1.0E-6))));
$l11 = $t8;
$t10 = __loadF64($l2 + 248);
$t11 = (($l11 <= (0.0))) ? (0.0) : (\floor(($l11 + (1.0E-6))));
$l11 = $t10;
$t12 = __loadF64($l2 + 256);
$t13 = (($l11 <= (0.0))) ? (0.0) : (\floor(($l11 + (1.0E-6))));
$l11 = $t12;
$t14 = __loadI328U($l2 + 274);
$t15 = __loadI328U($l2 + 275);
F1185::run(($l7 + 8) & 0xFFFFFFFF, $t5, $t6, $l4, $l3, $l8, $l9, $t9, $t11, $t13, (($l11 <= (0.0))) ? (0.0) : (\floor(($l11 + (1.0E-6)))), $t14, $l5, $t15, $l6);
$t16 = __loadI32($l7 + 352);
$t17 = __loadI64($l7 + 360);
$t18 = __loadI64($l7 + 368);
F431::run($t16, $t17, $t18);
$t19 = __loadF64($l7 + 480);
$l8 = $t19;
$l9 = (($l8 < (72.0))) ? (841.89) : $l8;
$t20 = __loadF64($l7 + 472);
$l11 = $t20;
$l2 = (int)(($l11 < (72.0)));
$t21 = __loadF64($l7 + 488);
$l8 = $t21;
do {
do {
$t22 = __loadI328U($l7 + 456);
$t23 = ($t22 === 0);
if ($t23) { break 1; }
$l12 = (($l8 < (0.0))) ? (0.0) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l8))[1]) & 9223372036854775807))) ? (0.0) : ((($l8 > (0.0))) ? $l8 : (0.0)));
$t24 = __loadF64($l7 + 504);
$l8 = $t24;
$t25 = ($l8 < (0.0));
if ($t25) { break 2; }
$t26 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l8))[1]) & 9223372036854775807));
if ($t26) { break 2; }
$l10 = (($l8 > (0.0))) ? $l8 : (0.0);
break 2;
} while (false);
$l10 = $l9 * (0.45);
$t27 = F620::run($l8, 0.0, $l10);
$l12 = $t27;
$t28 = __loadF64($l7 + 504);
$t29 = F620::run($t28, 0.0, $l10);
$l10 = $t29;
} while (false);
$l11 = ($l2) ? (595.28) : $l11;
$l2 = ($l7 + 456) & 0xFFFFFFFF;
$l1 = ($l7 + 440) & 0xFFFFFFFF;
$t30 = __loadF64($l7 + 512);
$l8 = $t30;
do {
do {
$t31 = __loadI328U($l7 + 440);
$t32 = ($t31 === 0);
if ($t32) { break 1; }
$l13 = 0.0;
$l8 = (($l8 < (0.0))) ? (0.0) : ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l8))[1]) & 9223372036854775807))) ? (0.0) : ((($l8 > (0.0))) ? $l8 : (0.0)));
$t33 = __loadF64($l7 + 496);
$l14 = $t33;
$t34 = ($l14 < (0.0));
if ($t34) { break 2; }
$t35 = __ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l14))[1]) & 9223372036854775807));
if ($t35) { break 2; }
$l13 = (($l14 > (0.0))) ? $l14 : (0.0);
break 2;
} while (false);
$l13 = $l11 * (0.45);
$t36 = F620::run($l8, 0.0, $l13);
$l8 = $t36;
$t37 = __loadF64($l7 + 496);
$t38 = F620::run($t37, 0.0, $l13);
$l13 = $t38;
} while (false);
__storeI64($l0 + 360, 0);
__storeI64($l0 + 352, 0);
__storeI64($l0 + 344, 0);
$t39 = __loadI64($l7 + 328);
__storeI64($l0 + 320, $t39);
$t40 = __loadI64($l7 + 336);
__storeI64($l0 + 328, $t40);
$t41 = __loadI64($l7 + 344);
__storeI64($l0 + 336, $t41);
$t42 = __loadI64($l7 + 376);
__storeI64($l0 + 368, $t42);
$t43 = __loadI64($l7 + 384);
__storeI64($l0 + 376, $t43);
$t44 = __loadI64($l7 + 392);
__storeI64($l0 + 384, $t44);
$t45 = __loadI64($l7 + 400);
__storeI64($l0 + 392, $t45);
$t46 = __loadI648U((((($l7 + 8) & 0xFFFFFFFF) + 556) & 0xFFFFFFFF));
$l15 = $t46;
$t47 = __loadI6432U($l7 + 560);
$l16 = $t47;
$t48 = __loadI64($l7 + 416);
__storeI64($l0 + 408, $t48);
$t49 = __loadI64($l7 + 408);
__storeI64($l0 + 400, $t49);
$t50 = __loadI64($l7 + 424);
__storeI64($l0 + 416, $t50);
$t51 = __loadI64($l7 + 432);
__storeI64($l0 + 424, $t51);
$t52 = __loadI328U($l7 + 565);
$l6 = $t52;
$t53 = __loadI328U($l7 + 570);
$l5 = $t53;
__copy($__bloodpdfEngineM, $l0, ($l7 + 8) & 0xFFFFFFFF, 320);
__storeI648((($l0 + 556) & 0xFFFFFFFF), $l15);
__storeI6432($l0 + 552, $l16);
__storeF64($l0 + 504, $l8);
__storeF64($l0 + 496, $l10);
__storeF64($l0 + 488, $l13);
__storeF64($l0 + 480, $l12);
__storeF64($l0 + 472, $l9);
__storeF64($l0 + 464, $l11);
__storeI64($l0 + 512, 4622945017495814144);
$t54 = __loadF64($l7 + 552);
__storeF64($l0 + 544, $t54);
$t55 = __loadF64($l7 + 544);
__storeF64($l0 + 536, $t55);
$t56 = __loadF64($l7 + 536);
__storeF64($l0 + 528, $t56);
$t57 = __loadF64($l7 + 528);
__storeF64($l0 + 520, $t57);
$t58 = __loadI64($l1);
__storeI64($l0 + 432, $t58);
$t59 = __loadI64($l1 + 8);
__storeI64($l0 + 440, $t59);
$t60 = __loadI64($l2);
__storeI64($l0 + 448, $t60);
$t61 = __loadI64($l2 + 8);
__storeI64($l0 + 456, $t61);
$t62 = __loadI328U($l7 + 571);
__storeI328($l0 + 563, $t62);
__storeI328($l0 + 562, $l5);
__storeI32($l0 + 558, 0);
__storeI328($l0 + 557, $l6);
$__bloodpdfEngineG0 = ($l7 + 576) & 0xFFFFFFFF;
}
}
