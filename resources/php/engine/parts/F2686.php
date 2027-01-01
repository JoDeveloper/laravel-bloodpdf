<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2686 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l6 = ($__bloodpdfEngineG0 - 384) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
$t0 = namespace\__loadI64($l5 + 16);
if (((($l3 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN)))) { goto B27; }
namespace\__storeI328($l5 + 24, 2);
$l1 = 0;
namespace\__storeI64($l5 + 8, 0);
namespace\__storeI64($l5, $l2);
goto B26;
B27:
$l7 = 0;
$l8 = (F2611::run($l0, $l1, (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1))));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B38; }
$l9 = (namespace\__loadI328U((($l0 + (($l8 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l9 !== 93))) { goto B43; }
$l1 = (\is_int($v64 = $l8 + 1) ? $v64 : namespace\__add64($l8, 1));
goto B26;
B43:
$l7 = (int)(($l9 === 123));
B38:
$l10 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l2 = $l8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B57; }
if ((((namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) > 32))) { goto B57; }
$l2 = (F2611::run($l0, $l1, $l2));
B57:
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B74; }
$l9 = (namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l9 === 123))) { goto B73; }
if ((($l9 !== 91))) { goto B74; }
$l11 = (F2684::run($l0, $l1, $l2, $l10, $l4, $l5));
goto B69;
B74:
namespace\__storeI328($l6 + 14, 0);
$l11 = (F2688::run($l0, $l1, $l2, 93, $l4, ($l6 + 14) & 0xFFFFFFFF));
$l9 = (namespace\__loadI328U($l6 + 14));
if ((($l9 === 44))) { goto B71; }
if ((($l9 !== 93))) { goto B72; }
$l1 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
goto B26;
B73:
$t19 = namespace\__loadI64($l4 + 8);
if (((($l7 & ((int)(($t19 === 1)))) !== 1))) { goto B70; }
namespace\__storeI64($l6 + 336, 0);
namespace\__storeI64($l6 + 20, 0);
namespace\__storeI32($l6 + 16, 1097744);
namespace\__storeI64($l6 + 28, 0);
namespace\__storeI32($l6 + 36, 0);
namespace\__storeI64($l6 + 44, 0);
namespace\__storeI32($l6 + 40, 1097744);
namespace\__storeI64($l6 + 52, 0);
namespace\__storeI32($l6 + 60, 0);
namespace\__storeI64($l6 + 68, 0);
namespace\__storeI32($l6 + 64, 1097744);
namespace\__storeI64($l6 + 76, 0);
namespace\__storeI32($l6 + 84, 0);
namespace\__storeI64($l6 + 92, 0);
namespace\__storeI32($l6 + 88, 1097744);
namespace\__storeI64($l6 + 100, 0);
namespace\__storeI32($l6 + 108, 0);
namespace\__storeI32($l6 + 112, 1097744);
namespace\__storeI32($l6 + 132, 0);
namespace\__storeI64($l6 + 124, 0);
namespace\__storeI64($l6 + 116, 0);
namespace\__storeI64($l6 + 140, 0);
namespace\__storeI32($l6 + 136, 1097744);
namespace\__storeI64($l6 + 148, 0);
namespace\__storeI32($l6 + 156, 0);
namespace\__storeI64($l6 + 164, 0);
namespace\__storeI32($l6 + 160, 1097744);
namespace\__storeI64($l6 + 172, 0);
namespace\__storeI32($l6 + 180, 0);
namespace\__storeI32($l6 + 184, 1097744);
namespace\__storeI328($l6 + 344, 0);
namespace\__fill($__bloodpdfEngineM, ($l6 + 188) & 0xFFFFFFFF, 0, 148);
namespace\__storeI328($l6 + 345, 2);
$l9 = (namespace\__loadI32($l4));
if ((((namespace\__loadI328U($l9)) !== 5))) { goto B135; }
$l12 = (namespace\__loadI64($l9 + 16));
if ((namespace\__ltu64(((\is_int($v64 = $l12 + -9) ? $v64 : namespace\__add64($l12, -9))), -8))) { goto B135; }
$l13 = ($l6 + 336) & 0xFFFFFFFF;
$l14 = ($l6 + 272) & 0xFFFFFFFF;
$l15 = ($l6 + 208) & 0xFFFFFFFF;
$l16 = (namespace\__loadI32($l9 + 8));
$l17 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l17 === $l12))) { goto B151; }
$l18 = ($l17 & 0xFFFFFFFF);
$l19 = (($l18 * 24) & 0xFFFFFFFF);
$l20 = ($l16 + $l19) & 0xFFFFFFFF;
$l11 = (namespace\__loadI64($l20 + 16));
$t29 = namespace\__loadI64($l20 + 8);
$l9 = (int)(($l11 < -6917529027641081856));
$l21 = ($l9) ? (((($l11 >> 56) & 255)) & 31) : $t29;
if ((((5 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B135; }
$l17 = (\is_int($v64 = $l17 + 1) ? $v64 : namespace\__add64($l17, 1));
$t31 = namespace\__loadI32($l20);
$l7 = ($l9) ? $l20 : $t31;
$l22 = 34;
$l23 = 8;
$l11 = $l21;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l11 === 0))) { goto B172; }
$l9 = (namespace\__loadI328U($l7));
if ((($l9 < 32))) { goto B135; }
if (((namespace\__s32((namespace\__s8_32($l9 & 255))) < namespace\__s32(0)))) { goto B135; }
$l24 = $l9 & 255;
if ((($l24 === 34))) { goto B135; }
if ((($l24 === 92))) { goto B135; }
$l11 = (\is_int($v64 = $l11 + -1) ? $v64 : namespace\__add64($l11, -1));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
$l22 = (($l9 & 255) << ($l23 & 63)) | $l22;
$l23 = (\is_int($v64 = $l23 + 8) ? $v64 : namespace\__add64($l23, 8));
continue 1;
}
B172:
$l9 = ($l18 << (3 & 31)) & 0xFFFFFFFF;
namespace\__storeI64((($l15 + $l9) & 0xFFFFFFFF), $l22 | (3809792 << (($l21 << (3 & 63)) & 63)));
$l11 = (\is_int($v64 = $l21 + 3) ? $v64 : namespace\__add64($l21, 3));
namespace\__storeI64((($l14 + $l9) & 0xFFFFFFFF), (($l11 === 8)) ? -1 : ((-1 << (($l11 << (3 & 63)) & 63)) ^ -1));
namespace\__storeI648((($l13 + $l18) & 0xFFFFFFFF), $l11);
namespace\__storeI64($l6 + 360, (namespace\__loadI64($l20)));
namespace\__storeI64($l6 + 368, (namespace\__loadI64($l20 + 8)));
$l11 = (namespace\__loadI64($l20 + 16));
namespace\__storeI64($l6 + 376, $l11);
if ((($l11 > 0))) { goto B208; }
if ((($l11 !== -5764607523034234880))) { goto B207; }
B208:
namespace\f73(($l6 + 360) & 0xFFFFFFFF);
B207:
$l9 = ((($l6 + 16) & 0xFFFFFFFF) + $l19) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l9 + 16)) < 1))) { goto B216; }
namespace\f64($l9);
B216:
namespace\__storeI64($l9 + 16, (namespace\__loadI64($l6 + 376)));
namespace\__storeI64($l9 + 8, (namespace\__loadI64($l6 + 368)));
namespace\__storeI64($l9, (namespace\__loadI64($l6 + 360)));
continue 1;
}
B151:
namespace\__storeI328($l6 + 345, 1);
namespace\__storeI648($l6 + 344, $l12);
B135:
$l20 = ($l0 + 1) & 0xFFFFFFFF;
$t48 = namespace\__loadI648U($l6 + 336);
$l25 = (\is_int($v64 = $t48 + 1) ? $v64 : namespace\__add64($t48, 1));
$l26 = (\is_int($v64 = $l3 + 2) ? $v64 : namespace\__add64($l3, 2));
$l22 = (\is_int($v64 = $l1 + -8) ? $v64 : namespace\__add64($l1, -8));
$l9 = (namespace\__loadI328U($l6 + 344));
$l17 = ((($l9 < 8)) ? $l9 : 8);
$l16 = ($l6 + 216) & 0xFFFFFFFF;
$l18 = ($l6 + 337) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64($l6 + 272));
$l21 = (namespace\__loadI64($l6 + 208));
$l7 = (namespace\__loadI328U($l6 + 345));
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B254; }
if ((((namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) > 32))) { goto B254; }
$l2 = (F2611::run($l0, $l1, $l2));
B254:
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B267; }
if ((((namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 123))) { goto B267; }
$l11 = (namespace\__loadI64($l5 + 16));
if (((($l7 & 255) !== 1))) { goto B279; }
if (((($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B278; }
B279:
$l23 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if (((($l23 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B277; }
goto B275;
B278:
$l27 = (namespace\__loadI64($l4 + 8));
if (((($l1 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B293; }
$l13 = ((int)(($l3 !== 0))) | ((int)(((7 ^ \PHP_INT_MIN) < ($l27 ^ \PHP_INT_MIN))));
$l23 = $l27;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B302; }
if (((((namespace\__loadI64((($l20 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) & $l12) === $l21))) { goto B301; }
B302:
$t70 = F2689::run((namespace\__loadI32($l4)), $l23);
$l11 = (F2683::run($l0, $l1, $l2, $l10, $t70, $l4, $l5));
goto B292;
B301:
namespace\__zero24($l6 + 360);
F2188::run(($l6 + 360) & 0xFFFFFFFF, $l17);
$l23 = (\is_int($v64 = $l2 + $l25) ? $v64 : namespace\__add64($l2, $l25));
$l11 = 1;
$l9 = $l16;
$l7 = $l18;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\__storeI328($l6 + 359, 0);
$l2 = (F2690::run($l0, $l1, $l23, 125, ($l6 + 360) & 0xFFFFFFFF, ($l6 + 359) & 0xFFFFFFFF));
$l24 = (namespace\__loadI328U($l6 + 359));
if ((($l24 === 44))) { goto B328; }
if ((($l24 !== 125))) { goto B298; }
$t76 = namespace\__loadI32($l6 + 360);
$t77 = namespace\__loadI64($l6 + 368);
$t78 = namespace\__loadI64($l6 + 376);
F2691::run(($l6 + 16) & 0xFFFFFFFF, $l11, $t76, $t77, $t78, $l4);
$l11 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l23 = (namespace\__loadI64($l4 + 8));
if (((($l13 | ((int)((($l23 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN))))) !== 1))) { goto B276; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B276; }
if ((!namespace\__ltu64(1, ((\is_int($v64 = $l1 - $l11) ? $v64 : namespace\__sub64($l1, $l11)))))) { goto B276; }
if ((((namespace\__loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 44))) { goto B276; }
$l2 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
if ((((namespace\__loadI328U((($l0 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF))) === 123))) { continue 2; }
goto B276;
B328:
$l23 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l17 ^ \PHP_INT_MIN)))) { goto B358; }
if ((!(($l2 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B358; }
$t89 = namespace\__loadI64((($l9 + 64) & 0xFFFFFFFF));
$t90 = namespace\__loadI64((($l0 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t91 = namespace\__loadI64($l9);
if (((($t89 & $t90) !== $t91))) { goto B358; }
$l9 = ($l9 + 8) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$t93 = namespace\__loadI648U($l7);
$l23 = (\is_int($v64 = $l23 + $t93) ? $v64 : namespace\__add64($l23, $t93));
$l7 = ($l7 + 1) & 0xFFFFFFFF;
continue 1;
B358:
break;
}
break;
}
$t94 = namespace\__loadI32($l6 + 360);
$t95 = namespace\__loadI64($l6 + 368);
$t96 = namespace\__loadI64($l6 + 376);
$l11 = (F2692::run($l0, $l1, $l23, $l26, ($l6 + 16) & 0xFFFFFFFF, $l11, $t94, $t95, $t96, $l4, $l5));
goto B292;
B298:
$t98 = namespace\__loadI32($l6 + 360);
$t99 = namespace\__loadI64($l6 + 368);
$t100 = namespace\__loadI64($l6 + 376);
$l11 = (F2693::run($l0, $l1, $l23, $l2, $l26, ($l6 + 16) & 0xFFFFFFFF, $l11, $t98, $t99, $t100, $l4, $l5));
goto B292;
B293:
$l11 = (F2683::run($l0, $l1, $l2, $l10, 0, $l4, $l5));
B292:
if ((($l11 === 0))) { goto B265; }
if ((((namespace\__loadI64($l4 + 8)) !== ((\is_int($v64 = $l27 + 1) ? $v64 : namespace\__add64($l27, 1)))))) { goto B276; }
$l7 = 1;
$l19 = ($l19 + 1) & 0xFFFFFFFF;
if (((($l19 & 255) < 4))) { goto B264; }
$l7 = 2;
namespace\__storeI328($l6 + 345, 2);
goto B264;
B277:
if ((((namespace\__loadI328U((($l0 + (($l23 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 125))) { goto B275; }
if ((!(($l10 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B275; }
$l9 = (namespace\f74($l4, 56, 3782672081));
namespace\__storeI328($l9, 5);
namespace\__fill($__bloodpdfEngineM, ($l9 + 8) & 0xFFFFFFFF, 0, 48);
$l11 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
goto B264;
B276:
$l19 = 0;
$l7 = 1;
goto B264;
B275:
$t111 = namespace\__loadI32($l4);
$t112 = namespace\__loadI64($l4 + 8);
$t113 = F2689::run($t111, $t112);
$l11 = (F2683::run($l0, $l1, $l2, $l10, $t113, $l4, $l5));
goto B266;
B267:
namespace\__storeI328($l6 + 15, 0);
$l11 = (F2688::run($l0, $l1, $l2, 93, $l4, ($l6 + 15) & 0xFFFFFFFF));
$l9 = (namespace\__loadI328U($l6 + 15));
if ((($l9 === 44))) { goto B436; }
if ((($l9 !== 93))) { goto B435; }
$l1 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
F2694::run(($l6 + 16) & 0xFFFFFFFF);
goto B26;
B436:
$l2 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((($l3 !== 0))) { continue 1; }
if ((((namespace\__loadI64($l4 + 8)) !== 8))) { continue 1; }
goto B263;
B435:
if ((($l11 !== 0))) { goto B264; }
$l11 = (F2682::run($l0, $l1, $l2, $l10, $l4, $l5));
B266:
if ((($l11 !== 0))) { goto B264; }
B265:
F2694::run(($l6 + 16) & 0xFFFFFFFF);
goto B68;
B264:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B467; }
if ((((namespace\__loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF))) >= 33))) { goto B466; }
B467:
$l11 = (F2611::run($l0, $l1, $l11));
B466:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B478; }
$l9 = (namespace\__loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l9 !== 44))) { goto B481; }
$l2 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((($l3 !== 0))) { continue 1; }
if ((((namespace\__loadI64($l4 + 8)) !== 8))) { continue 1; }
goto B263;
B481:
F2694::run(($l6 + 16) & 0xFFFFFFFF);
if ((($l9 !== 93))) { goto B477; }
$l1 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
goto B26;
B478:
F2694::run(($l6 + 16) & 0xFFFFFFFF);
B477:
namespace\__storeI328($l5 + 24, 6);
$l1 = 0;
namespace\__storeI64($l5 + 8, 0);
namespace\__storeI64($l5, $l11);
goto B26;
B263:
F2695::run($l4, $l8, $l2, $l1);
continue 1;
}
B72:
if ((($l11 !== 0))) { goto B67; }
$l11 = (F2682::run($l0, $l1, $l2, $l10, $l4, $l5));
goto B69;
B71:
$l2 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((($l3 !== 0))) { continue 1; }
if ((((namespace\__loadI64($l4 + 8)) !== 8))) { continue 1; }
goto B66;
B70:
$l11 = (F2683::run($l0, $l1, $l2, $l10, 0, $l4, $l5));
B69:
if (((((int)(($l11 === 0))) === 0))) { goto B67; }
B68:
$l1 = 0;
goto B26;
B67:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B536; }
if ((((namespace\__loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF))) >= 33))) { goto B535; }
B536:
$l11 = (F2611::run($l0, $l1, $l11));
B535:
if ((!(($l11 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B546; }
$l9 = (namespace\__loadI328U((($l0 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l9 === 44))) { goto B549; }
if ((($l9 !== 93))) { goto B546; }
$l1 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
goto B26;
B549:
$l2 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if ((($l3 !== 0))) { continue 1; }
if ((((namespace\__loadI64($l4 + 8)) !== 8))) { continue 1; }
goto B66;
B546:
namespace\__storeI328($l5 + 24, 6);
$l1 = 0;
namespace\__storeI64($l5 + 8, 0);
namespace\__storeI64($l5, $l11);
goto B26;
B66:
F2695::run($l4, $l8, $l2, $l1);
continue 1;
}
B26:
$__bloodpdfEngineG0 = ($l6 + 384) & 0xFFFFFFFF;
return $l1;
}
}
