<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2889 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
if (($addr = $l1) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
__storeI32($l0 + 4, 0);
__storeI64($l0 + 16, (($l4 === 0)) ? 0 : -5764607523034234880);
$l5 = (int)(($l4 < -6917529027641081856));
__storeI32($l0, ($l5) ? $l1 : $l3);
__storeI64($l0 + 8, ($l5) ? (((($l4 >> 56) & 255)) & 31) : $l2);
}
}
