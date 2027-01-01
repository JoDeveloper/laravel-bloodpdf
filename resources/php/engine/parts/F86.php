<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F86 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l3 = $l1 & 255;
$l4 = 0;
do {
do {
do {
do {
do {
$t0 = (($l2 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t0 === 0) { break 2; } elseif ($t0 === 1) { break 1; } else { break 3; }
} while (false);
$t1 = __loadI64((($l0 + 336) & 0xFFFFFFFF));
$l5 = $t1;
$t2 = ($l5 === 0);
if ($t2) { break 1; }
$t3 = !(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t3) { break 4; }
$l4 = 1;
if (($addr = $l0 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t5 = __loadI3216U((($t4 + ((($l1 & 255) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$t6 = $t5;
if ($t6) { break 2; }
} while (false);
$l4 = 0;
$t7 = __loadI64((($l0 + 312) & 0xFFFFFFFF));
$l5 = $t7;
$t8 = ($l5 === 0);
if ($t8) { break 1; }
$t9 = !(($l3 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t9) { break 2; }
if (($addr = $l0 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = __loadI3216U((($t10 + ((($l1 & 255) << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l4 = (int)(($t11 !== 0));
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F48::run(1538189855, 37);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1538189855, 15);
throw new \RuntimeException('wasm trap: unreachable');
}
}
