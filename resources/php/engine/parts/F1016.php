<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1016 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
do {
do {
$t0 = ($l1 >= 128);
if ($t0) { break 1; }
do {
do {
do {
do {
$t1 = (($l3 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t1 === 0) { break 2; } elseif ($t1 === 1) { break 1; } else { break 5; }
} while (false);
$t2 = __loadI64((($l0 + 336) & 0xFFFFFFFF));
$l4 = $t2;
$t3 = ($l4 === 0);
if ($t3) { break 1; }
$t4 = !(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t4) { break 2; }
if (($addr = $l0 + 328) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t6 = __loadI3216U((($t5 + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t6;
$t7 = $l3;
if ($t7) { break 5; }
} while (false);
$t8 = __loadI64((($l0 + 312) & 0xFFFFFFFF));
$l4 = $t8;
$t9 = ($l4 === 0);
if ($t9) { break 3; }
$t10 = !(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t10) { break 2; }
if (($addr = $l0 + 304) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t12 = __loadI3216U((($t11 + (($l1 << (1 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t12;
$t13 = ($l3 === 0);
if ($t13) { break 3; }
break 4;
} while (false);
F48::run(1194397170, 18);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1194397170, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l3 = $l2;
} while (false);
return $l3;
}
}
