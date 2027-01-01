<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2607 {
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
if (((($l2 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B19; }
$l6 = ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((16 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B23; }
$l5 = 0;
$l4 = 0;
$t4 = namespace\__loadI64((($l6 + 4294967288) & 0xFFFFFFFF));
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((((($t4 | $t5) & -9187201950435737472) === 0))) { goto B7; }
goto B8;
B23:
if ((((32 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B18; }
$l5 = 0;
$l4 = 0;
$l6 = ($l6 + 4294967280) & 0xFFFFFFFF;
$t8 = namespace\__loadI328U($l6);
$t9 = namespace\__loadI328U($l1);
$t10 = namespace\__loadI328U($l6 + 1);
$t11 = namespace\__loadI328U($l1 + 1);
$t12 = namespace\__loadI328U($l6 + 3);
$t13 = namespace\__loadI328U($l1 + 3);
$t14 = namespace\__loadI328U($l6 + 2);
$t15 = namespace\__loadI328U($l1 + 2);
$t16 = namespace\__loadI328U($l6 + 4);
$t17 = namespace\__loadI328U($l1 + 4);
$t18 = namespace\__loadI328U($l6 + 5);
$t19 = namespace\__loadI328U($l1 + 5);
$t20 = namespace\__loadI328U($l6 + 7);
$t21 = namespace\__loadI328U($l1 + 7);
$t22 = namespace\__loadI328U($l6 + 6);
$t23 = namespace\__loadI328U($l1 + 6);
$t24 = namespace\__loadI328U($l6 + 12);
$t25 = namespace\__loadI328U($l1 + 12);
$t26 = namespace\__loadI328U($l6 + 13);
$t27 = namespace\__loadI328U($l1 + 13);
$t28 = namespace\__loadI328U($l6 + 15);
$t29 = namespace\__loadI328U($l1 + 15);
$t30 = namespace\__loadI328U($l6 + 14);
$t31 = namespace\__loadI328U($l1 + 14);
$t32 = namespace\__loadI328U($l6 + 8);
$t33 = namespace\__loadI328U($l1 + 8);
$t34 = namespace\__loadI328U($l6 + 9);
$t35 = namespace\__loadI328U($l1 + 9);
$t36 = namespace\__loadI328U($l6 + 11);
$t37 = namespace\__loadI328U($l1 + 11);
$t38 = namespace\__loadI328U($l6 + 10);
$t39 = namespace\__loadI328U($l1 + 10);
if ((((((((((int)((namespace\__s32(((($t8 | $t9) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) | ((((int)((namespace\__s32(((($t10 | $t11) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((namespace\__s32(((($t12 | $t13) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((namespace\__s32(((($t14 | $t15) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((namespace\__s32(((($t16 | $t17) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) | ((((int)((namespace\__s32(((($t18 | $t19) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((namespace\__s32(((($t20 | $t21) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((namespace\__s32(((($t22 | $t23) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((namespace\__s32(((($t24 | $t25) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) | ((((int)((namespace\__s32(((($t26 | $t27) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((namespace\__s32(((($t28 | $t29) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((namespace\__s32(((($t30 | $t31) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((namespace\__s32(((($t32 | $t33) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) | ((((int)((namespace\__s32(((($t34 | $t35) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((namespace\__s32(((($t36 | $t37) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((namespace\__s32(((($t38 | $t39) << (24 & 31)) & 0xFFFFFFFF)) < namespace\__s32(0)))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535) === 0))) { goto B7; }
goto B8;
B19:
if (((($l2 ^ \PHP_INT_MIN) < (4 ^ \PHP_INT_MIN)))) { goto B76; }
$l5 = 0;
$l4 = 0;
$t42 = namespace\__loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t43 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if ((((($t42 | $t43) & 2155905152) === 0))) { goto B7; }
goto B8;
B76:
$l5 = 0;
$l4 = 0;
$t45 = namespace\__loadI328U((($l1 + ((((($l2 >> 1) & 9223372036854775807)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t46 = namespace\__loadI328U($l1);
$t47 = namespace\__loadI328U((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
if (((namespace\__s32((namespace\__s8_32((($t45 | $t46) | $t47) & 255))) < namespace\__s32(0)))) { goto B8; }
goto B7;
B18:
$l5 = 0;
$l4 = 0;
$l6 = ($l6 + 4294967264) & 0xFFFFFFFF;
$t49 = namespace\__loadI328U($l6 + 16);
$t50 = namespace\__loadI328U($l1 + 16);
$t51 = namespace\__loadI328U($l6);
$t52 = namespace\__loadI328U($l1);
$t53 = namespace\__loadI328U($l6 + 17);
$t54 = namespace\__loadI328U($l1 + 17);
$t55 = namespace\__loadI328U($l6 + 1);
$t56 = namespace\__loadI328U($l1 + 1);
$t57 = namespace\__loadI328U($l6 + 18);
$t58 = namespace\__loadI328U($l1 + 18);
$t59 = namespace\__loadI328U($l6 + 2);
$t60 = namespace\__loadI328U($l1 + 2);
$t61 = namespace\__loadI328U($l6 + 19);
$t62 = namespace\__loadI328U($l1 + 19);
$t63 = namespace\__loadI328U($l6 + 3);
$t64 = namespace\__loadI328U($l1 + 3);
$t65 = namespace\__loadI328U($l6 + 22);
$t66 = namespace\__loadI328U($l1 + 22);
$t67 = namespace\__loadI328U($l6 + 6);
$t68 = namespace\__loadI328U($l1 + 6);
$t69 = namespace\__loadI328U($l6 + 23);
$t70 = namespace\__loadI328U($l1 + 23);
$t71 = namespace\__loadI328U($l6 + 7);
$t72 = namespace\__loadI328U($l1 + 7);
$t73 = namespace\__loadI328U($l6 + 20);
$t74 = namespace\__loadI328U($l1 + 20);
$t75 = namespace\__loadI328U($l6 + 4);
$t76 = namespace\__loadI328U($l1 + 4);
$t77 = namespace\__loadI328U($l6 + 21);
$t78 = namespace\__loadI328U($l1 + 21);
$t79 = namespace\__loadI328U($l6 + 5);
$t80 = namespace\__loadI328U($l1 + 5);
$t81 = namespace\__loadI328U($l6 + 24);
$t82 = namespace\__loadI328U($l1 + 24);
$t83 = namespace\__loadI328U($l6 + 8);
$t84 = namespace\__loadI328U($l1 + 8);
$t85 = namespace\__loadI328U($l6 + 25);
$t86 = namespace\__loadI328U($l1 + 25);
$t87 = namespace\__loadI328U($l6 + 9);
$t88 = namespace\__loadI328U($l1 + 9);
$t89 = namespace\__loadI328U($l6 + 26);
$t90 = namespace\__loadI328U($l1 + 26);
$t91 = namespace\__loadI328U($l6 + 10);
$t92 = namespace\__loadI328U($l1 + 10);
$t93 = namespace\__loadI328U($l6 + 27);
$t94 = namespace\__loadI328U($l1 + 27);
$t95 = namespace\__loadI328U($l6 + 11);
$t96 = namespace\__loadI328U($l1 + 11);
$t97 = namespace\__loadI328U($l6 + 30);
$t98 = namespace\__loadI328U($l1 + 30);
$t99 = namespace\__loadI328U($l6 + 14);
$t100 = namespace\__loadI328U($l1 + 14);
$t101 = namespace\__loadI328U($l6 + 31);
$t102 = namespace\__loadI328U($l1 + 31);
$t103 = namespace\__loadI328U($l6 + 15);
$t104 = namespace\__loadI328U($l1 + 15);
$t105 = namespace\__loadI328U($l6 + 28);
$t106 = namespace\__loadI328U($l1 + 28);
$t107 = namespace\__loadI328U($l6 + 12);
$t108 = namespace\__loadI328U($l1 + 12);
$t109 = namespace\__loadI328U($l6 + 29);
$t110 = namespace\__loadI328U($l1 + 29);
$t111 = namespace\__loadI328U($l6 + 13);
$t112 = namespace\__loadI328U($l1 + 13);
if (((((((((((($t49 | $t50) | ($t51 | $t52)) & 128) >> (7 & 31)) | (((($t53 | $t54) | ($t55 | $t56)) & 128) >> (6 & 31))) | ((((((($t57 | $t58) | ($t59 | $t60)) & 128) >> (7 & 31)) | (((($t61 | $t62) | ($t63 | $t64)) & 128) >> (6 & 31))) << (2 & 31)) & 0xFFFFFFFF)) | (((((((($t65 | $t66) | ($t67 | $t68)) & 128) >> (7 & 31)) | (((($t69 | $t70) | ($t71 | $t72)) & 128) >> (6 & 31))) << (6 & 31)) & 0xFFFFFFFF) | ((((((($t73 | $t74) | ($t75 | $t76)) & 128) >> (7 & 31)) | (((($t77 | $t78) | ($t79 | $t80)) & 128) >> (6 & 31))) << (4 & 31)) & 0xFFFFFFFF))) | ((((((((($t81 | $t82) | ($t83 | $t84)) & 128) >> (7 & 31)) | (((($t85 | $t86) | ($t87 | $t88)) & 128) >> (6 & 31))) | ((((((($t89 | $t90) | ($t91 | $t92)) & 128) >> (7 & 31)) | (((($t93 | $t94) | ($t95 | $t96)) & 128) >> (6 & 31))) << (2 & 31)) & 0xFFFFFFFF)) | (((((((($t97 | $t98) | ($t99 | $t100)) & 128) >> (7 & 31)) | (((($t101 | $t102) | ($t103 | $t104)) & 128) >> (6 & 31))) << (6 & 31)) & 0xFFFFFFFF) | ((((((($t105 | $t106) | ($t107 | $t108)) & 128) >> (7 & 31)) | (((($t109 | $t110) | ($t111 | $t112)) & 128) >> (6 & 31))) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)) & 65535) === 0))) { goto B7; }
B8:
F2708::run($l3, $l1, $l2);
$l4 = (namespace\__loadI64($l3 + 8));
$l5 = (namespace\__loadI64($l3));
B7:
namespace\__storeI64($l0, $l5);
namespace\__storeI64($l0 + 8, $l4);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
