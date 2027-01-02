<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2345 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l1 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = (namespace\__loadI64($l0 + 728));
$t1 = namespace\__loadI64($l0 + 720);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l5 = ($l0 + 712) & 0xFFFFFFFF;
$l2 = (namespace\__loadI64($l0 + 808));
$l6 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B30; }
$t4 = namespace\__loadI32($l5);
$l8 = ($l3) ? $l5 : $t4;
$l0 = ($l8 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l0)) === 60))) { goto B33; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
B33:
$l9 = (\is_int($v64 = $l2 + 3) ? $v64 : namespace\__add64($l2, 3));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B43; }
if ((((namespace\__loadI328U((($l0 + 1) & 0xFFFFFFFF))) !== 33))) { goto B43; }
if ((((namespace\__loadI328U((($l0 + 2) & 0xFFFFFFFF))) !== 45))) { goto B43; }
if ((((namespace\__loadI328U((($l8 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 45))) { goto B43; }
$l9 = (\is_int($v64 = $l2 + 6) ? $v64 : namespace\__add64($l2, 6));
$l9 = namespace\__add64((((($l9 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l9), -2);
$l2 = (\is_int($v64 = $l2 + 4) ? $v64 : namespace\__add64($l2, 4));
$l0 = ($l0 + 4) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!namespace\__ltu64(((\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2))), $l4))) { goto B63; }
if ((((namespace\__loadI328U($l0)) !== 45))) { goto B62; }
if ((((namespace\__loadI328U((($l0 + 1) & 0xFFFFFFFF))) !== 45))) { goto B62; }
if ((((namespace\__loadI328U((($l0 + 2) & 0xFFFFFFFF))) !== 62))) { goto B62; }
$l9 = $l2;
B63:
$l2 = (\is_int($v64 = $l9 + 3) ? $v64 : namespace\__add64($l9, 3));
continue 2;
B62:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B43:
$l10 = 0;
$l11 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l12 = $l11;
if ((!(($l11 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B88; }
$l10 = (int)((((namespace\__loadI328U((($l8 + (($l11 & 0xFFFFFFFF))) & 0xFFFFFFFF))) & 255) === 47));
$l12 = ($l10) ? ((\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2))) : $l11;
B88:
$l9 = ((($l12 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l12;
$l13 = ($l12 & 0xFFFFFFFF);
$l0 = ($l8 + $l13) & 0xFFFFFFFF;
$l2 = $l12;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l2))) { goto B30; }
$l14 = (namespace\__loadI328S($l0));
if (((((F2342::run($l14)) & 1) === 0))) { goto B103; }
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
B103:
break;
}
if ((($l12 === $l4))) { goto B115; }
$t28 = namespace\__loadI328S((($l8 + $l13) & 0xFFFFFFFF));
if (((($t28 >= 0x80000000 ? $t28 - 0x100000000 : $t28) <= namespace\__s32(4294967231)))) { goto B29; }
B115:
if (((($l14 >= 0x80000000 ? $l14 - 0x100000000 : $l14) <= namespace\__s32(4294967231)))) { goto B28; }
namespace\__storeI64($l1 + 120, -5764607523034234880);
namespace\__storeI32($l1 + 108, 0);
$l9 = (\is_int($v64 = $l2 - $l12) ? $v64 : namespace\__sub64($l2, $l12));
namespace\__storeI64($l1 + 112, $l9);
$l8 = ($l8 + $l13) & 0xFFFFFFFF;
namespace\__storeI32($l1 + 104, $l8);
if (((((F421::run(($l1 + 104) & 0xFFFFFFFF, 1248992)) & 1) === 0))) { goto B132; }
if ((($l10 === 0))) { goto B131; }
if ((($l6 === 0))) { goto B22; }
$l6 = ($l6 + 4294967295) & 0xFFFFFFFF;
goto B25;
B132:
if (($l6)) { goto B25; }
if ((($l10 === 0))) { goto B130; }
goto B26;
B131:
$l6 = ($l6 + 1) & 0xFFFFFFFF;
if (($l6)) { goto B25; }
namespace\f45(920717665, 194);
namespace\__trap();
B130:
namespace\__storeI64($l1 + 72, -5764607523034234880);
namespace\__storeI64($l1 + 64, $l9);
namespace\__storeI32($l1 + 60, 0);
namespace\__storeI32($l1 + 56, $l8);
if (((((F421::run(($l1 + 56) & 0xFFFFFFFF, 1249184)) & 1) === 0))) { goto B26; }
$l7 = ($l7 + 1) & 0xFFFFFFFF;
if ((($l7 === 0))) { goto B27; }
$l6 = 0;
if ((($l7 <= 511))) { goto B25; }
goto B22;
B30:
$l7 = (($l7 > 1)) ? $l7 : 1;
goto B22;
B29:
namespace\f52(920717665, 168);
namespace\__trap();
B28:
namespace\f52(920717665, 168);
namespace\__trap();
B27:
namespace\f45(920717665, 211);
namespace\__trap();
B26:
namespace\__storeI64($l1 + 96, -5764607523034234880);
namespace\__storeI64($l1 + 88, $l9);
namespace\__storeI32($l1 + 84, 0);
namespace\__storeI32($l1 + 80, $l8);
if (((F421::run(($l1 + 80) & 0xFFFFFFFF, 1248896)) & 1)) { goto B22; }
namespace\__storeI64($l1 + 48, -5764607523034234880);
namespace\__storeI64($l1 + 40, $l9);
namespace\__storeI32($l1 + 36, 0);
namespace\__storeI32($l1 + 32, $l8);
if (((F421::run(($l1 + 32) & 0xFFFFFFFF, 1248824)) & 1)) { goto B22; }
namespace\__storeI64($l1 + 24, -5764607523034234880);
namespace\__storeI64($l1 + 16, $l9);
$l6 = 0;
namespace\__storeI32($l1 + 12, 0);
namespace\__storeI32($l1 + 8, $l8);
if (((F421::run(($l1 + 8) & 0xFFFFFFFF, 1249016)) & 1)) { goto B22; }
B25:
$l9 = ((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l2;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B212; }
$l14 = (namespace\__loadI328U($l0));
$l10 = $l8 & 255;
if ((($l10 === 0))) { goto B217; }
$l8 = (($l14 === $l10)) ? 0 : $l8;
goto B209;
B217:
if ((($l14 === 34))) { goto B210; }
if ((($l14 === 39))) { goto B210; }
if ((($l14 !== 62))) { goto B211; }
$l9 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
B212:
$l2 = ((($l11 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN))) ? $l9 : $l11;
continue 2;
B211:
$l8 = 0;
goto B209;
B210:
$l8 = $l14;
B209:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
break;
}
B22:
$__bloodpdfEngineG0 = ($l1 + 128) & 0xFFFFFFFF;
return $l7;
}
}
