<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1116 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\f97(($l5 + 24) & 0xFFFFFFFF, $l4);
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l7 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
if ((!(($l7 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B11; }
if ((!namespace\__ltu64(((\is_int($v64 = $l7 + $l3) ? $v64 : namespace\__add64($l7, $l3))), $l2))) { goto B11; }
$l8 = (namespace\f695($l1, $l2, (\is_int($v64 = $l3 + $l6) ? $v64 : namespace\__add64($l3, $l6))));
$l9 = $l8 & 65535;
if ((($l9 > 57343))) { goto B20; }
if (((((($l8 + 4294967264) & 0xFFFFFFFF) & 65535) > 55263))) { goto B19; }
B20:
F1037::run(($l5 + 24) & 0xFFFFFFFF, $l9);
B19:
$l6 = (\is_int($v64 = $l6 + 2) ? $v64 : namespace\__add64($l6, 2));
continue 1;
}
B11:
F709::run($l5, ($l5 + 24) & 0xFFFFFFFF);
$l6 = (namespace\__loadI64($l5 + 8));
$l3 = (namespace\__loadI64($l5 + 16));
namespace\__storeI32($l0, (namespace\__loadI32($l5)));
namespace\__storeI64($l0 + 16, $l3);
namespace\__storeI64($l0 + 8, $l6);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
