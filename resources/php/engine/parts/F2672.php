<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2672 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l4 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
F2673::run($l4, $l0, $l1, $l3);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l0 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l4 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
$l1 = (F2669::run($l5, $l2));
if ((($l1 !== 0))) { goto B9; }
F24::run(7, $l3);
namespace\__trap();
B9:
$t4 = namespace\__loadI64(0 + 1298024);
namespace\__storeI64(0 + 1298024, (\is_int($v64 = $t4 + $l5) ? $v64 : namespace\__add64($t4, $l5)));
namespace\__storeI64((((($l1 & 0xFFFFFFFF)) + (($l0 & 0xFFFFFFFF))) & 0xFFFFFFFF), 0);
$__bloodpdfEngineG0 = ($l4 + 16) & 0xFFFFFFFF;
return $l1;
}
}
