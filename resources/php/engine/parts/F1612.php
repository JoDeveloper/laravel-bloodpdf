<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1612 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l2 = 1;
do {
do {
$t0 = F1613::run($l0, $l1);
$t1 = (($t0 & 1) === 0);
if ($t1) { break 1; }
$t2 = F672::run($l0, $l1, 1238808);
$t3 = $t2 & 1;
if ($t3) { break 2; }
do {
do {
do {
do {
do {
do {
$t4 = F1605::run($l0, $l1, 1247760);
$t5 = $t4 & 1;
if ($t5) { break 1; }
$l3 = $l1;
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t6;
break 2;
} while (false);
if (($addr = $l0 + 152) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t7;
$l3 = $l1;
$t8 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t10 = __loadI32((($t9 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l5 = $t10;
$t11 = ($l5 === 4294967295);
if ($t11) { break 1; }
$l2 = 1;
$t12 = F1605::run($l0, $l5, 1248480);
$t13 = (($t12 & 1) === 0);
if ($t13) { break 1; }
$t14 = F672::run($l0, $l5, 1238808);
$t15 = $t14 & 1;
if ($t15) { break 7; }
} while (false);
$t16 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t16) { break 2; }
if (($addr = $l0 + 144) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t17;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l7 = $l1;
$t18 = __loadI32((($l6 + ((($l7 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF));
$l1 = $t18;
$t19 = ($l1 === 4294967295);
if ($t19) { break 6; }
do {
$t20 = F1605::run($l0, $l1, 1238616);
$t21 = (($t20 & 1) === 0);
if ($t21) { break 1; }
$t22 = F672::run($l0, $l1, 1238808);
$t23 = (($t22 & 1) === 0);
if ($t23) { break 1; }
$t24 = !(($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t24) { break 5; }
$l2 = ((($l6 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l8 = 4294967295;
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t25;
$t26 = ($l2 === 4294967295);
if ($t26) { break 2; }
$t27 = !(($l2 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t27) { break 8; }
do {
$l5 = ($l6 + ((($l2 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t28 = __loadI328U((($l5 + 26) & 0xFFFFFFFF));
$t29 = ($t28 !== 1);
if ($t29) { break 1; }
$l8 = $l2;
$t30 = F1605::run($l0, $l2, 1245624);
$t31 = $t30 & 1;
if ($t31) { break 3; }
} while (false);
$l2 = ($l5 + 8) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t32 = ($l7 === $l8);
if ($t32) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t33 = (($l1 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t33) { continue 1; }
break;
}
F48::run(1009373103, 134);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1009373103, 23);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1009373103, 50);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1009373103, 76);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1009373103, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l2 = 0;
} while (false);
return $l2;
}
}
