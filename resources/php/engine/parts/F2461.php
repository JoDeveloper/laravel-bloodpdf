<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2461 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l8 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
$l3 = (\is_int($v64 = $l1 + $l3) ? $v64 : namespace\__add64($l1, $l3));
if (((($l3 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B21; }
$l4 = (\is_int($v64 = $l2 + $l4) ? $v64 : namespace\__add64($l2, $l4));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B25; }
namespace\f45(516638092, 11);
namespace\__trap();
B25:
if (($addr = $l0 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l10 = ((($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l3 : $l9;
if ((!(($l1 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B19; }
if (($addr = $l0 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l11 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l9 = ((($l4 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN))) ? $l4 : $l11;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B19; }
$l12 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
if (((((int)(($l12 === 0))) === 0))) { goto B20; }
namespace\f45(516638092, 30);
namespace\__trap();
B21:
namespace\f45(516638092, 4);
namespace\__trap();
B20:
namespace\f20(($l8 + 48) & 0xFFFFFFFF, $l1, 0, $l11, 0);
namespace\f20(($l8 + 64) & 0xFFFFFFFF, $l10, 0, $l11, 0);
if (($addr = $l0 + 64) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\ord($__bloodpdfEngineM[$addr]));
$l14 = ($l5 + (($l13) ? 2744 : 2712)) & 0xFFFFFFFF;
$l15 = ($l5 + (($l13) ? 2712 : 2744)) & 0xFFFFFFFF;
$l16 = ($l5 + 2728) & 0xFFFFFFFF;
$l17 = ($l5 + 2696) & 0xFFFFFFFF;
if (($addr = $l8 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l18 = (int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0));
if (($addr = $l8 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0));
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l19 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l20 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l8 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l21 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l3 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 !== $l3))) { goto B101; }
$l4 = (\is_int($v64 = $l1 * $l12) ? $v64 : namespace\__mul64($l1, $l12));
if (($addr = $l0 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l20 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l3 = $l1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l10 === $l3))) { goto B98; }
namespace\f20(($l8 + 32) & 0xFFFFFFFF, $l3, 0, $l12, 0);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((((int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) === 0))) === 0))) { goto B91; }
if (($addr = $l8 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l22 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l21 = (\is_int($v64 = $l22 + $l2) ? $v64 : namespace\__add64($l22, $l2));
if (((($l21 ^ \PHP_INT_MIN) < ($l22 ^ \PHP_INT_MIN)))) { goto B90; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B89; }
F1159::run(($l13 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l15, $l6);
$l21 = (\is_int($v64 = $l4 + $l9) ? $v64 : namespace\__add64($l4, $l9));
if (((($l21 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B88; }
if ((!(($l21 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B87; }
F1159::run(($l13 + (namespace\__mul32((($l21 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l14, $l6);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
$l4 = (\is_int($v64 = $l4 + $l12) ? $v64 : namespace\__add64($l4, $l12));
continue 1;
}
B101:
if (($l13)) { goto B97; }
$l4 = (\is_int($v64 = $l21 + $l3) ? $v64 : namespace\__add64($l21, $l3));
if (((($l4 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B96; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B95; }
F1159::run(($l5 + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l17, $l6);
if (($l18)) { goto B94; }
$l4 = (\is_int($v64 = $l20 + $l3) ? $v64 : namespace\__add64($l20, $l3));
if (((($l4 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B93; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B92; }
F1159::run(($l5 + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF, $l16, $l6);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
B98:
if (((($l7 & 1) === 0))) { goto B19; }
$l22 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
if ((!(($l22 ^ \PHP_INT_MIN) < ($l10 ^ \PHP_INT_MIN)))) { goto B163; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l22 === $l10))) { goto B163; }
namespace\f20(($l8 + 16) & 0xFFFFFFFF, $l22, 0, $l11, 0);
$l22 = (\is_int($v64 = $l22 + 1) ? $v64 : namespace\__add64($l22, 1));
$l6 = (int)(((namespace\__loadI64($l8 + 24)) !== 0));
$l21 = (namespace\__loadI64($l8 + 16));
$l3 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l3))) { continue 2; }
if (($l6)) { goto B86; }
$l4 = (\is_int($v64 = $l21 + $l3) ? $v64 : namespace\__add64($l21, $l3));
if (((($l4 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B85; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l19 ^ \PHP_INT_MIN)))) { goto B84; }
namespace\__storeI328((((($l5 + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF) + 21) & 0xFFFFFFFF), 1);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
break;
}
B163:
$l19 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l19 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B19; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === $l10))) { goto B19; }
namespace\f20($l8, $l1, 0, $l12, 0);
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : namespace\__add64($l1, 1));
$l5 = (int)(((namespace\__loadI64($l8 + 8)) !== 0));
$l21 = (namespace\__loadI64($l8));
$l3 = $l19;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l3 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { continue 2; }
if (($l5)) { goto B83; }
$l4 = (\is_int($v64 = $l21 + $l3) ? $v64 : namespace\__add64($l21, $l3));
if (((($l4 ^ \PHP_INT_MIN) < ($l21 ^ \PHP_INT_MIN)))) { goto B82; }
if ((!(($l4 ^ \PHP_INT_MIN) < ($l20 ^ \PHP_INT_MIN)))) { goto B81; }
namespace\__storeI328((((($l13 + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 24))) & 0xFFFFFFFF) + 21) & 0xFFFFFFFF), 1);
$l3 = (\is_int($v64 = $l3 + 1) ? $v64 : namespace\__add64($l3, 1));
continue 1;
}
break;
}
B97:
namespace\f45(516638092, 59);
namespace\__trap();
B96:
namespace\f45(516638092, 58);
namespace\__trap();
B95:
namespace\f48(516638092, 55);
namespace\__trap();
B94:
namespace\f45(516638092, 71);
namespace\__trap();
B93:
namespace\f45(516638092, 70);
namespace\__trap();
B92:
namespace\f48(516638092, 67);
namespace\__trap();
B91:
namespace\f45(516638092, 87);
namespace\__trap();
B90:
namespace\f45(516638092, 86);
namespace\__trap();
B89:
namespace\f48(516638092, 83);
namespace\__trap();
B88:
namespace\f45(516638092, 97);
namespace\__trap();
B87:
namespace\f48(516638092, 94);
namespace\__trap();
B86:
namespace\f45(516638092, 127);
namespace\__trap();
B85:
namespace\f45(516638092, 126);
namespace\__trap();
B84:
namespace\f48(516638092, 121);
namespace\__trap();
B83:
namespace\f45(516638092, 153);
namespace\__trap();
B82:
namespace\f45(516638092, 152);
namespace\__trap();
B81:
namespace\f48(516638092, 147);
namespace\__trap();
B19:
$__bloodpdfEngineG0 = ($l8 + 80) & 0xFFFFFFFF;
}
}
