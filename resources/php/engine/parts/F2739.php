<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2739 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l6 = 0;
$l7 = 0;
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t0 + $l4) & 0xFFFFFFFF;
$l4 = $t1;
$l6 = ($t2 + $l4) & 0xFFFFFFFF;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = ($l6 + $l5) & 0xFFFFFFFF;
$l5 = __rotl32(($t4 ^ $l6), 16);
$l6 = ($t3 + $l5) & 0xFFFFFFFF;
$l4 = __rotl32(($l6 ^ $l4), 20);
$l7 = ($t5 + $l4) & 0xFFFFFFFF;
__storeI32($l0, $l7);
$l0 = __rotl32(($l7 ^ $l5), 24);
__storeI32($l3, $l0);
$l0 = ($l0 + $l6) & 0xFFFFFFFF;
__storeI32($l2, $l0);
__storeI32($l1, __rotl32(($l0 ^ $l4), 25));
}
}
