<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1045 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l2 = ($__bloodpdfEngineG0 - 448) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
F65::run(($l2 + 232) & 0xFFFFFFFF, $l1);
$t0 = __loadI64($l2 + 248);
$l3 = $t0;
__storeI64($l2 + 392, $l3);
$t1 = __loadI64($l2 + 240);
__storeI64($l2 + 384, $t1);
$t2 = __loadI64($l2 + 232);
__storeI64($l2 + 376, $t2);
F829::run(($l2 + 208) & 0xFFFFFFFF, ($l2 + 376) & 0xFFFFFFFF);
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
F64::run(($l2 + 376) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 428, $l6);
__storeI64($l2 + 440, $l4);
__storeI64($l2 + 432, $l5);
__storeI32($l2 + 424, $l1);
do {
do {
do {
$l6 = (int)(($l4 < -6917529027641081856));
$l3 = ($l6) ? ((__shru64($l4, 56)) & 31) : $l5;
$l5 = __add64($l3, -6);
$t8 = __ltu64(1, $l5);
if ($t8) { break 1; }
$l1 = ($l6) ? (($l2 + 424) & 0xFFFFFFFF) : $l1;
do {
do {
$t9 = ($l5 & 0xFFFFFFFF);
if ($t9 === 0) { break 1; } elseif ($t9 === 1) { break 2; } else { break 1; }
} while (false);
do {
$t10 = F21::run($l1, 1055763, 6);
$t11 = $t10;
if ($t11) { break 1; }
do {
$t12 = ($l4 < 1);
if ($t12) { break 1; }
F64::run(($l2 + 424) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
__storeI328($l0 + 8, 0);
break 4;
} while (false);
$t13 = F21::run($l1, 1059957, 6);
$t14 = $t13;
if ($t14) { break 2; }
do {
$t15 = ($l4 < 1);
if ($t15) { break 1; }
F64::run(($l2 + 424) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 0);
$l1 = 1;
__storeI328($l0 + 8, 1);
break 4;
} while (false);
$t16 = F21::run($l1, 1057427, 7);
$t17 = $t16;
if ($t17) { break 1; }
do {
$t18 = ($l4 < 1);
if ($t18) { break 1; }
F64::run(($l2 + 424) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 4624070917402656768);
__storeI328($l0 + 8, 2);
break 2;
} while (false);
do {
do {
do {
$t19 = F66::run(($l2 + 424) & 0xFFFFFFFF, 1228072);
$t20 = $t19 & 1;
if ($t20) { break 1; }
$t21 = F66::run(($l2 + 424) & 0xFFFFFFFF, 1227928);
$t22 = (($t21 & 1) === 0);
if ($t22) { break 2; }
} while (false);
F67::run(($l2 + 184) & 0xFFFFFFFF, ($l2 + 424) & 0xFFFFFFFF, 8, $l3);
$t23 = __loadI64($l2 + 200);
__storeI64($l2 + 368, $t23);
$t24 = __loadI64($l2 + 192);
__storeI64($l2 + 360, $t24);
$t25 = __loadI64($l2 + 184);
__storeI64($l2 + 352, $t25);
do {
$t26 = __loadI64($l2 + 440);
$t27 = ($t26 < 1);
if ($t27) { break 1; }
F64::run(($l2 + 424) & 0xFFFFFFFF);
} while (false);
F65::run(($l2 + 160) & 0xFFFFFFFF, ($l2 + 352) & 0xFFFFFFFF);
$t28 = __loadI64($l2 + 176);
$l4 = $t28;
$t29 = __loadI64($l2 + 168);
$l5 = $t29;
$t30 = __loadI32($l2 + 164);
$l1 = $t30;
$t31 = __loadI32($l2 + 160);
$l6 = $t31;
do {
$t32 = __loadI64($l2 + 368);
$t33 = ($t32 < 1);
if ($t33) { break 1; }
F64::run(($l2 + 352) & 0xFFFFFFFF);
} while (false);
__storeI32($l2 + 404, $l1);
__storeI32($l2 + 400, $l6);
__storeI64($l2 + 416, $l4);
__storeI64($l2 + 408, $l5);
$l5 = (($l4 < -6917529027641081856)) ? ((__shru64($l4, 56)) & 31) : $l5;
$t34 = (((int)(($l5 === 0))) === 0);
if ($t34) { break 2; }
do {
$t35 = ($l4 < 1);
if ($t35) { break 1; }
F64::run(($l2 + 400) & 0xFFFFFFFF);
} while (false);
__storeI64($l0 + 16, 4624070917402656768);
__storeI328($l0 + 8, 2);
break 3;
} while (false);
$l1 = 0;
$t36 = ($l4 < 1);
if ($t36) { break 3; }
F64::run(($l2 + 424) & 0xFFFFFFFF);
break 3;
} while (false);
do {
do {
do {
do {
do {
do {
do {
$t37 = F830::run(($l2 + 400) & 0xFFFFFFFF, 1228024);
$t38 = (($t37 & 1) === 0);
if ($t38) { break 1; }
$l4 = __add64($l5, -3);
$t39 = __ltu64($l5, $l4);
if ($t39) { break 2; }
F67::run(($l2 + 16) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF, 0, $l4);
$t40 = __loadI64($l2 + 32);
$l3 = $t40;
__storeI64($l2 + 344, $l3);
$t41 = __loadI64($l2 + 24);
__storeI64($l2 + 336, $t41);
$t42 = __loadI64($l2 + 16);
__storeI64($l2 + 328, $t42);
do {
$t43 = __loadI64($l2 + 416);
$t44 = ($t43 < 1);
if ($t44) { break 1; }
F64::run(($l2 + 400) & 0xFFFFFFFF);
} while (false);
F832::run($l2, ($l2 + 328) & 0xFFFFFFFF);
$t45 = __loadI64($l2 + 8);
$l5 = $t45;
$t46 = __loadI64($l2);
$l4 = $t46;
$t47 = ($l3 < 1);
if ($t47) { break 6; }
F64::run(($l2 + 328) & 0xFFFFFFFF);
break 6;
} while (false);
do {
$t48 = F830::run(($l2 + 400) & 0xFFFFFFFF, 1228000);
$t49 = (($t48 & 1) === 0);
if ($t49) { break 1; }
$l4 = __add64($l5, -3);
$t50 = __ltu64($l5, $l4);
if ($t50) { break 3; }
F67::run(($l2 + 56) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF, 0, $l4);
$t51 = __loadI64($l2 + 72);
$l4 = $t51;
__storeI64($l2 + 320, $l4);
$t52 = __loadI64($l2 + 64);
__storeI64($l2 + 312, $t52);
$t53 = __loadI64($l2 + 56);
__storeI64($l2 + 304, $t53);
do {
$t54 = __loadI64($l2 + 416);
$t55 = ($t54 < 1);
if ($t55) { break 1; }
F64::run(($l2 + 400) & 0xFFFFFFFF);
} while (false);
F832::run(($l2 + 40) & 0xFFFFFFFF, ($l2 + 304) & 0xFFFFFFFF);
$t56 = __loadI64($l2 + 48);
$l7 = $t56;
$t57 = __loadI64($l2 + 40);
$l3 = $t57;
do {
$t58 = ($l4 < 1);
if ($t58) { break 1; }
F64::run(($l2 + 304) & 0xFFFFFFFF);
} while (false);
$l5 = 0;
$l4 = 0;
$t59 = ($l3 !== 1);
if ($t59) { break 6; }
$l5 = \unpack('q', \pack('e', (__fdiv(((\unpack('e', \pack('q', $l7))[1]) * (180.0)), (3.141592653589793)))))[1];
$l4 = 1;
break 6;
} while (false);
$t60 = F830::run(($l2 + 400) & 0xFFFFFFFF, 1227976);
$t61 = $t60 & 1;
if ($t61) { break 4; }
do {
$t62 = F830::run(($l2 + 400) & 0xFFFFFFFF, 1227904);
$t63 = (($t62 & 1) === 0);
if ($t63) { break 1; }
$l4 = __add64($l5, -4);
$t64 = __ltu64($l5, $l4);
if ($t64) { break 4; }
F67::run(($l2 + 136) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF, 0, $l4);
$t65 = __loadI64($l2 + 152);
$l4 = $t65;
__storeI64($l2 + 272, $l4);
$t66 = __loadI64($l2 + 144);
__storeI64($l2 + 264, $t66);
$t67 = __loadI64($l2 + 136);
__storeI64($l2 + 256, $t67);
do {
$t68 = __loadI64($l2 + 416);
$t69 = ($t68 < 1);
if ($t69) { break 1; }
F64::run(($l2 + 400) & 0xFFFFFFFF);
} while (false);
F832::run(($l2 + 120) & 0xFFFFFFFF, ($l2 + 256) & 0xFFFFFFFF);
$t70 = __loadI64($l2 + 128);
$l5 = $t70;
$t71 = __loadI64($l2 + 120);
$l3 = $t71;
do {
$t72 = ($l4 < 1);
if ($t72) { break 1; }
F64::run(($l2 + 256) & 0xFFFFFFFF);
} while (false);
$l1 = (int)(($l3 === 1));
$l5 = ($l1) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (360.0))))[1]) : 0;
$l4 = $l1;
break 6;
} while (false);
$l5 = 0;
do {
$t73 = ($l4 < 1);
if ($t73) { break 1; }
F64::run(($l2 + 400) & 0xFFFFFFFF);
} while (false);
$l4 = 0;
break 5;
} while (false);
F45::run(72356059, 69);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(72356059, 82);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(72356059, 120);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = __add64($l5, -4);
$t74 = __ltu64($l5, $l4);
if ($t74) { break 2; }
F67::run(($l2 + 96) & 0xFFFFFFFF, ($l2 + 400) & 0xFFFFFFFF, 0, $l4);
$t75 = __loadI64($l2 + 112);
$l4 = $t75;
__storeI64($l2 + 296, $l4);
$t76 = __loadI64($l2 + 104);
__storeI64($l2 + 288, $t76);
$t77 = __loadI64($l2 + 96);
__storeI64($l2 + 280, $t77);
do {
$t78 = __loadI64($l2 + 416);
$t79 = ($t78 < 1);
if ($t79) { break 1; }
F64::run(($l2 + 400) & 0xFFFFFFFF);
} while (false);
F832::run(($l2 + 80) & 0xFFFFFFFF, ($l2 + 280) & 0xFFFFFFFF);
$t80 = __loadI64($l2 + 88);
$l5 = $t80;
$t81 = __loadI64($l2 + 80);
$l3 = $t81;
do {
$t82 = ($l4 < 1);
if ($t82) { break 1; }
F64::run(($l2 + 280) & 0xFFFFFFFF);
} while (false);
$l1 = (int)(($l3 === 1));
$l5 = ($l1) ? (\unpack('q', \pack('e', ((\unpack('e', \pack('q', $l5))[1]) * (0.9))))[1]) : 0;
$l4 = $l1;
} while (false);
$l1 = 0;
$t83 = ($l4 !== 1);
if ($t83) { break 3; }
$t84 = (((int)(((\unpack('e', \pack('q', ($l5 & 9223372036854775807)))[1]) <= (90.0)))) === 0);
if ($t84) { break 3; }
__storeI64($l0 + 16, $l5);
__storeI328($l0 + 8, 2);
break 2;
} while (false);
F45::run(72356059, 102);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = 1;
} while (false);
__storeI328($l0, $l1);
$__bloodpdfEngineG0 = ($l2 + 448) & 0xFFFFFFFF;
}
}
