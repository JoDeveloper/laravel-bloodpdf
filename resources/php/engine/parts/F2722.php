<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2722 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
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
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((((15 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN)))) { goto B21; }
if ((((namespace\__loadI64($l0 + 16)) === 0))) { goto B24; }
namespace\f85((namespace\__loadI6432U($l0)));
B24:
namespace\__zero24($l0);
$l4 = ($l0 + 24) & 0xFFFFFFFF;
if ((((namespace\__loadI64($l0 + 40)) === 0))) { goto B35; }
namespace\f85((namespace\__loadI6432U($l4)));
B35:
namespace\__storeI64($l4, 0);
namespace\__storeI64($l0 + 72, 0);
namespace\__storeI64($l4 + 8, 0);
namespace\__storeI64($l4 + 16, 0);
goto B20;
B21:
$l5 = $l1 & -16;
if ((!(($l2 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B48; }
$l6 = (namespace\__loadI64($l0 + 56));
if (((($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B48; }
$l7 = (namespace\__loadI64($l0 + 8));
$l8 = ((($l1 >> 3) & 2305843009213693951)) & 2305843009213693950;
if ((($l7 === $l8))) { goto B56; }
$l4 = ((F292::run($l8, 8, 1194070857)) & 0xFFFFFFFF);
$l9 = (($l1 & 0xFFFFFFFF)) & 4294967280;
if ((($l9 === 0))) { goto B64; }
namespace\__fill($__bloodpdfEngineM, $l4, 128, $l9);
B64:
if ((((namespace\__loadI64($l0 + 16)) === 0))) { goto B70; }
namespace\f85((namespace\__loadI6432U($l0)));
B70:
namespace\__store24($l0, $l8, $l8, $l4);
B56:
if ((((namespace\__loadI64($l0 + 32)) === $l5))) { goto B82; }
$l4 = ((namespace\f267($l5, 4, 1194070857)) & 0xFFFFFFFF);
if ((((namespace\__loadI64($l0 + 40)) === 0))) { goto B88; }
namespace\f85((namespace\__loadI6432U($l0 + 24)));
B88:
namespace\__store24($l0 + 24, $l5, $l5, $l4);
B82:
$l10 = (namespace\__loadI32($l0 + 48));
$l4 = (namespace\__loadI32($l0));
if ((((namespace\__loadI64($l0 + 16)) !== 0))) { goto B104; }
namespace\__store24($l3 + 8, 0, $l8, $l4);
F534::run(($l3 + 8) & 0xFFFFFFFF, $l8, $l8, 1194070857);
$l4 = (namespace\__loadI32($l3 + 8));
$l1 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0, (namespace\__loadI64($l3 + 24)), $l1, $l4);
B104:
if ((($l7 !== $l8))) { goto B123; }
$l1 = $l8;
$l9 = $l4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l1 === 0))) { goto B123; }
namespace\__storeI64($l9, -9187201950435737472);
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : namespace\__add64($l1, -1));
$l9 = ($l9 + 8) & 0xFFFFFFFF;
continue 1;
}
B123:
$l9 = (int)(($l6 === 0));
$l7 = 0;
$l11 = (namespace\__loadI32($l0 + 24));
if ((((namespace\__loadI64($l0 + 40)) !== 0))) { goto B142; }
namespace\__store24($l3 + 8, 0, $l5, $l11);
F527::run(($l3 + 8) & 0xFFFFFFFF, $l5, $l5, 1194070857);
$l11 = (namespace\__loadI32($l3 + 8));
$l1 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0 + 24, (namespace\__loadI64($l3 + 24)), $l1, $l11);
B142:
$l12 = ($l9) ? 1298688 : $l10;
$l13 = (\is_int($v64 = $l5 + 4294967295) ? $v64 : namespace\__add64($l5, 4294967295));
$l5 = (\is_int($v64 = $l8 + -1) ? $v64 : namespace\__add64($l8, -1));
$l14 = (\is_int($v64 = $l8 + -2) ? $v64 : namespace\__add64($l8, -2));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l6))) { goto B168; }
$l10 = ($l7 & 0xFFFFFFFF);
$l8 = (namespace\__loadI6432U((($l12 + (($l10 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF)));
$l15 = (($l8 >> 25) & 549755813887);
$l1 = $l5 & $l8;
$l9 = ($l4 + (((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l9));
$l17 = $l16 & -9187201950435737472;
if ((($l17 === 0))) { goto B175; }
$l8 = namespace\__ctz64($l17);
namespace\__storeI64($l9, (($l15 | 128) << (($l8 & 56) & 63)) ^ $l16);
goto B167;
B175:
$l1 = ($l8 ^ 1) & $l5;
$l9 = ($l4 + (((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l9));
$l17 = $l16 & -9187201950435737472;
if ((($l17 === 0))) { goto B187; }
$l8 = namespace\__ctz64($l17);
namespace\__storeI64($l9, (($l15 | 128) << (($l8 & 56) & 63)) ^ $l16);
goto B167;
B187:
$l1 = namespace\__add64(($l14 & $l8), 2);
$l8 = 4;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l1 = $l1 & $l14;
$l9 = ($l4 + (((($l1 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l16 = (namespace\__loadI64($l9));
$l17 = $l16 & -9187201950435737472;
if ((($l17 === 0))) { goto B203; }
$l8 = namespace\__ctz64($l17);
namespace\__storeI64($l9, (($l15 | 128) << (($l8 & 56) & 63)) ^ $l16);
goto B167;
B203:
$l16 = ($l1 | 1) & $l5;
$l9 = ($l4 + (((($l16 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l17 = (namespace\__loadI64($l9));
$l18 = $l17 & -9187201950435737472;
if ((($l18 === 0))) { goto B215; }
$l8 = namespace\__ctz64($l18);
namespace\__storeI64($l9, (($l15 | 128) << (($l8 & 56) & 63)) ^ $l17);
$l1 = $l16;
goto B167;
B215:
$l1 = (\is_int($v64 = $l8 + $l1) ? $v64 : namespace\__add64($l8, $l1));
$l8 = (\is_int($v64 = $l8 + 2) ? $v64 : namespace\__add64($l8, 2));
continue 1;
}
B168:
namespace\__storeI64($l0 + 72, (\is_int($v64 = $l2 - $l6) ? $v64 : namespace\__sub64($l2, $l6)));
goto B20;
B167:
$l7 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
namespace\__storeI32((($l11 + ((((((((($l8 >> 3) & 2305843009213693951)) | ($l1 << (3 & 63))) & $l13) & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF), $l10);
continue 1;
}
B48:
F51::run(597035428, 38);
namespace\__trap();
B20:
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
}
}
