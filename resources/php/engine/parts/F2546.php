<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2546 {
public static function run($l0) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$l11 = 0;
$l12 = 0;
$l1 = 0;
do {
if (($addr = $l0 + 544) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t1 = $t0;
if ($t1) { break 1; }
if (($addr = $l0 + 448) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l2 = $t2;
$t3 = !((1 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t3) { break 1; }
$t4 = F2534::run($l0);
$l3 = $t4;
do {
do {
do {
do {
do {
if (($addr = $l0 + 280) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t5;
$t6 = !(($l3 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
if (($addr = $l0 + 272) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l5 = $t7;
$l3 = ($l5 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 26) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t8 = \ord($__bloodpdfEngineM[$addr]);
$t9 = ($t8 !== 1);
if ($t9) { break 6; }
if (($addr = $l0 + 400) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t10;
if (($addr = $l3 + 24) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l3 = $t11;
$t12 = !(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t12) { break 2; }
if (($addr = $l0 + 392) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l7 = $t13;
$l3 = ($l7 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l8 = $t14;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t15 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = (int)(($l8 < -6917529027641081856));
$l8 = __add64((($l9) ? (((($l8 >> 56) & 255)) & 31) : $t15), -2);
$t16 = ((3 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t16) { break 6; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l9) ? $l3 : $t17;
do {
do {
do {
$t18 = ($l8 & 0xFFFFFFFF);
if ($t18 === 0) { break 1; } elseif ($t18 === 1) { break 9; } elseif ($t18 === 2) { break 9; } elseif ($t18 === 3) { break 2; } else { break 1; }
} while (false);
$t19 = __loadI6416U($l3);
$t20 = ($t19 === 29300);
if ($t20) { break 2; }
break 8;
} while (false);
$t21 = __loadI6432U((($l3 + 1) & 0xFFFFFFFF));
$t22 = __loadI6432U($l3);
$l8 = ($t21 << (32 & 63)) | $t22;
$t23 = ($l8 === 7233173975518767220);
if ($t23) { break 1; }
$t24 = ($l8 === 7308324465885208948);
if ($t24) { break 1; }
$t25 = ($l8 === 8747238844642845300);
if ($t25) { break 1; }
$t26 = ($l8 !== 8390047116561442420);
if ($t26) { break 7; }
} while (false);
$l9 = ((((($l2 & 0xFFFFFFFF)) << (2 & 31)) & 0xFFFFFFFF) + 4294967292) & 0xFFFFFFFF;
$l8 = $l2;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t27 = ($l8 < 2);
if ($t27) { break 7; }
$l8 = (\is_int($v64 = $l8 + -1) ? $v64 : __add64($l8, -1));
$t28 = !(($l8 ^ \PHP_INT_MIN) < ($l2 ^ \PHP_INT_MIN));
if ($t28) { break 4; }
if (($addr = $l0 + 440) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t29 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t30 = __loadI32((($t29 + $l9) & 0xFFFFFFFF));
$l3 = $t30;
$l10 = $l3;
$t31 = !(($l10 ^ \PHP_INT_MIN) < ($l4 ^ \PHP_INT_MIN));
if ($t31) { break 5; }
$t32 = __loadI3216U((((($l5 + ((($l3 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 24) & 0xFFFFFFFF));
$l3 = $t32;
$t33 = !(($l3 ^ \PHP_INT_MIN) < ($l6 ^ \PHP_INT_MIN));
if ($t33) { break 6; }
do {
$l3 = ($l7 + ((($l3 * 24) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l11 = $t34;
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t35 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l12 = (int)(($l11 < -6917529027641081856));
$l11 = __add64((($l12) ? (((($l11 >> 56) & 255)) & 31) : $t35), -3);
$t36 = ((5 ^ \PHP_INT_MIN) < ($l11 ^ \PHP_INT_MIN));
if ($t36) { break 1; }
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l3 = ($l12) ? $l3 : $t37;
do {
do {
do {
do {
$t38 = ($l11 & 0xFFFFFFFF);
if ($t38 === 0) { break 3; } elseif ($t38 === 1) { break 4; } elseif ($t38 === 2) { break 1; } elseif ($t38 === 3) { break 5; } elseif ($t38 === 4) { break 5; } elseif ($t38 === 5) { break 2; } else { break 3; }
} while (false);
$t39 = F21::run($l3, 1058726, 5);
$t40 = $t39;
if ($t40) { break 4; }
$l1 = ($l10 << (32 & 63)) | 1;
break 11;
} while (false);
if (($addr = $l3) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t41 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t42 = ($t41 === 7310575213499737460);
if ($t42) { break 10; }
break 3;
} while (false);
$t43 = F21::run($l3, 1056717, 3);
$t44 = ($t43 === 0);
if ($t44) { break 9; }
break 2;
} while (false);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t46 = ($t45 === 1752457581);
if ($t46) { break 8; }
} while (false);
$l9 = ($l9 + 4294967292) & 0xFFFFFFFF;
continue 1;
}
} while (false);
F48::run(1661093569, 19);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1661093569, 34);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1661093569, 78);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1661093569, 84);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1661093569, 90);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return $l1;
}
}
