<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2024 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = ($__bloodpdfEngineG0 - 128) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
F726::run(($l3 + 96) & 0xFFFFFFFF, $l0, $l1, $l2);
if (($addr = $l3 + 96) < 0 || $addr + 1 > $__bloodpdfEngineN) namespace\__oob($addr);
if (((\ord($__bloodpdfEngineM[$addr])))) { goto B9; }
$l4 = 1;
goto B8;
B9:
namespace\__storeI64($l3 + 88, (namespace\__loadI64($l3 + 120)));
namespace\__storeI64($l3 + 80, (namespace\__loadI64($l3 + 112)));
namespace\__storeI64($l3 + 72, (namespace\__loadI64($l3 + 104)));
namespace\f65(($l3 + 24) & 0xFFFFFFFF, ($l3 + 72) & 0xFFFFFFFF);
$l5 = (namespace\__loadI64($l3 + 40));
namespace\__storeI64($l3 + 64, $l5);
namespace\__storeI64($l3 + 56, (namespace\__loadI64($l3 + 32)));
namespace\__storeI64($l3 + 48, (namespace\__loadI64($l3 + 24)));
if ((((namespace\__loadI64($l3 + 88)) < 1))) { goto B31; }
namespace\f64(($l3 + 72) & 0xFFFFFFFF);
B31:
F2027::run(($l3 + 8) & 0xFFFFFFFF, ($l3 + 48) & 0xFFFFFFFF);
$l4 = (namespace\__loadI64($l3 + 16));
$l6 = (namespace\__loadI64($l3 + 8));
if ((($l5 < 1))) { goto B42; }
namespace\f64(($l3 + 48) & 0xFFFFFFFF);
B42:
$l4 = (((1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN))) ? $l4 : 1;
$l4 = (($l6 === 0)) ? 1 : (((($l4 ^ \PHP_INT_MIN) < (1000 ^ \PHP_INT_MIN))) ? $l4 : 1000);
B8:
$__bloodpdfEngineG0 = ($l3 + 128) & 0xFFFFFFFF;
return $l4;
}
}
