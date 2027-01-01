<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F21 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t0 = $l2;
if ($t0) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l2 = ($l2 + 4294967295) & 0xFFFFFFFF;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$l3 = $t1;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$l4 = $t2;
$l0 = ($l0 + 1) & 0xFFFFFFFF;
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t3 = ($l4 === $l3);
if ($t3) { continue 1; }
break;
}
return ($l4 - $l3) & 0xFFFFFFFF;
}
}
