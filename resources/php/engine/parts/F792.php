<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F792 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0.0;
$l3 = 16;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = 0;
$t0 = ($l3 === 0);
if ($t0) { break 2; }
$t1 = __loadI328U($l0 + 102);
$l5 = $t1;
$t2 = F782::run($l5);
$t3 = $t2 & 1;
if ($t3) { break 2; }
$t4 = __loadI64($l1 + 264);
$t5 = __loadI32($l0 + 84);
$l6 = $t5;
$t6 = !__ltu64($l6, $t4);
if ($t6) { break 3; }
$t7 = __loadI32($l1 + 256);
$l6 = ($t7 + (__mul32($l6, 2936))) & 0xFFFFFFFF;
$t8 = __loadI328U($l6 + 2898);
$t9 = ($t8 === 2);
if ($t9) { break 2; }
$t10 = F279::run($l6);
$t11 = $t10 & 1;
if ($t11) { break 2; }
$t12 = __loadI64($l6 + 1832);
$t13 = ($t12 !== 0);
if ($t13) { break 2; }
$t14 = F756::run($l6);
$t15 = $t14 & 1;
if ($t15) { break 2; }
$t16 = __loadI328U($l6 + 2854);
$t17 = $t16;
if ($t17) { break 2; }
$t18 = __loadF64($l6 + 2616);
$t19 = ($t18 < (0.999));
if ($t19) { break 2; }
$l4 = 1;
$t20 = __loadI64($l0 + 40);
$l7 = $t20;
$t21 = __ltu64(1, $l7);
if ($t21) { break 2; }
do {
$t22 = ($l7 !== 1);
if ($t22) { break 1; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t23 = __loadI32($l0 + 32);
$l0 = $t23;
continue 2;
} while (false);
break;
}
do {
$t24 = $l5 & 255;
if ($t24) { break 1; }
$t25 = __loadI3216U($l0 + 100);
$t26 = ($t25 === 0);
if ($t26) { break 2; }
do {
do {
$t27 = __loadI328U($l6 + 2866);
$t28 = ($t27 !== 1);
if ($t28) { break 1; }
$t29 = __loadF64($l6 + 2632);
$t30 = __loadF64($l6 + 2640);
$l8 = $t29 * $t30;
break 2;
} while (false);
$t31 = __loadF64($l6 + 2640);
$l8 = $t31;
} while (false);
$t32 = __loadI64($l2 + 136);
$t33 = __loadI32($l0 + 88);
$l6 = $t33;
$t34 = !__ltu64($l6, $t32);
if ($t34) { break 4; }
$l4 = 1;
$t35 = __loadF64($l0 + 24);
$t36 = __loadI32($l2 + 128);
$l6 = ($t36 + (__mul32($l6, 96))) & 0xFFFFFFFF;
$t37 = __loadF64($l6 + 48);
$t38 = __loadF64($l6 + 80);
$t39 = __loadF64($l6 + 32);
$t40 = __loadF64($l6 + 64);
$t41 = ($t35 > (($t37 + ($t38 + ($l8 + ($t39 + $t40)))) + (0.5)));
if ($t41) { break 2; }
} while (false);
$l4 = 0;
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F41::run(2034518449, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(2034518449, 102);
throw new \RuntimeException('wasm trap: unreachable');
}
}
