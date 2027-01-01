<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F792 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0.0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0;
$l13 = 0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
do {
do {
do {
do {
if (($addr = $l2 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t0;
if (($addr = $l0 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l6 = 0.0;
do {
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
$t4 = $t3;
if ($t4) { break 1; }
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t6;
$t7 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t7) { break 4; }
if (($addr = $l2 + 128) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = $t8;
$l5 = ($l9 + ((($l5 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 80) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t9;
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t10;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l12 = $t11;
$t12 = F564::run(($l12 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF);
$t13 = $t12 & 1;
if ($t13) { break 1; }
$t14 = ($l3 > 255);
if ($t14) { break 1; }
$t15 = (($l11 + $l10) > (0.0));
if ($t15) { break 1; }
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t16;
$l14 = 0;
$l15 = 0;
$l16 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = ((__mul32((($l15 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l17 = $l15;
$t17 = ($l13 === $l17);
if ($t17) { break 2; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t19 = __loadI32((($t18 + $l5) & 0xFFFFFFFF));
$l8 = $t19;
$t20 = !(($l8 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t20) { break 8; }
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$l15 = (\is_int($v64 = $l17 + 1) ? $v64 : __add64($l17, 1));
$t21 = F791::run($l8, $l1);
$t22 = $t21 & 1;
if ($t22) { continue 1; }
break;
}
$t23 = __loadI328U((((($l12 + ((($l8 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 3087) & 0xFFFFFFFF));
$l5 = $t23;
$l16 = ($l5) ? $l16 : $l17;
$l14 = ($l5) ? $l14 : 1;
continue 2;
} while (false);
break;
}
$l6 = 0.0;
$t24 = (($l14 & 255) === 0);
if ($t24) { break 1; }
$t25 = !(($l16 ^ \PHP_INT_MIN) < ($l13 ^ \PHP_INT_MIN));
if ($t25) { break 2; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t26 + (__mul32((($l16 & 0xFFFFFFFF)), 104))) & 0xFFFFFFFF;
if (($addr = $l5 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t27 = \ord($__bloodpdfEngineM[$addr]);
$t28 = ($t27 === 3);
if ($t28) { break 1; }
if (($addr = $l5 + 88) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t29;
$t30 = !(($l8 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t30) { break 6; }
do {
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l5 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = (($t31 + $t32) - $t33) - $t34;
$t35 = __loadF64((((($l9 + ((($l8 * 96) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 16) & 0xFFFFFFFF));
$l10 = $t35;
$t36 = ($l6 < $l10);
if ($t36) { break 1; }
$t37 = ($l10 != $l10);
if ($t37) { break 1; }
do {
$t38 = ($l6 == $l10);
if ($t38) { break 1; }
$l6 = $l10;
break 2;
} while (false);
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) | (\unpack('q', \pack('e', $l6))[1]))))[1];
} while (false);
$l10 = 0.0;
do {
$t39 = (((int)(($l6 >= (0.0)))) === 0);
if ($t39) { break 1; }
$l10 = $l6;
$t40 = ($l6 != (0.0));
if ($t40) { break 1; }
$l10 = 0.0;
} while (false);
$t41 = F792::run($l5, $l1, $l2, ($l3 + 1) & 0xFFFFFFFF);
$l6 = $l10 + $t41;
} while (false);
$s0 = $l6;
return $s0;
} while (false);
F48::run(1493719027, 79);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1493719027, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1493719027, 16);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1493719027, 47);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1493719027, 113);
throw new \RuntimeException('wasm trap: unreachable');
}
}
