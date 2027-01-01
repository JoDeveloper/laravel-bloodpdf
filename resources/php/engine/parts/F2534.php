<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2534 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
$t0 = __loadI64((($l0 + 448) & 0xFFFFFFFF));
$l1 = $t0;
$t1 = (((int)(($l1 === 0))) === 0);
if ($t1) { break 1; }
$s0 = 0;
return $s0;
} while (false);
if (($addr = $l0 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((((($t2 + (((($l1 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF));
return $t3;
}
}
