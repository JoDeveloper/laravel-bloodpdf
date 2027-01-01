<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1922 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0.0;
$l5 = 0.0;
$l6 = 0.0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = ((($l2 & 0xFFFFFFFF)) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { break 4; } elseif ($t0 === 1) { break 1; } elseif ($t0 === 2) { break 2; } else { break 3; }
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t1;
$l4 = $l3;
$t2 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l5 = $t2;
$l6 = $l5;
break 5;
} while (false);
$t3 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l4 = $t3;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t4;
$t5 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l5 = $t5;
$l6 = $l5;
break 4;
} while (false);
$t6 = (((int)(($l2 === 0))) === 0);
if ($t6) { break 2; }
F48::run(1604102977, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t7;
$l5 = $l3;
$l4 = $l3;
$l6 = $l3;
break 2;
} while (false);
$t8 = ($l2 === 1);
if ($t8) { break 2; }
$t9 = !((2 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t9) { break 3; }
$t10 = ($l2 === 3);
if ($t10) { break 4; }
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l3 = $t11;
$t12 = __loadF64((($l1 + 8) & 0xFFFFFFFF));
$l5 = $t12;
$t13 = __loadF64((($l1 + 24) & 0xFFFFFFFF));
$l6 = $t13;
$t14 = __loadF64((($l1 + 16) & 0xFFFFFFFF));
$l4 = $t14;
} while (false);
__storeF64($l0 + 24, $l6);
__storeF64($l0 + 16, $l4);
__storeF64($l0 + 8, $l5);
__storeF64($l0, $l3);
return;
} while (false);
F48::run(1604102977, 58);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1604102977, 61);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1604102977, 64);
throw new \RuntimeException('wasm trap: unreachable');
}
}
