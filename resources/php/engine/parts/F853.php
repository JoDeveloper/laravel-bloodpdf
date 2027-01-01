<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F853 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
if (($addr = $l1) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$l2 = $t0;
do {
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t1 = \ord($__bloodpdfEngineM[$addr]);
$t2 = $t1;
if ($t2) { break 1; }
$s0 = (int)((($l2 & 255) === 0));
return $s0;
} while (false);
do {
$t3 = (($l2 & 1) === 0);
if ($t3) { break 1; }
if (($addr = $l0 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t4 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 88) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t5 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t6 = ($t4 != $t5);
if ($t6) { break 1; }
if (($addr = $l0 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t7 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 96) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t8 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t9 = ($t7 != $t8);
if ($t9) { break 1; }
if (($addr = $l0 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t10 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 104) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t11 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t12 = ($t10 != $t11);
if ($t12) { break 1; }
if (($addr = $l0 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 112) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t14 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t15 = ($t13 != $t14);
if ($t15) { break 1; }
if (($addr = $l0 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t16 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 120) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t18 = ($t16 != $t17);
if ($t18) { break 1; }
if (($addr = $l0 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t19 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 128) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t20 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t21 = ($t19 != $t20);
if ($t21) { break 1; }
if (($addr = $l0 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t22 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 136) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t23 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t24 = ($t22 != $t23);
if ($t24) { break 1; }
if (($addr = $l0 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t25 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 144) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = ($t25 !== $t26);
if ($t27) { break 1; }
if (($addr = $l0 + 145) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 145) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t29 = \ord($__bloodpdfEngineM[$addr]);
$t30 = ($t28 !== $t29);
if ($t30) { break 1; }
if (($addr = $l0 + 146) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t31 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 146) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$t33 = ($t31 !== $t32);
if ($t33) { break 1; }
if (($addr = $l0 + 147) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t34 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 147) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t35 = \ord($__bloodpdfEngineM[$addr]);
$t36 = ($t34 !== $t35);
if ($t36) { break 1; }
if (($addr = $l0 + 148) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t37 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 148) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$t39 = ($t37 !== $t38);
if ($t39) { break 1; }
if (($addr = $l0 + 149) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 149) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t41 = \ord($__bloodpdfEngineM[$addr]);
$t42 = ($t40 !== $t41);
if ($t42) { break 1; }
if (($addr = $l0 + 150) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t43 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 150) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t44 = \ord($__bloodpdfEngineM[$addr]);
$t45 = ($t43 !== $t44);
if ($t45) { break 1; }
if (($addr = $l0 + 151) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t46 = \ord($__bloodpdfEngineM[$addr]);
if (($addr = $l1 + 151) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t47 = \ord($__bloodpdfEngineM[$addr]);
$t48 = ($t46 !== $t47);
if ($t48) { break 1; }
if (($addr = $l0 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t49 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l0 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t50 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l3 = $t50;
if (($addr = $l1 + 64) < 0 || $addr + 4 > $__bloodpdfEngineN) __oob($addr);
$t51 = \unpack('V', $__bloodpdfEngineM, $addr)[1];
if (($addr = $l1 + 72) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t52 = \unpack('P', $__bloodpdfEngineM, $addr)[1];
$l4 = $t52;
$t53 = F866::run((($l3 === 0)) ? 1298688 : $t49, $l3, (($l4 === 0)) ? 1298688 : $t51, $l4);
$s0 = $t53;
return $s0;
} while (false);
return 0;
}
}
