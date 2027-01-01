<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2647 {
public static function run($l0, $l1, $l2, $l3) {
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
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l4 = ($__bloodpdfEngineG0 - 160) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI64($l3 + 16));
$t1 = namespace\__loadI64($l3 + 8);
$l6 = (($l5 < -6917529027641081856)) ? (((($l5 >> 56) & 255)) & 31) : $t1;
if (((($l6 ^ \PHP_INT_MIN) < (2 ^ \PHP_INT_MIN)))) { goto B20; }
$l7 = (namespace\__loadI64($l1 + 16));
$t4 = namespace\__loadI64($l1 + 8);
$l8 = (($l7 < -6917529027641081856)) ? (((($l7 >> 56) & 255)) & 31) : $t4;
if ((($l8 !== 0))) { goto B28; }
$l9 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 112, $l9);
namespace\__storeI64($l4 + 104, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 96, (namespace\__loadI64($l1)));
if ((($l9 > 0))) { goto B43; }
if ((($l9 !== -5764607523034234880))) { goto B42; }
B43:
namespace\f73(($l4 + 96) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l4 + 112));
B42:
$l10 = (namespace\__loadI64($l4 + 104));
$l1 = (namespace\__loadI32($l4 + 100));
$l11 = (namespace\__loadI32($l4 + 96));
goto B27;
B28:
$l12 = (namespace\__loadI32($l3));
$t16 = namespace\__loadI32($l1);
$l13 = (($l7 < -6917529027641081856)) ? $l1 : $t16;
$l14 = (F2599::run($l13, $l8, 0, $l8, $l2));
if ((($l14 !== $l8))) { goto B63; }
$l9 = (namespace\__loadI64($l1 + 16));
namespace\__storeI64($l4 + 88, $l9);
namespace\__storeI64($l4 + 80, (namespace\__loadI64($l1 + 8)));
namespace\__storeI64($l4 + 72, (namespace\__loadI64($l1)));
if ((($l9 > 0))) { goto B78; }
if ((($l9 !== -5764607523034234880))) { goto B77; }
B78:
namespace\f73(($l4 + 72) & 0xFFFFFFFF);
$l9 = (namespace\__loadI64($l4 + 88));
B77:
$l10 = (namespace\__loadI64($l4 + 80));
$l1 = (namespace\__loadI32($l4 + 76));
$l11 = (namespace\__loadI32($l4 + 72));
goto B27;
B63:
if ((!(($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B19; }
$l15 = (\is_int($v64 = $l14 + 1) ? $v64 : namespace\__add64($l14, 1));
$l7 = (F2383::run(($l13 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF, (\is_int($v64 = $l8 - $l15) ? $v64 : namespace\__sub64($l8, $l15)), $l2));
namespace\f20(($l4 + 48) & 0xFFFFFFFF, (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1)), 0, (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1)), 0);
if (((((int)(((namespace\__loadI64($l4 + 56)) === 0))) === 0))) { goto B18; }
$t32 = namespace\__loadI64($l4 + 48);
$l10 = (\is_int($v64 = $l8 + $t32) ? $v64 : namespace\__add64($l8, $t32));
if (((($l10 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B17; }
$l12 = (($l5 < -6917529027641081856)) ? $l3 : $l12;
if ((((23 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B110; }
namespace\__zero24($l4 + 136);
F2652::run(($l4 + 136) & 0xFFFFFFFF, 0, $l13, $l8, 0, $l14);
F2652::run(($l4 + 136) & 0xFFFFFFFF, $l14, $l12, $l6, 0, $l6);
$l7 = (\is_int($v64 = $l14 + $l6) ? $v64 : namespace\__add64($l14, $l6));
$l5 = namespace\__add64(($l14 ^ -1), $l8);
$l1 = ((((($l14 & 0xFFFFFFFF)) + $l13) & 0xFFFFFFFF) + 1) & 0xFFFFFFFF;
$l11 = $l2 & 255;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B122; }
$l3 = (namespace\__loadI328U($l1));
if ((($l3 !== $l11))) { goto B128; }
F2652::run(($l4 + 136) & 0xFFFFFFFF, $l7, $l12, $l6, 0, $l6);
$l14 = $l6;
goto B127;
B128:
if ((((23 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B16; }
namespace\__storeI328((((($l4 + 136) & 0xFFFFFFFF) + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l3);
$l14 = 1;
B127:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l14 + $l7) ? $v64 : namespace\__add64($l14, $l7));
continue 1;
}
B122:
F685::run($l4, ($l4 + 136) & 0xFFFFFFFF, $l10, 2797943111);
$l9 = (namespace\__loadI64($l4 + 16));
$l10 = (namespace\__loadI64($l4 + 8));
$l1 = (namespace\__loadI32($l4 + 4));
$l11 = (namespace\__loadI32($l4));
goto B27;
B110:
namespace\f78(($l4 + 24) & 0xFFFFFFFF, 0, 0, 0, 0, $l10, 1, 2797943111);
namespace\__storeI64($l4 + 128, $l10);
$l11 = (namespace\__loadI32($l4 + 24));
namespace\__storeI32($l4 + 120, $l11);
$l9 = (namespace\__loadI64($l4 + 40));
F2608::run($l11, $l10, 0, $l13, $l8, 0, $l14);
F2608::run($l11, $l10, $l14, $l12, $l6, 0, $l6);
$l5 = (\is_int($v64 = $l14 + $l6) ? $v64 : namespace\__add64($l14, $l6));
if ((namespace\__ltu64((namespace\__shru64((namespace\__add64($l8, ($l14 ^ -1))), 4)), $l7))) { goto B170; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (F2599::run($l13, $l8, $l15, $l8, $l2));
if ((($l7 === $l15))) { goto B175; }
$l14 = (\is_int($v64 = $l7 - $l15) ? $v64 : namespace\__sub64($l7, $l15));
F2608::run($l11, $l10, $l5, $l13, $l8, $l15, $l14);
$l5 = (\is_int($v64 = $l14 + $l5) ? $v64 : namespace\__add64($l14, $l5));
B175:
if ((($l7 === $l8))) { goto B169; }
F2608::run($l11, $l10, $l5, $l12, $l6, 0, $l6);
$l15 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l5 = (\is_int($v64 = $l5 + $l6) ? $v64 : namespace\__add64($l5, $l6));
continue 1;
}
B170:
$l1 = $l2 & 255;
$l14 = $l15;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((namespace\__ltu64(63, ((\is_int($v64 = $l8 - $l15) ? $v64 : namespace\__sub64($l8, $l15)))))) { goto B197; }
$l2 = $l2 & 255;
goto B194;
B197:
$l3 = ($l13 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t50 = namespace\__loadI328U((($l3 + 48) & 0xFFFFFFFF));
$t51 = namespace\__loadI328U((($l3 + 49) & 0xFFFFFFFF));
$t52 = namespace\__loadI328U((($l3 + 51) & 0xFFFFFFFF));
$t53 = namespace\__loadI328U((($l3 + 50) & 0xFFFFFFFF));
$t54 = namespace\__loadI328U((($l3 + 52) & 0xFFFFFFFF));
$t55 = namespace\__loadI328U((($l3 + 53) & 0xFFFFFFFF));
$t56 = namespace\__loadI328U((($l3 + 55) & 0xFFFFFFFF));
$t57 = namespace\__loadI328U((($l3 + 54) & 0xFFFFFFFF));
$t58 = namespace\__loadI328U((($l3 + 60) & 0xFFFFFFFF));
$t59 = namespace\__loadI328U((($l3 + 61) & 0xFFFFFFFF));
$t60 = namespace\__loadI328U((($l3 + 63) & 0xFFFFFFFF));
$t61 = namespace\__loadI328U((($l3 + 62) & 0xFFFFFFFF));
$t62 = namespace\__loadI328U((($l3 + 56) & 0xFFFFFFFF));
$t63 = namespace\__loadI328U((($l3 + 57) & 0xFFFFFFFF));
$t64 = namespace\__loadI328U((($l3 + 59) & 0xFFFFFFFF));
$t65 = namespace\__loadI328U((($l3 + 58) & 0xFFFFFFFF));
$t66 = namespace\__loadI328U((($l3 + 32) & 0xFFFFFFFF));
$t67 = namespace\__loadI328U((($l3 + 33) & 0xFFFFFFFF));
$t68 = namespace\__loadI328U((($l3 + 35) & 0xFFFFFFFF));
$t69 = namespace\__loadI328U((($l3 + 34) & 0xFFFFFFFF));
$t70 = namespace\__loadI328U((($l3 + 36) & 0xFFFFFFFF));
$t71 = namespace\__loadI328U((($l3 + 37) & 0xFFFFFFFF));
$t72 = namespace\__loadI328U((($l3 + 38) & 0xFFFFFFFF));
$t73 = namespace\__loadI328U((($l3 + 39) & 0xFFFFFFFF));
$t74 = namespace\__loadI328U((($l3 + 44) & 0xFFFFFFFF));
$t75 = namespace\__loadI328U((($l3 + 45) & 0xFFFFFFFF));
$t76 = namespace\__loadI328U((($l3 + 46) & 0xFFFFFFFF));
$t77 = namespace\__loadI328U((($l3 + 47) & 0xFFFFFFFF));
$t78 = namespace\__loadI328U((($l3 + 40) & 0xFFFFFFFF));
$t79 = namespace\__loadI328U((($l3 + 41) & 0xFFFFFFFF));
$t80 = namespace\__loadI328U((($l3 + 43) & 0xFFFFFFFF));
$t81 = namespace\__loadI328U((($l3 + 42) & 0xFFFFFFFF));
$t82 = namespace\__loadI328U($l3 + 16);
$t83 = namespace\__loadI328U($l3 + 17);
$t84 = namespace\__loadI328U($l3 + 19);
$t85 = namespace\__loadI328U($l3 + 18);
$t86 = namespace\__loadI328U($l3 + 20);
$t87 = namespace\__loadI328U($l3 + 21);
$t88 = namespace\__loadI328U($l3 + 23);
$t89 = namespace\__loadI328U($l3 + 22);
$t90 = namespace\__loadI328U($l3 + 28);
$t91 = namespace\__loadI328U($l3 + 29);
$t92 = namespace\__loadI328U($l3 + 31);
$t93 = namespace\__loadI328U($l3 + 30);
$t94 = namespace\__loadI328U($l3 + 24);
$t95 = namespace\__loadI328U($l3 + 25);
$t96 = namespace\__loadI328U($l3 + 27);
$t97 = namespace\__loadI328U($l3 + 26);
$t98 = namespace\__loadI328U($l3);
$t99 = namespace\__loadI328U($l3 + 1);
$t100 = namespace\__loadI328U($l3 + 3);
$t101 = namespace\__loadI328U($l3 + 2);
$t102 = namespace\__loadI328U($l3 + 4);
$t103 = namespace\__loadI328U($l3 + 5);
$t104 = namespace\__loadI328U($l3 + 6);
$t105 = namespace\__loadI328U($l3 + 7);
$t106 = namespace\__loadI328U($l3 + 12);
$t107 = namespace\__loadI328U($l3 + 13);
$t108 = namespace\__loadI328U($l3 + 14);
$t109 = namespace\__loadI328U($l3 + 15);
$t110 = namespace\__loadI328U($l3 + 8);
$t111 = namespace\__loadI328U($l3 + 9);
$t112 = namespace\__loadI328U($l3 + 11);
$t113 = namespace\__loadI328U($l3 + 10);
$l7 = (((((((((int)(($t50 === $l1))) | ((((int)(($t51 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t52 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t53 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t54 === $l1))) | ((((int)(($t55 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t56 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t57 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t58 === $l1))) | ((((int)(($t59 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t60 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t61 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t62 === $l1))) | ((((int)(($t63 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t64 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t65 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) << (48 & 63)) | ((((((((((int)(($t66 === $l1))) | ((((int)(($t67 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t68 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t69 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t70 === $l1))) | ((((int)(($t71 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t72 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t73 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t74 === $l1))) | ((((int)(($t75 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t76 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t77 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t78 === $l1))) | ((((int)(($t79 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t80 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t81 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (32 & 63))) | ((((((((((int)(($t82 === $l1))) | ((((int)(($t83 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t84 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t85 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t86 === $l1))) | ((((int)(($t87 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t88 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t89 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($t90 === $l1))) | ((((int)(($t91 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t92 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t93 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t94 === $l1))) | ((((int)(($t95 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t96 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t97 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535) << (16 & 63)) | (((((((((int)(($t98 === $l1))) | ((((int)(($t99 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t100 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t101 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($t102 === $l1))) | ((((int)(($t103 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t104 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t105 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (4 & 31)) & 0xFFFFFFFF)) & 255) | (((((((int)(($t106 === $l1))) | ((((int)(($t107 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | ((((((int)(($t108 === $l1))) << (2 & 31)) & 0xFFFFFFFF) - ((((int)(($t109 === $l1))) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($t110 === $l1))) | ((((int)(($t111 === $l1))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($t112 === $l1))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($t113 === $l1))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF)))) & 65535));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === 0))) { goto B269; }
$l16 = namespace\__add64((namespace\__ctz64($l7)), $l15);
if ((($l16 === $l14))) { goto B274; }
$l17 = (\is_int($v64 = $l16 - $l14) ? $v64 : namespace\__sub64($l16, $l14));
F2608::run($l11, $l10, $l5, $l13, $l8, $l14, $l17);
$l5 = (\is_int($v64 = $l17 + $l5) ? $v64 : namespace\__add64($l17, $l5));
B274:
F2653::run(($l4 + 120) & 0xFFFFFFFF, $l5, $l12, $l6, $l6);
$l14 = (\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1));
$l5 = (\is_int($v64 = $l5 + $l6) ? $v64 : namespace\__add64($l5, $l6));
$l7 = ((\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1))) & $l7;
continue 1;
}
B269:
$l15 = (\is_int($v64 = $l15 + 64) ? $v64 : namespace\__add64($l15, 64));
continue 1;
}
B194:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l16 = ((($l15 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))) ? $l8 : $l15;
$l1 = ($l13 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = $l15;
if ((($l16 === $l7))) { goto B297; }
$l15 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
$l3 = (namespace\__loadI328U($l1));
$l1 = ($l1 + 1) & 0xFFFFFFFF;
if ((($l3 !== $l2))) { continue 1; }
break;
}
if ((($l7 === $l14))) { goto B311; }
$l7 = (\is_int($v64 = $l7 - $l14) ? $v64 : namespace\__sub64($l7, $l14));
F2608::run($l11, $l10, $l5, $l13, $l8, $l14, $l7);
$l5 = (\is_int($v64 = $l5 + $l7) ? $v64 : namespace\__add64($l5, $l7));
B311:
F2653::run(($l4 + 120) & 0xFFFFFFFF, $l5, $l12, $l6, $l6);
$l5 = (\is_int($v64 = $l5 + $l6) ? $v64 : namespace\__add64($l5, $l6));
$l14 = $l15;
continue 1;
B297:
break;
}
if ((!(($l14 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B169; }
F2608::run($l11, $l10, $l5, $l13, $l8, $l14, (\is_int($v64 = $l8 - $l14) ? $v64 : namespace\__sub64($l8, $l14)));
B169:
$l1 = 0;
B27:
namespace\__storeI32($l0, $l11);
namespace\__storeI32($l0 + 4, $l1);
namespace\__storeI64($l0 + 8, $l10);
namespace\__storeI64($l0 + 16, $l9);
$__bloodpdfEngineG0 = ($l4 + 160) & 0xFFFFFFFF;
return;
B20:
F49::run(1398971555);
namespace\__trap();
B19:
namespace\f48(1398971555, 48);
namespace\__trap();
B18:
namespace\f45(549893764, 2);
namespace\__trap();
B17:
namespace\f45(549893764, 0);
namespace\__trap();
B16:
namespace\f48(1398971555, 117);
namespace\__trap();
}
}
