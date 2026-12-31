<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F785 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0.0;
$l3 = 0;
$t0 = __loadI328U($l0 + 102);
$l4 = $t0;
$t1 = F782::run($l4);
$l5 = $t1;
do {
do {
do {
$t2 = $l4;
if ($t2) { break 1; }
$t3 = $l5 & 1;
if ($t3) { break 1; }
$t4 = __loadI64($l1 + 264);
$t5 = __loadI32($l0 + 84);
$l4 = $t5;
$t6 = !__ltu64($l4, $t4);
if ($t6) { break 2; }
$t7 = __loadI32($l1 + 256);
$l4 = ($t7 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t8 = __loadI328U($l4 + 2898);
$t9 = ($t8 === 2);
if ($t9) { break 1; }
$t10 = F279::run($l4);
$t11 = $t10 & 1;
if ($t11) { break 1; }
$t12 = __loadI64((($l4 + 1832) & 0xFFFFFFFF));
$t13 = ($t12 !== 0);
if ($t13) { break 1; }
$t14 = F756::run($l4);
$t15 = $t14 & 1;
if ($t15) { break 1; }
$t16 = __loadI328U($l4 + 2854);
$t17 = $t16;
if ($t17) { break 1; }
$t18 = __loadF64($l4 + 2616);
$t19 = ($t18 < (0.999));
if ($t19) { break 1; }
do {
$t20 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l6 = $t20;
$t21 = !__ltu64(1, $l6);
if ($t21) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t22 = ($l6 !== 0);
if ($t22) { break 1; }
$l3 = 1;
$t23 = __loadI3216U($l0 + 100);
$t24 = ($t23 === 0);
if ($t24) { break 1; }
do {
do {
$t25 = __loadI328U($l4 + 2866);
$t26 = ($t25 !== 1);
if ($t26) { break 1; }
$t27 = __loadF64($l4 + 2632);
$t28 = __loadF64($l4 + 2640);
$l7 = $t27 * $t28;
break 2;
} while (false);
$t29 = __loadF64($l4 + 2640);
$l7 = $t29;
} while (false);
$t30 = __loadI64($l2 + 136);
$t31 = __loadI32($l0 + 88);
$l4 = $t31;
$t32 = !__ltu64($l4, $t30);
if ($t32) { break 3; }
$t33 = __loadF64($l0 + 24);
$t34 = __loadI32($l2 + 128);
$l0 = ($t34 + (__mul32($l4, 96))) & 0xFFFFFFFF;
$t35 = __loadF64($l0 + 48);
$t36 = __loadF64($l0 + 80);
$t37 = __loadF64($l0 + 32);
$t38 = __loadF64($l0 + 64);
$l3 = (int)(($t33 > (($t35 + ($t36 + ($l7 + ($t37 + $t38)))) + (0.5))));
} while (false);
$s0 = $l3;
return $s0;
} while (false);
F41::run(719622922, 14);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(719622922, 84);
throw new \RuntimeException('wasm trap: unreachable');
}
}
