<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1175 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l14 = 0;
$l15 = 0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l14 = ($__bloodpdfEngineG0 - 304) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l14;
$l15 = 0;
do {
$t0 = __loadI64($l1 + 1424);
$t1 = !__ltu64($l2, $t0);
if ($t1) { break 1; }
$t2 = __loadI32($l1 + 1416);
$t3 = __loadI32((($t2 + (($l2 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l15 = $t3;
} while (false);
do {
do {
do {
do {
do {
do {
$t4 = __loadI64($l1 + 264);
$t5 = !__ltu64($l15, $t4);
if ($t5) { break 1; }
do {
do {
$t6 = __loadI32($l1 + 256);
$l15 = ($t6 + (__mul32($l15, 3128))) & 0xFFFFFFFF;
$t7 = __loadI328U((($l15 + 1608) & 0xFFFFFFFF));
$t8 = $t7;
if ($t8) { break 1; }
$l16 = 0.0;
break 2;
} while (false);
$t9 = F255::run(($l15 + 1592) & 0xFFFFFFFF, $l5);
$l16 = $t9;
} while (false);
do {
do {
$t10 = (($l7 & 1) === 0);
if ($t10) { break 1; }
$t11 = F152::run($l8, $l16);
$t12 = F157::run($l9, $l16);
$l16 = $t11 + $t12;
break 2;
} while (false);
$l16 = ($l10 & 1) ? $l16 : (0.0);
} while (false);
$l7 = ($l0 + 24) & 0xFFFFFFFF;
$t13 = __loadI328U($l15 + 3088);
$l17 = $l6 + $l16;
$t14 = F910::run($l12, $l13, $t13, $l17);
$l8 = $t14;
do {
$t15 = F1118::run($l1, $l2, $l3);
$t16 = (($t15 & 1) === 0);
if ($t16) { break 1; }
F911::run(($l14 + 8) & 0xFFFFFFFF, $l12, $l13, $l4, $l5, $l8, $l8 + (0.01));
do {
$t17 = __loadF64($l14 + 16);
$t18 = __loadF64($l14 + 8);
$l16 = $t18;
$l9 = $t17 - $l16;
$t19 = (((int)(($l9 > (0.001)))) === 0);
if ($t19) { break 1; }
$t20 = (((int)(($l9 < $l5))) === 0);
if ($t20) { break 1; }
F1120::run(($l14 + 96) & 0xFFFFFFFF, $l1, $l2);
$t21 = __loadI328U($l14 + 96);
$t22 = $t21;
if ($t22) { break 1; }
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
$l16 = $l16 - $l4;
$l5 = $l9;
break 8;
} while (false);
__storeI64($l7 + 16, 0);
__storeI64($l7 + 8, 0);
__storeI64($l7, 0);
break 6;
} while (false);
do {
$t23 = (($l11 & 1) === 0);
if ($t23) { break 1; }
F142::run(($l14 + 272) & 0xFFFFFFFF, $l15, $l5);
F143::run(($l14 + 240) & 0xFFFFFFFF, $l15);
F510::run(($l14 + 208) & 0xFFFFFFFF, $l15, $l5);
F511::run(($l14 + 24) & 0xFFFFFFFF, ($l15 + 1448) & 0xFFFFFFFF, $l5);
do {
do {
$t24 = __loadI64($l14 + 24);
$t25 = ($t24 !== 1);
if ($t25) { break 1; }
$t26 = __loadI328U((($l15 + 3037) & 0xFFFFFFFF));
$t27 = __loadI64($l14 + 32);
$t28 = __loadF64($l14 + 280);
$l16 = $t28;
$t29 = __loadF64($l14 + 296);
$l9 = $t29;
$t30 = __loadF64($l14 + 248);
$l18 = $t30;
$t31 = __loadF64($l14 + 264);
$l19 = $t31;
$t32 = F512::run($t26, \unpack('e', \pack('q', $t27))[1], $l16, $l9, $l18, $l19);
$t33 = F513::run($l15, $t32, $l5, $l16, $l9, $l18, $l19);
$l16 = ((($t33 + $l9) + $l16) + $l19) + $l18;
$t34 = __loadI328U((($l15 + 1632) & 0xFFFFFFFF));
$l1 = $t34;
break 2;
} while (false);
$t35 = __loadF64($l14 + 232);
$t36 = __loadI328U((($l15 + 1680) & 0xFFFFFFFF));
$t37 = __loadF64($l14 + 216);
$t38 = __loadI328U((($l15 + 1632) & 0xFFFFFFFF));
$l1 = $t38;
$t39 = __loadF64($l14 + 296);
$l16 = $t39;
$t40 = __loadF64($l14 + 280);
$l9 = $t40;
$t41 = __loadF64($l14 + 264);
$l18 = $t41;
$t42 = __loadF64($l14 + 248);
$l19 = $t42;
$t43 = F152::run(0.0, ((((($l5 - (($t36) ? $t35 : (0.0))) - (($l1) ? $t37 : (0.0))) - $l16) - $l9) - $l18) - $l19);
$t44 = F513::run($l15, $t43, $l5, $l9, $l16, $l19, $l18);
$l16 = ((($t44 + $l16) + $l9) + $l18) + $l19;
} while (false);
$t45 = $l1 & 255;
if ($t45) { break 3; }
$t46 = F152::run(0.0, $l5 - $l16);
$l9 = $t46;
do {
$t47 = __loadI328U((($l15 + 1680) & 0xFFFFFFFF));
$t48 = $t47;
if ($t48) { break 1; }
$l9 = $l9 * (0.5);
break 5;
} while (false);
$t49 = __loadF64($l14 + 232);
$t50 = F152::run(0.0, $l9 - $t49);
$l9 = $t50;
break 4;
} while (false);
do {
do {
$t51 = __loadI328U((($l15 + 1680) & 0xFFFFFFFF));
$t52 = ($t51 === 0);
if ($t52) { break 1; }
$t53 = F255::run(($l15 + 1664) & 0xFFFFFFFF, $l5);
$l16 = $t53;
break 2;
} while (false);
F511::run(($l14 + 40) & 0xFFFFFFFF, ($l15 + 1448) & 0xFFFFFFFF, $l5);
$l16 = 0.0;
$t54 = __loadI64($l14 + 40);
$t55 = ($t54 !== 1);
if ($t55) { break 1; }
$t56 = __loadI64($l14 + 48);
$l20 = $t56;
F142::run(($l14 + 176) & 0xFFFFFFFF, $l15, $l5);
F143::run(($l14 + 144) & 0xFFFFFFFF, $l15);
$t57 = __loadI328U((($l15 + 3037) & 0xFFFFFFFF));
$t58 = __loadF64($l14 + 184);
$l16 = $t58;
$t59 = __loadF64($l14 + 200);
$l9 = $t59;
$t60 = __loadF64($l14 + 152);
$l18 = $t60;
$t61 = __loadF64($l14 + 168);
$l19 = $t61;
$t62 = F512::run($t57, \unpack('e', \pack('q', $l20))[1], $l16, $l9, $l18, $l19);
$t63 = F513::run($l15, $t62, $l5, $l16, $l9, $l18, $l19);
$t64 = F152::run(0.0, $l5 - (((($t63 + $l9) + $l16) + $l19) + $l18));
$l16 = $t64;
do {
$t65 = __loadI328U((($l15 + 1632) & 0xFFFFFFFF));
$t66 = $t65;
if ($t66) { break 1; }
$l16 = $l16 * (0.5);
break 2;
} while (false);
$t67 = F255::run(($l15 + 1616) & 0xFFFFFFFF, $l5);
$t68 = F152::run(0.0, $l16 - $t67);
$l16 = $t68;
} while (false);
$l18 = $l4 + $l16;
break 4;
} while (false);
F48::run(132072412, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t69 = __loadF64($l14 + 216);
$l9 = $t69;
} while (false);
$l18 = (($l4 + $l5) - $l9) - $l16;
} while (false);
__storeI64($l14 + 136, 0);
__storeI64($l14 + 128, 0);
__storeI64($l14 + 120, 0);
$l9 = $l8 + (0.1);
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t70 = ($l13 === 0);
if ($t70) { break 2; }
do {
$t71 = __loadF64((($l12 + 8) & 0xFFFFFFFF));
$l16 = $t71;
$t72 = __loadF64((($l12 + 24) & 0xFFFFFFFF));
$l4 = $t72;
$t73 = (((int)((($l16 + $l4) > $l9))) === 0);
if ($t73) { break 1; }
__storeF64($l14 + 80, $l4);
__storeF64($l14 + 64, $l16 - $l8);
$t74 = __loadI328U((($l12 + 32) & 0xFFFFFFFF));
__storeI328($l14 + 88, $t74);
$t75 = __loadF64((($l12 + 16) & 0xFFFFFFFF));
__storeF64($l14 + 72, $t75);
$t76 = __loadF64($l12);
__storeF64($l14 + 56, $t76 - $l18);
F912::run(($l14 + 120) & 0xFFFFFFFF, ($l14 + 56) & 0xFFFFFFFF);
} while (false);
$l13 = __add64($l13, -1);
$l12 = ($l12 + 40) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t77 = __loadI64($l14 + 136);
__storeI64($l7 + 16, $t77);
$t78 = __loadI64($l14 + 128);
__storeI64($l7 + 8, $t78);
$t79 = __loadI64($l14 + 120);
__storeI64($l7, $t79);
} while (false);
$l16 = 0.0;
} while (false);
__storeF64($l0 + 8, $l16);
__storeF64($l0, $l5);
__storeF64($l0 + 16, $l6 + ($l8 - $l17));
$__bloodpdfEngineG0 = ($l14 + 304) & 0xFFFFFFFF;
}
}
