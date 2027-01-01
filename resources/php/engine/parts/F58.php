<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F58 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32(0 + 1297088, $t0);
$t1 = __loadI32(0 + 1294468);
__storeI32(0 + 1294468, $t1 & 4294967294);
}
}
