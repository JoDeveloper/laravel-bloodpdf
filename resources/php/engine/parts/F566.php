<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F566 {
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
$t4 = __loadI328U((((($l5 + (__mul32($l4, 3128))) & 0xFFFFFFFF) + 3083) & 0xFFFFFFFF));
$l6 = $t4;
do {
$t5 = ($l2 > 31);
if ($t5) { break 1; }
$t6 = __loadI64((($l0 + 40) & 0xFFFFFFFF));
$l7 = $t6;
$t7 = ($l7 === 0);
if ($t7) { break 1; }
$t8 = __loadI328U($l0 + 102);
$l4 = $t8;
$t9 = F583::run($l4);
$t10 = $t9 & 1;
if ($t10) { break 1; }
$t11 = (((($l4 + 4294967292) & 0xFFFFFFFF) & 255) < 3);
if ($t11) { break 1; }
$t12 = __loadI32($l0 + 32);
$l0 = ((((__mul32((($l7 & 0xFFFFFFFF)), 104)) + $t12) & 0xFFFFFFFF) + 4294967192) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t13 = ($l7 === 0);
if ($t13) { break 2; }
$t14 = __loadI32((($l0 + 84) & 0xFFFFFFFF));
$l4 = $t14;
$t15 = !__ltu64($l4, $l3);
if ($t15) { break 4; }
do {
do {
$l4 = ($l5 + (__mul32($l4, 3128))) & 0xFFFFFFFF;
$t16 = __loadI328U($l4 + 3036);
$t17 = (($t16 & 6) === 2);
if ($t17) { break 1; }
$t18 = __loadI328U($l4 + 3087);
$t19 = ($t18 === 0);
if ($t19) { break 2; }
} while (false);
$l7 = __add64($l7, -1);
$l0 = ($l0 + 4294967192) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
do {
$t20 = __loadI328U($l0 + 102);
$t21 = ($t20 + 4294967295) & 0xFFFFFFFF;
if ($t21 === 0) { break 2; } elseif ($t21 === 1) { break 1; } elseif ($t21 === 2) { break 2; } else { break 1; }
} while (false);
$t22 = F566::run($l0, $l1, ($l2 + 1) & 0xFFFFFFFF);
$t23 = F756::run($l6, $t22 & 255);
$l6 = $t23 & 255;
} while (false);
$s0 = $l6;
return $s0;
} while (false);
F48::run(135911643, 1);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
F48::run(135911643, 60);
throw new \RuntimeException('wasm trap: unreachable');
}
}
