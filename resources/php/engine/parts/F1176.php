<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1176 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0.0;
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
$l8 = ($__bloodpdfEngineG0 - 256) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l8;
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l9 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l10 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
if ((($l10 === 0))) { goto B28; }
namespace\f73(($l8 + 136) & 0xFFFFFFFF, 0, 0, 0, 8, $l10, 0, 530885963);
namespace\__storeI64($l8 + 240, 0);
namespace\__storeI32($l8 + 236, 0);
if (($addr = $l8 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l8 + 248, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI6432($l8 + 232, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($l7 & 1)) { goto B45; }
$l11 = 0;
$l7 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l11))) { goto B44; }
if ((($l4 === $l11))) { goto B24; }
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
F984::run(($l8 + 232) & 0xFFFFFFFF, $t7);
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
continue 1;
}
B45:
$l11 = 0;
$l7 = $l3;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l11))) { goto B66; }
if ((($l4 === $l11))) { goto B27; }
if ((($l6 === $l11))) { goto B26; }
$t11 = namespace\__loadF64($l7);
$t12 = namespace\__loadF64($l5);
F984::run(($l8 + 232) & 0xFFFFFFFF, $t11 + $t12);
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l7 = ($l7 + 8) & 0xFFFFFFFF;
$l5 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
B66:
if ((($l9 === 0))) { goto B21; }
$l11 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B25; }
$l12 = (namespace\__loadF64((($l3 + (((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
goto B20;
B44:
if ((($l9 === 0))) { goto B21; }
$l11 = (\is_int($v64 = $l9 + -1) ? $v64 : namespace\__add64($l9, -1));
if ((!(($l11 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B23; }
if ((!(($l11 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B22; }
$l7 = ((($l11 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF;
$t19 = namespace\__loadF64((($l3 + $l7) & 0xFFFFFFFF));
$t20 = namespace\__loadF64((($l5 + $l7) & 0xFFFFFFFF));
$l12 = $t19 + $t20;
goto B20;
B28:
namespace\f45(265442981, 4);
namespace\__trap();
B27:
namespace\f48(265442981, 20);
namespace\__trap();
B26:
namespace\f48(265442981, 23);
namespace\__trap();
B25:
namespace\f48(265442981, 32);
namespace\__trap();
B24:
namespace\f48(265442981, 44);
namespace\__trap();
B23:
namespace\f48(265442981, 54);
namespace\__trap();
B22:
namespace\f48(265442981, 59);
namespace\__trap();
B21:
$l12 = 0.0;
B20:
F984::run(($l8 + 232) & 0xFFFFFFFF, $l12);
$l7 = 0;
$l11 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
if ((($l9 === 0))) { goto B136; }
namespace\f73(($l8 + 112) & 0xFFFFFFFF, 0, 0, 0, 24, $l9, 0, 530885963);
if (($addr = $l8 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l13 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l8 + 112) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l14 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
namespace\f73(($l8 + 88) & 0xFFFFFFFF, 0, 0, 0, 24, $l9, 0, 530885963);
if (($addr = $l8 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l15 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l8 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l16 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
B136:
namespace\f20(($l8 + 48) & 0xFFFFFFFF, $l2, 0, $l9, 0);
namespace\f20(($l8 + 64) & 0xFFFFFFFF, (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1)), 0, $l9, 0);
if (($addr = $l8 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0));
if (($addr = $l8 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l18 = namespace\__mul32((($l6 & 0xFFFFFFFF)), 24);
$l19 = ($l2 & 0xFFFFFFFF);
$l20 = ($l9 & 0xFFFFFFFF);
$l21 = namespace\__mul32((namespace\__mul32((($l19 + 1) & 0xFFFFFFFF), $l20)), 24);
if (($addr = $l8 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l22 = (int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0));
if (($addr = $l8 + 64) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l11))) { goto B178; }
if (($l17)) { goto B177; }
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!namespace\__ltu64(((\is_int($v64 = $l6 + $l11) ? $v64 : namespace\__add64($l6, $l11))), $l4))) { goto B176; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
F1895::run(($l8 + 208) & 0xFFFFFFFF, ((($l3 + $l18) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF);
$l5 = ($l14 + $l7) & 0xFFFFFFFF;
if (($addr = $l8 + 224) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l5 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 216) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l5 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 208) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l5, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($l22)) { goto B175; }
if ((!namespace\__ltu64(((\is_int($v64 = $l23 + $l11) ? $v64 : namespace\__add64($l23, $l11))), $l4))) { goto B174; }
F1895::run(($l8 + 184) & 0xFFFFFFFF, ((($l3 + $l21) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF);
$l5 = ($l15 + $l7) & 0xFFFFFFFF;
if (($addr = $l8 + 200) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l5 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 192) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l5 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 184) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l5, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
B178:
$l7 = 0;
$l11 = 0;
namespace\f73(($l8 + 24) & 0xFFFFFFFF, 0, 0, 0, 24, $l10, 0, 530885963);
namespace\f20($l8, $l2, 0, $l10, 0);
$l4 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
if (($addr = $l8 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l17 = (int)(((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0));
$l18 = namespace\__mul32((namespace\__mul32((($l20 + 1) & 0xFFFFFFFF), $l19)), 24);
if (($addr = $l8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l8 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l3 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l8 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l23 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 === $l11))) { goto B242; }
if (($l17)) { goto B173; }
if (($addr = $l1 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t49 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if ((!namespace\__ltu64(((\is_int($v64 = $l6 + $l11) ? $v64 : namespace\__add64($l6, $l11))), $t49))) { goto B172; }
if (($addr = $l1 + 24) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
F1895::run(($l8 + 160) & 0xFFFFFFFF, ((($t51 + $l18) & 0xFFFFFFFF) + $l7) & 0xFFFFFFFF);
$l5 = ($l3 + $l7) & 0xFFFFFFFF;
if (($addr = $l8 + 176) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l5 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 168) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l5 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 160) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l5, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
$l11 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l7 = ($l7 + 24) & 0xFFFFFFFF;
continue 1;
}
B242:
if (($addr = $l8 + 248) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 16, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 240) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l8 + 232) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
namespace\__storeI32($l0 + 96, 0);
namespace\__store24($l0 + 72, $l23, $l10, $l3);
namespace\__store24($l0 + 48, $l16, $l9, $l15);
namespace\__store24($l0 + 24, $l13, $l9, $l14);
$__bloodpdfEngineG0 = ($l8 + 256) & 0xFFFFFFFF;
return;
B177:
namespace\f45(265442981, 83);
namespace\__trap();
B176:
namespace\f48(265442981, 78);
namespace\__trap();
B175:
namespace\f45(265442981, 94);
namespace\__trap();
B174:
namespace\f48(265442981, 89);
namespace\__trap();
B173:
namespace\f45(265442981, 114);
namespace\__trap();
B172:
namespace\f48(265442981, 109);
namespace\__trap();
}
}
