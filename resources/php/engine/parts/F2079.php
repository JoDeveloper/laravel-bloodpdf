<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2079 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0;
$l21 = 0.0;
$l22 = 0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0;
$l8 = ($__bloodpdfEngineG0 - 1328) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = (namespace\__loadI32($l2 + 40));
$l10 = (namespace\__loadI64($l2 + 48));
$l11 = (($l10 === 0)) ? 1299072 : $l9;
$l12 = (namespace\__loadI64($l1 + 8));
$l13 = (namespace\__loadI64($l1 + 16));
$l14 = $l13;
$l15 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B43; }
$l16 = (\is_int($v64 = $l15 + $l14) ? $v64 : namespace\__add64($l15, $l14));
if (((($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B42; }
$l16 = (($l16 >> 1) & 9223372036854775807);
namespace\f20($l8, $l16, 0, 6, 0);
if (((((int)(((namespace\__loadI64($l8 + 8)) === 0))) === 0))) { goto B41; }
$t8 = namespace\__loadI64($l8);
$l17 = (\is_int($v64 = $l12 + $t8) ? $v64 : namespace\__add64($l12, $t8));
if (((($l17 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B40; }
$l18 = (int)((((namespace\f257($l11, $l10, $l17)) & 65535) < ($l3 & 65535)));
$l15 = ($l18) ? ((\is_int($v64 = $l16 + 1) ? $v64 : namespace\__add64($l16, 1))) : $l15;
$l14 = ($l18) ? $l14 : $l16;
continue 1;
}
B43:
namespace\f20(($l8 + 16) & 0xFFFFFFFF, $l15, 0, 6, 0);
if (((((int)(((namespace\__loadI64($l8 + 24)) === 0))) === 0))) { goto B39; }
$t13 = namespace\__loadI64($l8 + 16);
$l14 = (\is_int($v64 = $l12 + $t13) ? $v64 : namespace\__add64($l12, $t13));
if (((($l14 ^ \PHP_INT_MIN) < ($l12 ^ \PHP_INT_MIN)))) { goto B38; }
$l18 = 0;
if ((($l15 === $l13))) { goto B36; }
if (((((namespace\f257($l11, $l10, $l14)) & 65535) !== ($l3 & 65535)))) { goto B36; }
$l15 = (\is_int($v64 = $l14 + 2) ? $v64 : namespace\__add64($l14, 2));
if (((($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B35; }
$l3 = (namespace\f257($l11, $l10, $l15));
$l15 = (\is_int($v64 = $l14 + 4) ? $v64 : namespace\__add64($l14, 4));
if (((($l15 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B34; }
$l19 = (namespace\f257($l11, $l10, $l15));
if (((((($l19 + 4294967167) & 0xFFFFFFFF) & 65535) < 65408))) { goto B36; }
$l14 = $l19 & 65535;
$l15 = $l3 & 65535;
if ((namespace\__ltu64((namespace\__loadI64($l1 + 32)), ((\is_int($v64 = $l14 + $l15) ? $v64 : namespace\__add64($l14, $l15)))))) { goto B36; }
namespace\__storeI64($l8 + 1304, 0);
namespace\__storeI64($l8 + 1312, 0);
namespace\__storeI64($l8 + 1320, 0);
$l12 = $l15 << (2 & 63);
$t25 = namespace\__loadI3216U($l2 + 768);
$l6 = namespace\__fdiv($l6, ((float)$t25));
$l20 = (namespace\__loadI32($l7));
$l21 = namespace\__fdiv(((float)($l20 >> (24 & 31))), (255.0));
$l22 = (namespace\__loadI64($l1 + 40));
$l23 = (namespace\__loadI64($l1 + 48));
$l7 = ($l8 + 1288) & 0xFFFFFFFF;
$l24 = ($l8 + 1208) & 0xFFFFFFFF;
$l13 = (namespace\__loadI64($l1 + 24));
$l17 = 32768;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l14 === 0))) { goto B116; }
$l15 = (\is_int($v64 = $l13 + $l12) ? $v64 : namespace\__add64($l13, $l12));
if (((($l15 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN)))) { goto B33; }
$l16 = (\is_int($v64 = $l15 + 2) ? $v64 : namespace\__add64($l15, 2));
if (((($l16 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B32; }
$l18 = (namespace\f257($l11, $l10, $l16));
namespace\__storeI328($l8 + 1088, 0);
namespace\__storeI328($l8 + 688, 0);
namespace\__storeI328($l8 + 1008, 0);
namespace\__storeI328($l8 + 1168, 0);
namespace\__storeI328($l8 + 848, 0);
namespace\__fill($__bloodpdfEngineM, $l24, 0, 48);
namespace\__storeI32($l7 + 7, 0);
namespace\__storeI64($l7, 0);
namespace\__storeI3216($l8 + 1299, 0);
namespace\__storeI64($l8 + 1256, 4607182418800017408);
namespace\__storeI328($l8 + 1301, 0);
namespace\__storeI64($l8 + 1280, 4607182418800017408);
namespace\__storeI64($l8 + 1272, 4607182418800017408);
namespace\__storeI64($l8 + 1264, 0);
if (((($l18 & 65535) !== 65535))) { goto B145; }
namespace\__storeI32($l8 + 1289, $l20);
namespace\__storeI328($l8 + 1288, 1);
goto B144;
B145:
$l16 = $l18 & 65535;
if (((($l16 ^ \PHP_INT_MIN) < ($l23 ^ \PHP_INT_MIN)))) { goto B152; }
F1568::run(($l8 + 688) & 0xFFFFFFFF);
$t36 = namespace\__loadI32($l8 + 1304);
$t37 = namespace\__loadI64($l8 + 1312);
$t38 = namespace\__loadI64($l8 + 1320);
F2327::run($t36, $t37, $t38);
$l18 = 0;
goto B36;
B152:
$l16 = namespace\__add64($l22, ($l16 << (2 & 63)));
if (((($l16 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B31; }
$l25 = (\is_int($v64 = $l16 + 2) ? $v64 : namespace\__add64($l16, 2));
if (((($l25 ^ \PHP_INT_MIN) < ($l16 ^ \PHP_INT_MIN)))) { goto B30; }
if ((!(($l25 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B29; }
$l26 = (\is_int($v64 = $l16 + 3) ? $v64 : namespace\__add64($l16, 3));
if ((!(($l26 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B28; }
namespace\__storeF64($l8 + 1272, $l21);
$l18 = ($l9 + (($l16 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l3 = (namespace\__loadI328U($l18));
$l1 = (namespace\__loadI328U((($l9 + (($l26 & 0xFFFFFFFF))) & 0xFFFFFFFF)));
namespace\__storeI328($l8 + 1288, 1);
$t45 = namespace\__loadI328U((($l18 + 1) & 0xFFFFFFFF));
$t46 = namespace\__loadI328U((($l9 + (($l25 & 0xFFFFFFFF))) & 0xFFFFFFFF));
namespace\__storeI32($l8 + 1289, (((($l1 << (24 & 31)) & 0xFFFFFFFF) | (($l3 << (16 & 31)) & 0xFFFFFFFF)) | (($t45 << (8 & 31)) & 0xFFFFFFFF)) | $t46);
B144:
$l18 = (namespace\f257($l11, $l10, $l15));
$t48 = namespace\__loadI3216U($l2 + 772);
if (((($l18 & 65535) >= $t48))) { goto B186; }
$l3 = (namespace\__loadI3216U($l2 + 770));
if ((($l3 > 1))) { goto B186; }
$l15 = $l18 & 65535;
$l16 = (namespace\__loadI6432U($l2 + 716));
if ((namespace\__ltu64($l16, (((\is_int($v64 = $l15 + 2) ? $v64 : namespace\__add64($l15, 2))) << ((($l3) ? 2 : 1) & 63))))) { goto B186; }
$t54 = namespace\__loadI6432U($l2 + 712);
if ((namespace\__ltu64($l10, ((\is_int($v64 = $t54 + $l16) ? $v64 : namespace\__add64($t54, $l16)))))) { goto B186; }
$l1 = (namespace\__loadI32($l2 + 724));
$l19 = (namespace\__loadI32($l2 + 720));
if ((namespace\__ltu64($l10, ((\is_int($v64 = $l1 + $l19) ? $v64 : namespace\__add64($l1, $l19)))))) { goto B186; }
$l3 = (F708::run($l2, $l15));
$l27 = (F708::run($l2, (\is_int($v64 = $l15 + 1) ? $v64 : namespace\__add64($l15, 1))));
if ((($l27 > $l1))) { goto B186; }
$l15 = $l3;
$l16 = $l27;
if ((namespace\__ltu64($l16, ((\is_int($v64 = $l15 + 10) ? $v64 : namespace\__add64($l15, 10)))))) { goto B186; }
if (((namespace\__s32((namespace\__s16_32((F262::run(((($l9 + $l19) & 0xFFFFFFFF) + $l3) & 0xFFFFFFFF, (\is_int($v64 = $l16 - $l15) ? $v64 : namespace\__sub64($l16, $l15)), 0)) & 65535))) < namespace\__s32(1)))) { goto B186; }
F1867::run(($l8 + 656) & 0xFFFFFFFF, $l2, $l18, $l4, $l5, $l6);
if ((((namespace\__loadI328U($l8 + 656)) === 0))) { goto B117; }
$l16 = (namespace\__loadI64($l8 + 680));
$l18 = (namespace\__loadI32($l8 + 664));
$l15 = (namespace\__loadI64($l8 + 672));
if ((!(($l17 ^ \PHP_INT_MIN) < ($l15 ^ \PHP_INT_MIN)))) { goto B231; }
if ((($l16 === 0))) { goto B236; }
namespace\f85($l18);
B236:
F1568::run(($l8 + 688) & 0xFFFFFFFF);
$t72 = namespace\__loadI32($l8 + 1304);
$t73 = namespace\__loadI64($l8 + 1312);
$t74 = namespace\__loadI64($l8 + 1320);
F2327::run($t72, $t73, $t74);
$l18 = 0;
goto B36;
B231:
$l3 = (namespace\__loadI32($l8 + 668));
namespace\__storeI64($l8 + 1224, $l16);
namespace\__storeI32($l8 + 1212, $l3);
namespace\__storeI32($l8 + 1208, $l18);
namespace\__storeI64($l8 + 1216, $l15);
$t76 = namespace\f74(($l8 + 1304) & 0xFFFFFFFF, 616, 1125002533);
namespace\__copy($__bloodpdfEngineM, $t76, ($l8 + 688) & 0xFFFFFFFF, 616);
$l14 = (\is_int($v64 = $l14 + -1) ? $v64 : namespace\__add64($l14, -1));
$l12 = (\is_int($v64 = $l12 + 4) ? $v64 : namespace\__add64($l12, 4));
$l17 = (\is_int($v64 = $l17 - $l15) ? $v64 : namespace\__sub64($l17, $l15));
continue 1;
B186:
break;
}
namespace\__storeI328($l8 + 656, 0);
B117:
F1568::run(($l8 + 688) & 0xFFFFFFFF);
$t77 = namespace\__loadI32($l8 + 1304);
$t78 = namespace\__loadI64($l8 + 1312);
$t79 = namespace\__loadI64($l8 + 1320);
F2327::run($t77, $t78, $t79);
$l18 = 0;
goto B36;
B116:
$l14 = (namespace\__loadI64($l8 + 1320));
$l16 = (namespace\__loadI64($l8 + 1312));
$l15 = $l16;
$l11 = (namespace\__loadI32($l8 + 1304));
$l18 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l15 === 0))) { goto B37; }
namespace\__copy($__bloodpdfEngineM, ($l8 + 40) & 0xFFFFFFFF, $l18, 616);
$t84 = namespace\f74($l0, 616, 1125002533);
namespace\__copy($__bloodpdfEngineM, $t84, ($l8 + 40) & 0xFFFFFFFF, 616);
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : namespace\__add64($l15, -1));
$l18 = ($l18 + 616) & 0xFFFFFFFF;
continue 1;
}
B42:
namespace\f45(562501266, 17);
namespace\__trap();
B41:
namespace\f45(562501266, 29);
namespace\__trap();
B40:
namespace\f45(562501266, 26);
namespace\__trap();
B39:
namespace\f45(562501266, 48);
namespace\__trap();
B38:
namespace\f45(562501266, 45);
namespace\__trap();
B37:
$l15 = (namespace\__loadI64(0 + 1298840));
$l12 = $l15 & 4294967295;
namespace\__storeI64(0 + 1298840, ((($l12 === 4294967295)) ? 4294967295 : ((\is_int($v64 = $l12 + 1) ? $v64 : namespace\__add64($l12, 1)))) | ($l15 & -4294967296));
F2327::run($l11, ($l11) ? ((($l14 === 0)) ? $l16 : 0) : $l16, $l14);
namespace\__storeI6432(0 + 1298840, $l15);
$l18 = 1;
B36:
$__bloodpdfEngineG0 = ($l8 + 1328) & 0xFFFFFFFF;
$s0 = $l18;
return $s0;
B35:
namespace\f45(562501266, 70);
namespace\__trap();
B34:
namespace\f45(562501266, 77);
namespace\__trap();
B33:
namespace\f45(562501266, 116);
namespace\__trap();
B32:
namespace\f45(562501266, 126);
namespace\__trap();
B31:
namespace\f45(562501266, 151);
namespace\__trap();
B30:
namespace\f45(562501266, 165);
namespace\__trap();
B29:
namespace\f48(562501266, 163);
namespace\__trap();
B28:
namespace\f48(562501266, 176);
namespace\__trap();
}
}
