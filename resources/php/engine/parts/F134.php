<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F134 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = 1;
do {
$t0 = __loadI328U((($l0 + 3027) & 0xFFFFFFFF));
$t1 = $t0;
if ($t1) { break 1; }
if (($addr = $l0 + 600) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t2 = \ord($__bloodpdfEngineM[$addr]);
$t3 = $t2;
if ($t3) { break 1; }
if (($addr = $l0 + 176) < 0 || $addr + 1 > $__bloodpdfEngineN) __oob($addr);
$t4 = \ord($__bloodpdfEngineM[$addr]);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = __loadI64((($l0 + 2520) & 0xFFFFFFFF));
$l3 = $t6;
$t7 = __loadI64((($l0 + 2512) & 0xFFFFFFFF));
$t8 = (((($l3 < -6917529027641081856)) ? (((($l3 >> 56) & 255)) & 31) : $t7) !== 0);
if ($t8) { break 1; }
$t9 = __loadI64((($l0 + 1792) & 0xFFFFFFFF));
$t10 = ($t9 !== 0);
if ($t10) { break 1; }
$l2 = 1;
$t11 = F2013::run($l0);
$t12 = $t11 & 1;
if ($t12) { break 1; }
if (($addr = $l0 + 2696) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t13 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t14 = __loadI328U((($l0 + 2708) & 0xFFFFFFFF));
$t15 = F941::run($t13, $t14);
$t16 = ($t15 > (0.0));
if ($t16) { break 1; }
if (($addr = $l0 + 2712) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t17 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t18 = __loadI328U((($l0 + 2724) & 0xFFFFFFFF));
$t19 = F941::run($t17, $t18);
$t20 = ($t19 > (0.0));
if ($t20) { break 1; }
if (($addr = $l0 + 2728) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t21 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t22 = __loadI328U((($l0 + 2740) & 0xFFFFFFFF));
$t23 = F941::run($t21, $t22);
$t24 = ($t23 > (0.0));
if ($t24) { break 1; }
if (($addr = $l0 + 2744) < 0 || $addr + 8 > $__bloodpdfEngineN) __oob($addr);
$t25 = \unpack('e', $__bloodpdfEngineM, $addr)[1];
$t26 = __loadI328U((($l0 + 2756) & 0xFFFFFFFF));
$t27 = F941::run($t25, $t26);
$t28 = ($t27 > (0.0));
if ($t28) { break 1; }
$t29 = F252::run(($l0 + 1760) & 0xFFFFFFFF, $l1);
$t30 = ($t29 > (0.0));
if ($t30) { break 1; }
$t31 = F252::run(($l0 + 1712) & 0xFFFFFFFF, $l1);
$t32 = ($t31 > (0.0));
if ($t32) { break 1; }
$t33 = F252::run(($l0 + 1688) & 0xFFFFFFFF, $l1);
$t34 = ($t33 > (0.0));
if ($t34) { break 1; }
$t35 = F252::run(($l0 + 1736) & 0xFFFFFFFF, $l1);
$t36 = ($t35 > (0.0));
if ($t36) { break 1; }
do {
$t37 = __loadI328U((($l0 + 1680) & 0xFFFFFFFF));
$t38 = ($t37 === 0);
if ($t38) { break 1; }
$t39 = F252::run(($l0 + 1664) & 0xFFFFFFFF, $l1);
$t40 = ($t39 != (0.0));
if ($t40) { break 2; }
} while (false);
$l2 = 0;
$t41 = __loadI328U((($l0 + 1632) & 0xFFFFFFFF));
$t42 = ($t41 === 0);
if ($t42) { break 1; }
$t43 = F252::run(($l0 + 1616) & 0xFFFFFFFF, $l1);
$t44 = ($t43 == (0.0));
if ($t44) { break 1; }
$l2 = 1;
} while (false);
return $l2;
}
}
