<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1912 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = (namespace\__loadI32($l0));
$l6 = 0;
$l7 = (namespace\__loadI64($l0 + 8));
$l8 = $l7;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN)))) { goto B24; }
$l9 = namespace\__add64((namespace\__shru64(((\is_int($v64 = $l8 - $l6) ? $v64 : namespace\__sub64($l8, $l6))), 1)), $l6);
if ((!(($l9 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B23; }
$l10 = ($l9 & 0xFFFFFFFF);
$l11 = (namespace\__loadI32((($l5 + ((($l10 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF)));
if ((($l1 >= $l11))) { goto B30; }
$l8 = $l9;
continue 1;
B30:
if ((($l1 > $l11))) { goto B19; }
if ((((namespace\__loadI64($l0 + 16)) === 0))) { goto B16; }
goto B15;
B24:
$l11 = (namespace\f69($l0, 12, 1428114609));
namespace\__storeI3216($l11 + 8, $l3);
namespace\__storeI32($l11 + 4, $l2);
namespace\__storeI32($l11, $l1);
$l11 = namespace\__mul32((($l7 & 0xFFFFFFFF)), 12);
$l5 = (namespace\__loadI32($l0));
$l9 = (namespace\__loadI64($l0 + 8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B56; }
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B22; }
$l10 = ((($l5 + $l11) & 0xFFFFFFFF) + 4294967284) & 0xFFFFFFFF;
namespace\__storeI32($l4 + 16, (namespace\__loadI32($l10 + 8)));
namespace\__storeI64($l4 + 8, (namespace\__loadI64($l10)));
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN)))) { goto B21; }
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B72; }
namespace\__store24($l4 + 24, 0, $l9, $l5);
F1913::run(($l4 + 24) & 0xFFFFFFFF, $l9, $l9, 1428114609);
$l5 = (namespace\__loadI32($l4 + 24));
$l9 = (namespace\__loadI64($l4 + 32));
namespace\__store24($l0, (namespace\__loadI64($l4 + 40)), $l9, $l5);
B72:
$l10 = ($l5 + $l11) & 0xFFFFFFFF;
namespace\__storeI32($l10 + 8, (namespace\__loadI32($l4 + 16)));
namespace\__storeI64($l10, (namespace\__loadI64($l4 + 8)));
$l7 = (\is_int($v64 = $l7 + -1) ? $v64 : namespace\__add64($l7, -1));
$l11 = ($l11 + 4294967284) & 0xFFFFFFFF;
continue 1;
}
B56:
$l7 = (namespace\__loadI64($l0 + 8));
if ((!(($l6 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN)))) { goto B20; }
$l11 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B107; }
namespace\__store24($l4 + 24, 0, $l7, $l11);
F1913::run(($l4 + 24) & 0xFFFFFFFF, $l7, $l7, 1428114609);
$l11 = (namespace\__loadI32($l4 + 24));
$l7 = (namespace\__loadI64($l4 + 32));
namespace\__store24($l0, (namespace\__loadI64($l4 + 40)), $l7, $l11);
B107:
$l11 = ($l11 + (namespace\__mul32((($l6 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
goto B14;
B23:
namespace\f48(714057304, 20);
namespace\__trap();
B22:
namespace\f48(714057304, 78);
namespace\__trap();
B21:
namespace\f48(714057304, 74);
namespace\__trap();
B20:
namespace\f48(714057304, 91);
namespace\__trap();
B19:
$l6 = (\is_int($v64 = $l9 + 1) ? $v64 : namespace\__add64($l9, 1));
continue 1;
}
B16:
namespace\__store24($l4 + 24, 0, $l7, $l5);
F1913::run(($l4 + 24) & 0xFFFFFFFF, $l7, $l7, 1428114609);
$l5 = (namespace\__loadI32($l4 + 24));
$l6 = (namespace\__loadI64($l4 + 32));
namespace\__store24($l0, (namespace\__loadI64($l4 + 40)), $l6, $l5);
B15:
$l11 = ($l5 + ((($l10 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF;
B14:
namespace\__storeI32($l11, $l1);
namespace\__storeI3216($l11 + 8, $l3);
namespace\__storeI32($l11 + 4, $l2);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
