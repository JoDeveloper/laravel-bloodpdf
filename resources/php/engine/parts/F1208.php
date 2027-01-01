<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1208 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l12 = ($__bloodpdfEngineG0 - 112) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l12;
$t0 = __loadI6432U($l0 + 48);
F20::run(($l12 + 96) & 0xFFFFFFFF, $l5, 0, $t0, 0);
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
do {
do {
do {
do {
do {
$t1 = __loadI64($l12 + 104);
$t2 = (((int)(($t1 === 0))) === 0);
if ($t2) { break 1; }
$t3 = __loadI64($l12 + 96);
$l13 = $t3;
$l5 = __add64($l13, $l4);
$t4 = __ltu64($l5, $l13);
if ($t4) { break 2; }
$t5 = __loadI328U($l0 + 56);
$l14 = $t5;
do {
do {
do {
do {
do {
$t6 = __loadI328U($l0 + 57);
$t7 = $t6;
if ($t7 === 0) { break 1; } elseif ($t7 === 1) { break 25; } elseif ($t7 === 2) { break 2; } elseif ($t7 === 3) { break 3; } elseif ($t7 === 4) { break 4; } elseif ($t7 === 5) { break 25; } elseif ($t7 === 6) { break 5; } else { break 25; }
} while (false);
do {
do {
do {
do {
$t8 = ($l14 < 8);
if ($t8) { break 1; }
do {
$t9 = ($l14 !== 8);
if ($t9) { break 1; }
$t10 = !__ltu64($l3, $l2);
if ($t10) { break 12; }
$t11 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t11;
break 4;
} while (false);
$t12 = ($l3 >= 0);
if ($t12) { break 2; }
F45::run(1156251316, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t13 = F2406::run($l1, $l2, $l14, $l3);
$l6 = $t13 & 255;
$l15 = $l6;
do {
do {
do {
$t14 = ($l14 + 4294967295) & 0xFFFFFFFF;
if ($t14 === 0) { break 1; } elseif ($t14 === 1) { break 2; } elseif ($t14 === 2) { break 6; } elseif ($t14 === 3) { break 3; } else { break 6; }
} while (false);
$l15 = ($l6) ? 4294967295 : 0;
break 5;
} while (false);
$l15 = __mul32($l6, 85);
$t15 = (($l15 >> (8 & 31)) === 0);
if ($t15) { break 4; }
F45::run(87796320, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l15 = __mul32($l6, 17);
$t16 = (($l15 >> (8 & 31)) === 0);
if ($t16) { break 3; }
F45::run(87796320, 21);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t17 = F1211::run($l1, $l2, $l3 << (1 & 63));
$l6 = $t17;
} while (false);
$l15 = (($l14 === 8)) ? $l6 : (($l6 & 65280) >> (8 & 31));
} while (false);
$t18 = !__ltu64($l5, $l9);
if ($t18) { break 8; }
$l1 = ($l5 & 0xFFFFFFFF);
__storeI328((($l8 + $l1) & 0xFFFFFFFF), $l15);
$t19 = (($l7 & 1) === 0);
if ($t19) { break 24; }
$t20 = __loadI32($l0 + 24);
$t21 = __loadI64($l0 + 32);
$l2 = $t21;
$t22 = F1211::run((($l2 === 0)) ? 1298368 : $t20, $l2, 0);
$l0 = $t22;
$t23 = !__ltu64($l5, $l11);
if ($t23) { break 9; }
$l14 = ((($l6 & 65535) !== ($l0 & 65535))) ? 4294967295 : 0;
break 23;
} while (false);
$t24 = ($l14 === 8);
if ($t24) { break 19; }
F20::run(($l12 + 32) & 0xFFFFFFFF, $l3, 0, 6, 0);
do {
$t25 = __loadI64($l12 + 40);
$t26 = ($t25 === 0);
if ($t26) { break 1; }
F45::run(1156251316, 104);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t27 = __loadI64($l12 + 32);
$l3 = $t27;
$t28 = F1211::run($l1, $l2, $l3);
$l6 = $t28;
$t29 = F1211::run($l1, $l2, __add64($l3, 2));
$l15 = $t29;
$l4 = __add64($l3, 4);
$t30 = __ltu64($l4, $l3);
if ($t30) { break 9; }
$t31 = F1211::run($l1, $l2, $l4);
$l16 = $t31;
break 20;
} while (false);
$t32 = ($l14 < 8);
if ($t32) { break 16; }
$t33 = !__ltu64($l3, $l2);
if ($t33) { break 9; }
$t34 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t34;
break 17;
} while (false);
$t35 = ($l14 === 8);
if ($t35) { break 12; }
$t36 = !__ltu64(4611686018427387903, $l3);
if ($t36) { break 13; }
F45::run(1156251316, 350);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t37 = ($l14 === 8);
if ($t37) { break 8; }
$t38 = !__ltu64(2305843009213693951, $l3);
if ($t38) { break 9; }
F45::run(1156251316, 430);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1156251316, 6);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1156251316, 5);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 35);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 63);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1156251316, 142);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 260);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t39 = !__ltu64($l3, 4611686018427387904);
if ($t39) { break 1; }
do {
$l3 = $l3 << (2 & 63);
$t40 = __ltu64($l3, $l2);
if ($t40) { break 1; }
F48::run(1156251316, 423);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l4 = $l3 | 1;
$t41 = __ltu64($l4, $l2);
if ($t41) { break 1; }
F48::run(1156251316, 438);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l13 = $l3 | 2;
$t42 = __ltu64($l13, $l2);
if ($t42) { break 1; }
F48::run(1156251316, 457);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l17 = $l3 | 3;
$t43 = !__ltu64($l17, $l2);
if ($t43) { break 2; }
$t44 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l0 = $t44;
break 4;
} while (false);
F45::run(1156251316, 425);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 476);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l3 = $l3 << (3 & 63);
$t45 = __ltu64($l3, $l2);
if ($t45) { break 1; }
F48::run(1156251316, 428);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l4 = $l3 | 2;
$t46 = __ltu64($l4, $l2);
if ($t46) { break 1; }
F48::run(1156251316, 445);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l13 = $l3 | 4;
$t47 = __ltu64($l13, $l2);
if ($t47) { break 1; }
F48::run(1156251316, 464);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l17 = $l3 | 6;
$t48 = !__ltu64($l17, $l2);
if ($t48) { break 1; }
$t49 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l0 = $t49;
break 2;
} while (false);
F48::run(1156251316, 483);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F20::run(($l12 + 80) & 0xFFFFFFFF, $l5, 0, 3, 0);
do {
do {
do {
do {
do {
$t50 = __loadI64($l12 + 88);
$t51 = (((int)(($t50 === 0))) === 0);
if ($t51) { break 1; }
$t52 = __loadI64($l12 + 80);
$l2 = $t52;
$t53 = !__ltu64($l2, $l9);
if ($t53) { break 2; }
$t54 = __loadI328U((($l1 + (($l17 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t54;
$t55 = __loadI328U((($l1 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t55;
$t56 = __loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t56;
__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l0);
$l3 = __add64($l2, 1);
$t57 = !__ltu64($l3, $l9);
if ($t57) { break 3; }
__storeI328((($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l1);
$l2 = __add64($l2, 2);
$t58 = !__ltu64($l2, $l9);
if ($t58) { break 4; }
__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l6);
$t59 = (($l7 & 1) === 0);
if ($t59) { break 15; }
$t60 = !__ltu64($l5, $l11);
if ($t60) { break 5; }
break 13;
} while (false);
F45::run(1156251316, 494);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 491);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 498);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 507);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 518);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
$t61 = ($l3 <= -1);
if ($t61) { break 1; }
do {
$l3 = $l3 << (1 & 63);
$t62 = __ltu64($l3, $l2);
if ($t62) { break 1; }
F48::run(1156251316, 343);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l3 | 1;
$t63 = !__ltu64($l4, $l2);
if ($t63) { break 2; }
break 4;
} while (false);
F45::run(1156251316, 345);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 358);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l3 = $l3 << (2 & 63);
$t64 = __ltu64($l3, $l2);
if ($t64) { break 1; }
F48::run(1156251316, 348);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = $l3 | 2;
$t65 = __ltu64($l4, $l2);
if ($t65) { break 1; }
F48::run(1156251316, 365);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t66 = __loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l14 = $t66;
$t67 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l0 = $t67;
do {
do {
do {
do {
$t68 = (($l6 & 1) === 0);
if ($t68) { break 1; }
$l2 = $l5;
$t69 = __ltu64($l5, $l9);
if ($t69) { break 2; }
F48::run(1156251316, 375);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F20::run(($l12 + 64) & 0xFFFFFFFF, $l5, 0, 3, 0);
do {
$t70 = __loadI64($l12 + 72);
$t71 = ($t70 === 0);
if ($t71) { break 1; }
F45::run(1156251316, 384);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t72 = __loadI64($l12 + 64);
$l2 = $t72;
$t73 = !__ltu64($l2, $l9);
if ($t73) { break 2; }
__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l0);
$l3 = __add64($l2, 1);
$t74 = !__ltu64($l3, $l9);
if ($t74) { break 3; }
__storeI328((($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l0);
$l2 = __add64($l2, 2);
$t75 = __ltu64($l2, $l9);
if ($t75) { break 1; }
F48::run(1156251316, 397);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l0);
$t76 = (($l7 & 1) === 0);
if ($t76) { break 9; }
$t77 = __ltu64($l5, $l11);
if ($t77) { break 7; }
F48::run(1156251316, 408);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 381);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 388);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t78 = F2406::run($l1, $l2, $l14, $l3);
$l1 = $t78 & 255;
} while (false);
do {
do {
do {
do {
do {
$l3 = $l1 & 255;
$l4 = __mul64($l3, 3);
$l13 = __add64($l4, 2);
$t79 = __loadI64($l0 + 8);
$t80 = !__ltu64($l13, $t79);
if ($t80) { break 1; }
F20::run(($l12 + 48) & 0xFFFFFFFF, $l5, 0, 3, 0);
$t81 = __loadI64($l12 + 56);
$t82 = (((int)(($t81 === 0))) === 0);
if ($t82) { break 2; }
$t83 = __loadI64($l12 + 48);
$l2 = $t83;
$t84 = !__ltu64($l2, $l9);
if ($t84) { break 3; }
$t85 = __loadI32($l0);
$l6 = $t85;
$l14 = ($l6 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t86 = __loadI328U($l14);
__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t86);
$l4 = __add64($l2, 1);
$t87 = !__ltu64($l4, $l9);
if ($t87) { break 4; }
$t88 = __loadI328U((($l14 + 1) & 0xFFFFFFFF));
__storeI328((($l8 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t88);
$l2 = __add64($l2, 2);
$t89 = !__ltu64($l2, $l9);
if ($t89) { break 5; }
$t90 = __loadI328U((($l6 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), $t90);
} while (false);
$t91 = (($l7 & 1) === 0);
if ($t91) { break 9; }
$l14 = 255;
do {
$t92 = __loadI64($l0 + 32);
$t93 = !__ltu64($l3, $t92);
if ($t93) { break 1; }
$t94 = __loadI32($l0 + 24);
$t95 = __loadI328U((($t94 + ($l1 & 255)) & 0xFFFFFFFF));
$l14 = $t95;
} while (false);
$t96 = __ltu64($l5, $l11);
if ($t96) { break 7; }
F48::run(1156251316, 318);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1156251316, 280);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 277);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 287);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 301);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F20::run(($l12 + 16) & 0xFFFFFFFF, $l3, 0, 3, 0);
$t97 = __loadI64($l12 + 24);
$t98 = (((int)(($t97 === 0))) === 0);
if ($t98) { break 5; }
do {
$t99 = __loadI64($l12 + 16);
$l3 = $t99;
$t100 = __ltu64($l3, $l2);
if ($t100) { break 1; }
F48::run(1156251316, 97);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
$l4 = __add64($l3, 1);
$t101 = __ltu64($l4, $l2);
if ($t101) { break 1; }
F48::run(1156251316, 113);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l13 = __add64($l3, 2);
$t102 = !__ltu64($l13, $l2);
if ($t102) { break 6; }
$t103 = __loadI328U((($l1 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l6 = $t103;
$t104 = __loadI328U((($l1 + (($l13 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l16 = $t104;
$t105 = __loadI328U((($l1 + (($l4 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l15 = $t105;
} while (false);
F20::run($l12, $l5, 0, 3, 0);
$t106 = __loadI64($l12 + 8);
$t107 = (((int)(($t106 === 0))) === 0);
if ($t107) { break 6; }
$t108 = __loadI64($l12);
$l2 = $t108;
$t109 = !__ltu64($l2, $l9);
if ($t109) { break 7; }
$l1 = (int)(($l14 === 8));
__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1) ? $l6 : (($l6 & 65280) >> (8 & 31)));
$l3 = __add64($l2, 1);
$t110 = !__ltu64($l3, $l9);
if ($t110) { break 8; }
__storeI328((($l8 + (($l3 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1) ? $l15 : (($l15 & 65280) >> (8 & 31)));
$l2 = __add64($l2, 2);
$t111 = !__ltu64($l2, $l9);
if ($t111) { break 9; }
__storeI328((($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF), ($l1) ? $l16 : (($l16 & 65280) >> (8 & 31)));
$t112 = (($l7 & 1) === 0);
if ($t112) { break 3; }
$t113 = __loadI32($l0 + 24);
$t114 = __loadI64($l0 + 32);
$l2 = $t114;
$l0 = (($l2 === 0)) ? 1298368 : $t113;
$t115 = F1211::run($l0, $l2, 0);
$l1 = $t115;
$t116 = F1211::run($l0, $l2, 2);
$l8 = $t116;
$t117 = F1211::run($l0, $l2, 4);
$l0 = $t117;
$t118 = !__ltu64($l5, $l11);
if ($t118) { break 10; }
$l14 = (0 - ((((int)((($l6 & 65535) !== ($l1 & 65535)))) | ((int)((($l15 & 65535) !== ($l8 & 65535))))) | ((int)((($l16 & 65535) !== ($l0 & 65535)))))) & 0xFFFFFFFF;
} while (false);
$l1 = ($l5 & 0xFFFFFFFF);
} while (false);
__storeI328((($l10 + $l1) & 0xFFFFFFFF), $l14);
} while (false);
$__bloodpdfEngineG0 = ($l12 + 112) & 0xFFFFFFFF;
return;
} while (false);
F45::run(1156251316, 99);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 133);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(1156251316, 184);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 181);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 188);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 197);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1156251316, 226);
throw new \RuntimeException('wasm trap: unreachable');
}
}
