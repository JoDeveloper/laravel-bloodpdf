<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2100 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l3 = ($__bloodpdfEngineG0 - 16) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
$l4 = 0;
do {
$t0 = ($l2 >= (0.0));
if ($t0) { break 1; }
if (($addr = $l0 + 3662) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1 & 1;
if ($t2) { break 1; }
if (($addr = $l1 + 148) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = $t3;
if ($t4) { break 1; }
if (($addr = $l1 + 149) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = $t5;
if ($t6) { break 1; }
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 56) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t7 >= ($t8 + (-0.01)));
if ($t9) { break 1; }
do {
do {
do {
do {
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t10;
if (($addr = $l1 + 140) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t11;
$t12 = !(($l6 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t12) { break 1; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
$l6 = ($l7 + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t14 = __loadI328U((($l6 + 1488) & 0xFFFFFFFF));
$t15 = $t14;
if ($t15) { break 5; }
if (($addr = $l6 + 336) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = $t16;
if ($t17) { break 5; }
F508::run($l3, ($l6 + 2024) & 0xFFFFFFFF, $l2);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t19 = ($t18 !== 0);
if ($t19) { break 5; }
$t20 = __loadI328U((($l6 + 3035) & 0xFFFFFFFF));
$t21 = (($t20 & 30) === 6);
if ($t21) { break 4; }
$l6 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t22;
if (($addr = $l1 + 136) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = $t23;
$t24 = !(($l1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t24) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t26 = __loadI32((((($t25 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l6 = $t26;
} while (false);
$l9 = ($l5 & 0xFFFFFFFF);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l6 === 4294967295);
if ($t27) { break 6; }
$l5 = $l6;
$t28 = !(($l5 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t28) { break 3; }
do {
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t29 + ((($l6 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t30 = __loadI328U((($l1 + 26) & 0xFFFFFFFF));
$t31 = ($t30 !== 1);
if ($t31) { break 1; }
$l10 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t33 = !(($l5 ^ \PHP_INT_MIN) < ($t32 ^ \PHP_INT_MIN));
if ($t33) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t35 = __loadI32((($t34 + (($l6 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l10 = $t35;
} while (false);
$t36 = ($l10 >= $l9);
if ($t36) { break 5; }
$t37 = __loadI328U((((($l7 + ((($l10 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3035) & 0xFFFFFFFF));
$t38 = (($t37 & 30) === 6);
if ($t38) { break 6; }
} while (false);
$t39 = __loadI32((($l1 + 8) & 0xFFFFFFFF));
$l6 = $t39;
continue 1;
}
} while (false);
F48::run(417701530, 26);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(417701530, 75);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(417701530, 83);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 1;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 16) & 0xFFFFFFFF;
return $l4;
}
}
