<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2046 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = __ltu64(64, $l2);
if ($t0) { break 1; }
do {
$t1 = (((int)(($l2 === 0))) === 0);
if ($t1) { break 1; }
$l4 = 0;
$l5 = 0;
break 3;
} while (false);
do {
do {
do {
$t2 = __ltu64($l2, 8);
if ($t2) { break 1; }
$l6 = ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t3 = __ltu64($l2, 17);
if ($t3) { break 2; }
$t4 = __ltu64(32, $l2);
if ($t4) { break 3; }
$l5 = 0;
$l4 = 0;
$l6 = ($l6 + 4294967280) & 0xFFFFFFFF;
$t5 = __loadI328U($l6);
$t6 = __loadI328U($l1);
$t7 = __loadI328U($l6 + 1);
$t8 = __loadI328U($l1 + 1);
$t9 = __loadI328U($l6 + 2);
$t10 = __loadI328U($l1 + 2);
$t11 = __loadI328U($l6 + 3);
$t12 = __loadI328U($l1 + 3);
$t13 = __loadI328U($l6 + 4);
$t14 = __loadI328U($l1 + 4);
$t15 = __loadI328U($l6 + 5);
$t16 = __loadI328U($l1 + 5);
$t17 = __loadI328U($l6 + 6);
$t18 = __loadI328U($l1 + 6);
$t19 = __loadI328U($l6 + 7);
$t20 = __loadI328U($l1 + 7);
$t21 = __loadI328U($l6 + 8);
$t22 = __loadI328U($l1 + 8);
$t23 = __loadI328U($l6 + 9);
$t24 = __loadI328U($l1 + 9);
$t25 = __loadI328U($l6 + 10);
$t26 = __loadI328U($l1 + 10);
$t27 = __loadI328U($l6 + 11);
$t28 = __loadI328U($l1 + 11);
$t29 = __loadI328U($l6 + 12);
$t30 = __loadI328U($l1 + 12);
$t31 = __loadI328U($l6 + 13);
$t32 = __loadI328U($l1 + 13);
$t33 = __loadI328U($l6 + 14);
$t34 = __loadI328U($l1 + 14);
$t35 = __loadI328U($l6 + 15);
$t36 = __loadI328U($l1 + 15);
$t37 = F2013::run((($t5 | $t6) & 128) >> (7 & 31), (($t7 | $t8) & 128) >> (7 & 31), (($t9 | $t10) & 128) >> (7 & 31), (($t11 | $t12) & 128) >> (7 & 31), (($t13 | $t14) & 128) >> (7 & 31), (($t15 | $t16) & 128) >> (7 & 31), (($t17 | $t18) & 128) >> (7 & 31), (($t19 | $t20) & 128) >> (7 & 31), (($t21 | $t22) & 128) >> (7 & 31), (($t23 | $t24) & 128) >> (7 & 31), (($t25 | $t26) & 128) >> (7 & 31), (($t27 | $t28) & 128) >> (7 & 31), (($t29 | $t30) & 128) >> (7 & 31), (($t31 | $t32) & 128) >> (7 & 31), (($t33 | $t34) & 128) >> (7 & 31), (($t35 | $t36) & 128) >> (7 & 31));
$t38 = ($t37 === 0);
if ($t38) { break 5; }
break 4;
} while (false);
do {
$t39 = __ltu64($l2, 4);
if ($t39) { break 1; }
$l5 = 0;
$l4 = 0;
$t40 = __loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$t41 = __loadI32($l1);
$t42 = ((($t40 | $t41) & 2155905152) === 0);
if ($t42) { break 5; }
break 4;
} while (false);
$l5 = 0;
$l4 = 0;
$t43 = __loadI328U((($l1 + (((__shru64($l2, 1)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t44 = __loadI328U($l1);
$t45 = __loadI328U((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$t46 = (__s32((__s8_32((($t43 | $t44) | $t45) & 255))) > __s32(4294967295));
if ($t46) { break 4; }
break 3;
} while (false);
$l5 = 0;
$l4 = 0;
$t47 = __loadI64((($l6 + 4294967288) & 0xFFFFFFFF));
$t48 = __loadI64($l1);
$t49 = ((($t47 | $t48) & -9187201950435737472) !== 0);
if ($t49) { break 2; }
break 3;
} while (false);
$l5 = 0;
$l4 = 0;
$l6 = ($l6 + 4294967264) & 0xFFFFFFFF;
$t50 = __loadI328U($l6);
$t51 = __loadI328U($l1);
$t52 = __loadI328U($l6 + 16);
$t53 = __loadI328U($l1 + 16);
$t54 = __loadI328U($l6 + 1);
$t55 = __loadI328U($l1 + 1);
$t56 = __loadI328U($l6 + 17);
$t57 = __loadI328U($l1 + 17);
$t58 = __loadI328U($l6 + 2);
$t59 = __loadI328U($l1 + 2);
$t60 = __loadI328U($l6 + 18);
$t61 = __loadI328U($l1 + 18);
$t62 = __loadI328U($l6 + 3);
$t63 = __loadI328U($l1 + 3);
$t64 = __loadI328U($l6 + 19);
$t65 = __loadI328U($l1 + 19);
$t66 = __loadI328U($l6 + 4);
$t67 = __loadI328U($l1 + 4);
$t68 = __loadI328U($l6 + 20);
$t69 = __loadI328U($l1 + 20);
$t70 = __loadI328U($l6 + 5);
$t71 = __loadI328U($l1 + 5);
$t72 = __loadI328U($l6 + 21);
$t73 = __loadI328U($l1 + 21);
$t74 = __loadI328U($l6 + 6);
$t75 = __loadI328U($l1 + 6);
$t76 = __loadI328U($l6 + 22);
$t77 = __loadI328U($l1 + 22);
$t78 = __loadI328U($l6 + 7);
$t79 = __loadI328U($l1 + 7);
$t80 = __loadI328U($l6 + 23);
$t81 = __loadI328U($l1 + 23);
$t82 = __loadI328U($l6 + 8);
$t83 = __loadI328U($l1 + 8);
$t84 = __loadI328U($l6 + 24);
$t85 = __loadI328U($l1 + 24);
$t86 = __loadI328U($l6 + 9);
$t87 = __loadI328U($l1 + 9);
$t88 = __loadI328U($l6 + 25);
$t89 = __loadI328U($l1 + 25);
$t90 = __loadI328U($l6 + 10);
$t91 = __loadI328U($l1 + 10);
$t92 = __loadI328U($l6 + 26);
$t93 = __loadI328U($l1 + 26);
$t94 = __loadI328U($l6 + 11);
$t95 = __loadI328U($l1 + 11);
$t96 = __loadI328U($l6 + 27);
$t97 = __loadI328U($l1 + 27);
$t98 = __loadI328U($l6 + 12);
$t99 = __loadI328U($l1 + 12);
$t100 = __loadI328U($l6 + 28);
$t101 = __loadI328U($l1 + 28);
$t102 = __loadI328U($l6 + 13);
$t103 = __loadI328U($l1 + 13);
$t104 = __loadI328U($l6 + 29);
$t105 = __loadI328U($l1 + 29);
$t106 = __loadI328U($l6 + 14);
$t107 = __loadI328U($l1 + 14);
$t108 = __loadI328U($l6 + 30);
$t109 = __loadI328U($l1 + 30);
$t110 = __loadI328U($l6 + 15);
$t111 = __loadI328U($l1 + 15);
$t112 = __loadI328U($l6 + 31);
$t113 = __loadI328U($l1 + 31);
$t114 = F2013::run(((($t50 | $t51) | ($t52 | $t53)) & 128) >> (7 & 31), ((($t54 | $t55) | ($t56 | $t57)) & 128) >> (7 & 31), ((($t58 | $t59) | ($t60 | $t61)) & 128) >> (7 & 31), ((($t62 | $t63) | ($t64 | $t65)) & 128) >> (7 & 31), ((($t66 | $t67) | ($t68 | $t69)) & 128) >> (7 & 31), ((($t70 | $t71) | ($t72 | $t73)) & 128) >> (7 & 31), ((($t74 | $t75) | ($t76 | $t77)) & 128) >> (7 & 31), ((($t78 | $t79) | ($t80 | $t81)) & 128) >> (7 & 31), ((($t82 | $t83) | ($t84 | $t85)) & 128) >> (7 & 31), ((($t86 | $t87) | ($t88 | $t89)) & 128) >> (7 & 31), ((($t90 | $t91) | ($t92 | $t93)) & 128) >> (7 & 31), ((($t94 | $t95) | ($t96 | $t97)) & 128) >> (7 & 31), ((($t98 | $t99) | ($t100 | $t101)) & 128) >> (7 & 31), ((($t102 | $t103) | ($t104 | $t105)) & 128) >> (7 & 31), ((($t106 | $t107) | ($t108 | $t109)) & 128) >> (7 & 31), ((($t110 | $t111) | ($t112 | $t113)) & 128) >> (7 & 31));
$t115 = ($t114 === 0);
if ($t115) { break 2; }
} while (false);
F2159::run($l3, $l1, $l2);
$t116 = __loadI64($l3 + 8);
$l4 = $t116;
$t117 = __loadI64($l3);
$l5 = $t117;
} while (false);
__storeI64($l0, $l5);
__storeI64($l0 + 8, $l4);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
