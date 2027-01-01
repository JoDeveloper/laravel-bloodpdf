<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F514 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
global $__bloodpdfEngineG0;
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
$l14 = 0.0;
$l15 = 0.0;
$l16 = 0.0;
$l17 = 0.0;
$l18 = 0.0;
$l4 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l4;
do {
do {
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = !(($l5 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
$l6 = 0.0;
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = ($t3 + ((($l5 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t4 = __loadI64((($l7 + 2352) & 0xFFFFFFFF));
$l8 = $t4;
$t5 = __loadI64((($l7 + 2344) & 0xFFFFFFFF));
$t6 = (((($l8 < -6917529027641081856)) ? (((($l8 >> 56) & 255)) & 31) : $t5) !== 0);
if ($t6) { break 3; }
if (($addr = $l7 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = ($t7 === 3);
if ($t8) { break 3; }
$l6 = 0.0;
do {
do {
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$l5 = $t9;
$t10 = ($l5 + 4294967293) & 0xFFFFFFFF;
if ($t10 === 0) { break 1; } elseif ($t10 === 1) { break 2; } elseif ($t10 === 2) { break 2; } elseif ($t10 === 3) { break 2; } elseif ($t10 === 4) { break 3; } elseif ($t10 === 5) { break 3; } elseif ($t10 === 6) { break 3; } elseif ($t10 === 7) { break 3; } else { break 2; }
} while (false);
if (($addr = $l1 + 3080) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 3088) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t12;
F410::run($l4, $l0, ($l1 + 2000) & 0xFFFFFFFF, (($l8 === 0)) ? 1298688 : $t11, $l8);
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t13 + $t14;
break 2;
} while (false);
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t15 + $t16;
} while (false);
$t17 = ($l2 > 255);
if ($t17) { break 2; }
if (($addr = $l7 + 3039) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = $t18;
if ($t19) { break 2; }
do {
do {
$t20 = ($l5 === 11);
if ($t20) { break 1; }
$t21 = $l5;
if ($t21) { break 2; }
} while (false);
$l5 = ($l1 + 1752) & 0xFFFFFFFF;
$t22 = __loadI6416U($l0 + 100);
$t23 = __loadI6432U($l0 + 96);
$l8 = $t23;
$l9 = (\is_int($v64 = $t22 + $l8) ? $v64 : __add64($t22, $l8));
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t24 = ($l9 === $l8);
if ($t24) { break 2; }
$t25 = F516::run($l5, $l8);
$l10 = $t25;
$t26 = F131::run($l5, $l8);
$l11 = $t26;
$l8 = (\is_int($v64 = $l8 + 1) ? $v64 : __add64($l8, 1));
$l10 = $l10 + $l11;
$t27 = ($l6 > $l10);
if ($t27) { continue 1; }
$t28 = ($l10 != $l10);
if ($t28) { continue 1; }
$l6 = (($l6 == $l10)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1]) : $l10;
continue 1;
}
} while (false);
$l12 = ($l2 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l13 = $t29;
$l8 = 0;
$l3 = $l3 & 1;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l5 = __mul32((($l8 & 0xFFFFFFFF)), 104);
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l9 = $l8;
$t30 = ($l13 === $l9);
if ($t30) { break 6; }
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = $t31;
$t32 = ($l3 === 0);
if ($t32) { break 2; }
$l8 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l2 = ($l2 + $l5) & 0xFFFFFFFF;
$l5 = ($l5 + 104) & 0xFFFFFFFF;
$t33 = __loadI328U((($l2 + 103) & 0xFFFFFFFF));
$t34 = $t33 & 16;
if ($t34) { continue 1; }
break;
}
$l8 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
break 2;
} while (false);
$l8 = (\is_int($v64 = $l9 + 1) ? $v64 : __add64($l9, 1));
$l2 = ($l2 + $l5) & 0xFFFFFFFF;
} while (false);
$t35 = F514::run($l2, $l1, $l12, 0);
$l10 = $t35;
$t36 = ($l6 > $l10);
if ($t36) { continue 1; }
$t37 = ($l10 != $l10);
if ($t37) { continue 1; }
$l6 = (($l6 == $l10)) ? (\unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1]) : $l10;
continue 1;
}
} while (false);
F48::run(11045740, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$t38 = F168::run($l7);
$t39 = (($t38 & 1) === 0);
if ($t39) { break 1; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l10 = $t40;
$t41 = (((int)(($l10 > (0.0)))) === 0);
if ($t41) { break 1; }
F517::run($l4, $l7, $l0);
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l14 = $t42;
do {
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l15 = $t43;
$l10 = $l10 + $l15;
$t44 = ($l10 > $l6);
if ($t44) { break 1; }
$t45 = ($l6 != $l6);
if ($t45) { break 1; }
do {
$t46 = ($l10 == $l6);
if ($t46) { break 1; }
$l10 = $l6;
break 2;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l6))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
} while (false);
if (($addr = $l4 + 32) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t47 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l16 = $t47;
if (($addr = $l4) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t48 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l6 = $t48;
$l17 = $l10 * $l6;
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l4 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$l18 = $t50;
$l10 = ($l14 + $t49) * $l18;
$l11 = $l16 + ($l17 + $l10);
$l6 = $l15 * $l6;
$l10 = $l16 + ($l6 + $l10);
do {
$l14 = $l14 * $l18;
$l6 = $l16 + ($l6 + $l14);
$l16 = $l16 + ($l17 + $l14);
$t51 = ($l6 > $l16);
if ($t51) { break 1; }
$t52 = ($l16 != $l16);
if ($t52) { break 1; }
do {
$t53 = ($l6 == $l16);
if ($t53) { break 1; }
$l6 = $l16;
break 2;
} while (false);
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l16))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1];
} while (false);
do {
$t54 = ($l10 > $l11);
if ($t54) { break 1; }
$t55 = ($l11 != $l11);
if ($t55) { break 1; }
do {
$t56 = ($l10 == $l11);
if ($t56) { break 1; }
$l10 = $l11;
break 2;
} while (false);
$l10 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l11))[1]) & (\unpack('q', \pack('e', $l10))[1]))))[1];
} while (false);
$t57 = ($l6 > $l10);
if ($t57) { break 1; }
$t58 = ($l10 != $l10);
if ($t58) { break 1; }
do {
$t59 = ($l6 == $l10);
if ($t59) { break 1; }
$l6 = $l10;
break 2;
} while (false);
$l6 = \unpack('e', \pack('q', ((\unpack('q', \pack('e', $l10))[1]) & (\unpack('q', \pack('e', $l6))[1]))))[1];
} while (false);
$__bloodpdfEngineG0 = ($l4 + 48) & 0xFFFFFFFF;
return $l6;
}
}
