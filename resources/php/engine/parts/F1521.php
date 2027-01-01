<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1521 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l1 = 1;
do {
if (($addr = $l0 + 72) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = $t0;
if ($t1) { break 1; }
if (($addr = $l0 + 80) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI64((($l0 + 16) & 0xFFFFFFFF));
$l2 = $t4;
$t5 = __loadI64((($l0 + 8) & 0xFFFFFFFF));
$t6 = (((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t5) !== 0);
if ($t6) { break 1; }
$t7 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l2 = $t7;
$t8 = __loadI64((($l0 + 32) & 0xFFFFFFFF));
$l1 = (int)((((($l2 < -6917529027641081856)) ? (((($l2 >> 56) & 255)) & 31) : $t8) !== 0));
} while (false);
return $l1;
}
}
