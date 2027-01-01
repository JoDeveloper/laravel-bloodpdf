<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1189 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
do {
do {
if (($addr = $l0 + 3616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
$t1 = ($l2 === 4294967295);
if ($t1) { break 1; }
$t2 = F1797::run(($l0 + 2784) & 0xFFFFFFFF, $l1);
$t3 = $t2 & 1;
if ($t3) { break 2; }
} while (false);
do {
if (($addr = $l0 + 3620) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t4;
$t5 = ($l2 === 4294967295);
if ($t5) { break 1; }
$t6 = F1797::run(($l0 + 2880) & 0xFFFFFFFF, $l1);
$t7 = $t6 & 1;
if ($t7) { break 2; }
} while (false);
$t8 = F144::run(($l0 + 2000) & 0xFFFFFFFF, $l1);
$l2 = $t8;
$l3 = ($l0 + 2784) & 0xFFFFFFFF;
__copy($__bloodpdfEngineM, ($l0 + 2880) & 0xFFFFFFFF, $l3, 96);
if (($addr = $l0 + 3616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l0 + 3620, $t9);
__copy($__bloodpdfEngineM, $l3, $l1, 96);
__storeI32($l0 + 3616, $l2);
} while (false);
return $l2;
}
}
