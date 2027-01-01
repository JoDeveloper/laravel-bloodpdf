<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2353 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l5 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
if (((($l4 & 1) === 0))) { goto B13; }
$l6 = (namespace\__loadI64($l1 + 8));
$l7 = ((($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l2;
$l8 = (namespace\__loadI32($l1));
$l9 = 4294967295;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
$l10 = ((($l2 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN))) ? $l6 : $l2;
$l4 = ($l2 & 0xFFFFFFFF);
$l11 = ($l4 + 4294967295) & 0xFFFFFFFF;
$l4 = ((($l8 + ((($l4 * 352) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 312) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) namespace\__deadline();
if ((($l7 === $l2))) { goto B13; }
if ((($l10 === $l2))) { goto B12; }
$l11 = ($l11 + 1) & 0xFFFFFFFF;
$l2 = (\is_int($v64 = $l2 + 1) ? $v64 : namespace\__add64($l2, 1));
$l12 = (namespace\__loadI32($l4));
$l4 = ($l4 + 352) & 0xFFFFFFFF;
if ((($l12 !== $l3))) { continue 1; }
break;
}
if ((($l9 !== 4294967295))) { goto B43; }
$l9 = (F152::run($l0, $l3, 0, 1));
B43:
if ((((namespace\__loadI64($l1 + 16)) !== 0))) { goto B49; }
namespace\__store24($l5 + 8, 0, $l6, $l8);
F1185::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l6, 1351362265);
$l8 = (namespace\__loadI32($l5 + 8));
$l6 = (namespace\__loadI64($l5 + 16));
namespace\__store24($l1, (namespace\__loadI64($l5 + 24)), $l6, $l8);
B49:
$l4 = ($l8 + ((($l11 * 352) & 0xFFFFFFFF))) & 0xFFFFFFFF;
namespace\__storeI64((($l4 + 272) & 0xFFFFFFFF), 0);
namespace\__storeI32((($l4 + 312) & 0xFFFFFFFF), $l9);
continue 1;
}
B13:
$__bloodpdfEngineG0 = ($l5 + 32) & 0xFFFFFFFF;
return;
B12:
namespace\f48(675681132, 15);
namespace\__trap();
}
}
