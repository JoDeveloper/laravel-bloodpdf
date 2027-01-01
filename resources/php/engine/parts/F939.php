<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F939 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = 0;
$l7 = 0;
$l4 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
$l5 = 0;
if ((($l2 > 1073741823))) { goto B8; }
if (((($l3 & 1) === 0))) { goto B12; }
F880::run($l4, $l1, $l2);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
goto B11;
B12:
F881::run(($l4 + 16) & 0xFFFFFFFF, $l1, $l2);
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l6 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
B11:
$l5 = 0;
if (((($l6 & 255) !== 1))) { goto B8; }
$l7 = (($l6 >> 32) & 4294967295);
$t5 = namespace\__loadI64($l1 + 736);
if ((!(($l7 ^ \PHP_INT_MIN) < ($t5 ^ \PHP_INT_MIN)))) { goto B7; }
$l5 = 0;
$l2 = ((namespace\__loadI32($l1 + 728)) + (namespace\__mul32((($l7 & 0xFFFFFFFF)), 3128))) & 0xFFFFFFFF;
if ((((namespace\__loadI328U($l2 + 3086)) !== 1))) { goto B8; }
$l5 = 0;
if ((((namespace\__loadI328U($l2 + 3035)) === 20))) { goto B8; }
$l5 = 0;
$l2 = (namespace\__loadI328U($l2 + 3036));
if ((($l2 === 2))) { goto B8; }
$l5 = (($l2 === 3)) ? 0 : ($l6 & -4294967295);
B8:
namespace\__storeI64($l0 + 8, 0);
namespace\__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l4 + 32) & 0xFFFFFFFF;
return;
B7:
namespace\f48(2039352167, 24);
namespace\__trap();
}
}
