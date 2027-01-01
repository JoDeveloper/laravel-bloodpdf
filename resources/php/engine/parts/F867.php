<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F867 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
do {
do {
$t0 = ($l1 !== $l3);
if ($t0) { break 1; }
$l4 = 1;
do {
$t1 = ((1 ^ \PHP_INT_MIN) < ($l1 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
do {
$t2 = ($l1 & 0xFFFFFFFF);
if ($t2 === 0) { break 4; } elseif ($t2 === 1) { break 1; } else { break 4; }
} while (false);
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t3 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l2) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$s0 = (int)(($t3 === $t4));
return $s0;
} while (false);
$t5 = ($l1 === 0);
if ($t5) { break 2; }
$l4 = $l0;
$l5 = $l2;
$l3 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = (\is_int($v64 = $l3 + 128) ? $v64 : __add64($l3, 128));
$t6 = !(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l6 = (\is_int($v64 = $l3 + 32) ? $v64 : __add64($l3, 32));
$t7 = !(($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t7) { break 1; }
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = (\is_int($v64 = $l3 + 16) ? $v64 : __add64($l3, 16));
$t8 = (($l1 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t8) { break 2; }
$l7 = 0;
$l3 = 16;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t9 = ($l3 === 0);
if ($t9) { break 2; }
$t10 = __loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t11 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l7 = $l7 | ((int)(($t10 !== $t11)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = ($l4 + 16) & 0xFFFFFFFF;
$l5 = ($l5 + 16) & 0xFFFFFFFF;
$l3 = $l6;
$t12 = (($l7 & 255) === 0);
if ($t12) { continue 1; }
break 7;
}
} while (false);
$l6 = 8;
do {
$l9 = $l3 | 8;
$t13 = (($l1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t13) { break 1; }
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l6 === 0);
if ($t14) { break 2; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $l8 | ((int)(($t15 !== $t16)));
$l4 = ($l4 + 1) & 0xFFFFFFFF;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l3 = $l9;
$t17 = $l8 & 255;
if ($t17) { break 6; }
} while (false);
$l6 = 4;
do {
do {
$l9 = (\is_int($v64 = $l3 + 4) ? $v64 : __add64($l3, 4));
$t18 = !(($l1 ^ \PHP_INT_MIN) < ($l9 ^ \PHP_INT_MIN));
if ($t18) { break 1; }
$l9 = $l3;
break 2;
} while (false);
$l5 = ($l3 & 0xFFFFFFFF);
$l4 = ($l2 + $l5) & 0xFFFFFFFF;
$l5 = ($l0 + $l5) & 0xFFFFFFFF;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l6 === 0);
if ($t19) { break 2; }
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l4) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t21 = \ord($__bloodpdfEngineM[$addr]);
$l8 = $l8 | ((int)(($t20 !== $t21)));
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l4 = ($l4 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t22 = $l8 & 255;
if ($t22) { break 6; }
} while (false);
$l3 = (\is_int($v64 = $l1 - $l9) ? $v64 : __sub64($l1, $l9));
$l3 = ((($l1 ^ \PHP_INT_MIN) < ($l3 ^ \PHP_INT_MIN))) ? 0 : $l3;
$l4 = ($l9 & 0xFFFFFFFF);
$l5 = ($l0 + $l4) & 0xFFFFFFFF;
$l8 = ($l2 + $l4) & 0xFFFFFFFF;
$l4 = 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t23 = ($l3 === 0);
if ($t23) { break 7; }
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
if (($addr = $l8) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t24 = \ord($__bloodpdfEngineM[$addr]);
$l7 = $t24;
if (($addr = $l5) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$l10 = $t25;
$l5 = ($l5 + 1) & 0xFFFFFFFF;
$l8 = ($l8 + 1) & 0xFFFFFFFF;
$t26 = ($l10 === $l7);
if ($t26) { continue 1; }
break 6;
}
} while (false);
$l7 = 0;
$l3 = 32;
$l8 = 0;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l3 === 0);
if ($t27) { break 2; }
$t28 = __loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t29 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l7 = $l7 | ((int)(($t28 !== $t29)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = ($l4 + 32) & 0xFFFFFFFF;
$l5 = ($l5 + 32) & 0xFFFFFFFF;
$l3 = $l6;
$t30 = (($l7 & 255) === 0);
if ($t30) { continue 1; }
break 4;
}
} while (false);
$l7 = 0;
$l3 = 32;
$l8 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t31 = ($l3 !== 0);
if ($t31) { break 1; }
$l10 = 0;
$l8 = 32;
$l3 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t32 = ($l3 !== 0);
if ($t32) { break 1; }
$l11 = 0;
$l8 = 64;
$l3 = 32;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$t33 = ($l3 !== 0);
if ($t33) { break 1; }
$l12 = 0;
$l8 = 96;
$l3 = 32;
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t34 = ($l3 === 0);
if ($t34) { break 2; }
$t35 = __loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t36 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l12 = $l12 | ((int)(($t35 !== $t36)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$l4 = ($l4 + 128) & 0xFFFFFFFF;
$l5 = ($l5 + 128) & 0xFFFFFFFF;
$l3 = $l6;
$t37 = ((((($l10 | $l7) | $l11) | $l12) & 255) === 0);
if ($t37) { continue 7; }
break 8;
} while (false);
$t38 = __loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t39 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l11 = $l11 | ((int)(($t38 !== $t39)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t40 = __loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t41 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l10 = $l10 | ((int)(($t40 !== $t41)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
} while (false);
$t42 = __loadI328U((($l4 + $l8) & 0xFFFFFFFF));
$t43 = __loadI328U((($l5 + $l8) & 0xFFFFFFFF));
$l7 = $l7 | ((int)(($t42 !== $t43)));
$l3 = (\is_int($v64 = $l3 + -1) ? $v64 : __add64($l3, -1));
$l8 = ($l8 + 1) & 0xFFFFFFFF;
continue 1;
}
break;
}
} while (false);
$l4 = 0;
} while (false);
return $l4;
}
}
