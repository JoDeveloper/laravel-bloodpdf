<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2324 {
public static function run($l0, $l1) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l2 = 0;
$l3 = 0;
$l4 = 0;
$l5 = 0;
do {
do {
do {
$t0 = __loadI328U($l0 + 102);
$t1 = ($t0 !== 10);
if ($t1) { break 1; }
$t2 = __loadI32($l0 + 92);
$t3 = ($t2 !== 4294967295);
if ($t3) { break 1; }
$t4 = __loadI3216U($l0 + 100);
$t5 = $t4;
if ($t5) { break 1; }
$t6 = __loadI64($l1 + 264);
$l2 = $t6;
$t7 = __loadI32($l0 + 84);
$l3 = $t7;
$t8 = !__ltu64($l3, $l2);
if ($t8) { break 2; }
$t9 = __loadI32($l1 + 256);
$l4 = $t9;
$l1 = ($l4 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t10 = F2327::run($l1);
$t11 = (($t10 & 1) === 0);
if ($t11) { break 1; }
$t12 = __loadF64($l1 + 2696);
$t13 = ($t12 > (0.0));
if ($t13) { break 1; }
$t14 = __loadF64($l1 + 2712);
$t15 = ($t14 > (0.0));
if ($t15) { break 1; }
$t16 = __loadF64($l1 + 2728);
$t17 = ($t16 > (0.0));
if ($t17) { break 1; }
$t18 = __loadF64($l1 + 2744);
$t19 = ($t18 > (0.0));
if ($t19) { break 1; }
$t20 = __loadI64($l0 + 40);
$l5 = __add64($t20, 1);
$l3 = 84;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l5 = __add64($l5, -1);
$t21 = (((int)(($l5 === 0))) === 0);
if ($t21) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t22 = __loadI32($l0 + 32);
$l1 = ($t22 + $l3) & 0xFFFFFFFF;
$t23 = __loadI328U((($l1 + 18) & 0xFFFFFFFF));
$t24 = ($t23 !== 11);
if ($t24) { break 2; }
$t25 = __loadI64((($l1 + 4294967252) & 0xFFFFFFFF));
$t26 = ($t25 !== 0);
if ($t26) { break 2; }
$t27 = __loadI32((($l1 + 8) & 0xFFFFFFFF));
$t28 = ($t27 !== 4294967295);
if ($t28) { break 2; }
$t29 = __loadI32($l1);
$l1 = $t29;
$t30 = !__ltu64($l1, $l2);
if ($t30) { break 4; }
$l1 = ($l4 + (__mul32($l1, 3128))) & 0xFFFFFFFF;
$t31 = F2327::run($l1);
$t32 = (($t31 & 1) === 0);
if ($t32) { break 2; }
$t33 = __loadI328U($l1 + 3079);
$t34 = ($t33 === 0);
if ($t34) { break 2; }
$t35 = F153::run($l1);
$t36 = $t35 & 1;
if ($t36) { break 2; }
$t37 = F2331::run(($l1 + 2696) & 0xFFFFFFFF);
$t38 = (($t37 & 1) === 0);
if ($t38) { break 2; }
$t39 = F2331::run(($l1 + 2712) & 0xFFFFFFFF);
$t40 = (($t39 & 1) === 0);
if ($t40) { break 2; }
$t41 = F2331::run(($l1 + 2728) & 0xFFFFFFFF);
$t42 = (($t41 & 1) === 0);
if ($t42) { break 2; }
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$t43 = F2331::run(($l1 + 2744) & 0xFFFFFFFF);
$t44 = $t43 & 1;
if ($t44) { continue 1; }
break;
}
} while (false);
$s0 = 0;
return $s0;
} while (false);
F48::run(2130054344, 20);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(2130054344, 88);
throw new \RuntimeException('wasm trap: unreachable');
}
}
