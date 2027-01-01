<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F564 {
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
$l10 = 0;
do {
$t0 = __loadI64($l1 + 264);
$l3 = $t0;
$t1 = __loadI32($l0 + 84);
$l4 = $t1;
$t2 = !__ltu64($l4, $l3);
if ($t2) { break 1; }
$t3 = __loadI32($l1 + 256);
$l5 = $t3;
$t4 = __loadI328U((((($l5 + (__mul32($l4, 3128))) & 0xFFFFFFFF) + 3082) & 0xFFFFFFFF));
$l6 = $t4;
do {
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
$t11 = F582::run($l4);
$t12 = $t11 & 1;
if ($t12) { break 1; }
$t13 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) <= 2);
if ($t13) { break 1; }
$l8 = ($l2 + 1) & 0xFFFFFFFF;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = __mul32((($l9 & 0xFFFFFFFF)), 104);
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l7 === $l9);
if ($t14) { break 3; }
$t15 = __loadI32($l0 + 32);
$l10 = ($t15 + $l2) & 0xFFFFFFFF;
$t16 = __loadI32((($l10 + 84) & 0xFFFFFFFF));
$l4 = $t16;
$t17 = !__ltu64($l4, $l3);
if ($t17) { break 4; }
do {
do {
$l4 = ($l5 + (__mul32($l4, 3128))) & 0xFFFFFFFF;
$t18 = __loadI328U($l4 + 3036);
$t19 = (($t18 & 6) === 2);
if ($t19) { break 1; }
$t20 = __loadI328U($l4 + 3087);
$t21 = ($t20 === 0);
if ($t21) { break 2; }
} while (false);
$l9 = __add64($l9, 1);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t22 = __loadI328U($l10 + 102);
$t23 = ($t22 + 4294967295) & 0xFFFFFFFF;
if ($t23 === 0) { break 3; } elseif ($t23 === 1) { break 1; } elseif ($t23 === 2) { break 3; } else { break 1; }
} while (false);
$l9 = __add64($l9, 1);
$t24 = F564::run($l10, $l1, $l8);
$t25 = F754::run($l6, $t24 & 255);
$l6 = $t25 & 255;
$t26 = F1894::run($l10, $l1, 0);
$t27 = $t26 & 1;
if ($t27) { continue 1; }
break;
}
} while (false);
$s0 = $l6;
return $s0;
} while (false);
F48::run(1873930842, 57);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(1873930842, 1);
throw new \RuntimeException('wasm trap: unreachable');
}
}
