<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F586 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
do {
do {
do {
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = !(($l4 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
$l5 = 7;
$t2 = __loadI328U((((($l1 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
$l4 = $t2;
$t3 = ($l4 === 7);
if ($t3) { break 3; }
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t4;
$t5 = ($l5 === 3);
if ($t5) { break 2; }
$t6 = ($l3 > 31);
if ($t6) { break 2; }
$t7 = $l5;
if ($t7) { break 2; }
$t8 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$t9 = ($t8 === 0);
if ($t9) { break 2; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l0 = $t10;
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t11 = \ord($__bloodpdfEngineM[$addr]);
$t12 = ($t11 === 3);
if ($t12) { break 2; }
$l5 = 7;
$t13 = F586::run($l0, $l1, $l2, ($l3 + 1) & 0xFFFFFFFF);
$t14 = (($t13 & 255) !== 7);
if ($t14) { break 2; }
break 3;
} while (false);
F48::run(323838332, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = $l4;
} while (false);
return $l5;
}
}
