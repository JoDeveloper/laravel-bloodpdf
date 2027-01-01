<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2340 {
public static function run($l0) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l1 = 0;
$l2 = 0;
$l1 = 0;
do {
if (($addr = $l0 + 3036) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t0 = \ord($__bloodpdfEngineM[$addr]);
$t1 = $t0;
if ($t1) { break 1; }
if (($addr = $l0 + 2792) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t2 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t3 = (((int)(($t2 >= (0.999)))) === 0);
if ($t3) { break 1; }
if (($addr = $l0 + 3041) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = F168::run($l0);
$l2 = $t6;
if (($addr = $l0) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t7 = \ord($__bloodpdfEngineM[$addr]);
$t8 = $t7 & 255;
if ($t8) { break 1; }
$t9 = $l2 & 1;
if ($t9) { break 1; }
$t10 = __loadI64((($l0 + 1936) & 0xFFFFFFFF));
$t11 = ($t10 !== 0);
if ($t11) { break 1; }
$t12 = F2013::run($l0);
$t13 = $t12 & 1;
if ($t13) { break 1; }
if (($addr = $l0 + 3044) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t14 = \ord($__bloodpdfEngineM[$addr]);
$t15 = $t14;
if ($t15) { break 1; }
if (($addr = $l0 + 3045) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t16 = \ord($__bloodpdfEngineM[$addr]);
$t17 = $t16;
if ($t17) { break 1; }
if (($addr = $l0 + 3047) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t18 = \ord($__bloodpdfEngineM[$addr]);
$t19 = $t18;
if ($t19) { break 1; }
if (($addr = $l0 + 3048) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t20 = \ord($__bloodpdfEngineM[$addr]);
$t21 = $t20;
if ($t21) { break 1; }
$t22 = __loadI64((($l0 + 1792) & 0xFFFFFFFF));
$t23 = ($t22 !== 0);
if ($t23) { break 1; }
$t24 = F1419::run(($l0 + 760) & 0xFFFFFFFF);
$t25 = (($t24 & 1) === 0);
if ($t25) { break 1; }
if (($addr = $l0 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t26 = \ord($__bloodpdfEngineM[$addr]);
$t27 = $t26;
if ($t27) { break 1; }
if (($addr = $l0 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t28 = \ord($__bloodpdfEngineM[$addr]);
$t29 = $t28;
if ($t29) { break 1; }
if (($addr = $l0 + 1016) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t30 = \ord($__bloodpdfEngineM[$addr]);
$t31 = $t30;
if ($t31) { break 1; }
if (($addr = $l0 + 3109) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t32 = \ord($__bloodpdfEngineM[$addr]);
$t33 = ($t32 === 3);
if ($t33) { break 1; }
$t34 = __loadI64((($l0 + 2536) & 0xFFFFFFFF));
$t35 = ($t34 !== 0);
if ($t35) { break 1; }
if (($addr = $l0 + 3111) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t36 = \ord($__bloodpdfEngineM[$addr]);
$t37 = $t36;
if ($t37) { break 1; }
if (($addr = $l0 + 3038) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t38 = \ord($__bloodpdfEngineM[$addr]);
$t39 = $t38;
if ($t39) { break 1; }
if (($addr = $l0 + 3039) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t40 = \ord($__bloodpdfEngineM[$addr]);
$t41 = $t40;
if ($t41) { break 1; }
if (($addr = $l0 + 3040) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t42 = \ord($__bloodpdfEngineM[$addr]);
$t43 = $t42;
if ($t43) { break 1; }
if (($addr = $l0 + 2760) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t44 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t45 = (((int)(($t44 <= (0.0)))) === 0);
if ($t45) { break 1; }
$l1 = 1;
} while (false);
return $l1;
}
}
