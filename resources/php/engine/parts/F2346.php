<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2346 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l1 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l1;
$l2 = (namespace\__loadI64($l0 + 728));
$t1 = namespace\__loadI64($l0 + 720);
$l3 = (int)(($l2 < -6917529027641081856));
$l4 = ($l3) ? (((($l2 >> 56) & 255)) & 31) : $t1;
$l5 = ($l0 + 712) & 0xFFFFFFFF;
$l2 = (namespace\__loadI64($l0 + 808));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B21; }
$l6 = 0;
goto B18;
B21:
$t4 = namespace\__loadI32($l5);
$l7 = ($l3) ? $l5 : $t4;
$l8 = ($l7 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l0 = (namespace\__loadI328U($l8));
if ((($l0 > 32))) { goto B27; }
if (((((((namespace\__shru64(4294981120, $l0)) & 0xFFFFFFFF)) & 1) === 0))) { goto B27; }
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
B27:
$l6 = 1;
if ((($l0 !== 60))) { goto B18; }
$l9 = (\is_int($v64 = $l2 + 3) ? $v64 : namespace\__add64($l2, 3));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B43; }
if ((((namespace\__loadI328U((($l8 + 1) & 0xFFFFFFFF))) !== 33))) { goto B43; }
if ((((namespace\__loadI328U((($l8 + 2) & 0xFFFFFFFF))) !== 45))) { goto B43; }
if ((((namespace\__loadI328U((($l7 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 45))) { goto B43; }
$l9 = (\is_int($v64 = $l2 + 6) ? $v64 : namespace\__add64($l2, 6));
$l9 = namespace\__add64((((($l9 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l9), -2);
$l2 = (\is_int($v64 = $l2 + 4) ? $v64 : namespace\__add64($l2, 4));
$l0 = ($l8 + 4) & 0xFFFFFFFF;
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
$l9 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
if ((!(($l9 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B18; }
if ((((namespace\__loadI328U((($l7 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF))) !== 47))) { goto B18; }
$l0 = ($l8 + 2) & 0xFFFFFFFF;
$l9 = (\is_int($v64 = $l2 + 2) ? $v64 : namespace\__add64($l2, 2));
$l2 = $l9;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l4 !== $l2))) { goto B97; }
$l2 = $l4;
goto B94;
B97:
if (((((F2342::run((namespace\__loadI328U($l0)))) & 1) === 0))) { goto B94; }
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B94:
if ((($l9 === $l4))) { goto B112; }
$t31 = namespace\__loadI328S((($l7 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t31 >= 0x80000000 ? $t31 - 0x100000000 : $t31) > namespace\__s32(4294967231)))) { goto B112; }
namespace\f52(256496657, 160);
namespace\__trap();
B112:
if ((($l2 === $l4))) { goto B122; }
$t34 = namespace\__loadI328S((($l7 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF));
if (((($t34 >= 0x80000000 ? $t34 - 0x100000000 : $t34) <= namespace\__s32(4294967231)))) { goto B121; }
B122:
namespace\__storeI64($l1 + 40, -5764607523034234880);
$l6 = 0;
namespace\__storeI32($l1 + 28, 0);
$l10 = (\is_int($v64 = $l2 - $l9) ? $v64 : namespace\__sub64($l2, $l9));
namespace\__storeI64($l1 + 32, $l10);
$l0 = ($l7 + (($l9 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI32($l1 + 24, $l0);
if (((F421::run(($l1 + 24) & 0xFFFFFFFF, 1249208)) & 1)) { goto B18; }
namespace\__storeI64($l1 + 16, -5764607523034234880);
namespace\__storeI64($l1 + 8, $l10);
$l6 = 0;
namespace\__storeI32($l1 + 4, 0);
namespace\__storeI32($l1, $l0);
if (((F421::run($l1, 1248968)) & 1)) { goto B18; }
$l9 = ((($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : $l2;
$l0 = ($l7 + (($l2 & 0xFFFFFFFF))) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l9 === $l2))) { goto B152; }
if ((((namespace\__loadI328U($l0)) !== 62))) { goto B151; }
$l9 = $l2;
B152:
$l2 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 2;
B151:
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
continue 1;
}
B121:
break;
}
namespace\f52(256496657, 160);
namespace\__trap();
B18:
$__bloodpdfEngineG0 = ($l1 + 48) & 0xFFFFFFFF;
return $l6;
}
}
