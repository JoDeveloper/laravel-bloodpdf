<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F614 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l4 = 0;
$l5 = 0;
$l3 = ($__bloodpdfEngineG0 - 32) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
if (($addr = $l0 + 2872) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l4 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if ((!(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN)))) { goto B6; }
if (($addr = $l0 + 2864) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l0 + 2880) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('P', $__bloodpdfEngineM, $addr)[1]) !== 0))) { goto B15; }
namespace\__store24($l3 + 8, 0, $l4, $l5);
F619::run(($l3 + 8) & 0xFFFFFFFF, $l4, $l4, 1353162795);
$l5 = (namespace\__loadI32($l3 + 8));
$l4 = (namespace\__loadI64($l3 + 16));
namespace\__store24($l0 + 2864, (namespace\__loadI64($l3 + 24)), $l4, $l5);
B15:
namespace\f439(((($l5 + ((($l1 * 920) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 592) & 0xFFFFFFFF, $l2);
$__bloodpdfEngineG0 = ($l3 + 32) & 0xFFFFFFFF;
return;
B6:
namespace\f48(676581397, 1);
namespace\__trap();
}
}
