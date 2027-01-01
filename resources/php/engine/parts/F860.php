<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F860 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
$t0 = ($l1 === $l3);
if ($t0) { break 1; }
$l4 = 0;
break 2;
} while (false);
$l1 = (\is_int($v64 = $l1 + 1) ? $v64 : __add64($l1, 1));
$l5 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l1 = (\is_int($v64 = $l1 + -1) ? $v64 : __add64($l1, -1));
$t1 = (((int)(($l1 === 0))) === 0);
if ($t1) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$l4 = 0;
$l6 = ($l0 + $l5) & 0xFFFFFFFF;
$t2 = __loadI328U((($l6 + 48) & 0xFFFFFFFF));
$l7 = ($l2 + $l5) & 0xFFFFFFFF;
$t3 = __loadI328U((($l7 + 48) & 0xFFFFFFFF));
$t4 = ($t2 !== $t3);
if ($t4) { break 2; }
if (($addr = $l6) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l7) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t7 = ($t5 != $t6);
if ($t7) { break 2; }
$t8 = __loadF64((($l6 + 8) & 0xFFFFFFFF));
$t9 = __loadF64((($l7 + 8) & 0xFFFFFFFF));
$t10 = ($t8 != $t9);
if ($t10) { break 2; }
$t11 = __loadF64((($l6 + 16) & 0xFFFFFFFF));
$t12 = __loadF64((($l7 + 16) & 0xFFFFFFFF));
$t13 = ($t11 != $t12);
if ($t13) { break 2; }
$t14 = __loadI328U((($l6 + 49) & 0xFFFFFFFF));
$t15 = __loadI328U((($l7 + 49) & 0xFFFFFFFF));
$t16 = ($t14 !== $t15);
if ($t16) { break 2; }
$t17 = __loadI328U((($l6 + 50) & 0xFFFFFFFF));
$t18 = __loadI328U((($l7 + 50) & 0xFFFFFFFF));
$t19 = ($t17 !== $t18);
if ($t19) { break 2; }
$t20 = __loadI328U((($l6 + 51) & 0xFFFFFFFF));
$t21 = __loadI328U((($l7 + 51) & 0xFFFFFFFF));
$t22 = ($t20 !== $t21);
if ($t22) { break 2; }
$t23 = __loadI328U((($l6 + 52) & 0xFFFFFFFF));
$t24 = __loadI328U((($l7 + 52) & 0xFFFFFFFF));
$t25 = ($t23 !== $t24);
if ($t25) { break 2; }
$t26 = __loadI328U((($l6 + 53) & 0xFFFFFFFF));
$t27 = __loadI328U((($l7 + 53) & 0xFFFFFFFF));
$t28 = ($t26 !== $t27);
if ($t28) { break 2; }
$t29 = __loadI328U((($l6 + 54) & 0xFFFFFFFF));
$t30 = __loadI328U((($l7 + 54) & 0xFFFFFFFF));
$t31 = ($t29 !== $t30);
if ($t31) { break 2; }
$t32 = __loadI328U((($l6 + 55) & 0xFFFFFFFF));
$t33 = __loadI328U((($l7 + 55) & 0xFFFFFFFF));
$t34 = ($t32 !== $t33);
if ($t34) { break 2; }
$t35 = __loadI328U((($l6 + 56) & 0xFFFFFFFF));
$t36 = __loadI328U((($l7 + 56) & 0xFFFFFFFF));
$t37 = ($t35 !== $t36);
if ($t37) { break 2; }
$t38 = __loadF64((($l6 + 24) & 0xFFFFFFFF));
$t39 = __loadF64((($l7 + 24) & 0xFFFFFFFF));
$t40 = ($t38 != $t39);
if ($t40) { break 2; }
$t41 = __loadF64((($l6 + 32) & 0xFFFFFFFF));
$t42 = __loadF64((($l7 + 32) & 0xFFFFFFFF));
$t43 = ($t41 != $t42);
if ($t43) { break 2; }
$l5 = ($l5 + 64) & 0xFFFFFFFF;
$t44 = __loadF64((($l6 + 40) & 0xFFFFFFFF));
$t45 = __loadF64((($l7 + 40) & 0xFFFFFFFF));
$t46 = ($t44 == $t45);
if ($t46) { continue 1; }
break;
}
} while (false);
return $l4;
}
}
