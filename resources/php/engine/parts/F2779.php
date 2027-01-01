<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2779 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineTicks;
$l8 = 0;
$l6 = (namespace\__loadI64($l0 + 8));
$l7 = (namespace\__loadI64($l1));
if (((($l7 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B3; }
$l5 = (\is_int($v64 = $l7 + $l5) ? $v64 : namespace\__add64($l7, $l5));
namespace\__storeI64($l1, ((($l5 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN))) ? -1 : $l5);
return;
B3:
if ((!namespace\__ltu64(((\is_int($v64 = $l6 - $l7) ? $v64 : namespace\__sub64($l6, $l7))), $l5))) { goto B14; }
F2780::run($l0, $l1, $l2, $l3, $l4, $l5);
return;
B14:
$l6 = (\is_int($v64 = $l7 + $l5) ? $v64 : namespace\__add64($l7, $l5));
if (((($l5 ^ \PHP_INT_MIN) < (17 ^ \PHP_INT_MIN)))) { goto B22; }
$l0 = (namespace\__loadI32($l0));
$l8 = ($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64($l8, $l2);
namespace\__storeI64((($l8 + 8) & 0xFFFFFFFF), $l3);
if ((($l5 === 24))) { goto B30; }
$l5 = $l5 << (3 & 63);
$l4 = (namespace\__shru64($l3, $l5)) | ($l4 << (((\is_int($v64 = 0 - $l5) ? $v64 : namespace\__sub64(0, $l5))) & 63));
B30:
namespace\__storeI64((((($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF), $l4);
goto B21;
B22:
if ((((8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B40; }
if ((((3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B39; }
$l0 = ((namespace\__loadI32($l0)) + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B21; }
namespace\__storeI648($l0, namespace\__shru64($l2, $l7));
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l7 = (\is_int($v64 = $l7 + 8) ? $v64 : namespace\__add64($l7, 8));
continue 1;
}
B40:
$l0 = (namespace\__loadI32($l0));
namespace\__storeI64((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
$l5 = $l5 << (3 & 63);
$l7 = (\is_int($v64 = $l5 + -64) ? $v64 : namespace\__add64($l5, -64));
namespace\__storeI64((((($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967288) & 0xFFFFFFFF), (($l7 === 64)) ? $l3 : ((namespace\__shru64($l2, $l7)) | ($l3 << (((\is_int($v64 = 128 - $l5) ? $v64 : namespace\__sub64(128, $l5))) & 63))));
goto B21;
B39:
$l0 = (namespace\__loadI32($l0));
namespace\__storeI6432((($l0 + (($l7 & 0xFFFFFFFF))) & 0xFFFFFFFF), $l2);
namespace\__storeI6432((((($l0 + (($l6 & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF), namespace\__shru64($l2, (namespace\__add64(($l5 << (3 & 63)), -32))));
B21:
namespace\__storeI64($l1, $l6);
}
}
