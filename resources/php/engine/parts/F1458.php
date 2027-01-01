<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1458 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l10 = 0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0;
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l19 = 0;
$l20 = 0.0;
$l21 = 0;
$l22 = 0.0;
$l23 = 0;
$l24 = 0;
$l25 = 0;
$l26 = 0;
$l27 = 0.0;
$l28 = 0;
$l29 = 0;
$l30 = 0;
$l31 = 0.0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0;
$l36 = 0;
$l37 = 0;
$l8 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
namespace\__zero24($l8 + 72);
$l10 = namespace\__sub64($l2, (((int)(($l2 !== 0)))));
$l11 = $l4 - $l6;
$l12 = $l4 + $l6;
$l13 = (F2418::run($l4, $l11, $l12));
$l14 = $l5 - $l6;
$l15 = $l5 + $l6;
$l16 = (F2418::run($l5, $l14, $l15));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l10))) { goto B46; }
$l17 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l18 = ($l1 + (namespace\__mul32((($l17 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l19 = (namespace\__loadI328U($l18 + 35));
$l20 = (namespace\__loadF64($l18));
$l21 = ($l1 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l22 = (namespace\__loadF64($l21));
if (((namespace\__loadI328U($l21 + 35)))) { goto B63; }
if (($l19 & 255)) { goto B67; }
$l23 = (namespace\__loadI32($l21 + 32));
namespace\__storeI32($l8 + 68, $l23);
$l24 = $l23 >> (16 & 31);
$l25 = $l23 >> (8 & 31);
goto B62;
B67:
$l24 = (namespace\__loadI328U($l18 + 34));
$l23 = (namespace\__loadI328U($l18 + 32));
$l25 = (namespace\__loadI328U($l18 + 33));
namespace\__storeI32($l8 + 68, ((($l24 << (16 & 31)) & 0xFFFFFFFF) | $l23) | (($l25 << (8 & 31)) & 0xFFFFFFFF));
goto B62;
B63:
$l23 = (namespace\__loadI32($l21 + 32));
namespace\__storeI32($l8 + 68, $l23);
$l24 = $l23 >> (16 & 31);
$l25 = $l23 >> (8 & 31);
if (((($l19 & 255) === 0))) { goto B61; }
B62:
$l26 = (namespace\__loadI32($l18 + 32));
goto B60;
B61:
$l26 = $l23 & 16777215;
B60:
namespace\__storeI32($l8 + 64, $l26);
$l9 = $l17;
$l27 = $l20 - $l22;
if ((($l27 <= (1.0E-6)))) { continue 1; }
$l28 = $l26 >> (16 & 31);
$l29 = $l26 >> (8 & 31);
$l9 = namespace\__sat_u64((\ceil((($l27 * (360.0)) * (0.5)))));
$l30 = (((1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : 1;
$l31 = namespace\__u64tof($l30);
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== $l30))) { goto B113; }
$l9 = $l17;
continue 2;
B113:
$l20 = namespace\__fdiv((namespace\__u64tof($l2)), $l31);
F884::run(($l8 + 60) & 0xFFFFFFFF, ($l8 + 68) & 0xFFFFFFFF, ($l8 + 64) & 0xFFFFFFFF, $l20);
$l20 = $l3 + (($l22 + ($l27 * $l20)) * (360.0));
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l32 = namespace\__fdiv((namespace\__u64tof($l2)), $l31);
F884::run(($l8 + 56) & 0xFFFFFFFF, ($l8 + 68) & 0xFFFFFFFF, ($l8 + 64) & 0xFFFFFFFF, $l32);
$l32 = $l3 + (($l22 + ($l27 * $l32)) * (360.0));
$l18 = (namespace\__loadI328U($l8 + 63));
if (($l18)) { goto B126; }
namespace\__storeI328($l8 + 62, $l24);
namespace\__storeI328($l8 + 61, $l25);
namespace\__storeI328($l8 + 60, $l23);
$l18 = 0;
B126:
$l20 = $l20 * (0.017453292519943295);
$l32 = $l32 * (0.017453292519943295);
$l21 = (namespace\__loadI328U($l8 + 59));
if (($l21)) { goto B138; }
namespace\__storeI328($l8 + 58, $l28);
namespace\__storeI328($l8 + 57, $l29);
namespace\__storeI328($l8 + 56, $l26);
$l21 = 0;
B138:
$l33 = (F219::run($l20));
$l20 = (F218::run($l20));
$l34 = (F219::run($l32));
$l32 = (F218::run($l32));
namespace\__storeI328((namespace\f74(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), 0);
$l9 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B159; }
F2419::run(($l8 + 72) & 0xFFFFFFFF, $l13);
F2419::run(($l8 + 72) & 0xFFFFFFFF, $l16);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
continue 1;
}
B159:
$l34 = $l4 + ($l6 * $l34);
$l32 = $l5 + ($l6 * $l32);
F2420::run(($l8 + 72) & 0xFFFFFFFF, $l4, $l5, $l34, $l32, $l11, $l12, $l14, $l15, 1);
$l33 = $l4 + ($l6 * $l33);
$l20 = $l5 + ($l6 * $l20);
F2420::run(($l8 + 72) & 0xFFFFFFFF, $l34, $l32, $l33, $l20, $l11, $l12, $l14, $l15, 1);
F2420::run(($l8 + 72) & 0xFFFFFFFF, $l33, $l20, $l4, $l5, $l11, $l12, $l14, $l15, 0);
$l19 = $l21;
$l35 = $l18;
if (($l7 & 1)) { goto B179; }
$l21 = (namespace\__loadI328U($l8 + 60));
namespace\__storeI328((namespace\f74(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l21);
$l19 = (namespace\__loadI328U($l8 + 61));
namespace\__storeI328((namespace\f74(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l19);
$l35 = (namespace\__loadI328U($l8 + 62));
namespace\__storeI328((namespace\f74(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l35);
$l36 = (namespace\__loadI328U($l8 + 56));
namespace\__storeI328((namespace\f74(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l36);
$l37 = (namespace\__loadI328U($l8 + 57));
namespace\__storeI328((namespace\f74(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l37);
$l18 = (namespace\__loadI328U($l8 + 58));
namespace\__storeI328((namespace\f74(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l18);
namespace\__storeI328((namespace\f74(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l36);
namespace\__storeI328((namespace\f74(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l37);
B179:
namespace\__storeI328((namespace\f74(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l18);
namespace\__storeI328((namespace\f74(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l21);
namespace\__storeI328((namespace\f74(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l19);
namespace\__storeI328((namespace\f74(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l35);
continue 1;
}
break;
}
B46:
namespace\__zero24($l8 + 32);
namespace\f98(($l8 + 32) & 0xFFFFFFFF, 1092884, 27);
$l13 = $l7 & 1;
namespace\f98(($l8 + 32) & 0xFFFFFFFF, ($l13) ? 1050065 : 1067334, ($l13) ? 11 : 10);
namespace\f98(($l8 + 32) & 0xFFFFFFFF, 1060901, 67);
namespace\__storeI64($l8 + 24, 0);
namespace\__storeI64($l8 + 16, ($l13) ? 5 : 13);
namespace\__storeI32($l8 + 12, 0);
namespace\__storeI32($l8 + 8, ($l13) ? 1060391 : 1060383);
F1448::run(($l8 + 32) & 0xFFFFFFFF, $l11, $l12, $l14, $l15, ($l8 + 8) & 0xFFFFFFFF);
$l16 = (namespace\__loadI32($l8 + 32));
$l9 = (namespace\__loadI64($l8 + 40));
$l18 = (namespace\__loadI32($l8 + 72));
$l2 = (namespace\__loadI64($l8 + 80));
$l13 = (F1124::run($l0, (($l9 === 0)) ? 1298688 : $l16, $l9, (($l2 === 0)) ? 1298688 : $l18, $l2, 1));
if ((((namespace\__loadI64($l8 + 48)) === 0))) { goto B246; }
namespace\f85($l16);
B246:
if ((((namespace\__loadI64($l8 + 88)) === 0))) { goto B252; }
namespace\f85($l18);
B252:
$__bloodpdfEngineG0 = ($l8 + 96) & 0xFFFFFFFF;
return $l13;
}
}
