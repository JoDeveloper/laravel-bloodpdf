<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1225 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = 1;
do {
$t0 = $l1 & 1;
if ($t0) { break 1; }
do {
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l1 = (int)(($l3 < -6917529027641081856));
$t3 = ((($l1) ? (((($l3 >> 56) & 255)) & 31) : $t2) !== 3);
if ($t3) { break 1; }
if (($addr = $l0) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = ($l1) ? $l0 : $t4;
$t5 = F21::run($l0, 1056717, 3);
$t6 = ($t5 === 0);
if ($t6) { break 2; }
$t7 = F21::run($l0, 1061454, 3);
$t8 = ($t7 === 0);
if ($t8) { break 2; }
} while (false);
$l2 = 0;
} while (false);
return $l2;
}
}
