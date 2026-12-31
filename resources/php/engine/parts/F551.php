<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F551 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0.0;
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
$l30 = 0;
$l9 = ($__bloodpdfEngineG0 - 640) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l9;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = __loadI64($l0 + 3728);
$t1 = __loadI32($l1 + 84);
$l10 = $t1;
$t2 = !__ltu64($l10, $t0);
if ($t2) { break 1; }
$t3 = __loadI64($l0 + 4440);
$t4 = __loadI32($l1 + 88);
$l11 = $t4;
$t5 = !__ltu64($l11, $t3);
if ($t5) { break 2; }
$t6 = __loadI32($l0 + 4432);
$l11 = ($t6 + (__mul32($l11, 96))) & 0xFFFFFFFF;
$t7 = __loadF64($l11 + 80);
$l12 = $t7;
$t8 = __loadF64($l11 + 48);
$l13 = $t8;
$l14 = 0.0;
do {
$t9 = __loadI32($l0 + 3720);
$l15 = ($t9 + (__mul32($l10, 2936))) & 0xFFFFFFFF;
$t10 = __loadI328U($l15 + 2899);
$l10 = $t10 & 1;
$t11 = ($l10 === 0);
if ($t11) { break 1; }
$t12 = __loadF64($l11 + 64);
$t13 = __loadF64($l11 + 32);
$l14 = $t12 + $t13;
} while (false);
$l12 = ($l10) ? ($l13 + $l12) : (0.0);
$l5 = ($l5 - $l4) + (($l8 & 1) ? (0.0) : $l12);
$t14 = (((int)(($l5 > (0.0)))) === 0);
if ($t14) { break 10; }
$t15 = !__ltu64(((\unpack('q', \pack('e', $l5))[1]) & 9223372036854775807), 9218868437227405313);
if ($t15) { break 10; }
$t16 = __loadI64($l0 + 4760);
$l16 = $t16;
$l17 = $l3;
$t17 = !__ltu64($l17, $l16);
if ($t17) { break 3; }
$l18 = ($l0 + 3464) & 0xFFFFFFFF;
$t18 = __loadI32($l0 + 4752);
$l11 = ($t18 + (__mul32($l3, 896))) & 0xFFFFFFFF;
$t19 = __loadF64($l11 + 816);
$l13 = $t19;
$t20 = __loadF64($l11 + 808);
$l19 = $t20;
$l20 = ($l0 + 4304) & 0xFFFFFFFF;
$t21 = __loadI32($l0 + 4728);
$t22 = __loadI64($l0 + 4736);
$l21 = $t22;
F175::run(($l9 + 144) & 0xFFFFFFFF, $l1, $l20, (($l21 === 0)) ? 437376 : $t21, $l21);
$t23 = __loadF64($l1 + 16);
__storeF64($l9 + 504, $t23);
$l2 = $l2 + $l19;
$t24 = __loadF64($l1);
__storeF64($l9 + 488, $l2 + $t24);
$t25 = __loadF64($l9 + 160);
__storeF64($l9 + 472, $t25);
$l4 = $l4 + $l13;
__storeF64($l9 + 496, $l4);
__storeF64($l9 + 464, $l14 + $l4);
$t26 = __loadF64($l9 + 144);
__storeF64($l9 + 456, $l2 + $t26);
__storeF64($l9 + 512, $l5);
$l5 = ($l5 - $l14) - $l12;
__storeF64($l9 + 480, (($l5 > (0.0))) ? ((__ltu64(9218868437227405312, ((\unpack('q', \pack('e', $l5))[1]) & 9223372036854775807))) ? (0.0) : $l5) : (0.0));
$l22 = ($l0 + 4728) & 0xFFFFFFFF;
$t27 = __loadI328U($l15 + 2854);
$t28 = ($t27 !== 1);
if ($t28) { break 9; }
$t29 = __loadI64($l11 + 600);
$l21 = $t29;
$t30 = !__ltu64($l6, $l21);
if ($t30) { break 9; }
$l10 = 0;
F138::run(($l9 + 16) & 0xFFFFFFFF, 0, 0, 0, 104, __sub64($l21, $l6), 0, 1654303175);
__storeI32($l9 + 436, 0);
$t31 = __loadI32($l9 + 16);
$l23 = $t31;
__storeI32($l9 + 432, $l23);
$l24 = __mul32((($l6 & 0xFFFFFFFF)), 104);
$t32 = __loadI64($l11 + 600);
$l21 = $t32;
$l25 = __sub64($l6, ((__ltu64($l6, $l21)) ? $l21 : $l6));
$l15 = ($l9 + 176) & 0xFFFFFFFF;
$t33 = __loadI64($l9 + 32);
$l26 = $t33;
$l27 = __mul32($l3, 896);
$l21 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ((__add64($l25, $l21)) === 0);
if ($t34) { break 2; }
$t35 = !__ltu64($l17, $l16);
if ($t35) { break 6; }
$l28 = __add64($l6, $l21);
$t36 = __loadI32($l0 + 4752);
$l11 = $t36;
$t37 = __loadI64((($l11 + $l27) & 0xFFFFFFFF) + 600);
$l29 = $t37;
$t38 = !__ltu64($l28, $l29);
if ($t38) { break 7; }
__storeI64($l15, 0);
__storeI64($l15 + 8, 0);
__storeI64($l15 + 16, 0);
__storeI64($l9 + 168, 0);
__storeI64($l9 + 160, 0);
__storeI64($l9 + 152, 0);
__storeI64($l9 + 144, 0);
do {
$t39 = __loadI64($l0 + 4768);
$t40 = ($t39 !== 0);
if ($t40) { break 1; }
__storeI64($l9 + 592, 0);
__storeI64($l9 + 608, 0);
__storeI64($l9 + 600, $l16);
__storeI32($l9 + 592, $l11);
F363::run(($l9 + 592) & 0xFFFFFFFF, $l16, $l16, 1654303175);
$t41 = __loadI32($l9 + 592);
$l11 = $t41;
__storeI32($l0 + 4752, $l11);
$t42 = __loadI64($l9 + 600);
__storeI64($l0 + 4760, $t42);
$t43 = __loadI64($l9 + 608);
__storeI64($l0 + 4768, $t43);
$t44 = __loadI64((($l11 + $l27) & 0xFFFFFFFF) + 600);
$l29 = $t44;
} while (false);
$t45 = !__ltu64($l28, $l29);
if ($t45) { break 8; }
$l11 = ($l11 + $l27) & 0xFFFFFFFF;
$t46 = __loadI32($l11 + 592);
$l30 = $t46;
do {
$t47 = __loadI64($l11 + 608);
$t48 = ($t47 !== 0);
if ($t48) { break 1; }
__storeI64($l9 + 568, 0);
__storeI64($l9 + 584, 0);
__storeI64($l9 + 576, $l29);
__storeI32($l9 + 568, $l30);
F353::run(($l9 + 568) & 0xFFFFFFFF, $l29, $l29, 1654303175);
$t49 = __loadI32($l9 + 568);
$l30 = $t49;
__storeI32($l11 + 592, $l30);
$t50 = __loadI64($l9 + 576);
__storeI64($l11 + 600, $t50);
$t51 = __loadI64($l9 + 584);
__storeI64($l11 + 608, $t51);
} while (false);
$l11 = ((($l30 + $l24) & 0xFFFFFFFF) + $l10) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l9 + 40) & 0xFFFFFFFF, $l11, 104);
__copy($__bloodpdfEngineM, $l11, ($l9 + 144) & 0xFFFFFFFF, 56);
__storeI64((($l11 + 96) & 0xFFFFFFFF), 0);
__storeI64((($l11 + 88) & 0xFFFFFFFF), -4294967296);
__storeI64((($l11 + 80) & 0xFFFFFFFF), 0);
__storeI64((($l11 + 72) & 0xFFFFFFFF), -4167731427214848790);
__storeI64((($l11 + 64) & 0xFFFFFFFF), 0);
__storeI64((($l11 + 56) & 0xFFFFFFFF), -4167731427214848790);
do {
$t52 = __ltu64($l21, $l26);
if ($t52) { break 1; }
F68::run($l9, $l23, $l21, $l26, 104, 1654303175);
__storeI64($l9 + 432, 0);
$t53 = __loadI32($l9);
$l23 = $t53;
__storeI32($l9 + 432, $l23);
$t54 = __loadI64($l9 + 8);
$l26 = $t54;
} while (false);
__copy($__bloodpdfEngineM, ($l23 + $l10) & 0xFFFFFFFF, ($l9 + 40) & 0xFFFFFFFF, 104);
$l10 = ($l10 + 104) & 0xFFFFFFFF;
$l21 = __add64($l21, 1);
$t55 = __loadI64($l0 + 4760);
$l16 = $t55;
continue 1;
}
} while (false);
__storeI64($l9 + 440, $l21);
__storeI64($l9 + 448, $l26);
$t56 = !__ltu64($l17, $l16);
if ($t56) { break 7; }
$t57 = __loadI32($l0 + 4752);
$l11 = $t57;
do {
$t58 = __loadI64($l0 + 4768);
$t59 = ($t58 !== 0);
if ($t59) { break 1; }
__storeI64($l9 + 544, 0);
__storeI64($l9 + 560, 0);
__storeI64($l9 + 552, $l16);
__storeI32($l9 + 544, $l11);
F363::run(($l9 + 544) & 0xFFFFFFFF, $l16, $l16, 1654303175);
$t60 = __loadI32($l9 + 544);
$l11 = $t60;
__storeI32($l0 + 4752, $l11);
$t61 = __loadI64($l9 + 552);
__storeI64($l0 + 4760, $t61);
$t62 = __loadI64($l9 + 560);
__storeI64($l0 + 4768, $t62);
} while (false);
F796::run(((($l11 + (__mul32($l3, 896))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l6);
F789::run(($l9 + 328) & 0xFFFFFFFF, $l1, ($l9 + 488) & 0xFFFFFFFF, ($l9 + 456) & 0xFFFFFFFF, $l7, $l8, ($l9 + 432) & 0xFFFFFFFF, $l18, $l20, $l22);
$t63 = __loadI64($l0 + 4760);
$l21 = $t63;
$t64 = !__ltu64($l17, $l21);
if ($t64) { break 8; }
$t65 = __loadI32($l0 + 4752);
$l1 = $t65;
do {
$t66 = __loadI64($l0 + 4768);
$t67 = ($t66 !== 0);
if ($t67) { break 1; }
__storeI64($l9 + 520, 0);
__storeI64($l9 + 536, 0);
__storeI64($l9 + 528, $l21);
__storeI32($l9 + 520, $l1);
F363::run(($l9 + 520) & 0xFFFFFFFF, $l21, $l21, 1654303175);
$t68 = __loadI32($l9 + 520);
$l1 = $t68;
__storeI32($l0 + 4752, $l1);
$t69 = __loadI64($l9 + 528);
__storeI64($l0 + 4760, $t69);
$t70 = __loadI64($l9 + 536);
__storeI64($l0 + 4768, $t70);
} while (false);
F272::run(((($l1 + (__mul32($l3, 896))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, ($l9 + 328) & 0xFFFFFFFF);
break 10;
} while (false);
F41::run(827151587, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(827151587, 10);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(827151587, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(827151587, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(827151587, 167);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(827151587, 160);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(827151587, 176);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(827151587, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI64($l9 + 320, 0);
__storeI64($l9 + 312, 0);
__storeI64($l9 + 304, 0);
F789::run(($l9 + 200) & 0xFFFFFFFF, $l1, ($l9 + 488) & 0xFFFFFFFF, ($l9 + 456) & 0xFFFFFFFF, $l7, $l8, ($l9 + 304) & 0xFFFFFFFF, $l18, $l20, $l22);
$t71 = __loadI64($l0 + 4760);
$l21 = $t71;
$t72 = !__ltu64($l17, $l21);
if ($t72) { break 2; }
$t73 = __loadI32($l0 + 4752);
$l1 = $t73;
do {
$t74 = __loadI64($l0 + 4768);
$t75 = ($t74 !== 0);
if ($t75) { break 1; }
__storeI64($l9 + 616, 0);
__storeI64($l9 + 632, 0);
__storeI64($l9 + 624, $l21);
__storeI32($l9 + 616, $l1);
F363::run(($l9 + 616) & 0xFFFFFFFF, $l21, $l21, 1654303175);
$t76 = __loadI32($l9 + 616);
$l1 = $t76;
__storeI32($l0 + 4752, $l1);
$t77 = __loadI64($l9 + 624);
__storeI64($l0 + 4760, $t77);
$t78 = __loadI64($l9 + 632);
__storeI64($l0 + 4768, $t78);
} while (false);
F840::run(((($l1 + (__mul32($l3, 896))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l6, ($l9 + 200) & 0xFFFFFFFF);
} while (false);
$__bloodpdfEngineG0 = ($l9 + 640) & 0xFFFFFFFF;
return;
} while (false);
F41::run(827151587, 220);
throw new \RuntimeException('wasm trap: unreachable');
}
}
