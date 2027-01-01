<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1165 {
public static function run($l0, $l1, $l2) {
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
$l11 = 0;
$l3 = ($__bloodpdfEngineG0 - 80) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $l1;
$t1 = !(($l4 ^ \PHP_INT_MIN) < ($t0 ^ \PHP_INT_MIN));
if ($t1) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t3 = __loadI328U((((($t2 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 27) & 0xFFFFFFFF));
$l5 = $t3;
F873::run(($l3 + 8) & 0xFFFFFFFF, ($l0 + 1472) & 0xFFFFFFFF, $l1);
if (($addr = $l3 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l6 = $t4;
__storeI64($l3 + 72, $l6);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l7 = $t5;
__storeI64($l3 + 64, $l7);
if (($addr = $l3 + 12) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 60, $t6);
if (($addr = $l3 + 8) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l8 = $t7;
__storeI32($l3 + 56, $l8);
$l9 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t9 = !(($l4 ^ \PHP_INT_MIN) < ($t8 ^ \PHP_INT_MIN));
if ($t9) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t11 = __loadI32((($t10 + (($l1 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l9 = $t11;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t13 = !(($l9 ^ \PHP_INT_MIN) < ($t12 ^ \PHP_INT_MIN));
if ($t13) { break 2; }
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l10 = $t14;
$l11 = 1;
do {
do {
$t15 = F1166::run(($l3 + 56) & 0xFFFFFFFF, $l5);
$t16 = (($t15 & 1) === 0);
if ($t16) { break 1; }
$t17 = ($l6 < 1);
if ($t17) { break 2; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
break 2;
} while (false);
do {
do {
do {
do {
do {
do {
do {
do {
do {
$t18 = (($l2 & 255) + 4294967295) & 0xFFFFFFFF;
if ($t18 === 0) { break 1; } elseif ($t18 === 1) { break 9; } elseif ($t18 === 2) { break 9; } elseif ($t18 === 3) { break 2; } elseif ($t18 === 4) { break 3; } elseif ($t18 === 5) { break 4; } elseif ($t18 === 6) { break 5; } elseif ($t18 === 7) { break 6; } elseif ($t18 === 8) { break 7; } elseif ($t18 === 9) { break 9; } elseif ($t18 === 10) { break 9; } elseif ($t18 === 11) { break 9; } elseif ($t18 === 12) { break 9; } elseif ($t18 === 13) { break 9; } elseif ($t18 === 14) { break 9; } elseif ($t18 === 15) { break 9; } elseif ($t18 === 16) { break 8; } else { break 9; }
} while (false);
$l11 = 1;
$t19 = ($l6 < 1);
if ($t19) { break 9; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
break 9;
} while (false);
$l11 = 1;
$t20 = ($l6 < 1);
if ($t20) { break 8; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
break 8;
} while (false);
$l11 = 1;
$t21 = ($l6 < 1);
if ($t21) { break 7; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
break 7;
} while (false);
$l11 = 1;
$t22 = ($l6 < 1);
if ($t22) { break 6; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
break 6;
} while (false);
$l11 = 1;
$t23 = ($l6 < 1);
if ($t23) { break 5; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
break 5;
} while (false);
$l11 = 1;
$t24 = ($l6 < 1);
if ($t24) { break 4; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
break 4;
} while (false);
$l11 = 1;
$t25 = ($l6 < 1);
if ($t25) { break 3; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
break 3;
} while (false);
$l11 = 1;
$t26 = ($l6 < 1);
if ($t26) { break 2; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
break 2;
} while (false);
$l11 = 1;
do {
$l9 = ($l10 + ((($l9 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t27 = F923::run($l9);
$t28 = (($t27 & 1) === 0);
if ($t28) { break 1; }
$t29 = ($l6 < 1);
if ($t29) { break 2; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
break 2;
} while (false);
do {
if (($addr = $l9 + 3048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = ($t30 !== 1);
if ($t31) { break 1; }
$l11 = 1;
$t32 = ($l6 < 1);
if ($t32) { break 2; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
break 2;
} while (false);
$l11 = 1;
do {
if (($addr = $l9 + 3047) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t33 = \ord($__bloodpdfEngineM[$addr]);
$t34 = ($t33 !== 1);
if ($t34) { break 1; }
$t35 = ($l6 < 1);
if ($t35) { break 2; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
break 2;
} while (false);
do {
if (($addr = $l9 + 3095) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = ($t36 !== 1);
if ($t37) { break 1; }
$l11 = 1;
$t38 = ($l6 < 1);
if ($t38) { break 2; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
break 2;
} while (false);
$l9 = 0;
do {
$l11 = (int)(($l6 < -6917529027641081856));
$t39 = ((($l11) ? (((($l6 >> 56) & 255)) & 31) : $l7) !== 8);
if ($t39) { break 1; }
$t40 = __loadI64((($l11) ? (($l3 + 56) & 0xFFFFFFFF) : $l8));
$l9 = (int)(($t40 === 8387236756199926118));
} while (false);
do {
$t41 = ($l6 < 1);
if ($t41) { break 1; }
F64::run(($l3 + 56) & 0xFFFFFFFF);
} while (false);
$l11 = 1;
$t42 = $l9;
if ($t42) { break 1; }
F1167::run(($l3 + 32) & 0xFFFFFFFF, $l0, $l1);
if (($addr = $l3 + 32) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
$l11 = $t43;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 80) & 0xFFFFFFFF;
$s0 = $l11;
return $s0;
} while (false);
F48::run(581545023, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(581545023, 18);
throw new \RuntimeException('wasm trap: unreachable');
}
}
