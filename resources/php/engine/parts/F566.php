<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F566 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 0;
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = ($t2 != (0.0));
if ($t3) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t4 != (0.0));
if ($t5) { break 1; }
if (($addr = $l0 + 100) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t7 = $t6;
if ($t7) { break 1; }
$t8 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$t9 = ($t8 !== 0);
if ($t9) { break 1; }
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($t10 === $t11));
} while (false);
return $l2;
}
}
