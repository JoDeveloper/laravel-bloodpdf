<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2595 {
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
$t2 = __ltu64($l2, 8);
if ($t2) { break 1; }
$l6 = ($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
do {
$t3 = __ltu64(16, $l2);
if ($t3) { break 1; }
$l5 = 0;
$l4 = 0;
$t4 = __loadI64((($l6 + 4294967288) & 0xFFFFFFFF));
$t5 = __loadI64($l1);
$t6 = ((($t4 | $t5) & -9187201950435737472) === 0);
if ($t6) { break 5; }
break 4;
} while (false);
$t7 = __ltu64(32, $l2);
if ($t7) { break 2; }
$l5 = 0;
$l4 = 0;
$l6 = ($l6 + 4294967280) & 0xFFFFFFFF;
$t8 = __loadI328U($l6);
$t9 = __loadI328U($l1);
$t10 = __loadI328U($l6 + 1);
$t11 = __loadI328U($l1 + 1);
$t12 = __loadI328U($l6 + 3);
$t13 = __loadI328U($l1 + 3);
$t14 = __loadI328U($l6 + 2);
$t15 = __loadI328U($l1 + 2);
$t16 = __loadI328U($l6 + 4);
$t17 = __loadI328U($l1 + 4);
$t18 = __loadI328U($l6 + 5);
$t19 = __loadI328U($l1 + 5);
$t20 = __loadI328U($l6 + 7);
$t21 = __loadI328U($l1 + 7);
$t22 = __loadI328U($l6 + 6);
$t23 = __loadI328U($l1 + 6);
$t24 = __loadI328U($l6 + 12);
$t25 = __loadI328U($l1 + 12);
$t26 = __loadI328U($l6 + 13);
$t27 = __loadI328U($l1 + 13);
$t28 = __loadI328U($l6 + 15);
$t29 = __loadI328U($l1 + 15);
$t30 = __loadI328U($l6 + 14);
$t31 = __loadI328U($l1 + 14);
$t32 = __loadI328U($l6 + 8);
$t33 = __loadI328U($l1 + 8);
$t34 = __loadI328U($l6 + 9);
$t35 = __loadI328U($l1 + 9);
$t36 = __loadI328U($l6 + 11);
$t37 = __loadI328U($l1 + 11);
$t38 = __loadI328U($l6 + 10);
$t39 = __loadI328U($l1 + 10);
$t40 = ((((((((int)((__s32(((($t8 | $t9) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) | ((((int)((__s32(((($t10 | $t11) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((__s32(((($t12 | $t13) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((__s32(((($t14 | $t15) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((__s32(((($t16 | $t17) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) | ((((int)((__s32(((($t18 | $t19) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((__s32(((($t20 | $t21) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((__s32(((($t22 | $t23) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((__s32(((($t24 | $t25) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) | ((((int)((__s32(((($t26 | $t27) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((__s32(((($t28 | $t29) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((__s32(((($t30 | $t31) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((__s32(((($t32 | $t33) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) | ((((int)((__s32(((($t34 | $t35) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((__s32(((($t36 | $t37) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((__s32(((($t38 | $t39) << (24 & 31)) & 0xFFFFFFFF)) < __s32(0)))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535) === 0);
if ($t40) { break 4; }
break 3;
} while (false);
do {
$t41 = __ltu64($l2, 4);
if ($t41) { break 1; }
$l5 = 0;
$l4 = 0;
$t42 = __loadI32((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
$t43 = __loadI32($l1);
$t44 = ((($t42 | $t43) & 2155905152) === 0);
if ($t44) { break 4; }
break 3;
} while (false);
$l5 = 0;
$l4 = 0;
$t45 = __loadI328U((($l1 + (((__shru64($l2, 1)) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t46 = __loadI328U($l1);
$t47 = __loadI328U((((($l1 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967295) & 0xFFFFFFFF));
$t48 = (__s32((__s8_32((($t45 | $t46) | $t47) & 255))) < __s32(0));
if ($t48) { break 2; }
break 3;
} while (false);
$l5 = 0;
$l4 = 0;
$l6 = ($l6 + 4294967264) & 0xFFFFFFFF;
$t49 = __loadI328U($l6 + 16);
$t50 = __loadI328U($l1 + 16);
$t51 = __loadI328U($l6);
$t52 = __loadI328U($l1);
$t53 = __loadI328U($l6 + 17);
$t54 = __loadI328U($l1 + 17);
$t55 = __loadI328U($l6 + 1);
$t56 = __loadI328U($l1 + 1);
$t57 = __loadI328U($l6 + 18);
$t58 = __loadI328U($l1 + 18);
$t59 = __loadI328U($l6 + 2);
$t60 = __loadI328U($l1 + 2);
$t61 = __loadI328U($l6 + 19);
$t62 = __loadI328U($l1 + 19);
$t63 = __loadI328U($l6 + 3);
$t64 = __loadI328U($l1 + 3);
$t65 = __loadI328U($l6 + 22);
$t66 = __loadI328U($l1 + 22);
$t67 = __loadI328U($l6 + 6);
$t68 = __loadI328U($l1 + 6);
$t69 = __loadI328U($l6 + 23);
$t70 = __loadI328U($l1 + 23);
$t71 = __loadI328U($l6 + 7);
$t72 = __loadI328U($l1 + 7);
$t73 = __loadI328U($l6 + 20);
$t74 = __loadI328U($l1 + 20);
$t75 = __loadI328U($l6 + 4);
$t76 = __loadI328U($l1 + 4);
$t77 = __loadI328U($l6 + 21);
$t78 = __loadI328U($l1 + 21);
$t79 = __loadI328U($l6 + 5);
$t80 = __loadI328U($l1 + 5);
$t81 = __loadI328U($l6 + 24);
$t82 = __loadI328U($l1 + 24);
$t83 = __loadI328U($l6 + 8);
$t84 = __loadI328U($l1 + 8);
$t85 = __loadI328U($l6 + 25);
$t86 = __loadI328U($l1 + 25);
$t87 = __loadI328U($l6 + 9);
$t88 = __loadI328U($l1 + 9);
$t89 = __loadI328U($l6 + 26);
$t90 = __loadI328U($l1 + 26);
$t91 = __loadI328U($l6 + 10);
$t92 = __loadI328U($l1 + 10);
$t93 = __loadI328U($l6 + 27);
$t94 = __loadI328U($l1 + 27);
$t95 = __loadI328U($l6 + 11);
$t96 = __loadI328U($l1 + 11);
$t97 = __loadI328U($l6 + 30);
$t98 = __loadI328U($l1 + 30);
$t99 = __loadI328U($l6 + 14);
$t100 = __loadI328U($l1 + 14);
$t101 = __loadI328U($l6 + 31);
$t102 = __loadI328U($l1 + 31);
$t103 = __loadI328U($l6 + 15);
$t104 = __loadI328U($l1 + 15);
$t105 = __loadI328U($l6 + 28);
$t106 = __loadI328U($l1 + 28);
$t107 = __loadI328U($l6 + 12);
$t108 = __loadI328U($l1 + 12);
$t109 = __loadI328U($l6 + 29);
$t110 = __loadI328U($l1 + 29);
$t111 = __loadI328U($l6 + 13);
$t112 = __loadI328U($l1 + 13);
$t113 = (((((((((($t49 | $t50) | ($t51 | $t52)) & 128) >> (7 & 31)) | (((($t53 | $t54) | ($t55 | $t56)) & 128) >> (6 & 31))) | ((((((($t57 | $t58) | ($t59 | $t60)) & 128) >> (7 & 31)) | (((($t61 | $t62) | ($t63 | $t64)) & 128) >> (6 & 31))) << (2 & 31)) & 0xFFFFFFFF)) | (((((((($t65 | $t66) | ($t67 | $t68)) & 128) >> (7 & 31)) | (((($t69 | $t70) | ($t71 | $t72)) & 128) >> (6 & 31))) << (6 & 31)) & 0xFFFFFFFF) | ((((((($t73 | $t74) | ($t75 | $t76)) & 128) >> (7 & 31)) | (((($t77 | $t78) | ($t79 | $t80)) & 128) >> (6 & 31))) << (4 & 31)) & 0xFFFFFFFF))) | ((((((((($t81 | $t82) | ($t83 | $t84)) & 128) >> (7 & 31)) | (((($t85 | $t86) | ($t87 | $t88)) & 128) >> (6 & 31))) | ((((((($t89 | $t90) | ($t91 | $t92)) & 128) >> (7 & 31)) | (((($t93 | $t94) | ($t95 | $t96)) & 128) >> (6 & 31))) << (2 & 31)) & 0xFFFFFFFF)) | (((((((($t97 | $t98) | ($t99 | $t100)) & 128) >> (7 & 31)) | (((($t101 | $t102) | ($t103 | $t104)) & 128) >> (6 & 31))) << (6 & 31)) & 0xFFFFFFFF) | ((((((($t105 | $t106) | ($t107 | $t108)) & 128) >> (7 & 31)) | (((($t109 | $t110) | ($t111 | $t112)) & 128) >> (6 & 31))) << (4 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)) & 65535) === 0);
if ($t113) { break 2; }
} while (false);
F2697::run($l3, $l1, $l2);
$t114 = __loadI64($l3 + 8);
$l4 = $t114;
$t115 = __loadI64($l3);
$l5 = $t115;
} while (false);
__storeI64($l0, $l5);
__storeI64($l0 + 8, $l4);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
}
}
