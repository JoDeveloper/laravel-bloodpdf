<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2434 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l2 = 0;
$l3 = 0;
$l2 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l2;
$l3 = 0;
do {
$t0 = $l1 & 1;
if ($t0) { break 1; }
__storeI32($l2 + 12, 4294967295);
$t1 = F104::run(($l0 + 3024) & 0xFFFFFFFF, ($l2 + 12) & 0xFFFFFFFF);
$t2 = (($t1 & 1) === 0);
if ($t2) { break 1; }
if (($addr = $l0 + 2708) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = ($t3 !== 2);
if ($t4) { break 1; }
__storeI32($l2 + 8, 4285953654);
$t5 = F104::run(($l0 + 2704) & 0xFFFFFFFF, ($l2 + 8) & 0xFFFFFFFF);
$t6 = (($t5 & 1) === 0);
if ($t6) { break 1; }
$l1 = ($l0 + 2696) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t8 = (((int)(((\abs(($t7 + (-0.75)))) < (0.01)))) === 0);
if ($t8) { break 1; }
$t9 = F847::run(($l0 + 2712) & 0xFFFFFFFF, $l1);
$t10 = (($t9 & 1) === 0);
if ($t10) { break 1; }
$t11 = F847::run(($l0 + 2728) & 0xFFFFFFFF, $l1);
$t12 = (($t11 & 1) === 0);
if ($t12) { break 1; }
$t13 = F847::run(($l0 + 2744) & 0xFFFFFFFF, $l1);
$l3 = $t13;
} while (false);
$__bloodpdfEngineG0 = ($l2 + 16) & 0xFFFFFFFF;
return $l3;
}
}
