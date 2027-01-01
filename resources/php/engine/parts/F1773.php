<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1773 {
public static function run($l0, $l1, $l2, $l3, $l4) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l9 = 0.0;
$l10 = 0.0;
$l11 = 0.0;
$l12 = 0.0;
$l13 = 0.0;
$l14 = 0;
$l15 = 0;
$l16 = 0;
$l17 = 0.0;
$l18 = 0.0;
$l5 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l5;
do {
if (($addr = $l2 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = $t1;
$t2 = !(($l6 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l7 = 0;
do {
$t3 = ($l4 > 255);
if ($t3) { break 1; }
if (($addr = $l2 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($t4 + ((($l6 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t5 = F168::run($l6);
$t6 = $t5 & 1;
if ($t6) { break 1; }
$t7 = __loadI64((($l6 + 1792) & 0xFFFFFFFF));
$t8 = ($t7 !== 0);
if ($t8) { break 1; }
if (($addr = $l6 + 2760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t10 = ($t9 > (0.0));
if ($t10) { break 1; }
do {
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t11;
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l9 = $t12;
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $l9 + $t13;
$t14 = (((int)(($l8 < $l10))) === 0);
if ($t14) { break 1; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t16 = (((int)((($l8 + $t15) > $l9))) === 0);
if ($t16) { break 1; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l8 = $t17;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l11 = $t18;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t20 = (((int)(($l8 < ($l11 + $t19)))) === 0);
if ($t20) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t22 = (($l8 + $t21) > $l11);
if ($t22) { break 2; }
} while (false);
$l6 = ($l2 + 1752) & 0xFFFFFFFF;
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l12 = $t23;
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l13 = $l12 + $t24;
$t25 = __loadI6416U($l0 + 100);
$l14 = $t25;
$l15 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t26 = ($l14 === $l15);
if ($t26) { break 2; }
$t27 = __loadI6432U($l0 + 96);
F1158::run(($l5 + 48) & 0xFFFFFFFF, $l6, (\is_int($v64 = $l15 + $t27) ? $v64 : __add64($l15, $t27)));
if (($addr = $l5 + 78) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l16 = $t28;
F141::run(($l5 + 28) & 0xFFFFFFFF, $l6, $l16);
$t29 = __loadF32($l5 + 28);
$l17 = $t29;
F141::run(($l5 + 8) & 0xFFFFFFFF, $l6, $l16);
if (($addr = $l5 + 16) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l16 = $t30;
$l11 = $l17;
$t31 = F116::run($l3, $l16, $l11);
$l8 = $t31;
do {
if (($addr = $l5 + 48) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t32 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t32;
$t33 = (((int)((($l18 - $l8) < $l13))) === 0);
if ($t33) { break 1; }
$t34 = F117::run($l3, $l16, $l11);
$t35 = (((int)((($l18 - $t34) > $l12))) === 0);
if ($t35) { break 1; }
$t36 = __loadF32($l5 + 56);
$l8 = $t36;
$t37 = (((int)((($l8 - $l11) < $l10))) === 0);
if ($t37) { break 1; }
$t38 = __loadF32($l5 + 60);
$t39 = ((($l8 + $t38) + $l11) > $l9);
if ($t39) { break 4; }
} while (false);
$l15 = (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1));
continue 1;
}
} while (false);
$l16 = ($l4 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l15 = (\is_int($v64 = $t40 + 1) ? $v64 : __add64($t40, 1));
$l6 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l15 = (\is_int($v64 = $l15 + -1) ? $v64 : __add64($l15, -1));
$t41 = (((int)(($l15 === 0))) === 0);
if ($t41) { break 1; }
$l7 = 1;
break 3;
} while (false);
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l6 = ($l6 + 104) & 0xFFFFFFFF;
$t43 = F1773::run(($t42 + $l6) & 0xFFFFFFFF, $l1, $l2, $l3, $l16);
$t44 = $t43 & 1;
if ($t44) { continue 1; }
break;
}
} while (false);
$__bloodpdfEngineG0 = ($l5 + 80) & 0xFFFFFFFF;
$s0 = $l7;
return $s0;
} while (false);
F48::run(680515104, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
