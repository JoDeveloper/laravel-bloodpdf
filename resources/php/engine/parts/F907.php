<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F907 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 64) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if ((($l2 === 4294967295))) { goto B7; }
if (($addr = $l0 + 4608) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 4600) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (((((($l4 < -6917529027641081856)) ? (((($l4 >> 56) & 255)) & 31) : $t2) === 0))) { goto B7; }
F285::run(($l3 + 8) & 0xFFFFFFFF, ($l0 + 2496) & 0xFFFFFFFF, $l2, ($l0 + 4592) & 0xFFFFFFFF);
if ((((namespace\__loadI328U($l3 + 8)) === 0))) { goto B7; }
F914::run(($l3 + 8) & 0xFFFFFFFF);
$l4 = (F915::run($l1, ($l0 + 3024) & 0xFFFFFFFF));
$l5 = (namespace\__loadI64($l0 + 3184));
if ((!(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN)))) { goto B6; }
$l1 = (namespace\__loadI32($l0 + 3176));
if ((((namespace\__loadI64($l0 + 3192)) !== 0))) { goto B30; }
namespace\__store24($l3 + 40, 0, $l5, $l1);
F754::run(($l3 + 40) & 0xFFFFFFFF, $l5, $l5, 395160063);
$l1 = (namespace\__loadI32($l3 + 40));
$l5 = (namespace\__loadI64($l3 + 48));
namespace\__store24($l0 + 3176, (namespace\__loadI64($l3 + 56)), $l5, $l1);
B30:
namespace\__storeI32((($l1 + (namespace\__mul32((($l4 & 0xFFFFFFFF)), 88))) & 0xFFFFFFFF) + 80, $l2);
B7:
$__bloodpdfEngineG0 = ($l3 + 64) & 0xFFFFFFFF;
return;
B6:
namespace\f48(197580031, 25);
namespace\__trap();
}
}
