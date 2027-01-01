<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F848 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l2 = 0;
do {
if (($addr = $l0) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t0 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t1 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t2 = ($t0 != $t1);
if ($t2) { break 1; }
if (($addr = $l0 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t3 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 8) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t5 = ($t3 != $t4);
if ($t5) { break 1; }
if (($addr = $l0 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t6 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 16) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t8 = ($t6 != $t7);
if ($t8) { break 1; }
if (($addr = $l0 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t9 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 24) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t11 = ($t9 != $t10);
if ($t11) { break 1; }
$t12 = __loadF32($l0 + 32);
$t13 = __loadF32($l1 + 32);
$t14 = ($t12 != $t13);
if ($t14) { break 1; }
$t15 = __loadF32($l0 + 36);
$t16 = __loadF32($l1 + 36);
$t17 = ($t15 != $t16);
if ($t17) { break 1; }
$t18 = __loadF32($l0 + 40);
$t19 = __loadF32($l1 + 40);
$t20 = ($t18 != $t19);
if ($t20) { break 1; }
$t21 = __loadF32($l0 + 44);
$t22 = __loadF32($l1 + 44);
$t23 = ($t21 != $t22);
if ($t23) { break 1; }
if (($addr = $l0 + 48) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t24 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 48) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t26 = ($t24 !== $t25);
if ($t26) { break 1; }
if (($addr = $l0 + 50) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t27 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 50) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t28 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t29 = ($t27 !== $t28);
if ($t29) { break 1; }
if (($addr = $l0 + 52) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t30 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 52) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t31 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t32 = ($t30 !== $t31);
if ($t32) { break 1; }
if (($addr = $l0 + 54) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t33 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 54) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t34 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t35 = ($t33 !== $t34);
if ($t35) { break 1; }
if (($addr = $l0 + 56) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t36 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 56) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t37 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t38 = ($t36 !== $t37);
if ($t38) { break 1; }
if (($addr = $l0 + 58) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t39 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 58) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t40 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t41 = ($t39 !== $t40);
if ($t41) { break 1; }
if (($addr = $l0 + 60) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t42 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 60) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t43 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$t44 = ($t42 !== $t43);
if ($t44) { break 1; }
if (($addr = $l0 + 62) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t45 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 62) < 0 || $addr + 2 > $__bloodpdfEngineN) __oob($addr);
$t46 = \unpack('v', $__bloodpdfEngineM, $addr)[1];
$l2 = (int)(($t45 === $t46));
} while (false);
return $l2;
}
}
