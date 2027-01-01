<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1241 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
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
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0;
$l33 = 0;
$l34 = 0;
$l35 = 0;
$l36 = 0;
if (((($l3 ^ \PHP_INT_MIN) < (54 ^ \PHP_INT_MIN)))) { goto B38; }
if ((((namespace\__loadI328U($l2)) !== 66))) { goto B38; }
if ((((namespace\__loadI328U((($l2 + 1) & 0xFFFFFFFF))) === 77))) { goto B37; }
B38:
namespace\__store24($l0 + 8, 0, 18, 1054101);
goto B36;
B37:
$l4 = (F1253::run($l2, 10));
$l5 = (F1253::run($l2, 14));
$l6 = (F1253::run($l2, 18));
$l7 = (F1253::run($l2, 22));
$l8 = (F1254::run($l2, $l3, 28));
$l9 = (F1253::run($l2, 30));
if ((($l5 < 40))) { goto B67; }
$l5 = $l8 & 65535;
if ((($l5 === 32))) { goto B70; }
if ((($l5 !== 24))) { goto B67; }
B70:
if ((($l9 === 0))) { goto B66; }
if (((($l8 & 65535) !== 32))) { goto B67; }
if ((($l9 === 3))) { goto B66; }
B67:
namespace\__store24($l0 + 8, 0, 22, 1052319);
goto B36;
B66:
$l5 = (($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) >> (31 & 31)) & 0xFFFFFFFF;
$l10 = (($l7 ^ $l5) - $l5) & 0xFFFFFFFF;
if ((((((16384 - $l10) & 0xFFFFFFFF) | ((16384 - $l6) & 0xFFFFFFFF)) > 16383))) { goto B91; }
$l11 = $l10;
$l12 = $l6;
$l13 = (\is_int($v64 = $l11 * $l12) ? $v64 : namespace\__mul64($l11, $l12));
if (((($l13 ^ \PHP_INT_MIN) < (67108865 ^ \PHP_INT_MIN)))) { goto B90; }
B91:
namespace\__store24($l0 + 8, 0, 22, 1052817);
goto B36;
B90:
$l14 = (($l8 & 65528) >> (3 & 31));
if ((namespace\__ltu64(((\is_int($v64 = $l13 * $l14) ? $v64 : namespace\__mul64($l13, $l14))), 8388609))) { goto B108; }
namespace\__store24($l0 + 8, 0, 42, 1051443);
goto B36;
B108:
$l15 = (namespace\__add64(((\is_int($v64 = $l14 * $l12) ? $v64 : namespace\__mul64($l14, $l12))), 3)) & 35184372088828;
$l16 = $l4;
if ((!namespace\__ltu64($l3, (namespace\__add64(((\is_int($v64 = $l15 * $l11) ? $v64 : namespace\__mul64($l15, $l11))), $l16))))) { goto B118; }
namespace\__store24($l0 + 8, 0, 24, 1059917);
goto B36;
B118:
if ((($l13 !== 0))) { goto B130; }
$l17 = (int)((($l8 & 65535) === 32));
$l18 = 0;
$l13 = 0;
$l19 = 0;
$l20 = 0;
goto B129;
B130:
$l20 = (\is_int($v64 = $l13 * 3) ? $v64 : namespace\__mul64($l13, 3));
$l19 = ((namespace\f268($l20, 1, 4222018321)) & 0xFFFFFFFF);
$l18 = 0;
if (((($l8 & 65535) === 32))) { goto B144; }
$l17 = 0;
$l13 = 0;
goto B129;
B144:
$l18 = ((F293::run($l13, 1, 4222018321)) & 0xFFFFFFFF);
$l5 = ($l13 & 0xFFFFFFFF);
if ((($l5 === 0))) { goto B153; }
namespace\__fill($__bloodpdfEngineM, $l18, 255, $l5);
B153:
$l17 = 1;
B129:
$l21 = ($l0 + 56) & 0xFFFFFFFF;
$l22 = (\is_int($v64 = $l16 + 2) ? $v64 : namespace\__add64($l16, 2));
$l23 = ($l14 & 0xFFFFFFFF);
$l24 = 0;
$l25 = 4294967295;
$l26 = 0;
$l27 = -1;
$l28 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l24 === $l11))) { goto B175; }
$l29 = namespace\__mul64((((($l7 >= 0x80000000 ? $l7 - 0x100000000 : $l7) < namespace\__s32(0))) ? $l24 : (namespace\__add64(($l24 ^ -1), $l11))), $l15);
$l30 = (\is_int($v64 = $l22 + $l29) ? $v64 : namespace\__add64($l22, $l29));
$l31 = (\is_int($v64 = $l29 + $l16) ? $v64 : namespace\__add64($l29, $l16));
$l24 = (\is_int($v64 = $l24 + 1) ? $v64 : namespace\__add64($l24, 1));
$l29 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l32 = namespace\__mul64($l14, ((\is_int($v64 = $l29 + -1) ? $v64 : namespace\__add64($l29, -1))));
$l33 = (\is_int($v64 = $l14 * $l29) ? $v64 : namespace\__mul64($l14, $l29));
$l34 = (\is_int($v64 = $l33 + 2) ? $v64 : namespace\__add64($l33, 2));
$l5 = ($l29 & 0xFFFFFFFF);
$l9 = ($l25 + $l5) & 0xFFFFFFFF;
$l35 = ($l2 + ((((\is_int($v64 = $l30 + $l33) ? $v64 : namespace\__add64($l30, $l33))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l36 = ($l2 + ((((\is_int($v64 = $l31 + $l33) ? $v64 : namespace\__add64($l31, $l33))) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = ($l19 + (namespace\__mul32((($l26 + $l5) & 0xFFFFFFFF), 3))) & 0xFFFFFFFF;
$l8 = 0;
$l33 = $l31;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l12 === $l29))) { goto B171; }
if ((!namespace\__ltu64(((\is_int($v64 = $l34 + $l33) ? $v64 : namespace\__add64($l34, $l33))), $l3))) { goto B174; }
namespace\__storeI328($l5, (namespace\__loadI328U((($l35 + $l8) & 0xFFFFFFFF))));
$l4 = ($l36 + $l8) & 0xFFFFFFFF;
$t30 = namespace\__loadI328U($l4);
namespace\__storeI328((($l5 + 2) & 0xFFFFFFFF), $t30);
$t31 = namespace\__loadI328U((($l4 + 1) & 0xFFFFFFFF));
namespace\__storeI328((($l5 + 1) & 0xFFFFFFFF), $t31);
$l8 = ($l8 + $l23) & 0xFFFFFFFF;
$l5 = ($l5 + 3) & 0xFFFFFFFF;
$l9 = ($l9 + 1) & 0xFFFFFFFF;
$l33 = (\is_int($v64 = $l33 + $l14) ? $v64 : namespace\__add64($l33, $l14));
$l29 = (\is_int($v64 = $l29 + 1) ? $v64 : namespace\__add64($l29, 1));
if ((($l17 === 0))) { continue 1; }
break;
}
$l33 = namespace\__add64(((\is_int($v64 = $l32 + $l33) ? $v64 : namespace\__add64($l32, $l33))), 3);
if ((!(($l33 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN)))) { goto B173; }
if ((!namespace\__ltu64(((\is_int($v64 = $l27 + $l29) ? $v64 : namespace\__add64($l27, $l29))), $l13))) { goto B172; }
$l5 = (namespace\__loadI328U((($l2 + (($l33 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
namespace\__storeI328((($l18 + $l9) & 0xFFFFFFFF), $l5);
$l28 = ((int)(($l5 !== 255))) | $l28;
continue 1;
}
B175:
if (((($l28 & 1) === 0))) { goto B230; }
$l8 = $l18;
goto B229;
B230:
$l5 = (int)(($l13 === 0));
$l13 = 0;
$l8 = 0;
if (($l5)) { goto B229; }
namespace\f85($l18);
B229:
namespace\__zero24($l21);
namespace\__storeI32($l0 + 80, $l1);
namespace\__storeI32($l0 + 88, $l10);
namespace\__storeI32($l0 + 84, $l6);
namespace\__storeI3216($l0 + 96, 257);
$l5 = 0;
namespace\__storeI3216($l0 + 102, 0);
namespace\__storeI32($l0 + 98, 134217728);
namespace\__store24($l0 + 32, $l13, $l13, $l8);
namespace\__store24($l0 + 8, $l20, $l20, $l19);
namespace\__storeI32($l0 + 92, 0);
goto B35;
B174:
namespace\f48(2111009160, 233);
namespace\__trap();
B173:
namespace\f48(2111009160, 267);
namespace\__trap();
B172:
namespace\f48(2111009160, 273);
namespace\__trap();
B171:
$l26 = ($l26 + $l6) & 0xFFFFFFFF;
$l25 = ($l25 + $l6) & 0xFFFFFFFF;
$l27 = (\is_int($v64 = $l27 + $l12) ? $v64 : namespace\__add64($l27, $l12));
continue 1;
}
B36:
$l5 = 1;
B35:
namespace\__storeI328($l0, $l5);
}
}
