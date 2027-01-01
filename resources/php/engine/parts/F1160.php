<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1160 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
if ((!(($l3 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B9; }
$l4 = ($l1 + ((($l3 * 12) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) === $l3))) { goto B8; }
B9:
$l5 = 0;
$l6 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l5 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B22; }
$l3 = 0;
goto B7;
B22:
$l7 = namespace\__add64((namespace\__shru64(((\is_int($v64 = $l6 - $l5) ? $v64 : namespace\__sub64($l6, $l5))), 1)), $l5);
if ((!(($l7 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B28; }
$l4 = ($l1 + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 12))) & 0xFFFFFFFF;
$l8 = (namespace\__loadI32($l4));
if ((($l3 >= $l8))) { goto B32; }
$l6 = $l7;
continue 1;
B32:
if ((($l3 <= $l8))) { goto B8; }
$l5 = (\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1));
continue 1;
B28:
break;
}
namespace\f48(156310106, 48);
namespace\__trap();
B8:
if (($addr = $l4 + 8) < 0 || $addr + 2 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI3216($l0 + 8, (\unpack('v', $__bloodpdfEngineM, $addr)[1]));
if (($addr = $l4 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI32($l0 + 4, (\unpack('V', $__bloodpdfEngineM, $addr)[1]));
$l3 = 1;
B7:
namespace\__storeI328($l0, $l3);
}
}
