<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F248 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l6 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l6;
F2674::run($l6, $l1, $l2, $l3, $l4, 8, $l5);
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
$l5 = (\unpack('P', $__bloodpdfEngineM, $addr)[1]);
if (($addr = $l6 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) namespace\__oob($addr);
namespace\__storeI64($l0 + 8, (\unpack('P', $__bloodpdfEngineM, $addr)[1]));
namespace\__storeI64($l0, $l5);
$__bloodpdfEngineG0 = ($l6 + 16) & 0xFFFFFFFF;
}
}
