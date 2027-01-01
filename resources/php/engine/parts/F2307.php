<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2307 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
do {
do {
do {
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t0;
$t1 = ($l2 + 4294967294) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 3; } else { break 1; }
} while (false);
$t2 = ($l2 !== 14);
if ($t2) { break 3; }
if (($addr = $l0 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$s0 = ($t3) ? ((($l1 > 1)) ? $l1 : 1) : $l1;
return $s0;
} while (false);
do {
$t4 = $l1;
if ($t4) { break 1; }
$s0 = 0;
return $s0;
} while (false);
$l1 = ($l1 + 1) & 0xFFFFFFFF;
$t5 = $l1;
if ($t5) { break 2; }
F45::run(2049184715, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l1 = ($l1 - ((int)(($l1 !== 0)))) & 0xFFFFFFFF;
} while (false);
return $l1;
}
}
