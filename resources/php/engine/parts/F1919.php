<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1919 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0.0;
$l2 = 0.0;
do {
do {
do {
do {
if (($addr = $l0 + 16) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1 === 0) { break 4; } elseif ($t1 === 1) { break 1; } elseif ($t1 === 2) { break 2; } elseif ($t1 === 3) { break 3; } elseif ($t1 === 4) { break 4; } elseif ($t1 === 5) { break 4; } elseif ($t1 === 6) { break 4; } elseif ($t1 === 7) { break 4; } elseif ($t1 === 8) { break 4; } elseif ($t1 === 9) { break 4; } elseif ($t1 === 10) { break 4; } else { break 4; }
} while (false);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$s0 = $t2;
return $s0;
} while (false);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$s0 = $l1 * (__fdiv($t3, (100.0)));
return $s0;
} while (false);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l2 = $t4 + ($l1 * (__fdiv($t5, (100.0))));
} while (false);
return $l2;
}
}
