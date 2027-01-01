<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F313 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
do {
$t0 = F389::run($l0, 1248288);
$l1 = $t0;
$t1 = (($l1 & 255) !== 1);
if ($t1) { break 1; }
$s0 = (((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF);
return $s0;
} while (false);
do {
$t2 = F389::run($l0, 1248024);
$l1 = $t2;
$t3 = (($l1 & 255) !== 1);
if ($t3) { break 1; }
$s0 = (((($l1 >> 32) & 4294967295)) & 0xFFFFFFFF);
return $s0;
} while (false);
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
return $t4;
}
}
