<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2035 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l3 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $l1;
$t1 = !(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI32((($t2 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l3 = $t3;
} while (false);
do {
do {
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t5 = !(($l3 ^ \PHP_INT_MIN) < ($t4 ^ \PHP_INT_MIN));
if ($t5) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t7 = __loadI328U((((($t6 + ((($l3 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$l3 = $t7;
$t8 = ($l3 === 20);
if ($t8) { break 4; }
do {
$t9 = ($l3 !== 6);
if ($t9) { break 1; }
$l5 = 1;
break 4;
} while (false);
$l5 = 1;
$t10 = ($l2 > 63);
if ($t10) { break 3; }
$t11 = ($l3 === 7);
if ($t11) { break 3; }
$l3 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t12;
$t13 = !(($l4 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t15 = __loadI32((((($t14 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l3 = $t15;
} while (false);
$l2 = ($l2 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t16 = ($l3 === 4294967295);
if ($t16) { break 5; }
$t17 = !(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t17) { break 3; }
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t18 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t19 = __loadI328U((($l1 + 26) & 0xFFFFFFFF));
$t20 = ($t19 !== 1);
if ($t20) { break 1; }
$l5 = 1;
$t21 = F2035::run($l0, $l3, $l2);
$t22 = $t21 & 1;
if ($t22) { break 5; }
} while (false);
$t23 = __loadI32((($l1 + 8) & 0xFFFFFFFF));
$l3 = $t23;
continue 1;
}
} while (false);
F48::run(839672440, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(839672440, 45);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$s0 = $l5;
return $s0;
} while (false);
return 0;
}
}
