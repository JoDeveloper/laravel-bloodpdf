<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2124 {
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
$l11 = 0;
$l12 = 0;
$l13 = 0;
$l3 = ($__bloodpdfEngineG0 - 48) & 0xFFFFFFFF;
$__bloodpdfEngineG0 = $l3;
do {
do {
$t0 = ($l2 >= 256);
if ($t0) { break 1; }
$l4 = 4294967295;
do {
if (($addr = $l0 + 1624) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l5 = $t1;
$t2 = !(($l1 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t2) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t4 = __loadI32((((($t3 + ((($l1 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF) + 4) & 0xFFFFFFFF));
$l4 = $t4;
} while (false);
$l6 = ($l0 + 1472) & 0xFFFFFFFF;
$l7 = ($l2 + 1) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t5 = ($l4 === 4294967295);
if ($t5) { break 2; }
do {
do {
do {
do {
do {
$l8 = $l4;
$t6 = !(($l8 ^ \PHP_INT_MIN) < ($l5 ^ \PHP_INT_MIN));
if ($t6) { break 1; }
if (($addr = $l0 + 1616) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l2 = ($t7 + ((($l4 * 28) & 0xFFFFFFFF))) & 0xFFFFFFFF;
$t8 = __loadI328U((($l2 + 26) & 0xFFFFFFFF));
$t9 = ($t8 !== 1);
if ($t9) { break 5; }
F873::run($l3, $l6, $l4);
if (($addr = $l3 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l9 = $t10;
__storeI64($l3 + 40, $l9);
if (($addr = $l3 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l10 = $t11;
__storeI64($l3 + 32, $l10);
if (($addr = $l3 + 4) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t12 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
__storeI32($l3 + 28, $t12);
if (($addr = $l3) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l11 = $t13;
__storeI32($l3 + 24, $l11);
do {
$t14 = F1353::run(($l3 + 24) & 0xFFFFFFFF);
$t15 = $t14 & 1;
if ($t15) { break 1; }
$l1 = 0;
do {
if (($addr = $l0 + 1424) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t17 = !(($l8 ^ \PHP_INT_MIN) < ($t16 ^ \PHP_INT_MIN));
if ($t17) { break 1; }
if (($addr = $l0 + 1416) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t18 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$t19 = __loadI32((($t18 + (($l4 << (2 & 31)) & 0xFFFFFFFF)) & 0xFFFFFFFF));
$l1 = $t19;
} while (false);
if (($addr = $l0 + 264) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$t21 = !(($l1 ^ \PHP_INT_MIN) < ($t20 ^ \PHP_INT_MIN));
if ($t21) { break 3; }
do {
do {
do {
do {
if (($addr = $l0 + 256) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
$l1 = ($t22 + ((($l1 * 3128) & 0xFFFFFFFF))) & 0xFFFFFFFF;
if (($addr = $l1 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t23 = \ord($__bloodpdfEngineM[$addr]);
$l12 = $t23;
$t24 = ($l12 === 20);
if ($t24) { break 1; }
if (($addr = $l1 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
$t26 = ($t25 + 4294967294) & 0xFFFFFFFF;
if ($t26 === 0) { break 2; } elseif ($t26 === 1) { break 3; } else { break 4; }
} while (false);
$t27 = ($l9 >= 1);
if ($t27) { break 8; }
break 9;
} while (false);
$t28 = ($l9 >= 1);
if ($t28) { break 7; }
break 8;
} while (false);
$t29 = ($l9 >= 1);
if ($t29) { break 6; }
break 7;
} while (false);
do {
if (($addr = $l1 + 3087) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = ($t30 === 0);
if ($t31) { break 1; }
$t32 = ($l9 >= 1);
if ($t32) { break 6; }
break 7;
} while (false);
$t33 = ($l12 !== 2);
if ($t33) { break 4; }
do {
$l13 = (int)(($l9 < -6917529027641081856));
$l8 = __add64((($l13) ? (((($l9 >> 56) & 255)) & 31) : $l10), -2);
$t34 = ((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t34) { break 1; }
$l13 = ($l13) ? (($l3 + 24) & 0xFFFFFFFF) : $l11;
do {
do {
$t35 = ($l8 & 0xFFFFFFFF);
if ($t35 === 0) { break 1; } elseif ($t35 === 1) { break 2; } else { break 1; }
} while (false);
if (($addr = $l13) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t37 = ($t36 === 29282);
if ($t37) { break 6; }
break 2;
} while (false);
$t38 = F21::run($l13, 1053963, 3);
$t39 = ($t38 === 0);
if ($t39) { break 5; }
} while (false);
$t40 = __loadI328U((($l2 + 27) & 0xFFFFFFFF));
$t41 = F1166::run(($l3 + 24) & 0xFFFFFFFF, $t40);
$t42 = $t41 & 1;
if ($t42) { break 4; }
do {
$t43 = ($l9 < 1);
if ($t43) { break 1; }
F64::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
$l11 = 1;
$t44 = F2124::run($l0, $l4, $l7);
$t45 = $t44 & 1;
if ($t45) { break 9; }
break 6;
} while (false);
$t46 = ($l9 < 1);
if ($t46) { break 5; }
break 4;
} while (false);
F48::run(984865849, 22);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(984865849, 40);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
do {
do {
do {
do {
do {
$t47 = F1202::run($l12);
$t48 = $t47 & 1;
if ($t48) { break 1; }
$l4 = (int)(($l9 < -6917529027641081856));
$l8 = __add64((($l4) ? (((($l9 >> 56) & 255)) & 31) : $l10), -2);
$t49 = ((1 ^ \PHP_INT_MIN) < ($l8 ^ \PHP_INT_MIN));
if ($t49) { break 4; }
$l4 = ($l4) ? (($l3 + 24) & 0xFFFFFFFF) : $l11;
$t50 = ($l8 & 0xFFFFFFFF);
if ($t50 === 0) { break 2; } elseif ($t50 === 1) { break 3; } else { break 2; }
} while (false);
$t51 = ($l9 >= 1);
if ($t51) { break 5; }
break 6;
} while (false);
if (($addr = $l4) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t53 = ($t52 === 29282);
if ($t53) { break 3; }
break 2;
} while (false);
$t54 = F21::run($l4, 1053963, 3);
$t55 = $t54;
if ($t55) { break 1; }
$t56 = ($l9 >= 1);
if ($t56) { break 3; }
break 4;
} while (false);
$t57 = F1228::run(($l3 + 24) & 0xFFFFFFFF);
$l4 = $t57;
do {
$t58 = ($l9 < 1);
if ($t58) { break 1; }
F64::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
$l11 = 1;
$t59 = (($l4 & 1) === 0);
if ($t59) { break 6; }
if (($addr = $l1 + 3035) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t60 = \ord($__bloodpdfEngineM[$addr]);
$t61 = ($t60 === 0);
if ($t61) { break 6; }
break 3;
} while (false);
$t62 = ($l9 < 1);
if ($t62) { break 2; }
} while (false);
F64::run(($l3 + 24) & 0xFFFFFFFF);
} while (false);
$t63 = __loadI32((($l2 + 8) & 0xFFFFFFFF));
$l4 = $t63;
continue 1;
}
} while (false);
$l11 = 0;
} while (false);
$__bloodpdfEngineG0 = ($l3 + 48) & 0xFFFFFFFF;
return $l11;
}
}
