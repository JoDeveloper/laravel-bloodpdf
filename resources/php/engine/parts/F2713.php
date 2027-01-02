<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2713 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((((64 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B8; }
if (((((int)(($l2 === 0))) === 0))) { goto B11; }
$l4 = 0;
$l5 = 0;
goto B7;
B11:
if (((($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B20; }
$l6 = ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (((($l2 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN)))) { goto B19; }
if ((((32 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B18; }
$l5 = 0;
$l4 = 0;
$l6 = ($l6 + 4294967280) & 0xFFFFFFFF;
$t5 = namespace\__loadI328U($l6);
$t6 = namespace\__loadI328U($l1);
$t7 = namespace\__loadI328U($l6 + 1);
$t8 = namespace\__loadI328U($l1 + 1);
$t9 = namespace\__loadI328U($l6 + 2);
$t10 = namespace\__loadI328U($l1 + 2);
$t11 = namespace\__loadI328U($l6 + 3);
$t12 = namespace\__loadI328U($l1 + 3);
$t13 = namespace\__loadI328U($l6 + 4);
$t14 = namespace\__loadI328U($l1 + 4);
$t15 = namespace\__loadI328U($l6 + 5);
$t16 = namespace\__loadI328U($l1 + 5);
$t17 = namespace\__loadI328U($l6 + 6);
$t18 = namespace\__loadI328U($l1 + 6);
$t19 = namespace\__loadI328U($l6 + 7);
$t20 = namespace\__loadI328U($l1 + 7);
$t21 = namespace\__loadI328U($l6 + 8);
$t22 = namespace\__loadI328U($l1 + 8);
$t23 = namespace\__loadI328U($l6 + 9);
$t24 = namespace\__loadI328U($l1 + 9);
$t25 = namespace\__loadI328U($l6 + 10);
$t26 = namespace\__loadI328U($l1 + 10);
$t27 = namespace\__loadI328U($l6 + 11);
$t28 = namespace\__loadI328U($l1 + 11);
$t29 = namespace\__loadI328U($l6 + 12);
$t30 = namespace\__loadI328U($l1 + 12);
$t31 = namespace\__loadI328U($l6 + 13);
$t32 = namespace\__loadI328U($l1 + 13);
$t33 = namespace\__loadI328U($l6 + 14);
$t34 = namespace\__loadI328U($l1 + 14);
$t35 = namespace\__loadI328U($l6 + 15);
$t36 = namespace\__loadI328U($l1 + 15);
if ((((F2686::run((($t5 | $t6) & 128) >> (7 & 31), (($t7 | $t8) & 128) >> (7 & 31), (($t9 | $t10) & 128) >> (7 & 31), (($t11 | $t12) & 128) >> (7 & 31), (($t13 | $t14) & 128) >> (7 & 31), (($t15 | $t16) & 128) >> (7 & 31), (($t17 | $t18) & 128) >> (7 & 31), (($t19 | $t20) & 128) >> (7 & 31), (($t21 | $t22) & 128) >> (7 & 31), (($t23 | $t24) & 128) >> (7 & 31), (($t25 | $t26) & 128) >> (7 & 31), (($t27 | $t28) & 128) >> (7 & 31), (($t29 | $t30) & 128) >> (7 & 31), (($t31 | $t32) & 128) >> (7 & 31), (($t33 | $t34) & 128) >> (7 & 31), (($t35 | $t36) & 128) >> (7 & 31))) === 0))) { goto B7; }
goto B8;
B20:
if (((($l2 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B68; }
$l5 = 0;
$l4 = 0;
$t40 = namespace\__loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t41 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if ((((($t40 | $t41) & 2155905152) === 0))) { goto B7; }
goto B8;
B68:
$l5 = 0;
$l4 = 0;
$t43 = namespace\__loadI328U((($l1 + ((((($l2 >> 1) & 9223372036854775807)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t44 = namespace\__loadI328U($l1);
$t45 = namespace\__loadI328U((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
if (((namespace\__s32((namespace\__s8_32((($t43 | $t44) | $t45) & 255))) > namespace\__s32(4294967295)))) { goto B7; }
goto B8;
B19:
$l5 = 0;
$l4 = 0;
$t47 = namespace\__loadI64((($l6 + 4294967288) & 0xFFFFFFFF));
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t48 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((((($t47 | $t48) & -9187201950435737472) !== 0))) { goto B8; }
goto B7;
B18:
$l5 = 0;
$l4 = 0;
$l6 = ($l6 + 4294967264) & 0xFFFFFFFF;
$t50 = namespace\__loadI328U($l6);
$t51 = namespace\__loadI328U($l1);
$t52 = namespace\__loadI328U($l6 + 16);
$t53 = namespace\__loadI328U($l1 + 16);
$t54 = namespace\__loadI328U($l6 + 1);
$t55 = namespace\__loadI328U($l1 + 1);
$t56 = namespace\__loadI328U($l6 + 17);
$t57 = namespace\__loadI328U($l1 + 17);
$t58 = namespace\__loadI328U($l6 + 2);
$t59 = namespace\__loadI328U($l1 + 2);
$t60 = namespace\__loadI328U($l6 + 18);
$t61 = namespace\__loadI328U($l1 + 18);
$t62 = namespace\__loadI328U($l6 + 3);
$t63 = namespace\__loadI328U($l1 + 3);
$t64 = namespace\__loadI328U($l6 + 19);
$t65 = namespace\__loadI328U($l1 + 19);
$t66 = namespace\__loadI328U($l6 + 4);
$t67 = namespace\__loadI328U($l1 + 4);
$t68 = namespace\__loadI328U($l6 + 20);
$t69 = namespace\__loadI328U($l1 + 20);
$t70 = namespace\__loadI328U($l6 + 5);
$t71 = namespace\__loadI328U($l1 + 5);
$t72 = namespace\__loadI328U($l6 + 21);
$t73 = namespace\__loadI328U($l1 + 21);
$t74 = namespace\__loadI328U($l6 + 6);
$t75 = namespace\__loadI328U($l1 + 6);
$t76 = namespace\__loadI328U($l6 + 22);
$t77 = namespace\__loadI328U($l1 + 22);
$t78 = namespace\__loadI328U($l6 + 7);
$t79 = namespace\__loadI328U($l1 + 7);
$t80 = namespace\__loadI328U($l6 + 23);
$t81 = namespace\__loadI328U($l1 + 23);
$t82 = namespace\__loadI328U($l6 + 8);
$t83 = namespace\__loadI328U($l1 + 8);
$t84 = namespace\__loadI328U($l6 + 24);
$t85 = namespace\__loadI328U($l1 + 24);
$t86 = namespace\__loadI328U($l6 + 9);
$t87 = namespace\__loadI328U($l1 + 9);
$t88 = namespace\__loadI328U($l6 + 25);
$t89 = namespace\__loadI328U($l1 + 25);
$t90 = namespace\__loadI328U($l6 + 10);
$t91 = namespace\__loadI328U($l1 + 10);
$t92 = namespace\__loadI328U($l6 + 26);
$t93 = namespace\__loadI328U($l1 + 26);
$t94 = namespace\__loadI328U($l6 + 11);
$t95 = namespace\__loadI328U($l1 + 11);
$t96 = namespace\__loadI328U($l6 + 27);
$t97 = namespace\__loadI328U($l1 + 27);
$t98 = namespace\__loadI328U($l6 + 12);
$t99 = namespace\__loadI328U($l1 + 12);
$t100 = namespace\__loadI328U($l6 + 28);
$t101 = namespace\__loadI328U($l1 + 28);
$t102 = namespace\__loadI328U($l6 + 13);
$t103 = namespace\__loadI328U($l1 + 13);
$t104 = namespace\__loadI328U($l6 + 29);
$t105 = namespace\__loadI328U($l1 + 29);
$t106 = namespace\__loadI328U($l6 + 14);
$t107 = namespace\__loadI328U($l1 + 14);
$t108 = namespace\__loadI328U($l6 + 30);
$t109 = namespace\__loadI328U($l1 + 30);
$t110 = namespace\__loadI328U($l6 + 15);
$t111 = namespace\__loadI328U($l1 + 15);
$t112 = namespace\__loadI328U($l6 + 31);
$t113 = namespace\__loadI328U($l1 + 31);
if ((((F2686::run(((($t50 | $t51) | ($t52 | $t53)) & 128) >> (7 & 31), ((($t54 | $t55) | ($t56 | $t57)) & 128) >> (7 & 31), ((($t58 | $t59) | ($t60 | $t61)) & 128) >> (7 & 31), ((($t62 | $t63) | ($t64 | $t65)) & 128) >> (7 & 31), ((($t66 | $t67) | ($t68 | $t69)) & 128) >> (7 & 31), ((($t70 | $t71) | ($t72 | $t73)) & 128) >> (7 & 31), ((($t74 | $t75) | ($t76 | $t77)) & 128) >> (7 & 31), ((($t78 | $t79) | ($t80 | $t81)) & 128) >> (7 & 31), ((($t82 | $t83) | ($t84 | $t85)) & 128) >> (7 & 31), ((($t86 | $t87) | ($t88 | $t89)) & 128) >> (7 & 31), ((($t90 | $t91) | ($t92 | $t93)) & 128) >> (7 & 31), ((($t94 | $t95) | ($t96 | $t97)) & 128) >> (7 & 31), ((($t98 | $t99) | ($t100 | $t101)) & 128) >> (7 & 31), ((($t102 | $t103) | ($t104 | $t105)) & 128) >> (7 & 31), ((($t106 | $t107) | ($t108 | $t109)) & 128) >> (7 & 31), ((($t110 | $t111) | ($t112 | $t113)) & 128) >> (7 & 31))) === 0))) { goto B7; }
B8:
F2814::run($l3, $l1, $l2);
$l4 = (namespace\__loadI64($l3 + 8));
$l5 = (namespace\__loadI64($l3));
B7:
namespace\__storeI64($l0, $l5);
namespace\__storeI64($l0 + 8, $l4);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
