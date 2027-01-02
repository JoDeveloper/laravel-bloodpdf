<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1532 {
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
$l27 = 0;
$l28 = 0.0;
$l29 = 0;
$l30 = 0;
$l31 = 0;
$l32 = 0.0;
$l33 = 0.0;
$l34 = 0.0;
$l35 = 0.0;
$l36 = 0;
$l37 = 0;
$l8 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l9 = 0;
namespace\__zero24($l8 + 72);
$l10 = namespace\__sub64($l2, (((int)(($l2 !== 0)))));
$l11 = $l4 - $l6;
$l12 = $l4 + $l6;
$l13 = (F2530::run($l4, $l11, $l12));
$l14 = $l5 - $l6;
$l15 = $l5 + $l6;
$l16 = (F2530::run($l5, $l14, $l15));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l10))) { goto B51; }
$l17 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
$l18 = ($l1 + (namespace\__mul32((($l17 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l19 = (namespace\__loadI328U($l18 + 35));
$l20 = (namespace\__loadF64($l18));
$l21 = ($l1 + (namespace\__mul32((($l9 & 0xFFFFFFFF)), 40))) & 0xFFFFFFFF;
$l22 = (namespace\__loadF64($l21));
$l23 = (namespace\__loadI328U($l21 + 35));
if ((($l23 === 0))) { goto B64; }
$l19 = (int)((($l19 & 255) !== 0));
goto B63;
B64:
if (($l19 & 255)) { goto B50; }
$l19 = 0;
B63:
$l24 = (namespace\__loadI32($l21 + 32));
namespace\__storeI32($l8 + 68, $l24);
$l25 = $l24 >> (16 & 31);
$l26 = $l24 >> (8 & 31);
if ((($l23 === 0))) { goto B49; }
if (($l19)) { goto B49; }
$l27 = $l24 & 16777215;
goto B48;
B51:
namespace\__zero24($l8 + 32);
namespace\f94(($l8 + 32) & 0xFFFFFFFF, 1093825, 27);
$l13 = $l7 & 1;
namespace\f94(($l8 + 32) & 0xFFFFFFFF, ($l13) ? 1050074 : 1068148, ($l13) ? 11 : 10);
namespace\f94(($l8 + 32) & 0xFFFFFFFF, 1061705, 67);
namespace\__storeI64($l8 + 24, 0);
namespace\__storeI64($l8 + 16, ($l13) ? 5 : 13);
namespace\__storeI32($l8 + 12, 0);
namespace\__storeI32($l8 + 8, ($l13) ? 1061195 : 1061187);
F1527::run(($l8 + 32) & 0xFFFFFFFF, $l11, $l12, $l14, $l15, ($l8 + 8) & 0xFFFFFFFF);
$l16 = (namespace\__loadI32($l8 + 32));
$l9 = (namespace\__loadI64($l8 + 40));
$l18 = (namespace\__loadI32($l8 + 72));
$l2 = (namespace\__loadI64($l8 + 80));
$l13 = (F409::run($l0, (($l9 === 0)) ? 1299584 : $l16, $l9, (($l2 === 0)) ? 1299584 : $l18, $l2, 1));
if ((((namespace\__loadI64($l8 + 48)) === 0))) { goto B110; }
namespace\f80($l16);
B110:
if ((((namespace\__loadI64($l8 + 88)) === 0))) { goto B116; }
namespace\f80($l18);
B116:
$__bloodpdfEngineG0 = ($l8 + 96) & 0xFFFFFFFF;
$s0 = $l13;
return $s0;
B50:
$l25 = (namespace\__loadI328U($l18 + 34));
$l24 = (namespace\__loadI328U($l18 + 32));
$l26 = (namespace\__loadI328U($l18 + 33));
namespace\__storeI32($l8 + 68, ((($l25 << (16 & 31)) & 0xFFFFFFFF) | $l24) | (($l26 << (8 & 31)) & 0xFFFFFFFF));
B49:
$l27 = (namespace\__loadI32($l18 + 32));
B48:
namespace\__storeI32($l8 + 64, $l27);
$l9 = $l17;
$l28 = $l20 - $l22;
if ((($l28 <= (1.0E-6)))) { continue 1; }
$l29 = $l27 >> (16 & 31);
$l30 = $l27 >> (8 & 31);
$l9 = namespace\__sat_u64((\ceil((($l28 * (360.0)) * (0.5)))));
$l31 = (((1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : 1;
$l32 = namespace\__u64tof($l31);
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l2 !== $l31))) { goto B150; }
$l9 = $l17;
continue 2;
B150:
$l20 = namespace\__fdiv((namespace\__u64tof($l2)), $l32);
F920::run(($l8 + 60) & 0xFFFFFFFF, ($l8 + 68) & 0xFFFFFFFF, ($l8 + 64) & 0xFFFFFFFF, $l20);
$l20 = $l3 + (($l22 + ($l28 * $l20)) * (360.0));
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l33 = namespace\__fdiv((namespace\__u64tof($l2)), $l32);
F920::run(($l8 + 56) & 0xFFFFFFFF, ($l8 + 68) & 0xFFFFFFFF, ($l8 + 64) & 0xFFFFFFFF, $l33);
$l33 = $l3 + (($l22 + ($l28 * $l33)) * (360.0));
$l18 = (namespace\__loadI328U($l8 + 63));
if (($l18)) { goto B163; }
namespace\__storeI328($l8 + 62, $l25);
namespace\__storeI328($l8 + 61, $l26);
namespace\__storeI328($l8 + 60, $l24);
$l18 = 0;
B163:
$l20 = $l20 * (0.017453292519943295);
$l33 = $l33 * (0.017453292519943295);
$l21 = (namespace\__loadI328U($l8 + 59));
if (($l21)) { goto B175; }
namespace\__storeI328($l8 + 58, $l29);
namespace\__storeI328($l8 + 57, $l30);
namespace\__storeI328($l8 + 56, $l27);
$l21 = 0;
B175:
$l34 = (F212::run($l20));
$l20 = (F211::run($l20));
$l35 = (F212::run($l33));
$l33 = (F211::run($l33));
namespace\__storeI328((namespace\f69(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), 0);
$l9 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === 0))) { goto B196; }
F2531::run(($l8 + 72) & 0xFFFFFFFF, $l13);
F2531::run(($l8 + 72) & 0xFFFFFFFF, $l16);
$l9 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
continue 1;
}
B196:
$l35 = $l4 + ($l6 * $l35);
$l33 = $l5 + ($l6 * $l33);
F2532::run(($l8 + 72) & 0xFFFFFFFF, $l4, $l5, $l35, $l33, $l11, $l12, $l14, $l15, 1);
$l34 = $l4 + ($l6 * $l34);
$l20 = $l5 + ($l6 * $l20);
F2532::run(($l8 + 72) & 0xFFFFFFFF, $l35, $l33, $l34, $l20, $l11, $l12, $l14, $l15, 1);
F2532::run(($l8 + 72) & 0xFFFFFFFF, $l34, $l20, $l4, $l5, $l11, $l12, $l14, $l15, 0);
$l19 = $l21;
$l23 = $l18;
if (($l7 & 1)) { goto B216; }
$l21 = (namespace\__loadI328U($l8 + 60));
namespace\__storeI328((namespace\f69(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l21);
$l19 = (namespace\__loadI328U($l8 + 61));
namespace\__storeI328((namespace\f69(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l19);
$l23 = (namespace\__loadI328U($l8 + 62));
namespace\__storeI328((namespace\f69(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l23);
$l36 = (namespace\__loadI328U($l8 + 56));
namespace\__storeI328((namespace\f69(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l36);
$l37 = (namespace\__loadI328U($l8 + 57));
namespace\__storeI328((namespace\f69(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l37);
$l18 = (namespace\__loadI328U($l8 + 58));
namespace\__storeI328((namespace\f69(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l18);
namespace\__storeI328((namespace\f69(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l36);
namespace\__storeI328((namespace\f69(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l37);
B216:
namespace\__storeI328((namespace\f69(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l18);
namespace\__storeI328((namespace\f69(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l21);
namespace\__storeI328((namespace\f69(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l19);
namespace\__storeI328((namespace\f69(($l8 + 72) & 0xFFFFFFFF, 1, 3447092075)), $l23);
continue 1;
}
break;
}
return $s0;
}
}
