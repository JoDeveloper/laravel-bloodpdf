<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F381 {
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
$t0 = __loadI64($l1 + 264);
$l3 = $t0;
$t1 = __loadI32($l0 + 84);
$l4 = $t1;
$t2 = !__ltu64($l4, $l3);
if ($t2) { break 1; }
$t3 = __loadI32($l1 + 256);
$l5 = $t3;
$t4 = __loadI328U((($l5 + (__mul32($l4, 2936))) & 0xFFFFFFFF) + 2896);
$l6 = $t4;
do {
$t5 = ($l2 > 31);
if ($t5) { break 1; }
$t6 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l7 = $t6;
$t7 = ($l7 === 0);
if ($t7) { break 1; }
$t8 = __loadI3216U($l0 + 100);
$t9 = $t8;
if ($t9) { break 1; }
$t10 = __loadI328U($l0 + 102);
$l4 = $t10;
$t11 = F782::run($l4);
$t12 = $t11 & 1;
if ($t12) { break 1; }
$t13 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 3);
if ($t13) { break 1; }
$t14 = __loadI32($l0 + 32);
$l0 = $t14;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t15 = ($l7 === 0);
if ($t15) { break 2; }
$t16 = __loadI32((($l0 + 84) & 0xFFFFFFFF));
$l4 = $t16;
$t17 = !__ltu64($l4, $l3);
if ($t17) { break 4; }
do {
do {
$l4 = ($l5 + (__mul32($l4, 2936))) & 0xFFFFFFFF;
$t18 = __loadI328U($l4 + 2852);
$t19 = (($t18 & 6) === 2);
if ($t19) { break 1; }
$t20 = __loadI328U($l4 + 2901);
$t21 = ($t20 === 0);
if ($t21) { break 2; }
} while (false);
$l7 = __add64($l7, -1);
$l0 = ($l0 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t22 = __loadI328U($l0 + 102);
$t23 = ($t22 + 4294967295) & 0xFFFFFFFF;
if ($t23 === 0) { break 2; } elseif ($t23 === 1) { break 1; } elseif ($t23 === 2) { break 2; } else { break 1; }
} while (false);
$t24 = F381::run($l0, $l1, ($l2 + 1) & 0xFFFFFFFF);
$t25 = F883::run($l6, $t24 & 255);
$l6 = $t25 & 255;
} while (false);
$s0 = $l6;
return $s0;
} while (false);
F41::run(1873930842, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F41::run(1873930842, 54);
throw new \RuntimeException('wasm trap: unreachable');
}
}
