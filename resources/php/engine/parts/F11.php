<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F11 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
do {
do {
$t0 = ($l0 < 16);
if ($t0) { break 1; }
$t1 = $l0 & 15;
if ($t1) { break 1; }
$t2 = __loadI32(0 + 1292740);
$l1 = $t2;
$t3 = ($l1 <= $l0);
if ($t3) { break 1; }
$l0 = ($l0 + 4294967288) & 0xFFFFFFFF;
$t4 = __loadI32(0 + 1292736);
$t5 = ($l0 < $t4);
if ($t5) { break 1; }
if (($addr = $l0 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t6 !== 1110589772);
if ($t7) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t8;
$t9 = (($l2 & 13) !== 1);
if ($t9) { break 1; }
$t10 = ($l2 < 16);
if ($t10) { break 1; }
$t11 = (($l2 & 4294967280) <= (($l1 - $l0) & 0xFFFFFFFF));
if ($t11) { break 2; }
} while (false);
$l0 = 0;
} while (false);
return $l0;
}
}
