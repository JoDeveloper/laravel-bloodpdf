<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2645 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = (namespace\__loadI64((($l0 + 448) & 0xFFFFFFFF)));
if (((((int)(($l1 === 0))) === 0))) { goto B1; }
$s0 = 0;
return $s0;
B1:
if (($addr = $l0 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
return (namespace\__loadI32((((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF)));
}
}
