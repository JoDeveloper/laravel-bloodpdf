<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1314 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
$l4 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l4 = 0;
$l5 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if (((($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B12; }
$l4 = 0;
$l6 = 0;
goto B9;
B12:
$l6 = namespace\__add64((namespace\__shru64(((\is_int($v64 = $l5 - $l4) ? $v64 : namespace\__sub64($l5, $l4))), 1)), $l4);
if ((!(($l6 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN)))) { goto B8; }
$l7 = ($l1 + (((($l6 & 0xFFFFFFFF)) << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF;
$l8 = (namespace\__loadI32($l7));
if ((($l3 >= $l8))) { goto B22; }
$l5 = $l6;
continue 1;
B22:
if ((($l3 <= $l8))) { goto B31; }
$l4 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
B31:
break;
}
$l4 = ($l8 << (32 & 63)) | 1;
$l6 = (namespace\__loadI6432U($l7 + 4));
B9:
namespace\__storeI64($l0 + 8, $l6);
namespace\__storeI64($l0, $l4);
return;
B8:
namespace\f48(282434196, 20);
namespace\__trap();
}
}
