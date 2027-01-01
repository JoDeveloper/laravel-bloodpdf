<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F863 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t0;
do {
do {
do {
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1;
if ($t2 === 0) { break 1; } elseif ($t2 === 1) { break 2; } elseif ($t2 === 2) { break 3; } else { break 1; }
} while (false);
$l3 = 0;
$t3 = $l2 & 255;
if ($t3) { break 3; }
$t4 = F164::run(($l0 + 8) & 0xFFFFFFFF, ($l1 + 8) & 0xFFFFFFFF);
$s0 = $t4;
return $s0;
} while (false);
$s0 = (int)((($l2 & 255) === 1));
return $s0;
} while (false);
$l3 = (int)((($l2 & 255) === 2));
} while (false);
return $l3;
}
}
