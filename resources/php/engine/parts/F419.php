<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F419 {
public static function run($l0, $l1, $l2, $l3, $l4, $l5, $l6, $l7, $l8, $l9, $l10, $l11, $l12, $l13) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l14 = 0.0;
$l15 = 0;
$l16 = 0;
$l17 = 0;
$l18 = 0.0;
$l19 = 0.0;
$l20 = 0;
$l21 = 0.0;
$l14 = 0.0;
do {
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t0 = F789::run($l12, $l13, (\is_int($v64 = $l0 + 1) ? $v64 : __add64($l0, 1)), $l1);
$l15 = $t0;
$t1 = !(($l15 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
do {
do {
$t2 = !(($l0 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$t3 = !(($l15 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t3) { break 2; }
$l16 = ($l0 & 0xFFFFFFFF);
$t4 = __loadI328U((($l10 + $l16) & 0xFFFFFFFF));
$l17 = $t4;
$t5 = __loadI328U((($l8 + (($l15 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t6 = F798::run($l17, $t5);
$t7 = (($t6 & 1) === 0);
if ($t7) { break 4; }
$t8 = !(($l0 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t8) { break 5; }
$t9 = !(($l0 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t9) { break 6; }
$l14 = 0.0;
do {
$l16 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$t10 = __loadF64((($l4 + $l16) & 0xFFFFFFFF));
$l18 = $t10;
$t11 = __loadF64((($l2 + $l16) & 0xFFFFFFFF));
$l19 = $l18 - $t11;
$t12 = (((int)(($l19 >= (0.0)))) === 0);
if ($t12) { break 1; }
$l14 = $l19;
$t13 = ($l19 != (0.0));
if ($t13) { break 1; }
$l14 = 0.0;
} while (false);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = F789::run($l12, $l13, (\is_int($v64 = $l0 + 1) ? $v64 : __add64($l0, 1)), $l1);
$l15 = $t14;
$t15 = !(($l15 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t15) { break 5; }
$t16 = !(($l0 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t16) { break 8; }
$t17 = !(($l15 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t17) { break 9; }
$l16 = ($l15 & 0xFFFFFFFF);
$t18 = __loadI328U((($l8 + $l16) & 0xFFFFFFFF));
$t19 = F798::run($l17, $t18);
$t20 = (($t19 & 1) === 0);
if ($t20) { break 5; }
$t21 = !(($l15 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN));
if ($t21) { break 10; }
$t22 = !(($l0 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t22) { break 11; }
do {
do {
$l20 = ($l16 << (3 & 31)) & 0xFFFFFFFF;
$t23 = __loadF64((($l2 + $l20) & 0xFFFFFFFF));
$l21 = $t23;
$l19 = $l21 - $l18;
$t24 = (((int)(($l19 >= (0.0)))) === 0);
if ($t24) { break 1; }
$t25 = ($l19 != (0.0));
if ($t25) { break 2; }
} while (false);
$l19 = 0.0;
} while (false);
do {
$t26 = F789::run($l12, $l13, (\is_int($v64 = $l15 + 1) ? $v64 : __add64($l15, 1)), $l1);
$l0 = $t26;
$t27 = !(($l0 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t27) { break 1; }
$t28 = !(($l15 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t28) { break 13; }
$t29 = !(($l0 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t29) { break 14; }
$t30 = __loadI328U((($l10 + $l16) & 0xFFFFFFFF));
$l17 = $t30;
$t31 = __loadI328U((($l8 + (($l0 & 0xFFFFFFFF))) & 0xFFFFFFFF));
$t32 = F798::run($l17, $t31);
$t33 = (($t32 & 1) === 0);
if ($t33) { break 1; }
$t34 = !(($l15 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t34) { break 15; }
$l14 = $l14 + $l19;
do {
do {
$t35 = __loadF64((($l4 + $l20) & 0xFFFFFFFF));
$l18 = $t35;
$l19 = $l18 - $l21;
$t36 = (((int)(($l19 >= (0.0)))) === 0);
if ($t36) { break 1; }
$t37 = ($l19 != (0.0));
if ($t37) { break 2; }
} while (false);
$l19 = 0.0;
} while (false);
$l14 = $l14 + $l19;
$l0 = $l15;
continue 2;
} while (false);
break;
}
$t38 = (($l15 ^ \PHP_INT_MIN) < ($l7 ^ \PHP_INT_MIN));
if ($t38) { break 3; }
F48::run(452605026, 122);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 17);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t39 = __loadF64((($l6 + (($l16 << (3 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l14 = ($l14 + $l19) + $t39;
} while (false);
$s0 = $l14;
return $s0;
} while (false);
F48::run(452605026, 28);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 31);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 60);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 68);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 71);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 89);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 92);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(452605026, 106);
throw new \RuntimeException('wasm trap: unreachable');
}
}
