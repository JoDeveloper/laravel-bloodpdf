<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F11 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
if ((($l0 < 16))) { goto B4; }
if (($l0 & 15)) { goto B4; }
$l1 = (namespace\__loadI32(0 + 1293636));
if ((($l1 <= $l0))) { goto B4; }
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
$t4 = namespace\__loadI32(0 + 1293632);
if ((($l0 < $t4))) { goto B4; }
if (($addr = $l0 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
if ((((\unpack('V', $__bloodpdfEngineM, $addr)[1]) !== 1110589772))) { goto B4; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) namespace\__oob($addr);
$l2 = (\unpack('V', $__bloodpdfEngineM, $addr)[1]);
if (((($l2 & 13) !== 1))) { goto B4; }
if ((($l2 < 16))) { goto B4; }
if (((($l2 & 4294967280) <= (($l1 - $l0) & 0xFFFFFFFF)))) { goto B3; }
B4:
$l0 = 0;
B3:
return $l0;
}
}
