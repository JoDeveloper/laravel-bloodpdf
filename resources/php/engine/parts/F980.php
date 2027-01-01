<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F980 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t0;
$t1 = !(($l1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l3 = 0;
do {
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
$l5 = ($l4 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 27) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = (($t3 & 1) === 0);
if ($t4) { break 1; }
if (($addr = $l5 + 16) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t5 === 0);
if ($t6) { break 1; }
do {
if (($addr = $l5) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
$t8 = ($l5 === 4294967295);
if ($t8) { break 1; }
$t9 = !(($l5 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t9) { break 4; }
$t10 = __loadI328U((((($l4 + ((($l5 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$t11 = $t10;
if ($t11) { break 2; }
} while (false);
$l3 = 1;
$t12 = F672::run($l0, $l1, 1246992);
$t13 = $t12 & 1;
if ($t13) { break 1; }
$t14 = F672::run($l0, $l1, 1240312);
$l3 = $t14;
} while (false);
$s0 = $l3;
return $s0;
} while (false);
F48::run(1776564397, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1776564397, 21);
throw new \RuntimeException('wasm trap: unreachable');
}
}
