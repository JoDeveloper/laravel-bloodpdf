<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2733 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8) {
global $__bloodpdfEngineTicks;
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
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l9 = (\is_int($v64 = $l4 + -8) ? $v64 : namespace\__add64($l4, -8));
$l10 = (namespace\__loadI64($l7));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l11 = $l5;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B28; }
if ((((767 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B28; }
$l12 = (\is_int($v64 = $l6 - $l11) ? $v64 : namespace\__sub64($l6, $l11));
if (((($l12 ^ \PHP_INT_MIN) < (16 ^ \PHP_INT_MIN)))) { goto B42; }
if (((($l2 ^ \PHP_INT_MIN) < (753 ^ \PHP_INT_MIN)))) { goto B41; }
B42:
if (((($l12 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B39; }
if ((!(($l2 ^ \PHP_INT_MIN) < (761 ^ \PHP_INT_MIN)))) { goto B39; }
if (((($l4 ^ \PHP_INT_MIN) < (8 ^ \PHP_INT_MIN)))) { goto B53; }
if ((!(($l9 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B40; }
B53:
namespace\f48(1956224739, 77);
namespace\__trap();
B41:
if (((($l4 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B38; }
if ((!namespace\__ltu64(15, ((\is_int($v64 = $l4 - $l11) ? $v64 : namespace\__sub64($l4, $l11)))))) { goto B38; }
$l13 = ($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = (namespace\__loadI328U($l13)) ^ 48;
$l15 = (namespace\__loadI328U($l13 + 1)) ^ 48;
$l16 = (namespace\__loadI328U($l13 + 3)) ^ 48;
$l17 = (namespace\__loadI328U($l13 + 2)) ^ 48;
$l18 = (namespace\__loadI328U($l13 + 4)) ^ 48;
$l19 = (namespace\__loadI328U($l13 + 5)) ^ 48;
$l20 = (namespace\__loadI328U($l13 + 7)) ^ 48;
$l21 = (namespace\__loadI328U($l13 + 6)) ^ 48;
$l22 = (namespace\__loadI328U($l13 + 12)) ^ 48;
$l23 = (namespace\__loadI328U($l13 + 13)) ^ 48;
$l24 = (namespace\__loadI328U($l13 + 15)) ^ 48;
$l25 = (namespace\__loadI328U($l13 + 14)) ^ 48;
$l26 = (namespace\__loadI328U($l13 + 8)) ^ 48;
$l27 = (namespace\__loadI328U($l13 + 9)) ^ 48;
$l28 = (namespace\__loadI328U($l13 + 11)) ^ 48;
$l13 = (namespace\__loadI328U($l13 + 10)) ^ 48;
if ((((((((int)((($l14 & 255) > 9))) | ((((int)((($l15 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l16 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l17 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((($l18 & 255) > 9))) | ((((int)((($l19 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l20 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l21 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((($l22 & 255) > 9))) | ((((int)((($l23 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l24 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l25 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((($l26 & 255) > 9))) | ((((int)((($l27 & 255) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l28 & 255) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l13 & 255) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535)) { goto B39; }
$t28 = F2608::run($l14, $l15, $l17, $l16, $l18, $l19, $l21, $l20, $l26, $l27, $l13, $l28, $l22, $l23, $l25, $l24);
$l1 = (F2737::run($l0, 44, $l1, 10000000000000000, $t28));
$l10 = (\is_int($v64 = $l10 + -16) ? $v64 : namespace\__add64($l10, -16));
namespace\__storeI64($l7, $l10);
$l5 = (\is_int($v64 = $l11 + 16) ? $v64 : namespace\__add64($l11, 16));
$l2 = (\is_int($v64 = $l2 + 16) ? $v64 : namespace\__add64($l2, 16));
continue 1;
B40:
$l12 = (namespace\__loadI64((($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF))) ^ 3472328296227680304;
if (((((((\is_int($v64 = $l12 + 434041037028460038) ? $v64 : namespace\__add64($l12, 434041037028460038))) | $l12) & -1085102592571150096) !== 0))) { goto B39; }
$t32 = F2631::run($l12);
$l1 = (F2737::run($l0, 44, $l1, 100000000, $t32));
$l10 = (\is_int($v64 = $l10 + -8) ? $v64 : namespace\__add64($l10, -8));
namespace\__storeI64($l7, $l10);
$l5 = (\is_int($v64 = $l11 + 8) ? $v64 : namespace\__add64($l11, 8));
$l2 = (\is_int($v64 = $l2 + 8) ? $v64 : namespace\__add64($l2, 8));
continue 1;
B39:
$l29 = 0;
$l12 = (\is_int($v64 = $l4 - $l11) ? $v64 : namespace\__sub64($l4, $l11));
$l30 = ((($l4 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN))) ? 0 : $l12;
$l13 = ($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l12 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l31 = (\is_int($v64 = $l2 + $l12) ? $v64 : namespace\__add64($l2, $l12));
$l5 = (\is_int($v64 = $l11 + $l12) ? $v64 : namespace\__add64($l11, $l12));
if ((!(($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B36; }
if ((((14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B36; }
if ((((767 ^ \PHP_INT_MIN) < ($l31 ^ \PHP_INT_MIN)))) { goto B36; }
if ((($l30 === $l12))) { goto B37; }
$l14 = (namespace\__loadI328U($l13));
if ((($l14 !== 46))) { goto B140; }
$l5 = (\is_int($v64 = $l5 + 1) ? $v64 : namespace\__add64($l5, 1));
goto B36;
B140:
$l14 = ($l14 + 4294967248) & 0xFFFFFFFF;
if (((($l14 & 255) > 9))) { goto B36; }
$l29 = namespace\__add64(((\is_int($v64 = $l29 * 10) ? $v64 : namespace\__mul64($l29, 10))), ($l14 & 255));
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l12 = (\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1));
continue 1;
}
B38:
namespace\f48(1956224739, 31);
namespace\__trap();
B37:
namespace\f48(1956224739, 136);
namespace\__trap();
B36:
if ((($l12 === 0))) { goto B163; }
$t42 = namespace\__loadI64((((((($l12 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF) + 1288312) & 0xFFFFFFFF));
$l1 = (F2737::run($l0, 44, $l1, $t42, $l29));
$l10 = (\is_int($v64 = $l10 - $l12) ? $v64 : namespace\__sub64($l10, $l12));
namespace\__storeI64($l7, $l10);
$l2 = $l31;
continue 1;
B163:
if ((($l5 !== $l11))) { continue 1; }
break;
}
B28:
if ((($l2 !== 768))) { goto B181; }
$l12 = (\is_int($v64 = 0 - $l11) ? $v64 : namespace\__sub64(0, $l11));
$l13 = ($l3 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l14 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B187; }
if ((!namespace\__ltu64(15, ((\is_int($v64 = $l6 + $l12) ? $v64 : namespace\__add64($l6, $l12)))))) { goto B187; }
if (((($l4 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN)))) { goto B180; }
if ((!namespace\__ltu64(15, ((\is_int($v64 = $l4 + $l12) ? $v64 : namespace\__add64($l4, $l12)))))) { goto B180; }
$l15 = (namespace\__loadI328U($l13));
$l16 = (namespace\__loadI328U($l13 + 1));
$l17 = (namespace\__loadI328U($l13 + 3));
$l18 = (namespace\__loadI328U($l13 + 2));
$l19 = (namespace\__loadI328U($l13 + 4));
$l20 = (namespace\__loadI328U($l13 + 5));
$l21 = (namespace\__loadI328U($l13 + 7));
$l22 = (namespace\__loadI328U($l13 + 6));
$l23 = (namespace\__loadI328U($l13 + 12));
$l24 = (namespace\__loadI328U($l13 + 13));
$l25 = (namespace\__loadI328U($l13 + 15));
$l26 = (namespace\__loadI328U($l13 + 14));
$l27 = (namespace\__loadI328U($l13 + 8));
$l28 = (namespace\__loadI328U($l13 + 9));
$l32 = (namespace\__loadI328U($l13 + 11));
$l33 = (namespace\__loadI328U($l13 + 10));
$l3 = ((((((int)(($l15 !== 48))) | ((((int)(($l16 !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l17 !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l18 !== 48))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)(($l19 !== 48))) | ((((int)(($l20 !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l21 !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l22 !== 48))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)(($l23 !== 48))) | ((((int)(($l24 !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l25 !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l26 !== 48))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)(($l27 !== 48))) | ((((int)(($l28 !== 48))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)(($l32 !== 48))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)(($l33 !== 48))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535;
if ((($l3 === 0))) { goto B198; }
if ((((((((int)((($l15 ^ 48) > 9))) | ((((int)((($l16 ^ 48) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l17 ^ 48) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l18 ^ 48) > 9))) << (2 & 31)) & 0xFFFFFFFF))) | ((((((int)((($l19 ^ 48) > 9))) | ((((int)((($l20 ^ 48) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l21 ^ 48) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l22 ^ 48) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (4 & 31)) & 0xFFFFFFFF)) | (((((((int)((($l23 ^ 48) > 9))) | ((((int)((($l24 ^ 48) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l25 ^ 48) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l26 ^ 48) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (12 & 31)) & 0xFFFFFFFF) | ((((((int)((($l27 ^ 48) > 9))) | ((((int)((($l28 ^ 48) > 9))) << (1 & 31)) & 0xFFFFFFFF)) | (((((int)((($l32 ^ 48) > 9))) << (3 & 31)) & 0xFFFFFFFF) | ((((int)((($l33 ^ 48) > 9))) << (2 & 31)) & 0xFFFFFFFF))) << (8 & 31)) & 0xFFFFFFFF))) & 65535)) { goto B187; }
B198:
$l12 = (\is_int($v64 = $l12 + -16) ? $v64 : namespace\__add64($l12, -16));
$l13 = ($l13 + 16) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 16) ? $v64 : namespace\__add64($l11, 16));
$l14 = ((int)(($l3 !== 0))) | $l14;
continue 1;
}
B187:
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B244; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B179; }
$t71 = ((namespace\__loadI328U($l13)) + 4294967250) & 0xFFFFFFFF;
if ($t71 === 0) { goto B251; } elseif ($t71 === 1) { goto B252; } elseif ($t71 === 2) { goto B251; } else { goto B252; }
B252:
$l14 = 1;
B251:
$l13 = ($l13 + 1) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B244:
$l2 = 768;
if (((($l14 & 1) === 0))) { goto B181; }
$l1 = (F2737::run($l0, 44, $l1, 10, 1));
namespace\__storeI64($l7, (\is_int($v64 = $l10 + -1) ? $v64 : namespace\__add64($l10, -1)));
$l2 = 769;
B181:
namespace\__storeI64($l8, $l2);
$s0 = $l1;
return $s0;
B180:
namespace\f48(1956224739, 243);
namespace\__trap();
B179:
namespace\f48(1956224739, 286);
namespace\__trap();
}
}
