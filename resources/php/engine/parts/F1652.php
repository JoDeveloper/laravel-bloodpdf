<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1652 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
do {
do {
do {
do {
$t0 = __loadI32($l0 + 84);
$l3 = $t0;
$t1 = !__ltu64($l3, $l2);
if ($t1) { break 1; }
$l4 = 0;
$l1 = ($l1 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t2 = __loadI328U($l1 + 3095);
$t3 = $t2;
if ($t3) { break 3; }
$t4 = __loadI328U($l1 + 3084);
$t5 = ($t4 === 2);
if ($t5) { break 3; }
$t6 = F170::run($l1);
$t7 = $t6 & 1;
if ($t7) { break 3; }
$t8 = __loadI328U($l1 + 3038);
$t9 = $t8;
if ($t9) { break 3; }
do {
$t10 = __loadI328U($l0 + 102);
$l3 = $t10;
$t11 = ($l3 === 0);
if ($t11) { break 1; }
$t12 = ($l3 !== 6);
if ($t12) { break 4; }
$t13 = __loadI64($l0 + 40);
$l5 = $t13;
$l2 = 0;
$l6 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l4 = ((__mul32((($l2 & 0xFFFFFFFF)), 104)) + 102) & 0xFFFFFFFF;
do {
do {
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l5 === $l2);
if ($t14) { break 7; }
$t15 = __loadI32($l0 + 32);
$l3 = $t15;
$l1 = ($l3 + $l4) & 0xFFFFFFFF;
$l2 = __add64($l2, 1);
$l4 = ($l4 + 104) & 0xFFFFFFFF;
do {
$t16 = __loadI328U($l1);
$t17 = ($t16 + 4294967288) & 0xFFFFFFFF;
if ($t17 === 0) { break 1; } elseif ($t17 === 1) { continue 2; } elseif ($t17 === 2) { break 3; } else { continue 2; }
} while (false);
break;
}
$t18 = __loadI64((((($l3 + $l4) & 0xFFFFFFFF) + 4294967090) & 0xFFFFFFFF) + 40);
$l7 = __add64($l6, $t18);
$t19 = !__ltu64($l7, $l6);
if ($t19) { break 2; }
F45::run(772307136, 44);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l7 = __add64($l6, 1);
$t20 = ($l7 === 0);
if ($t20) { break 7; }
} while (false);
$l6 = $l7;
continue 1;
}
} while (false);
$t21 = __loadI64($l0 + 40);
$l2 = $t21;
$t22 = __ltu64($l2, 2);
if ($t22) { break 3; }
do {
$t23 = F1655::run($l0);
$t24 = (($t23 & 1) === 0);
if ($t24) { break 1; }
$t25 = __loadI32($l1 + 3000);
$l0 = $t25;
$t26 = __loadI32($l1 + 2996);
$t27 = ((($l0 > 1)) ? $l0 : 1);
$l0 = $t26;
$t28 = __ltu64($l2, (__add64($t27, (((($l0 > 1)) ? $l0 : 1)))));
if ($t28) { break 4; }
} while (false);
$s0 = 1;
return $s0;
} while (false);
F48::run(772307136, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l4 = (int)(__ltu64(1, $l6));
} while (false);
$s0 = $l4;
return $s0;
} while (false);
F45::run(772307136, 56);
throw new \RuntimeException('wasm trap: unreachable');
}
}
