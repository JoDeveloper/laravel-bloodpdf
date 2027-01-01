<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F795 {
public static function run($l0, $l1) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$t0 = __loadI328U($l1);
$l2 = $t0;
do {
$t1 = __loadI328U($l0);
$t2 = $t1;
if ($t2) { break 1; }
$s0 = (int)((($l2 & 255) === 0));
return $s0;
} while (false);
do {
$t3 = (($l2 & 1) === 0);
if ($t3) { break 1; }
$t4 = __loadF64($l0 + 88);
$t5 = __loadF64($l1 + 88);
$t6 = ($t4 != $t5);
if ($t6) { break 1; }
$t7 = __loadF64($l0 + 96);
$t8 = __loadF64($l1 + 96);
$t9 = ($t7 != $t8);
if ($t9) { break 1; }
$t10 = __loadF64($l0 + 104);
$t11 = __loadF64($l1 + 104);
$t12 = ($t10 != $t11);
if ($t12) { break 1; }
$t13 = __loadF64($l0 + 112);
$t14 = __loadF64($l1 + 112);
$t15 = ($t13 != $t14);
if ($t15) { break 1; }
$t16 = __loadF64($l0 + 120);
$t17 = __loadF64($l1 + 120);
$t18 = ($t16 != $t17);
if ($t18) { break 1; }
$t19 = __loadF64($l0 + 128);
$t20 = __loadF64($l1 + 128);
$t21 = ($t19 != $t20);
if ($t21) { break 1; }
$t22 = __loadF64($l0 + 136);
$t23 = __loadF64($l1 + 136);
$t24 = ($t22 != $t23);
if ($t24) { break 1; }
$t25 = __loadI328U($l0 + 144);
$t26 = __loadI328U($l1 + 144);
$t27 = ($t25 !== $t26);
if ($t27) { break 1; }
$t28 = __loadI328U($l0 + 145);
$t29 = __loadI328U($l1 + 145);
$t30 = ($t28 !== $t29);
if ($t30) { break 1; }
$t31 = __loadI328U($l0 + 146);
$t32 = __loadI328U($l1 + 146);
$t33 = ($t31 !== $t32);
if ($t33) { break 1; }
$t34 = __loadI328U($l0 + 147);
$t35 = __loadI328U($l1 + 147);
$t36 = ($t34 !== $t35);
if ($t36) { break 1; }
$t37 = __loadI328U($l0 + 148);
$t38 = __loadI328U($l1 + 148);
$t39 = ($t37 !== $t38);
if ($t39) { break 1; }
$t40 = __loadI328U($l0 + 149);
$t41 = __loadI328U($l1 + 149);
$t42 = ($t40 !== $t41);
if ($t42) { break 1; }
$t43 = __loadI328U($l0 + 150);
$t44 = __loadI328U($l1 + 150);
$t45 = ($t43 !== $t44);
if ($t45) { break 1; }
$t46 = __loadI328U($l0 + 151);
$t47 = __loadI328U($l1 + 151);
$t48 = ($t46 !== $t47);
if ($t48) { break 1; }
$t49 = __loadI32($l0 + 64);
$t50 = __loadI64($l0 + 72);
$l3 = $t50;
$t51 = __loadI32($l1 + 64);
$t52 = __loadI64($l1 + 72);
$l4 = $t52;
$t53 = F808::run((($l3 === 0)) ? 1298624 : $t49, $l3, (($l4 === 0)) ? 1298624 : $t51, $l4);
$s0 = $t53;
return $s0;
} while (false);
return 0;
}
}
