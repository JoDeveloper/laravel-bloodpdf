<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1661 {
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
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0.0;
$l21 = 0.0;
$l6 = ($__bloodpdfEngineG0 - 480) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = __loadI328U($l2 + 3038);
$l7 = $t0;
$t1 = __loadI328U($l2 + 3040);
$l8 = $t1;
do {
do {
do {
do {
$t2 = __loadI328U($l2 + 3039);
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
$t7 = __loadI328U($l2 + 3047);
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
$t10 = __loadI328U($l2 + 3047);
$l10 = $t10 ^ 1;
break 2;
} while (false);
$t11 = __loadI328U($l2 + 3047);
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
$t15 = __loadI32($l1 + 92);
$l14 = $t15;
$l15 = ((int)(($l13 === 6))) & (((int)(($l14 !== 4294967295))) & ((int)(__ltu64($l14, $l5))));
$t16 = ($l15 !== 1);
if ($t16) { break 1; }
$l12 = ($l4 + (__mul32($l14, 696))) & 0xFFFFFFFF;
$t17 = __loadI328U((($l12 + 152) & 0xFFFFFFFF));
$l12 = ($t17) ? (($l12 + 160) & 0xFFFFFFFF) : $l1;
} while (false);
F1502::run(($l6 + 448) & 0xFFFFFFFF, $l12);
do {
do {
do {
do {
do {
do {
do {
do {
$t18 = __loadI64($l3 + 136);
$t19 = __loadI32($l1 + 88);
$l12 = $t19;
$t20 = !__ltu64($l12, $t18);
if ($t20) { break 1; }
$t21 = __loadI32($l3 + 128);
$l3 = ($t21 + (__mul32($l12, 96))) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l6 + 352) & 0xFFFFFFFF, $l3, 96);
$t22 = __loadF64($l6 + 464);
$t23 = __loadF64($l6 + 472);
F1503::run(($l6 + 288) & 0xFFFFFFFF, ($l2 + 760) & 0xFFFFFFFF, $t22, $t23);
do {
do {
$t24 = ($l13 !== 6);
if ($t24) { break 1; }
$t25 = __loadI328U($l2 + 3079);
$t26 = ($t25 === 0);
if ($t26) { break 1; }
$t27 = __loadI64($l6 + 472);
__storeI64($l6 + 280, $t27);
$t28 = __loadI64($l6 + 464);
__storeI64($l6 + 272, $t28);
$t29 = __loadI64($l6 + 456);
__storeI64($l6 + 264, $t29);
$t30 = __loadI64($l6 + 448);
__storeI64($l6 + 256, $t30);
__copy($__bloodpdfEngineM, ($l6 + 192) & 0xFFFFFFFF, ($l6 + 288) & 0xFFFFFFFF, 64);
break 2;
} while (false);
$l3 = ($l3 + 64) & 0xFFFFFFFF;
F1505::run($l6, ($l6 + 448) & 0xFFFFFFFF, $l3);
$t31 = __loadI64($l6 + 24);
__storeI64($l6 + 280, $t31);
$t32 = __loadI64($l6 + 16);
__storeI64($l6 + 272, $t32);
$t33 = __loadI64($l6 + 8);
__storeI64($l6 + 264, $t33);
$t34 = __loadI64($l6);
__storeI64($l6 + 256, $t34);
F1370::run(($l6 + 192) & 0xFFFFFFFF, ($l6 + 288) & 0xFFFFFFFF, $l3);
} while (false);
do {
$t35 = ($l15 === 0);
if ($t35) { break 1; }
$t36 = __loadI328U((((($l4 + (__mul32($l14, 696))) & 0xFFFFFFFF) + 152) & 0xFFFFFFFF));
$t37 = ($t36 === 0);
if ($t37) { break 1; }
$t38 = __loadI64($l1 + 40);
$l5 = __add64($t38, 1);
$l3 = 102;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __add64($l5, -1);
$t39 = ($l5 === 0);
if ($t39) { break 2; }
do {
do {
$t40 = __loadI32($l1 + 32);
$t41 = __loadI328U((($t40 + $l3) & 0xFFFFFFFF));
$l14 = $t41;
$t42 = ($l14 > 10);
if ($t42) { break 1; }
$t43 = ((1 << ($l14 & 31)) & 0xFFFFFFFF) & 1408;
if ($t43) { break 2; }
} while (false);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$t44 = ($l14 !== 9);
if ($t44) { continue 2; }
} while (false);
break;
}
$t45 = __loadF64($l6 + 272);
$t46 = ($t45 <= (0.0));
if ($t46) { break 1; }
$t47 = __loadF64($l6 + 280);
$t48 = (((int)(($t47 <= (0.0)))) === 0);
if ($t48) { break 2; }
} while (false);
__storeI328($l0, 0);
break 10;
} while (false);
$l14 = ($l6 + 128) & 0xFFFFFFFF;
$l1 = 1;
$l3 = 1;
do {
$t49 = ($l9 === 4);
if ($t49) { break 1; }
$l3 = 0;
$t50 = (($l7 & 255) === 4);
if ($t50) { break 3; }
} while (false);
$t51 = (($l8 & 255) === 4);
if ($t51) { break 5; }
$l1 = 0;
$t52 = (($l7 & 255) !== 4);
if ($t52) { break 4; }
break 3;
} while (false);
F48::run(119430884, 118);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = (int)(((($l9 | $l8) & 255) === 0));
$l1 = 1;
$t53 = (($l8 & 255) === 4);
if ($t53) { break 3; }
} while (false);
$l1 = (int)(((($l9 | $l8) & 255) === 0));
} while (false);
$t54 = $l3;
if ($t54) { break 1; }
$l9 = 0;
$t55 = ($l1 === 0);
if ($t55) { break 2; }
} while (false);
$t56 = __loadI328U($l2 + 3043);
$l8 = $t56;
$t57 = __loadF64($l2 + 2800);
$t58 = ($t57 > (0.0));
if ($t58) { break 2; }
$t59 = ($l8 !== 1);
if ($t59) { break 2; }
$l9 = $l1;
} while (false);
$t60 = __loadI64($l6 + 280);
__storeI64($l6 + 120, $t60);
$t61 = __loadI64($l6 + 272);
__storeI64($l6 + 112, $t61);
$t62 = __loadI64($l6 + 264);
__storeI64($l6 + 104, $t62);
$t63 = __loadI64($l6 + 256);
__storeI64($l6 + 96, $t63);
__copy($__bloodpdfEngineM, $l14, ($l6 + 192) & 0xFFFFFFFF, 64);
$l8 = 0;
break 2;
} while (false);
do {
do {
do {
do {
$t64 = $l8;
if ($t64 === 0) { break 3; } elseif ($t64 === 1) { break 2; } else { break 1; }
} while (false);
$l8 = ($l6 + 384) & 0xFFFFFFFF;
F1505::run(($l6 + 96) & 0xFFFFFFFF, ($l6 + 256) & 0xFFFFFFFF, $l8);
F1370::run($l14, ($l6 + 192) & 0xFFFFFFFF, $l8);
break 3;
} while (false);
$t65 = __loadI64($l6 + 280);
__storeI64($l6 + 120, $t65);
$t66 = __loadI64($l6 + 272);
__storeI64($l6 + 112, $t66);
$t67 = __loadI64($l6 + 264);
__storeI64($l6 + 104, $t67);
$t68 = __loadI64($l6 + 256);
__storeI64($l6 + 96, $t68);
__copy($__bloodpdfEngineM, $l14, ($l6 + 192) & 0xFFFFFFFF, 64);
break 2;
} while (false);
$t69 = __loadI64($l6 + 472);
__storeI64($l6 + 120, $t69);
$t70 = __loadI64($l6 + 464);
__storeI64($l6 + 112, $t70);
$t71 = __loadI64($l6 + 456);
__storeI64($l6 + 104, $t71);
$t72 = __loadI64($l6 + 448);
__storeI64($l6 + 96, $t72);
__copy($__bloodpdfEngineM, $l14, ($l6 + 288) & 0xFFFFFFFF, 64);
} while (false);
$l8 = 1;
$l9 = $l1;
} while (false);
$l16 = 0.0;
do {
$t73 = ($l8 === 0);
if ($t73) { break 1; }
$t74 = __loadF64($l2 + 2800);
$l16 = $t74;
} while (false);
$l1 = ($l0 + 40) & 0xFFFFFFFF;
$t75 = __loadF64($l6 + 120);
$l17 = $t75;
$t76 = __loadF64($l6 + 104);
$l18 = $t76;
do {
do {
$t77 = (($l11 & 1) === 0);
if ($t77) { break 1; }
$t78 = __loadF64($l6 + 112);
$l19 = $t78;
$t79 = __loadF64($l6 + 96);
$l20 = $t79;
$l21 = ($l3) ? $l16 : (0.0);
$t80 = $l10 & 1;
if ($t80) { break 2; }
$l16 = ($l9) ? $l16 : (0.0);
$l18 = $l18 - $l16;
$l20 = $l20 - $l21;
$t81 = F152::run(0.0, $l19 + ($l21 + $l21));
$l19 = $t81;
$t82 = F152::run(0.0, $l17 + ($l16 + $l16));
$l17 = $t82;
do {
do {
$t83 = ($l21 > (0.0));
if ($t83) { break 1; }
$t84 = ($l16 > (0.0));
if ($t84) { break 1; }
__copy($__bloodpdfEngineM, ($l6 + 32) & 0xFFFFFFFF, $l14, 64);
break 2;
} while (false);
$t85 = F157::run($l21, $l16);
F1732::run(($l6 + 32) & 0xFFFFFFFF, $l14, $t85);
} while (false);
__storeF64($l0 + 32, $l17);
__storeF64($l0 + 24, $l19);
__storeF64($l0 + 16, $l18);
__storeF64($l0 + 8, $l20);
__storeI328($l0, 1);
__copy($__bloodpdfEngineM, $l1, ($l6 + 32) & 0xFFFFFFFF, 64);
break 3;
} while (false);
$l16 = ($l9) ? $l16 : (0.0);
$t86 = F152::run(0.0, $l17 + ($l16 + $l16));
__storeF64($l0 + 32, $t86);
__storeI64($l0 + 24, 4686111960511545344);
__storeF64($l0 + 16, $l18 - $l16);
__storeI64($l0 + 8, -4541763675970600960);
__fill($__bloodpdfEngineM, $l1, 0, 64);
__storeI64($l0 + 80, -4647714812233515008);
__storeI64($l0 + 72, -4647714812233515008);
__storeI328($l0, 1);
break 2;
} while (false);
__storeI64($l0 + 32, 4686111960511545344);
$t87 = F152::run(0.0, $l19 + ($l21 + $l21));
__storeF64($l0 + 24, $t87);
__storeI64($l0 + 16, -4541763675970600960);
__storeF64($l0 + 8, $l20 - $l21);
__fill($__bloodpdfEngineM, $l1, 0, 64);
__storeI64($l0 + 80, -4647714812233515008);
__storeI64($l0 + 72, -4647714812233515008);
__storeI328($l0, 1);
} while (false);
$__bloodpdfEngineG0 = ($l6 + 480) & 0xFFFFFFFF;
}
}
