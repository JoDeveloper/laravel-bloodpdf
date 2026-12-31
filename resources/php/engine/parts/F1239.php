<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1239 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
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
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 576) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = __loadI328U($l2 + 2854);
$l7 = $t0;
$t1 = __loadI328U($l2 + 2856);
$l8 = $t1;
do {
do {
do {
do {
$t2 = __loadI328U($l2 + 2855);
$l9 = $t2;
$t3 = $l9;
if ($t3) { break 1; }
$l10 = 0;
$l11 = 1;
$t4 = (((($l8 + 4294967295) & 0xFFFFFFFF) & 255) < 3);
if ($t4) { break 3; }
$t5 = (($l7 & 255) === 0);
if ($t5) { break 2; }
$t6 = (($l8 & 255) === 0);
if ($t6) { break 3; }
$t7 = __loadI328U($l2 + 2863);
$l11 = $t7;
break 3;
} while (false);
$l10 = 0;
$l11 = 1;
$t8 = $l8 & 255;
if ($t8) { break 2; }
$t9 = ($l9 !== 4);
if ($t9) { break 2; }
$l11 = 1;
$t10 = __loadI328U($l2 + 2863);
$l10 = $t10 ^ 1;
break 2;
} while (false);
$t11 = __loadI328U($l2 + 2863);
$l11 = $t11;
$t12 = $l8 & 255;
if ($t12) { break 1; }
do {
$t13 = (($l11 & 1) === 0);
if ($t13) { break 1; }
$l10 = $l11 ^ 1;
$l11 = 1;
break 2;
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
$l12 = $l1;
do {
$t14 = __loadI328U($l1 + 102);
$l13 = $t14;
$t15 = ($l13 !== 6);
if ($t15) { break 1; }
$l12 = $l1;
$t16 = __loadI32($l1 + 92);
$l14 = $t16;
$t17 = ($l14 === 4294967295);
if ($t17) { break 1; }
$l12 = $l1;
$t18 = !__ltu64($l14, $l5);
if ($t18) { break 1; }
$l12 = ($l4 + (__mul32($l14, 672))) & 0xFFFFFFFF;
$t19 = __loadI328U($l12 + 152);
$l12 = ($t19) ? (($l12 + 160) & 0xFFFFFFFF) : $l1;
} while (false);
$t20 = __loadF64($l12 + 24);
__storeF64($l6 + 568, $t20);
$t21 = __loadF64($l12 + 16);
__storeF64($l6 + 560, $t21);
$t22 = __loadF64($l12 + 8);
__storeF64($l6 + 552, $t22);
$t23 = __loadF64($l12);
__storeF64($l6 + 544, $t23);
F1240::run(($l6 + 512) & 0xFFFFFFFF, ($l6 + 544) & 0xFFFFFFFF);
do {
do {
$t24 = __loadF64($l6 + 528);
$l15 = $t24;
$t25 = ($l15 <= (0.0));
if ($t25) { break 1; }
$t26 = __loadF64($l6 + 536);
$l16 = $t26;
$t27 = (((int)(($l16 <= (0.0)))) === 0);
if ($t27) { break 2; }
} while (false);
__storeI328($l0, 0);
break 2;
} while (false);
$l12 = 0;
do {
$t28 = ($l13 !== 6);
if ($t28) { break 1; }
$t29 = __loadI328U($l2 + 2893);
$l12 = $t29;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
$t30 = __loadI64($l3 + 136);
$t31 = __loadI32($l1 + 88);
$l1 = $t31;
$t32 = !__ltu64($l1, $t30);
if ($t32) { break 1; }
$t33 = __loadI32($l3 + 128);
__copy($__bloodpdfEngineM, ($l6 + 416) & 0xFFFFFFFF, ($t33 + (__mul32($l1, 96))) & 0xFFFFFFFF, 96);
do {
do {
$t34 = ($l12 === 0);
if ($t34) { break 1; }
F1241::run(($l6 + 48) & 0xFFFFFFFF, ($l2 + 2520) & 0xFFFFFFFF);
F1241::run(($l6 + 32) & 0xFFFFFFFF, ($l2 + 2536) & 0xFFFFFFFF);
F1241::run(($l6 + 16) & 0xFFFFFFFF, ($l2 + 2552) & 0xFFFFFFFF);
F1241::run($l6, ($l2 + 2568) & 0xFFFFFFFF);
$t35 = __loadF64($l6 + 48);
$l17 = $t35;
$t36 = __loadF64($l6 + 32);
$l18 = $t36;
$t37 = __loadF64($l6 + 16);
$l19 = $t37;
$t38 = __loadF64($l6);
$l20 = $t38;
break 2;
} while (false);
$t39 = __loadF64($l6 + 504);
$l20 = $t39;
$t40 = __loadF64($l6 + 496);
$l19 = $t40;
$t41 = __loadF64($l6 + 488);
$l18 = $t41;
$t42 = __loadF64($l6 + 480);
$l17 = $t42;
} while (false);
$l3 = ($l6 + 160) & 0xFFFFFFFF;
__storeF64($l6 + 408, $l20);
__storeF64($l6 + 400, $l19);
__storeF64($l6 + 392, $l18);
__storeF64($l6 + 384, $l17);
F970::run(($l6 + 320) & 0xFFFFFFFF, ($l2 + 504) & 0xFFFFFFFF, $l15, $l16);
F1242::run(($l6 + 288) & 0xFFFFFFFF, ($l6 + 512) & 0xFFFFFFFF, ($l6 + 384) & 0xFFFFFFFF);
F1243::run(($l6 + 224) & 0xFFFFFFFF, ($l6 + 320) & 0xFFFFFFFF, ($l6 + 384) & 0xFFFFFFFF);
$l12 = 1;
$l1 = 1;
do {
$t43 = ($l9 === 4);
if ($t43) { break 1; }
$l1 = 0;
$t44 = (($l7 & 255) === 4);
if ($t44) { break 3; }
} while (false);
$t45 = (($l8 & 255) === 4);
if ($t45) { break 5; }
$l12 = 0;
$t46 = (($l7 & 255) !== 4);
if ($t46) { break 4; }
break 3;
} while (false);
F41::run(119430884, 142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = (int)(((($l9 | $l8) & 255) === 0));
$l12 = 1;
$t47 = (($l8 & 255) === 4);
if ($t47) { break 3; }
} while (false);
$l12 = (int)(((($l9 | $l8) & 255) === 0));
} while (false);
$t48 = $l1;
if ($t48) { break 1; }
$l9 = 0;
$t49 = ($l12 === 0);
if ($t49) { break 2; }
} while (false);
$t50 = __loadI328U($l2 + 2859);
$l8 = $t50;
$t51 = __loadF64($l2 + 2624);
$t52 = ($t51 > (0.0));
if ($t52) { break 2; }
$t53 = ($l8 !== 1);
if ($t53) { break 2; }
$l9 = $l12;
} while (false);
$t54 = __loadI64($l6 + 312);
__storeI64($l6 + 152, $t54);
$t55 = __loadI64($l6 + 304);
__storeI64($l6 + 144, $t55);
$t56 = __loadI64($l6 + 296);
__storeI64($l6 + 136, $t56);
$t57 = __loadI64($l6 + 288);
__storeI64($l6 + 128, $t57);
__copy($__bloodpdfEngineM, $l3, ($l6 + 224) & 0xFFFFFFFF, 64);
$l8 = 0;
break 2;
} while (false);
do {
do {
do {
do {
$t58 = $l8;
if ($t58 === 0) { break 3; } elseif ($t58 === 1) { break 2; } elseif ($t58 === 2) { break 1; } else { break 3; }
} while (false);
$l8 = ($l6 + 448) & 0xFFFFFFFF;
F1242::run(($l6 + 128) & 0xFFFFFFFF, ($l6 + 288) & 0xFFFFFFFF, $l8);
F1243::run($l3, ($l6 + 224) & 0xFFFFFFFF, $l8);
break 3;
} while (false);
$t59 = __loadI64($l6 + 312);
__storeI64($l6 + 152, $t59);
$t60 = __loadI64($l6 + 304);
__storeI64($l6 + 144, $t60);
$t61 = __loadI64($l6 + 296);
__storeI64($l6 + 136, $t61);
$t62 = __loadI64($l6 + 288);
__storeI64($l6 + 128, $t62);
__copy($__bloodpdfEngineM, $l3, ($l6 + 224) & 0xFFFFFFFF, 64);
break 2;
} while (false);
$t63 = __loadI64($l6 + 536);
__storeI64($l6 + 152, $t63);
$t64 = __loadI64($l6 + 528);
__storeI64($l6 + 144, $t64);
$t65 = __loadI64($l6 + 520);
__storeI64($l6 + 136, $t65);
$t66 = __loadI64($l6 + 512);
__storeI64($l6 + 128, $t66);
__copy($__bloodpdfEngineM, $l3, ($l6 + 320) & 0xFFFFFFFF, 64);
} while (false);
$l8 = 1;
$l9 = $l12;
} while (false);
$l15 = 0.0;
do {
$t67 = ($l8 === 0);
if ($t67) { break 1; }
$t68 = __loadF64($l2 + 2624);
$l15 = $t68;
} while (false);
$l2 = ($l0 + 40) & 0xFFFFFFFF;
$t69 = __loadF64($l6 + 152);
$l17 = $t69;
$t70 = __loadF64($l6 + 136);
$l18 = $t70;
do {
do {
$t71 = (($l11 & 1) === 0);
if ($t71) { break 1; }
$t72 = __loadF64($l6 + 144);
$l19 = $t72;
$t73 = __loadF64($l6 + 128);
$l20 = $t73;
$l16 = ($l1) ? $l15 : (0.0);
$t74 = $l10 & 1;
if ($t74) { break 2; }
$l15 = ($l9) ? $l15 : (0.0);
$l17 = $l17 + ($l15 + $l15);
$l21 = (($l17 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l17))[1]) & 9223372036854775807))) ? (0.0) : $l17) : (0.0);
$l17 = $l19 + ($l16 + $l16);
$l17 = (($l17 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l17))[1]) & 9223372036854775807))) ? (0.0) : $l17) : (0.0);
$l18 = $l18 - $l15;
$l19 = $l20 - $l16;
do {
do {
do {
$t75 = ($l16 > (0.0));
if ($t75) { break 1; }
$t76 = (((int)(($l15 > (0.0)))) === 0);
if ($t76) { break 2; }
} while (false);
$t77 = F54::run($l16, $l15);
F1244::run(($l6 + 64) & 0xFFFFFFFF, $l3, $t77);
break 2;
} while (false);
__copy($__bloodpdfEngineM, ($l6 + 64) & 0xFFFFFFFF, $l3, 64);
} while (false);
__storeF64($l0 + 32, $l21);
__storeF64($l0 + 24, $l17);
__storeF64($l0 + 16, $l18);
__storeF64($l0 + 8, $l19);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l2, ($l6 + 64) & 0xFFFFFFFF, 64);
break 3;
} while (false);
__storeI64($l0 + 80, -4647714812233515008);
__storeI64($l0 + 72, -4647714812233515008);
__storeI64($l0 + 24, 4686111960511545344);
__storeI64($l0 + 8, -4541763675970600960);
__storeI64($l2, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 24, 0);
__storeI64($l0 + 88, 0);
__storeI64($l0 + 96, 0);
__storeI328($l0, 1);
$l15 = ($l9) ? $l15 : (0.0);
__storeF64($l0 + 16, $l18 - $l15);
$l15 = $l17 + ($l15 + $l15);
__storeF64($l0 + 32, (($l15 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l15))[1]) & 9223372036854775807))) ? (0.0) : $l15) : (0.0));
break 2;
} while (false);
__storeI64($l0 + 80, -4647714812233515008);
__storeI64($l0 + 72, -4647714812233515008);
__storeI64($l0 + 32, 4686111960511545344);
__storeI64($l0 + 16, -4541763675970600960);
__storeI64($l2, 0);
__storeI64($l2 + 8, 0);
__storeI64($l2 + 16, 0);
__storeI64($l2 + 24, 0);
__storeI64($l0 + 88, 0);
__storeI64($l0 + 96, 0);
__storeI328($l0, 1);
__storeF64($l0 + 8, $l20 - $l16);
$l15 = $l19 + ($l16 + $l16);
__storeF64($l0 + 24, (($l15 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l15))[1]) & 9223372036854775807))) ? (0.0) : $l15) : (0.0));
} while (false);
$__bloodpdfEngineG0 = ($l6 + 576) & 0xFFFFFFFF;
}
}
