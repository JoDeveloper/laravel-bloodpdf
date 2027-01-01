<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F601 {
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
$t2 = F583::run($l5);
$t3 = $t2 & 1;
if ($t3) { break 2; }
$t4 = __loadI64($l1 + 264);
$t5 = __loadI32($l0 + 84);
$l6 = $t5;
$t6 = !__ltu64($l6, $t4);
if ($t6) { break 3; }
$t7 = __loadI32($l1 + 256);
$l6 = ($t7 + (__mul32($l6, 3128))) & 0xFFFFFFFF;
$t8 = __loadI328U($l6 + 3084);
$t9 = ($t8 === 2);
if ($t9) { break 2; }
$t10 = F170::run($l6);
$t11 = $t10 & 1;
if ($t11) { break 2; }
$t12 = __loadI64((($l6 + 1936) & 0xFFFFFFFF));
$t13 = ($t12 !== 0);
if ($t13) { break 2; }
$t14 = F549::run($l6);
$t15 = $t14 & 1;
if ($t15) { break 2; }
$t16 = __loadF64($l6 + 2792);
$t17 = ($t16 < (0.999));
if ($t17) { break 2; }
do {
$t18 = __loadI328U($l6 + 3038);
$t19 = ($t18 === 0);
if ($t19) { break 1; }
$t20 = F576::run($l0, $l1, ($l6 + 2336) & 0xFFFFFFFF);
$t21 = $t20 & 1;
if ($t21) { break 3; }
} while (false);
$l4 = 1;
$t22 = __loadI64($l0 + 40);
$l7 = $t22;
$t23 = __ltu64(1, $l7);
if ($t23) { break 2; }
do {
$t24 = ($l7 !== 1);
if ($t24) { break 1; }
$l3 = ($l3 + 4294967295) & 0xFFFFFFFF;
$t25 = __loadI32($l0 + 32);
$l0 = $t25;
continue 2;
} while (false);
break;
}
do {
$t26 = $l5 & 255;
if ($t26) { break 1; }
$t27 = __loadI3216U($l0 + 100);
$t28 = ($t27 === 0);
if ($t28) { break 2; }
do {
do {
$t29 = __loadI328U($l6 + 3050);
$t30 = ($t29 !== 1);
if ($t30) { break 1; }
$t31 = __loadF64($l6 + 2808);
$t32 = __loadF64($l6 + 2816);
$l8 = $t31 * $t32;
break 2;
} while (false);
$t33 = __loadF64($l6 + 2816);
$l8 = $t33;
} while (false);
$t34 = __loadI64($l2 + 136);
$t35 = __loadI32($l0 + 88);
$l6 = $t35;
$t36 = !__ltu64($l6, $t34);
if ($t36) { break 4; }
$l4 = 1;
$t37 = __loadF64($l0 + 24);
$t38 = __loadI32($l2 + 128);
$l6 = ($t38 + (__mul32($l6, 96))) & 0xFFFFFFFF;
$t39 = __loadF64($l6 + 48);
$t40 = __loadF64($l6 + 80);
$t41 = __loadF64($l6 + 32);
$t42 = __loadF64($l6 + 64);
$t43 = ($t37 > (($t39 + ($t40 + ($l8 + ($t41 + $t42)))) + (0.5)));
if ($t43) { break 2; }
} while (false);
$l4 = 0;
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F48::run(2034518449, 13);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2034518449, 108);
throw new \RuntimeException('wasm trap: unreachable');
}
}
