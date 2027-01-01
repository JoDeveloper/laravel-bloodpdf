<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F3 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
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
$l2 = 0;
if ((($l1 > 1073741824))) { goto B22; }
if ((((namespace\__popcnt($l1)) !== 1))) { goto B22; }
$l3 = (($l0 > 1)) ? $l0 : 1;
if ((($l0 > 488))) { goto B29; }
if ((($l1 > 16))) { goto B29; }
$l1 = ($l3 + 23) & 0xFFFFFFFF;
$l3 = $l1 & 1008;
$l2 = $l1 >> (4 & 31);
$l0 = ($l2 << (2 & 31)) & 0xFFFFFFFF;
if (($addr = $l0 + 1293452) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l1 === 0))) { goto B36; }
if (($addr = $l1 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = ($l0 + 1293452) & 0xFFFFFFFF;
$l0 = $t6;
namespace\__storeI32($t7, $l0);
if ((($l0 === 0))) { goto B50; }
namespace\__storeI32($l0 + 4, 0);
goto B49;
B50:
F4::run($l2);
B49:
$l2 = ($l1 + 8) & 0xFFFFFFFF;
namespace\__storeI32($l1 + 4, 1110589772);
namespace\__storeI32($l1, $l3 | 3);
$l1 = ($l1 + $l3) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l1, (\unpack('V', $__bloodpdfEngineM, $addr)[1]) | 2);
goto B22;
B36:
$l4 = ($l2 + 1) & 0xFFFFFFFF;
$l5 = 15;
goto B28;
B29:
$l0 = (($l1 > 16)) ? $l1 : 16;
$l1 = ($l3 + $l0) & 0xFFFFFFFF;
if ((($l1 < $l3))) { goto B22; }
if (((($l1 >= 0x80000000 ? $l1 - 0x100000000 : $l1) < namespace\__s32(0)))) { goto B22; }
$l5 = (\is_int($v64 = $l0 + -1) ? $v64 : namespace\__add64($l0, -1));
$l3 = (($l3 + 23) & 0xFFFFFFFF) & 4294967280;
$l4 = (F5::run($l3));
B28:
$l6 = (\is_int($v64 = $l5 + 8) ? $v64 : namespace\__add64($l5, 8));
$l1 = (namespace\__loadI32(0 + 1293448));
$l7 = (namespace\__loadI32(0 + 1293444));
$l8 = (namespace\__add64(((((1299408 > 16)) ? 1299408 : 16)), 23)) & 8589934576;
$l9 = ((($l8 & 0xFFFFFFFF)) + 4294967288) & 0xFFFFFFFF;
$l0 = ($l7) ? $l7 : $l9;
$l10 = ($l1) ? $l1 : $l0;
$l11 = $l5 ^ -1;
$l12 = ((\is_int($v64 = $l6 + $l10) ? $v64 : namespace\__add64($l6, $l10))) & $l11;
$l13 = (($l3 + 4294967288) & 0xFFFFFFFF);
$l14 = (\is_int($v64 = $l12 + $l13) ? $v64 : namespace\__add64($l12, $l13));
$l15 = ((int)(($l7 === 0))) & ((int)(((4294967280 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN))));
$l16 = $l0;
$l17 = (namespace\__loadI32(0 + 1295152));
$l18 = 8;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l0 = $l4;
$l19 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l0 > 399))) { goto B108; }
$l2 = $l0 >> (4 & 31);
$l1 = (namespace\__loadI32((($l2 << (2 & 31)) & 0xFFFFFFFF) + 1295052)) & ((4294967295 << (($l0 & 15) & 31)) & 0xFFFFFFFF);
if ((($l1 === 0))) { goto B111; }
$l20 = (namespace\__ctz32($l1)) | ($l0 & 496);
goto B107;
B111:
$l1 = $l17 & ((4294967294 << ($l2 & 31)) & 0xFFFFFFFF);
if ((($l1 === 0))) { goto B108; }
$l1 = namespace\__ctz32($l1);
$l20 = (namespace\__ctz32((namespace\__loadI32((($l1 << (2 & 31)) & 0xFFFFFFFF) + 1295052)))) | (($l1 << (4 & 31)) & 0xFFFFFFFF);
goto B107;
B108:
$l2 = 0;
if (($l15 & 1)) { goto B22; }
if ((!(($l16 ^ \PHP_INT_MIN) < ($l14 ^ \PHP_INT_MIN)))) { goto B132; }
if (((((F6::run($l14)) & 1) === 0))) { goto B131; }
$l16 = $l14;
B132:
if (($l7)) { goto B140; }
namespace\__storeI32(0 + 1293440, $l9);
B140:
$l0 = ($l16 & 0xFFFFFFFF);
namespace\__storeI32(0 + 1293444, $l0);
namespace\__storeI32(0 + 1293448, 0);
goto B100;
B131:
$l15 = 1;
$l18 = 4294967295;
if (((($l19 & 1) === 0))) { goto B22; }
continue 2;
B107:
$l1 = ((($l20 << (2 & 31)) & 0xFFFFFFFF) + 1293452) & 0xFFFFFFFF;
$l0 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l1 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if ((($l0 >= $l18))) { goto B159; }
if ((($l1 === 0))) { goto B159; }
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]) & 4294967280;
if ((($l2 < $l3))) { goto B169; }
$l5 = $l1;
$l8 = ((\is_int($v64 = $l6 + $l5) ? $v64 : namespace\__add64($l6, $l5))) & $l11;
if ((!namespace\__ltu64(((\is_int($v64 = $l2 + $l5) ? $v64 : namespace\__add64($l2, $l5))), ((\is_int($v64 = $l8 + $l13) ? $v64 : namespace\__add64($l8, $l13)))))) { goto B158; }
B169:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 8) & 0xFFFFFFFF;
continue 1;
}
B159:
$l0 = ($l20 + 1) & 0xFFFFFFFF;
$l19 = $l19 | ((int)(($l1 !== 0)));
continue 1;
B158:
break;
}
break;
}
F7::run($l1, $l2);
$l0 = ($l2 + $l1) & 0xFFFFFFFF;
$l10 = $l1;
$l12 = $l8;
B100:
$l18 = ($l12 & 0xFFFFFFFF);
$l1 = ($l18 + 4294967288) & 0xFFFFFFFF;
namespace\__storeI32($l1 + 4, 1110589772);
$l20 = (int)(($l1 === $l10));
namespace\__storeI32($l1, (($l20) ? 3 : 1) | $l3);
$l2 = ($l1 + $l3) & 0xFFFFFFFF;
if (($l20)) { goto B204; }
F8::run($l10, ($l1 - $l10) & 0xFFFFFFFF);
B204:
if ((($l0 === $l2))) { goto B209; }
F8::run($l2, ($l0 - $l2) & 0xFFFFFFFF);
$s0 = $l18;
return $s0;
B209:
$t35 = namespace\__loadI32(0 + 1293444);
if ((($l0 !== $t35))) { goto B216; }
namespace\__storeI32(0 + 1293448, 0);
$s0 = $l18;
return $s0;
B216:
namespace\__storeI32($l0, (namespace\__loadI32($l0)) | 2);
$s0 = $l18;
return $s0;
B22:
return $l2;
}
}
