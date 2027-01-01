<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F587 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0.0;
do {
do {
do {
$t0 = __loadI64($l1 + 264);
$t1 = __loadI32($l0 + 84);
$l3 = $t1;
$t2 = !__ltu64($l3, $t0);
if ($t2) { break 1; }
$l4 = 0;
do {
$t3 = __loadI32($l1 + 256);
$l1 = ($t3 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t4 = __loadI328U($l1 + 3084);
$t5 = ($t4 === 2);
if ($t5) { break 1; }
$t6 = F170::run($l1);
$t7 = $t6 & 1;
if ($t7) { break 1; }
$t8 = __loadI64((($l1 + 1936) & 0xFFFFFFFF));
$t9 = ($t8 !== 0);
if ($t9) { break 1; }
$t10 = F549::run($l1);
$t11 = $t10 & 1;
if ($t11) { break 1; }
$t12 = __loadI328U($l1 + 3038);
$t13 = $t12;
if ($t13) { break 1; }
$t14 = __loadF64($l1 + 2792);
$t15 = ($t14 < (0.999));
if ($t15) { break 1; }
do {
$t16 = __loadI328U($l0 + 102);
$l3 = $t16;
$t17 = ($l3 !== 6);
if ($t17) { break 1; }
$t18 = __loadI64($l0 + 40);
$l5 = $t18;
$l6 = 0;
$l7 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l1 = ((__mul32((($l6 & 0xFFFFFFFF)), 104)) + 102) & 0xFFFFFFFF;
do {
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t19 = ($l5 === $l6);
if ($t19) { break 4; }
$t20 = __loadI32($l0 + 32);
$l4 = $t20;
$l3 = ($l4 + $l1) & 0xFFFFFFFF;
$l6 = __add64($l6, 1);
$l1 = ($l1 + 104) & 0xFFFFFFFF;
do {
$t21 = __loadI328U($l3);
$t22 = ($t21 + 4294967288) & 0xFFFFFFFF;
if ($t22 === 0) { break 1; } elseif ($t22 === 1) { continue 2; } elseif ($t22 === 2) { break 3; } else { continue 2; }
} while (false);
break;
}
$t23 = __loadI64((((($l4 + $l1) & 0xFFFFFFFF) + 4294967090) & 0xFFFFFFFF) + 40);
$l8 = __add64($l7, $t23);
$t24 = !__ltu64($l8, $l7);
if ($t24) { break 2; }
F45::run(719622922, 55);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l8 = __add64($l7, 1);
$t25 = ($l8 === 0);
if ($t25) { break 7; }
} while (false);
$l7 = $l8;
continue 2;
} while (false);
break;
}
$s0 = (int)(__ltu64(1, $l7));
return $s0;
} while (false);
$t26 = F583::run($l3);
$l9 = $t26;
$t27 = $l3;
if ($t27) { break 1; }
$t28 = $l9 & 1;
if ($t28) { break 1; }
do {
$t29 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l6 = $t29;
$t30 = !__ltu64(1, $l6);
if ($t30) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t31 = ($l6 !== 0);
if ($t31) { break 1; }
$l4 = 1;
$t32 = __loadI3216U($l0 + 100);
$t33 = ($t32 === 0);
if ($t33) { break 1; }
do {
do {
$t34 = __loadI328U($l1 + 3050);
$t35 = ($t34 !== 1);
if ($t35) { break 1; }
$t36 = __loadF64($l1 + 2808);
$t37 = __loadF64($l1 + 2816);
$l10 = $t36 * $t37;
break 2;
} while (false);
$t38 = __loadF64($l1 + 2816);
$l10 = $t38;
} while (false);
$t39 = __loadI64($l2 + 136);
$t40 = __loadI32($l0 + 88);
$l1 = $t40;
$t41 = !__ltu64($l1, $t39);
if ($t41) { break 4; }
$t42 = __loadF64($l0 + 24);
$t43 = __loadI32($l2 + 128);
$l1 = ($t43 + (__mul32($l1, 96))) & 0xFFFFFFFF;
$t44 = __loadF64($l1 + 48);
$t45 = __loadF64($l1 + 80);
$t46 = __loadF64($l1 + 32);
$t47 = __loadF64($l1 + 64);
$l4 = (int)(($t42 > (($t44 + ($t45 + ($l10 + ($t46 + $t47)))) + (0.5))));
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F48::run(719622922, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F45::run(719622922, 67);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(719622922, 122);
throw new \RuntimeException('wasm trap: unreachable');
}
}
