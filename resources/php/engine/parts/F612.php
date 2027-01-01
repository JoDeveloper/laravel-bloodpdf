<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F612 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l3 = 0;
do {
do {
do {
if (($addr = $l2 + 92) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
$t1 = ($l4 === 4294967295);
if ($t1) { break 1; }
if (($addr = $l1 + 2624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t2;
$t3 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
if (($addr = $l1 + 2616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
$l1 = ($l6 + ((($l4 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = __loadI328U((($l1 + 336) & 0xFFFFFFFF));
$t6 = ($t5 === 0);
if ($t6) { break 1; }
$t7 = __loadI32((($l1 + 344) & 0xFFFFFFFF));
$l4 = $t7;
$t8 = !(($l4 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t8) { break 3; }
$l4 = ($l6 + ((($l4 * 696) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t9 = __loadI328U((($l4 + 312) & 0xFFFFFFFF));
$t10 = ($t9 === 0);
if ($t10) { break 1; }
$t11 = __loadF64((($l1 + 352) & 0xFFFFFFFF));
$l7 = $t11;
$t12 = __loadI32((($l4 + 320) & 0xFFFFFFFF));
__storeI32($l0 + 8, $t12);
$t13 = __loadF64((($l4 + 328) & 0xFFFFFFFF));
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
__storeF64($l0 + 16, ($l7 + $t13) - $t14);
$l3 = 1;
} while (false);
__storeI328($l0, $l3);
return;
} while (false);
F48::run(542717709, 8);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(542717709, 17);
throw new \RuntimeException('wasm trap: unreachable');
}
}
