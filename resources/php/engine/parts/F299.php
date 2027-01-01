<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F299 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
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
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
namespace\f65($l3, $l2);
$l4 = (namespace\__loadI64($l3 + 16));
namespace\__storeI64($l3 + 40, $l4);
$l5 = (namespace\__loadI64($l3 + 8));
namespace\__storeI64($l3 + 32, $l5);
namespace\__storeI32($l3 + 28, (namespace\__loadI32($l3 + 4)));
$l2 = (namespace\__loadI32($l3));
namespace\__storeI32($l3 + 24, $l2);
$l6 = ((($l4 >> 56) & 255)) & 31;
if (((((namespace\f66(($l3 + 24) & 0xFFFFFFFF, 1233424)) & 1) === 0))) { goto B32; }
$l5 = (($l4 < -6917529027641081856)) ? $l6 : $l5;
if ((!((10 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B30; }
if ((($l5 === 11))) { goto B39; }
$t8 = namespace\__loadI328S(((((($l4 < -6917529027641081856)) ? (($l3 + 24) & 0xFFFFFFFF) : $l2) + 11) & 0xFFFFFFFF));
if (((($t8 >= 0x80000000 ? $t8 - 0x100000000 : $t8) <= namespace\__s32(4294967231)))) { goto B29; }
B39:
$l6 = (\is_int($v64 = $l5 + -11) ? $v64 : namespace\__add64($l5, -11));
$l7 = (((($l4 < -6917529027641081856)) ? (($l3 + 24) & 0xFFFFFFFF) : $l2) + 11) & 0xFFFFFFFF;
goto B31;
B32:
$l8 = (int)(($l4 < -6917529027641081856));
$l6 = ($l8) ? $l6 : $l5;
$l7 = ($l8) ? (($l3 + 24) & 0xFFFFFFFF) : $l2;
B31:
$l9 = ($l0 + 8) & 0xFFFFFFFF;
$l10 = ($l6 & 0xFFFFFFFF);
$l8 = 0;
$l11 = (namespace\__loadI64($l1 + 32));
$l5 = $l11;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 !== 0))) { goto B64; }
$l5 = (\is_int($v64 = $l11 + 1) ? $v64 : namespace\__add64($l11, 1));
$l2 = 4294967248;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
if ((($l5 === 0))) { goto B60; }
$t13 = namespace\__loadI32($l1 + 24);
$l2 = ($l2 + 48) & 0xFFFFFFFF;
$l8 = ($t13 + $l2) & 0xFFFFFFFF;
if (((((F2312::run($l8, $l7, $l6)) & 1) === 0))) { continue 1; }
break;
}
if ((((namespace\__loadI64($l3 + 40)) < 1))) { goto B82; }
namespace\f64(($l3 + 24) & 0xFFFFFFFF);
B82:
namespace\__storeI64($l9 + 16, (namespace\__loadI64((($l8 + 40) & 0xFFFFFFFF))));
namespace\__storeI64($l9 + 8, (namespace\__loadI64((($l8 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l9, (namespace\__loadI64((($l8 + 24) & 0xFFFFFFFF))));
$l2 = 1;
$l5 = (namespace\__loadI64($l0 + 24));
if ((($l5 > 0))) { goto B61; }
if ((($l5 === -5764607523034234880))) { goto B61; }
goto B28;
B64:
$l2 = ((namespace\__loadI32($l1 + 24)) + $l8) & 0xFFFFFFFF;
$l12 = (namespace\__loadI64((($l2 + 16) & 0xFFFFFFFF)));
$t26 = namespace\__loadI64((($l2 + 8) & 0xFFFFFFFF));
$l13 = (int)(($l12 < -6917529027641081856));
if ((((($l13) ? (((($l12 >> 56) & 255)) & 31) : $t26) !== $l6))) { goto B104; }
if ((($l6 === 0))) { goto B103; }
$t29 = namespace\__loadI32($l2);
if ((((namespace\f21(($l13) ? $l2 : $t29, $l7, $l10)) === 0))) { goto B103; }
B104:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l8 = ($l8 + 48) & 0xFFFFFFFF;
continue 1;
B103:
break;
}
if ((($l4 < 1))) { goto B126; }
namespace\f64(($l3 + 24) & 0xFFFFFFFF);
B126:
namespace\__storeI64($l9 + 16, (namespace\__loadI64((($l2 + 40) & 0xFFFFFFFF))));
namespace\__storeI64($l9 + 8, (namespace\__loadI64((($l2 + 32) & 0xFFFFFFFF))));
namespace\__storeI64($l9, (namespace\__loadI64((($l2 + 24) & 0xFFFFFFFF))));
$l2 = 1;
$l5 = (namespace\__loadI64($l0 + 24));
if ((($l5 > 0))) { goto B61; }
if ((($l5 !== -5764607523034234880))) { goto B28; }
B61:
namespace\f73($l9);
goto B28;
B60:
$l2 = 0;
if ((((namespace\__loadI64($l3 + 40)) < 1))) { goto B28; }
namespace\f64(($l3 + 24) & 0xFFFFFFFF);
goto B28;
B30:
namespace\f48(1689009211, 10);
namespace\__trap();
B29:
namespace\f52(1689009211, 10);
namespace\__trap();
B28:
namespace\__storeI328($l0, $l2);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
}
}
