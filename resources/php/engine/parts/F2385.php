<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2385 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
if ((($l3 >= 256))) { goto B13; }
$l5 = (namespace\__loadI6416U($l0 + 100));
$l6 = (namespace\__loadI6432U($l0 + 96));
$l7 = ($l1 + 216) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l5 === 0))) { goto B21; }
$t4 = namespace\__loadI64($l7);
if ((!(($l6 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN)))) { goto B26; }
F2232::run($l4, $l1, $l6);
$l8 = (namespace\__loadI64($l4 + 16));
namespace\__storeI64($l4 + 40, $l8);
$l9 = (namespace\__loadI64($l4 + 8));
namespace\__storeI64($l4 + 32, $l9);
namespace\__storeI32($l4 + 28, (namespace\__loadI32($l4 + 4)));
$l10 = (namespace\__loadI32($l4));
namespace\__storeI32($l4 + 24, $l10);
$l11 = (namespace\__loadI64($l2 + 16));
$t11 = namespace\__loadI64($l2 + 8);
if (((((($l11 < -6917529027641081856)) ? (((($l11 >> 56) & 255)) & 31) : $t11) === 0))) { goto B42; }
if (((((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $l9) === 0))) { goto B42; }
F2365::run($l2, 1094304, 1, 287036051);
$l8 = (namespace\__loadI64($l4 + 40));
$l9 = (namespace\__loadI64($l4 + 32));
$l10 = (namespace\__loadI32($l4 + 24));
B42:
$l12 = (int)(($l8 < -6917529027641081856));
F534::run($l2, ($l12) ? (($l4 + 24) & 0xFFFFFFFF) : $l10, ($l12) ? (((($l8 >> 56) & 255)) & 31) : $l9, 287036051);
if ((((namespace\__loadI64($l4 + 40)) < 1))) { goto B26; }
namespace\f64(($l4 + 24) & 0xFFFFFFFF);
B26:
$l5 = (\is_int($v64 = $l5 + -1) ? $v64 : namespace\__add64($l5, -1));
$l6 = (\is_int($v64 = $l6 + 1) ? $v64 : namespace\__add64($l6, 1));
continue 1;
}
B21:
$l7 = ($l3 + 1) & 0xFFFFFFFF;
$l6 = (namespace\__loadI64($l0 + 40));
$l10 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l6 === 0))) { goto B13; }
F2385::run(((namespace\__loadI32($l0 + 32)) + $l10) & 0xFFFFFFFF, $l1, $l2, $l7);
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : namespace\__add64($l6, -1));
$l10 = ($l10 + 104) & 0xFFFFFFFF;
continue 1;
}
B13:
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
}
}
