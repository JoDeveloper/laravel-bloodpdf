<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F779 {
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
do {
do {
$t0 = ($l3 >= 256);
if ($t0) { break 1; }
do {
if (($addr = $l1 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 84) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l4 = $t2;
$t3 = !(($l4 ^ \PHP_INT_MIN) < ($t1 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
if (($addr = $l1 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = ($t4 + ((($l4 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l5 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t5 = \ord($__bloodpdfEngineM[$addr]);
$t6 = (($t5 & 6) === 2);
if ($t6) { break 2; }
$l4 = 1;
$t7 = F566::run($l0, $l1);
$t8 = $t7 & 1;
if ($t8) { break 2; }
if (($addr = $l5 + 3082) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t9 = \ord($__bloodpdfEngineM[$addr]);
$t10 = F416::run($t9);
$t11 = $t10 & 1;
if ($t11) { break 3; }
$l4 = 1;
if (($addr = $l5 + 3083) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t12 = \ord($__bloodpdfEngineM[$addr]);
$t13 = F416::run($t12);
$t14 = $t13 & 1;
if ($t14) { break 3; }
do {
if (($addr = $l5 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t15 = \ord($__bloodpdfEngineM[$addr]);
$t16 = $t15;
if ($t16) { break 1; }
do {
if (($addr = $l0 + 102) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t17 = \ord($__bloodpdfEngineM[$addr]);
$t18 = ($t17 + 4294967295) & 0xFFFFFFFF;
if ($t18 === 0) { break 2; } elseif ($t18 === 1) { break 1; } elseif ($t18 === 2) { break 2; } else { break 1; }
} while (false);
if (($addr = $l5 + 2352) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t19;
if (($addr = $l5 + 2344) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = (int)(($l6 < -6917529027641081856));
$l8 = ($l7) ? (((($l6 >> 56) & 255)) & 31) : $t20;
if (($addr = $l2 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t21;
if (($addr = $l2 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(($l6 < -6917529027641081856));
$t23 = ($l8 !== (($l9) ? (((($l6 >> 56) & 255)) & 31) : $t22));
if ($t23) { break 4; }
$l10 = ($l5 + 2336) & 0xFFFFFFFF;
do {
$t24 = (((int)(($l8 === 0))) === 0);
if ($t24) { break 1; }
$l2 = $l10;
break 2;
} while (false);
if (($addr = $l2) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l9 = ($l9) ? $l2 : $t25;
$l2 = $l10;
if (($addr = $l5 + 2336) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t26 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t27 = F21::run(($l7) ? $l10 : $t26, $l9, ($l8 & 0xFFFFFFFF));
$t28 = $t27;
if ($t28) { break 4; }
} while (false);
$l5 = ($l3 + 1) & 0xFFFFFFFF;
if (($addr = $l0 + 40) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = (\is_int($v64 = $t29 + 1) ? $v64 : __add64($t29, 1));
$l3 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = (\is_int($v64 = $l6 + -1) ? $v64 : __add64($l6, -1));
$t30 = ($l6 === 0);
if ($t30) { break 3; }
$l4 = 1;
if (($addr = $l0 + 32) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$t32 = F779::run(($t31 + $l3) & 0xFFFFFFFF, $l1, $l2, $l5);
$t33 = $t32 & 1;
if ($t33) { break 4; }
continue 1;
}
} while (false);
F48::run(1489423291, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = 0;
} while (false);
return $l4;
}
}
