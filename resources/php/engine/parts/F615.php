<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F615 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t1;
$t2 = !(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t3 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$l5 = 2294967296;
do {
$t4 = __loadI32((($l0 + 92) & 0xFFFFFFFF));
$l0 = $t4;
$t5 = ($l0 === 4294967295);
if ($t5) { break 1; }
$t6 = !(($l0 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
$t7 = __loadI32((((($l2 + ((($l0 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 656) & 0xFFFFFFFF));
$l5 = $t7;
} while (false);
do {
do {
$t8 = __loadI328U((($l1 + 3036) & 0xFFFFFFFF));
$l4 = $t8;
$t9 = ($l4 > 4);
if ($t9) { break 1; }
$l0 = 1;
$t10 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 22;
if ($t10) { break 2; }
} while (false);
$l0 = 1;
$t11 = F1668::run($l1, $l5);
$t12 = $t11 & 1;
if ($t12) { break 1; }
if (($addr = $l1 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t13 = \ord($__bloodpdfEngineM[$addr]);
$t14 = $t13;
if ($t14) { break 1; }
if (($addr = $l1 + 3039) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = $t15;
if ($t16) { break 1; }
if (($addr = $l1 + 3040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$l0 = (int)(($t17 !== 0));
} while (false);
$s0 = $l0;
return $s0;
} while (false);
F48::run(262239600, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
