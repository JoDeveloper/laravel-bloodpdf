<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F701 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l2 = ($__bloodpdfEngineG0 - 592) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F59::run(($l2 + 232) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 248);
$l3 = $t0;
__storeI64($l2 + 536, $l3);
$t1 = __loadI64($l2 + 240);
__storeI64($l2 + 528, $t1);
$t2 = __loadI64($l2 + 232);
__storeI64($l2 + 520, $t2);
F60::run(($l2 + 208) & 0xFFFFFFFF, ($l2 + 520) & 0xFFFFFFFF);
$t3 = __loadI64($l2 + 224);
$l4 = $t3;
$t4 = __loadI64($l2 + 216);
$l5 = $t4;
$t5 = __loadI32($l2 + 212);
$l6 = $t5;
$t6 = __loadI32($l2 + 208);
$l1 = $t6;
do {
$t7 = ($l3 < 1);
if ($t7) { break 1; }
F61::run(($l2 + 520) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 572, $l6);
__storeI64($l2 + 584, $l4);
__storeI64($l2 + 576, $l5);
__storeI32($l2 + 568, $l1);
do {
do {
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
$l5 = __add64($l3, -6);
$t8 = __ltu64(1, $l5);
if ($t8) { break 1; }
$l1 = ($l6) ? (($l2 + 568) & 0xFFFFFFFF) : $l1;
do {
do {
$t9 = ($l5 & 0xFFFFFFFF);
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 2; } else { break 1; }
} while (false);
do {
$t10 = F20::run($l1, 268421, 6);
$t11 = $t10;
if ($t11) { break 1; }
do {
$t12 = ($l4 < 1);
if ($t12) { break 1; }
F61::run(($l2 + 568) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeI328($l0 + 8, 0);
break 4;
} while (false);
$t13 = F20::run($l1, 272252, 6);
$t14 = $t13;
if ($t14) { break 2; }
do {
$t15 = ($l4 < 1);
if ($t15) { break 1; }
F61::run(($l2 + 568) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
$l1 = 1;
__storeI328($l0 + 8, 1);
break 4;
} while (false);
$t16 = F20::run($l1, 269907, 7);
$t17 = $t16;
if ($t17) { break 1; }
do {
$t18 = ($l4 < 1);
if ($t18) { break 1; }
F61::run(($l2 + 568) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 4624070917402656768);
__storeI328($l0 + 8, 2);
break 2;
} while (false);
__storeI64($l2 + 512, 0);
__storeI64($l2 + 504, 8);
__storeI32($l2 + 500, 0);
__storeI32($l2 + 496, 305267);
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
$t19 = F165::run(($l2 + 568) & 0xFFFFFFFF, ($l2 + 496) & 0xFFFFFFFF);
$t20 = $t19 & 1;
if ($t20) { break 1; }
__storeI64($l2 + 488, 0);
__storeI64($l2 + 480, 8);
__storeI32($l2 + 476, 0);
__storeI32($l2 + 472, 309768);
$t21 = F165::run(($l2 + 568) & 0xFFFFFFFF, ($l2 + 472) & 0xFFFFFFFF);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 2; }
} while (false);
F78::run(($l2 + 184) & 0xFFFFFFFF, ($l2 + 568) & 0xFFFFFFFF, 8, $l3);
$t23 = __loadI64($l2 + 200);
__storeI64($l2 + 464, $t23);
$t24 = __loadI64($l2 + 192);
__storeI64($l2 + 456, $t24);
$t25 = __loadI64($l2 + 184);
__storeI64($l2 + 448, $t25);
do {
$t26 = __loadI64($l2 + 584);
$t27 = ($t26 < 1);
if ($t27) { break 1; }
F61::run(($l2 + 568) & 0xFFFFFFFF);
} while (false);
F59::run(($l2 + 160) & 0xFFFFFFFF, ($l2 + 448) & 0xFFFFFFFF);
$t28 = __loadI64($l2 + 176);
$l4 = $t28;
$t29 = __loadI64($l2 + 168);
$l5 = $t29;
$t30 = __loadI32($l2 + 164);
$l1 = $t30;
$t31 = __loadI32($l2 + 160);
$l6 = $t31;
do {
$t32 = __loadI64($l2 + 464);
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F61::run(($l2 + 448) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 548, $l1);
__storeI32($l2 + 544, $l6);
__storeI64($l2 + 560, $l4);
__storeI64($l2 + 552, $l5);
$l5 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
$t34 = (((int)(($l5 === 0))) === 0);
if ($t34) { break 2; }
do {
$t35 = ($l4 < 1);
if ($t35) { break 1; }
F61::run(($l2 + 544) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 4624070917402656768);
__storeI328($l0 + 8, 2);
break 15;
} while (false);
$t36 = ($l4 < 1);
if ($t36) { break 13; }
$l1 = ($l2 + 568) & 0xFFFFFFFF;
break 2;
} while (false);
__storeI64($l2 + 440, 0);
__storeI64($l2 + 432, 3);
__storeI32($l2 + 428, 0);
__storeI32($l2 + 424, 269547);
$t37 = F76::run(($l2 + 544) & 0xFFFFFFFF, ($l2 + 424) & 0xFFFFFFFF);
$t38 = $t37 & 1;
if ($t38) { break 2; }
__storeI64($l2 + 392, 0);
__storeI64($l2 + 384, 3);
__storeI32($l2 + 380, 0);
__storeI32($l2 + 376, 272196);
$t39 = F76::run(($l2 + 544) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
$t40 = $t39 & 1;
if ($t40) { break 3; }
__storeI64($l2 + 344, 0);
__storeI64($l2 + 336, 4);
__storeI32($l2 + 332, 0);
__storeI32($l2 + 328, 272195);
$t41 = F76::run(($l2 + 544) & 0xFFFFFFFF, ($l2 + 328) & 0xFFFFFFFF);
$t42 = $t41 & 1;
if ($t42) { break 4; }
__storeI64($l2 + 296, 0);
__storeI64($l2 + 288, 4);
__storeI32($l2 + 284, 0);
__storeI32($l2 + 280, 267115);
$t43 = F76::run(($l2 + 544) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
$t44 = $t43 & 1;
if ($t44) { break 5; }
$t45 = ($l4 < 1);
if ($t45) { break 12; }
$l1 = ($l2 + 544) & 0xFFFFFFFF;
} while (false);
F61::run($l1);
break 11;
} while (false);
$l4 = __add64($l5, -3);
$t46 = __ltu64($l5, $l4);
if ($t46) { break 6; }
F78::run(($l2 + 16) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF, 0, $l4);
$t47 = __loadI64($l2 + 32);
$l3 = $t47;
__storeI64($l2 + 416, $l3);
$t48 = __loadI64($l2 + 24);
__storeI64($l2 + 408, $t48);
$t49 = __loadI64($l2 + 16);
__storeI64($l2 + 400, $t49);
do {
$t50 = __loadI64($l2 + 560);
$t51 = ($t50 < 1);
if ($t51) { break 1; }
F61::run(($l2 + 544) & 0xFFFFFFFF);
} while (false);
F77::run($l2, ($l2 + 400) & 0xFFFFFFFF);
$t52 = __loadI64($l2 + 8);
$l5 = $t52;
$t53 = __loadI64($l2);
$l4 = $t53;
$t54 = ($l3 < 1);
if ($t54) { break 4; }
F61::run(($l2 + 400) & 0xFFFFFFFF);
break 4;
} while (false);
$l4 = __add64($l5, -3);
$t55 = __ltu64($l5, $l4);
if ($t55) { break 6; }
F78::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF, 0, $l4);
$t56 = __loadI64($l2 + 72);
$l4 = $t56;
__storeI64($l2 + 368, $l4);
$t57 = __loadI64($l2 + 64);
__storeI64($l2 + 360, $t57);
$t58 = __loadI64($l2 + 56);
__storeI64($l2 + 352, $t58);
do {
$t59 = __loadI64($l2 + 560);
$t60 = ($t59 < 1);
if ($t60) { break 1; }
F61::run(($l2 + 544) & 0xFFFFFFFF);
} while (false);
F77::run(($l2 + 40) & 0xFFFFFFFF, ($l2 + 352) & 0xFFFFFFFF);
$t61 = __loadI64($l2 + 48);
$l3 = $t61;
$t62 = __loadI64($l2 + 40);
$l5 = $t62;
do {
$t63 = ($l4 < 1);
if ($t63) { break 1; }
F61::run(($l2 + 352) & 0xFFFFFFFF);
} while (false);
$t64 = ($l5 !== 1);
if ($t64) { break 9; }
$l5 = \unpack('q', \pack('e', (__fdiv(((\unpack('e', \pack('q', $l3))[1]) * (180.0)), (3.141592653589793)))))[1];
break 4;
} while (false);
$l4 = __add64($l5, -4);
$t65 = __ltu64($l5, $l4);
if ($t65) { break 6; }
F78::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF, 0, $l4);
$t66 = __loadI64($l2 + 112);
$l5 = $t66;
__storeI64($l2 + 320, $l5);
$t67 = __loadI64($l2 + 104);
__storeI64($l2 + 312, $t67);
$t68 = __loadI64($l2 + 96);
__storeI64($l2 + 304, $t68);
do {
$t69 = __loadI64($l2 + 560);
$t70 = ($t69 < 1);
if ($t70) { break 1; }
F61::run(($l2 + 544) & 0xFFFFFFFF);
} while (false);
F77::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 304) & 0xFFFFFFFF);
$t71 = __loadI64($l2 + 88);
$l3 = $t71;
$t72 = __loadI64($l2 + 80);
$l4 = $t72;
do {
$t73 = ($l5 < 1);
if ($t73) { break 1; }
F61::run(($l2 + 304) & 0xFFFFFFFF);
} while (false);
$l5 = (($l4 === 1)) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l3))[1]) * (0.9))))[1]) : 0;
break 2;
} while (false);
$l4 = __add64($l5, -4);
$t74 = __ltu64($l5, $l4);
if ($t74) { break 6; }
F78::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 544) & 0xFFFFFFFF, 0, $l4);
$t75 = __loadI64($l2 + 152);
$l5 = $t75;
__storeI64($l2 + 272, $l5);
$t76 = __loadI64($l2 + 144);
__storeI64($l2 + 264, $t76);
$t77 = __loadI64($l2 + 136);
__storeI64($l2 + 256, $t77);
do {
$t78 = __loadI64($l2 + 560);
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F61::run(($l2 + 544) & 0xFFFFFFFF);
} while (false);
F77::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 256) & 0xFFFFFFFF);
$t80 = __loadI64($l2 + 128);
$l3 = $t80;
$t81 = __loadI64($l2 + 120);
$l4 = $t81;
do {
$t82 = ($l5 < 1);
if ($t82) { break 1; }
F61::run(($l2 + 256) & 0xFFFFFFFF);
} while (false);
$l5 = (($l4 === 1)) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l3))[1]) * (360.0))))[1]) : 0;
} while (false);
$t83 = ($l4 !== 1);
if ($t83) { break 6; }
} while (false);
$t84 = (((int)(((\unpack('e', \pack('q', ($l5 & 9223372036854775807)))[1]) <= (90.0)))) === 0);
if ($t84) { break 5; }
__storeI64($l0 + 16, $l5);
__storeI328($l0 + 8, 2);
break 6;
} while (false);
F38::run(72356059, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(72356059, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(72356059, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F38::run(72356059, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 0;
break 2;
} while (false);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 592) & 0xFFFFFFFF;
}
}
