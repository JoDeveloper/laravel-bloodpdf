<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1151 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l5 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
namespace\f93(($l5 + 24) & 0xFFFFFFFF, $l4);
$l6 = (\is_int($v64 = $l2 + -1) ? $v64 : namespace\__add64($l2, -1));
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((!namespace\__ltu64(((\is_int($v64 = $l7 + 1) ? $v64 : namespace\__add64($l7, 1))), $l4))) { goto B13; }
$l8 = (\is_int($v64 = $l3 + $l7) ? $v64 : namespace\__add64($l3, $l7));
if ((!(($l8 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN)))) { goto B13; }
$l9 = (namespace\f720($l1, $l2, $l8));
$l10 = $l9 & 65535;
if ((($l10 > 57343))) { goto B22; }
if (((((($l9 + 4294967264) & 0xFFFFFFFF) & 65535) > 55263))) { goto B21; }
B22:
F1070::run(($l5 + 24) & 0xFFFFFFFF, $l10);
B21:
$l7 = (\is_int($v64 = $l7 + 2) ? $v64 : namespace\__add64($l7, 2));
continue 1;
}
B13:
F734::run($l5, ($l5 + 24) & 0xFFFFFFFF);
$l7 = (namespace\__loadI64($l5 + 8));
$l8 = (namespace\__loadI64($l5 + 16));
namespace\__storeI32($l0, (namespace\__loadI32($l5)));
namespace\__storeI64($l0 + 16, $l8);
namespace\__storeI64($l0 + 8, $l7);
$__bloodpdfEngineG0 = ($l5 + 48) & 0xFFFFFFFF;
}
}
