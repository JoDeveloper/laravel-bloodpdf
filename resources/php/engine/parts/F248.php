<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F248 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l2 = 1;
do {
$t0 = __loadI328U((($l0 + 2843) & 0xFFFFFFFF));
$t1 = $t0;
if ($t1) { break 1; }
$t2 = __loadI328U($l0 + 424);
$t3 = $t2;
if ($t3) { break 1; }
$t4 = __loadI328U($l0 + 176);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = __loadI64((($l0 + 2416) & 0xFFFFFFFF));
$l3 = $t6;
$t7 = __loadI64((($l0 + 2408) & 0xFFFFFFFF));
$t8 = (((($l3 < -6917529027641081856)) ? ((__shru64($l3, 56)) & 31) : $t7) !== 0);
if ($t8) { break 1; }
$t9 = __loadI64((($l0 + 1664) & 0xFFFFFFFF));
$t10 = ($t9 !== 0);
if ($t10) { break 1; }
$l2 = 1;
$t11 = F1851::run($l0);
$t12 = $t11 & 1;
if ($t12) { break 1; }
$t13 = __loadF64($l0 + 2520);
$t14 = __loadI328U((($l0 + 2532) & 0xFFFFFFFF));
$t15 = F944::run($t13, $t14);
$t16 = ($t15 > (0.0));
if ($t16) { break 1; }
$t17 = __loadF64($l0 + 2536);
$t18 = __loadI328U((($l0 + 2548) & 0xFFFFFFFF));
$t19 = F944::run($t17, $t18);
$t20 = ($t19 > (0.0));
if ($t20) { break 1; }
$t21 = __loadF64($l0 + 2552);
$t22 = __loadI328U((($l0 + 2564) & 0xFFFFFFFF));
$t23 = F944::run($t21, $t22);
$t24 = ($t23 > (0.0));
if ($t24) { break 1; }
$t25 = __loadF64($l0 + 2568);
$t26 = __loadI328U((($l0 + 2580) & 0xFFFFFFFF));
$t27 = F944::run($t25, $t26);
$t28 = ($t27 > (0.0));
if ($t28) { break 1; }
$t29 = F934::run(($l0 + 1632) & 0xFFFFFFFF, $l1);
$t30 = ($t29 > (0.0));
if ($t30) { break 1; }
$t31 = F934::run(($l0 + 1584) & 0xFFFFFFFF, $l1);
$t32 = ($t31 > (0.0));
if ($t32) { break 1; }
$t33 = F934::run(($l0 + 1560) & 0xFFFFFFFF, $l1);
$t34 = ($t33 > (0.0));
if ($t34) { break 1; }
$t35 = F934::run(($l0 + 1608) & 0xFFFFFFFF, $l1);
$t36 = ($t35 > (0.0));
if ($t36) { break 1; }
do {
$t37 = __loadI328U((($l0 + 1552) & 0xFFFFFFFF));
$t38 = ($t37 === 0);
if ($t38) { break 1; }
$t39 = F934::run(($l0 + 1536) & 0xFFFFFFFF, $l1);
$t40 = ($t39 != (0.0));
if ($t40) { break 2; }
} while (false);
$l2 = 0;
$t41 = __loadI328U((($l0 + 1504) & 0xFFFFFFFF));
$t42 = ($t41 === 0);
if ($t42) { break 1; }
$t43 = F934::run(($l0 + 1488) & 0xFFFFFFFF, $l1);
$t44 = ($t43 == (0.0));
if ($t44) { break 1; }
$l2 = 1;
} while (false);
return $l2;
}
}
