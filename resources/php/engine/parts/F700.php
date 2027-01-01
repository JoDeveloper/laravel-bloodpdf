<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F700 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l3 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l2 + 16));
$t1 = namespace\__loadI64($l2 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
if ((($l6 !== 0))) { goto B15; }
namespace\f78($l3, 0, 0, 0, 24, 1, 0, 2426699135);
namespace\__storeI64($l3 + 344, 0);
namespace\__storeI32($l3 + 340, 0);
namespace\__storeI64($l3 + 352, (namespace\__loadI64($l3 + 16)));
namespace\__storeI6432($l3 + 336, (namespace\__loadI64($l3)));
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 280, $l4);
namespace\__storeI64($l3 + 264, (namespace\__loadI64($l1)));
namespace\__storeI64($l3 + 272, (namespace\__loadI64($l1 + 8)));
if ((($l4 > 0))) { goto B38; }
if ((($l4 !== -5764607523034234880))) { goto B37; }
B38:
namespace\f73(($l3 + 264) & 0xFFFFFFFF);
B37:
$l2 = (namespace\f74(($l3 + 336) & 0xFFFFFFFF, 24, 2426699135));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l3 + 280)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l3 + 272)));
namespace\__storeI64($l2, (namespace\__loadI64($l3 + 264)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 336)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 344)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 352)));
goto B14;
B15:
$l7 = (namespace\__loadI64($l1 + 16));
$t18 = namespace\__loadI64($l1 + 8);
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t18;
$t19 = namespace\__loadI32($l2);
$l9 = (namespace\__loadI328S((($l5) ? $l2 : $t19)));
$l4 = (F2677::run($l1, 0, $l8, $l2, (int)(($l6 === 1)), $l9));
if ((($l4 !== $l8))) { goto B62; }
namespace\f78(($l3 + 24) & 0xFFFFFFFF, 0, 0, 0, 24, 1, 0, 2426699135);
namespace\__storeI64($l3 + 320, 0);
namespace\__storeI32($l3 + 316, 0);
namespace\__storeI64($l3 + 328, (namespace\__loadI64($l3 + 40)));
namespace\__storeI6432($l3 + 312, (namespace\__loadI64($l3 + 24)));
$l4 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l3 + 256, $l4);
namespace\__storeI64($l3 + 240, (namespace\__loadI64($l1)));
namespace\__storeI64($l3 + 248, (namespace\__loadI64($l1 + 8)));
if ((($l4 > 0))) { goto B89; }
if ((($l4 !== -5764607523034234880))) { goto B88; }
B89:
namespace\f73(($l3 + 240) & 0xFFFFFFFF);
B88:
$l2 = (namespace\f74(($l3 + 312) & 0xFFFFFFFF, 24, 2426699135));
namespace\__storeI64($l2 + 16, (namespace\__loadI64($l3 + 256)));
namespace\__storeI64($l2 + 8, (namespace\__loadI64($l3 + 248)));
namespace\__storeI64($l2, (namespace\__loadI64($l3 + 240)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 312)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 320)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 328)));
goto B14;
B62:
if ((($l6 !== 1))) { goto B119; }
if (((($l9 >= 0x80000000 ? $l9 - 0x100000000 : $l9) < namespace\__s32(0)))) { goto B122; }
$t39 = namespace\__loadI32($l1);
$l10 = (($l7 < -6917529027641081856)) ? $l1 : $t39;
$l11 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l7 = (\is_int($v64 = $l8 - $l11) ? $v64 : namespace\__sub64($l8, $l11));
if (((($l7 ^ \PHP_INT_MIN) < (256 ^ \PHP_INT_MIN)))) { goto B129; }
if (((($l8 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B114; }
$t42 = F2380::run(($l10 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF, $l7, $l9);
$l7 = (\is_int($v64 = $t42 + 2) ? $v64 : namespace\__add64($t42, 2));
if (((((int)(($l7 === 0))) === 0))) { goto B128; }
$l7 = 0;
$l2 = 0;
goto B127;
B129:
$l7 = (((31 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 8 : 4;
B128:
namespace\f78(($l3 + 144) & 0xFFFFFFFF, 0, 0, 0, 24, $l7, 0, 1562390989);
$l2 = (namespace\__loadI32($l3 + 144));
$l7 = (namespace\__loadI64($l3 + 160));
B127:
namespace\__store24($l3 + 360, $l7, 0, $l2);
if (((($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B118; }
F701::run(($l3 + 120) & 0xFFFFFFFF, $l10, $l4, 1562390989);
$l4 = (namespace\__loadI64($l3 + 120));
$l7 = (namespace\__loadI64($l3 + 128));
$l6 = (namespace\__loadI64($l3 + 136));
$l2 = (namespace\f74(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989));
namespace\__storeI64($l2 + 16, $l6);
namespace\__storeI64($l2 + 8, $l7);
namespace\__storeI64($l2, $l4);
if ((((63 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B170; }
$l7 = $l11;
goto B113;
B170:
$l12 = (\is_int($v64 = $l8 + -64) ? $v64 : namespace\__add64($l8, -64));
$l5 = $l9 & 255;
$l7 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l12 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B113; }
$l2 = ($l10 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t53 = namespace\__loadI328U((($l2 + 48) & 0xFFFFFFFF));
$t54 = namespace\__loadI328U((($l2 + 49) & 0xFFFFFFFF));
$t55 = namespace\__loadI328U((($l2 + 51) & 0xFFFFFFFF));
$t56 = namespace\__loadI328U((($l2 + 50) & 0xFFFFFFFF));
$t57 = namespace\__loadI328U((($l2 + 52) & 0xFFFFFFFF));
$t58 = namespace\__loadI328U((($l2 + 53) & 0xFFFFFFFF));
$t59 = namespace\__loadI328U((($l2 + 55) & 0xFFFFFFFF));
$t60 = namespace\__loadI328U((($l2 + 54) & 0xFFFFFFFF));
$t61 = namespace\__loadI328U((($l2 + 60) & 0xFFFFFFFF));
$t62 = namespace\__loadI328U((($l2 + 61) & 0xFFFFFFFF));
$t63 = namespace\__loadI328U((($l2 + 63) & 0xFFFFFFFF));
$t64 = namespace\__loadI328U((($l2 + 62) & 0xFFFFFFFF));
$t65 = namespace\__loadI328U((($l2 + 56) & 0xFFFFFFFF));
$t66 = namespace\__loadI328U((($l2 + 57) & 0xFFFFFFFF));
$t67 = namespace\__loadI328U((($l2 + 59) & 0xFFFFFFFF));
$t68 = namespace\__loadI328U((($l2 + 58) & 0xFFFFFFFF));
$t69 = namespace\__loadI328U((($l2 + 32) & 0xFFFFFFFF));
$t70 = namespace\__loadI328U((($l2 + 33) & 0xFFFFFFFF));
$t71 = namespace\__loadI328U((($l2 + 35) & 0xFFFFFFFF));
$t72 = namespace\__loadI328U((($l2 + 34) & 0xFFFFFFFF));
$t73 = namespace\__loadI328U((($l2 + 36) & 0xFFFFFFFF));
$t74 = namespace\__loadI328U((($l2 + 37) & 0xFFFFFFFF));
$t75 = namespace\__loadI328U((($l2 + 38) & 0xFFFFFFFF));
$t76 = namespace\__loadI328U((($l2 + 39) & 0xFFFFFFFF));
$t77 = namespace\__loadI328U((($l2 + 44) & 0xFFFFFFFF));
$t78 = namespace\__loadI328U((($l2 + 45) & 0xFFFFFFFF));
$t79 = namespace\__loadI328U((($l2 + 46) & 0xFFFFFFFF));
$t80 = namespace\__loadI328U((($l2 + 47) & 0xFFFFFFFF));
$t81 = namespace\__loadI328U((($l2 + 40) & 0xFFFFFFFF));
$t82 = namespace\__loadI328U((($l2 + 41) & 0xFFFFFFFF));
$t83 = namespace\__loadI328U((($l2 + 43) & 0xFFFFFFFF));
$t84 = namespace\__loadI328U((($l2 + 42) & 0xFFFFFFFF));
$t85 = namespace\__loadI328U($l2 + 16);
$t86 = namespace\__loadI328U($l2 + 17);
$t87 = namespace\__loadI328U($l2 + 19);
$t88 = namespace\__loadI328U($l2 + 18);
$t89 = namespace\__loadI328U($l2 + 20);
$t90 = namespace\__loadI328U($l2 + 21);
$t91 = namespace\__loadI328U($l2 + 23);
$t92 = namespace\__loadI328U($l2 + 22);
$t93 = namespace\__loadI328U($l2 + 28);
$t94 = namespace\__loadI328U($l2 + 29);
$t95 = namespace\__loadI328U($l2 + 31);
$t96 = namespace\__loadI328U($l2 + 30);
$t97 = namespace\__loadI328U($l2 + 24);
$t98 = namespace\__loadI328U($l2 + 25);
$t99 = namespace\__loadI328U($l2 + 27);
$t100 = namespace\__loadI328U($l2 + 26);
$t101 = namespace\__loadI328U($l2);
$t102 = namespace\__loadI328U($l2 + 1);
$t103 = namespace\__loadI328U($l2 + 3);
$t104 = namespace\__loadI328U($l2 + 2);
$t105 = namespace\__loadI328U($l2 + 4);
$t106 = namespace\__loadI328U($l2 + 5);
$t107 = namespace\__loadI328U($l2 + 6);
$t108 = namespace\__loadI328U($l2 + 7);
$t109 = namespace\__loadI328U($l2 + 12);
$t110 = namespace\__loadI328U($l2 + 13);
$t111 = namespace\__loadI328U($l2 + 14);
$t112 = namespace\__loadI328U($l2 + 15);
$t113 = namespace\__loadI328U($l2 + 8);
$t114 = namespace\__loadI328U($l2 + 9);
$t115 = namespace\__loadI328U($l2 + 11);
$t116 = namespace\__loadI328U($l2 + 10);
$l4 = (((((((((int)(($t53 === $l5))) | ((((int)(($t54 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t55 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t56 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t57 === $l5))) | ((((int)(($t58 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t59 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t60 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t61 === $l5))) | ((((int)(($t62 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t63 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t64 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t65 === $l5))) | ((((int)(($t66 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t67 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t68 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) << (48 & 63)) | ((((((((((int)(($t69 === $l5))) | ((((int)(($t70 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t71 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t72 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t73 === $l5))) | ((((int)(($t74 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t75 === $l5))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t76 === $l5))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t77 === $l5))) | ((((int)(($t78 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t79 === $l5))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t80 === $l5))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t81 === $l5))) | ((((int)(($t82 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t83 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t84 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (32 & 63))) | ((((((((((int)(($t85 === $l5))) | ((((int)(($t86 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t87 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t88 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t89 === $l5))) | ((((int)(($t90 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t91 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t92 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t93 === $l5))) | ((((int)(($t94 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t95 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t96 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t97 === $l5))) | ((((int)(($t98 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t99 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t100 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (16 & 63)) | (((((((((int)(($t101 === $l5))) | ((((int)(($t102 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t103 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t104 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t105 === $l5))) | ((((int)(($t106 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t107 === $l5))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t108 === $l5))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t109 === $l5))) | ((((int)(($t110 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t111 === $l5))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t112 === $l5))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t113 === $l5))) | ((((int)(($t114 === $l5))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t115 === $l5))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t116 === $l5))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === 0))) { goto B249; }
$l6 = namespace\__add64((namespace\__ctz64($l4)), $l11);
if (((($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B117; }
if (((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B117; }
F701::run(($l3 + 96) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l6 - $l7) ? $v64 : namespace\__sub64($l6, $l7)), 1562390989);
$l7 = (namespace\__loadI64($l3 + 96));
$l13 = (namespace\__loadI64($l3 + 104));
$l14 = (namespace\__loadI64($l3 + 112));
$l2 = (namespace\f74(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989));
namespace\__storeI64($l2 + 16, $l14);
namespace\__storeI64($l2 + 8, $l13);
namespace\__storeI64($l2, $l7);
$l7 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
$l4 = ((\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1))) & $l4;
continue 1;
}
B249:
$l11 = (\is_int($v64 = $l11 + 64) ? $v64 : namespace\__add64($l11, 64));
continue 1;
}
B122:
F49::run(781195494);
namespace\__trap();
B119:
$l5 = (namespace\__loadI32($l1));
namespace\f78(($l3 + 216) & 0xFFFFFFFF, 0, 0, 0, 24, (((31 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? 8 : 4, 0, 2426699135);
namespace\__storeI64($l3 + 296, 0);
namespace\__storeI32($l3 + 292, 0);
namespace\__storeI64($l3 + 304, (namespace\__loadI64($l3 + 232)));
namespace\__storeI6432($l3 + 288, (namespace\__loadI64($l3 + 216)));
if (((($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B116; }
$l10 = (($l7 < -6917529027641081856)) ? $l1 : $l5;
F701::run(($l3 + 192) & 0xFFFFFFFF, $l10, $l4, 2426699135);
$l7 = (namespace\__loadI64($l3 + 192));
$l13 = (namespace\__loadI64($l3 + 200));
$l14 = (namespace\__loadI64($l3 + 208));
$l5 = (namespace\f74(($l3 + 288) & 0xFFFFFFFF, 24, 2426699135));
namespace\__storeI64($l5 + 16, $l14);
namespace\__storeI64($l5 + 8, $l13);
namespace\__storeI64($l5, $l7);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = $l4 + $l6) ? $v64 : namespace\__add64($l4, $l6));
$l4 = (F2677::run($l1, $l7, $l8, $l2, 0, $l9));
if (((($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B115; }
if (((($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B115; }
F701::run(($l3 + 168) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l4 - $l7) ? $v64 : namespace\__sub64($l4, $l7)), 2426699135);
$l7 = (namespace\__loadI64($l3 + 168));
$l13 = (namespace\__loadI64($l3 + 176));
$l14 = (namespace\__loadI64($l3 + 184));
$l5 = (namespace\f74(($l3 + 288) & 0xFFFFFFFF, 24, 2426699135));
namespace\__storeI64($l5 + 16, $l14);
namespace\__storeI64($l5 + 8, $l13);
namespace\__storeI64($l5, $l7);
if ((($l4 !== $l8))) { continue 1; }
break;
}
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 304)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 296)));
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 288)));
goto B14;
B118:
namespace\f48(781195494, 39);
namespace\__trap();
B117:
namespace\f48(781195494, 103);
namespace\__trap();
B116:
namespace\f48(1213349567, 78);
namespace\__trap();
B115:
namespace\f48(1213349567, 101);
namespace\__trap();
B114:
namespace\f48(781195494, 20);
namespace\__trap();
B113:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l11 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B355; }
$l4 = (F2678::run($l1, $l11, $l8, $l9));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B355; }
if (((($l4 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B13; }
F701::run(($l3 + 48) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l4 - $l7) ? $v64 : namespace\__sub64($l4, $l7)), 1562390989);
$l7 = (namespace\__loadI64($l3 + 48));
$l6 = (namespace\__loadI64($l3 + 56));
$l13 = (namespace\__loadI64($l3 + 64));
$l2 = (namespace\f74(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989));
namespace\__storeI64($l2 + 16, $l13);
namespace\__storeI64($l2 + 8, $l6);
namespace\__storeI64($l2, $l7);
$l11 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l7 = $l11;
continue 1;
}
B355:
if ((!(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B383; }
namespace\f48(781195494, 173);
namespace\__trap();
B383:
F701::run(($l3 + 72) & 0xFFFFFFFF, ($l10 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l7) ? $v64 : namespace\__sub64($l8, $l7)), 1562390989);
$l4 = (namespace\__loadI64($l3 + 72));
$l7 = (namespace\__loadI64($l3 + 80));
$l6 = (namespace\__loadI64($l3 + 88));
$l2 = (namespace\f74(($l3 + 360) & 0xFFFFFFFF, 24, 1562390989));
namespace\__storeI64($l2 + 16, $l6);
namespace\__storeI64($l2 + 8, $l7);
namespace\__storeI64($l2, $l4);
namespace\__storeI64($l0, (namespace\__loadI64($l3 + 360)));
namespace\__storeI64($l0 + 8, (namespace\__loadI64($l3 + 368)));
namespace\__storeI64($l0 + 16, (namespace\__loadI64($l3 + 376)));
B14:
$__bloodpdfEngineG0 = ($l3 + 384) & 0xFFFFFFFF;
return;
B13:
namespace\f48(781195494, 153);
namespace\__trap();
}
}
