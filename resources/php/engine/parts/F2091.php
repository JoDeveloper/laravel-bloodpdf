<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2091 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 96) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = (namespace\__loadI64($l1 + 16));
$t1 = namespace\__loadI64($l1 + 8);
$l5 = (int)(($l4 < -6917529027641081856));
$l6 = ($l5) ? (((($l4 >> 56) & 255)) & 31) : $t1;
$l7 = (namespace\__loadI64($l2));
$l8 = ((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l7;
$t3 = namespace\__loadI32($l1);
$l9 = ($l5) ? $l1 : $t3;
$l10 = ($l7 & 0xFFFFFFFF);
$l5 = ($l9 + $l10) & 0xFFFFFFFF;
$l4 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l8 === $l4))) { goto B23; }
$l11 = (namespace\__loadI328U($l5));
if ((($l11 === 92))) { goto B22; }
if (((F2101::run($l11)) & 1)) { goto B32; }
namespace\f67(($l3 + 48) & 0xFFFFFFFF, $l1, $l7, $l4);
$l4 = (namespace\__loadI64($l3 + 64));
$l6 = (namespace\__loadI64($l3 + 56));
$l5 = (namespace\__loadI32($l3 + 52));
$l2 = (namespace\__loadI32($l3 + 48));
goto B21;
B32:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
namespace\__storeI64($l2, $l4);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B23:
namespace\f67($l3, $l1, $l7, $l8);
$l4 = (namespace\__loadI64($l3 + 16));
$l6 = (namespace\__loadI64($l3 + 8));
$l5 = (namespace\__loadI32($l3 + 4));
$l2 = (namespace\__loadI32($l3));
goto B21;
B22:
namespace\f97(($l3 + 72) & 0xFFFFFFFF, (\is_int($v64 = $l6 - $l7) ? $v64 : namespace\__sub64($l6, $l7)));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B67; }
$l11 = ($l9 + $l10) & 0xFFFFFFFF;
$t18 = namespace\__loadI328S($l11);
if (((($t18 >= 0x80000000 ? $t18 - 0x100000000 : $t18) <= namespace\__s32(4294967231)))) { goto B65; }
$t20 = namespace\__loadI328S($l5);
if (((($t20 >= 0x80000000 ? $t20 - 0x100000000 : $t20) <= namespace\__s32(4294967231)))) { goto B66; }
namespace\f98(($l3 + 72) & 0xFFFFFFFF, $l11, (\is_int($v64 = $l4 - $l7) ? $v64 : namespace\__sub64($l4, $l7)));
B67:
$l12 = ($l9 + 2) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B84; }
$l13 = ($l4 & 0xFFFFFFFF);
$l1 = ($l9 + $l13) & 0xFFFFFFFF;
$l5 = (namespace\__loadI328U($l1));
if ((($l5 !== 92))) { goto B87; }
$l8 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
if (((($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B94; }
F1033::run(($l3 + 72) & 0xFFFFFFFF, 65533);
namespace\__storeI64($l2, $l8);
goto B84;
B94:
$l5 = (namespace\__loadI328U((($l1 + 1) & 0xFFFFFFFF)));
if ((($l5 > 13))) { goto B102; }
if ((((1 << ($l5 & 31)) & 0xFFFFFFFF) & 13312)) { goto B84; }
B102:
$l8 = (F2102::run($l5));
if (((($l8 & 255) === 1))) { goto B82; }
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
$l11 = ($l12 + $l13) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
namespace\f99(($l3 + 72) & 0xFFFFFFFF, $l5);
namespace\__storeI64($l2, $l4);
if ((($l6 !== $l4))) { goto B120; }
$l4 = $l6;
continue 2;
B120:
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l5 = (namespace\__loadI328S($l11));
$l11 = ($l11 + 1) & 0xFFFFFFFF;
if (((($l5 >= 0x80000000 ? $l5 - 0x100000000 : $l5) < namespace\__s32(4294967232)))) { continue 1; }
break;
}
$l4 = (\is_int($v64 = $l4 + -1) ? $v64 : namespace\__add64($l4, -1));
continue 1;
B87:
if (((F2101::run($l5)) & 1)) { goto B83; }
B84:
F265::run(($l3 + 24) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 40));
$l6 = (namespace\__loadI64($l3 + 32));
$l5 = (namespace\__loadI32($l3 + 28));
$l2 = (namespace\__loadI32($l3 + 24));
goto B21;
B83:
namespace\f99(($l3 + 72) & 0xFFFFFFFF, $l5);
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
namespace\__storeI64($l2, $l4);
continue 1;
B82:
$l4 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
namespace\__storeI64($l2, $l4);
$l11 = (($l8 & 0xFFFFFFFF)) >> (8 & 31);
$l5 = 2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = (int)(!(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)));
if (($l10)) { goto B163; }
if ((((($l5 + 4294967295) & 0xFFFFFFFF) > 5))) { goto B163; }
$l8 = (F2102::run((namespace\__loadI328U((($l1 + $l5) & 0xFFFFFFFF)))));
if (((($l8 & 255) !== 1))) { goto B162; }
$l4 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
namespace\__storeI64($l2, $l4);
$l11 = ((($l8 & 0xFFFFFFFF)) >> (8 & 31)) | (($l11 << (4 & 31)) & 0xFFFFFFFF);
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
B163:
if (($l10)) { goto B161; }
B162:
$l8 = (\is_int($v64 = $l4 + 1) ? $v64 : namespace\__add64($l4, 1));
$l1 = ($l9 + (($l13 + $l5) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l5 = (namespace\__loadI328U($l1));
if ((($l5 !== 13))) { goto B188; }
if ((!(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B188; }
if ((((namespace\__loadI328U((($l1 + 1) & 0xFFFFFFFF))) !== 10))) { goto B188; }
$l8 = (\is_int($v64 = $l4 + 2) ? $v64 : namespace\__add64($l4, 2));
goto B187;
B188:
if ((($l5 > 32))) { goto B161; }
if (((((((namespace\__shru64(4294981120, $l5)) & 0xFFFFFFFF)) & 1) === 0))) { goto B161; }
B187:
namespace\__storeI64($l2, $l8);
$l4 = $l8;
B161:
if ((((($l11 + 4293853184) & 0xFFFFFFFF) < 4293853185))) { goto B210; }
if (((($l11 & 2095104) === 55296))) { goto B210; }
F1033::run(($l3 + 72) & 0xFFFFFFFF, $l11);
continue 1;
B210:
F1033::run(($l3 + 72) & 0xFFFFFFFF, 65533);
continue 1;
}
B66:
namespace\f52(279252307, 62);
namespace\__trap();
B65:
namespace\f52(279252307, 62);
namespace\__trap();
B21:
namespace\__storeI32($l0, $l2);
namespace\__storeI32($l0 + 4, $l5);
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0 + 16, $l4);
$__bloodpdfEngineG0 = ($l3 + 96) & 0xFFFFFFFF;
}
}
