<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F1894 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
do {
do {
$t0 = ($l2 > 15);
if ($t0) { break 1; }
$t1 = __loadI328U($l0 + 102);
$t2 = $t1;
if ($t2) { break 1; }
$t3 = __loadF64($l0 + 24);
$t4 = ($t3 > (0.001));
if ($t4) { break 1; }
$t5 = __loadI3216U($l0 + 100);
$t6 = $t5;
if ($t6) { break 1; }
$t7 = __loadI64($l1 + 264);
$t8 = __loadI32($l0 + 84);
$l3 = $t8;
$t9 = !__ltu64($l3, $t7);
if ($t9) { break 2; }
$t10 = __loadI32($l1 + 256);
$l3 = ($t10 + (__mul32($l3, 3128))) & 0xFFFFFFFF;
$t11 = __loadI328U($l3 + 3036);
$t12 = (($t11 & 6) === 2);
if ($t12) { break 1; }
$t13 = __loadI328U($l3 + 3087);
$t14 = $t13;
if ($t14) { break 1; }
$l3 = ($l2 + 1) & 0xFFFFFFFF;
$t15 = __loadI64($l0 + 40);
$l4 = __add64($t15, 1);
$l2 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
do {
$l4 = __add64($l4, -1);
$t16 = (((int)(($l4 === 0))) === 0);
if ($t16) { break 1; }
$s0 = 1;
return $s0;
} while (false);
$t17 = __loadI32($l0 + 32);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$t18 = F1894::run(($t17 + $l2) & 0xFFFFFFFF, $l1, $l3);
$t19 = $t18 & 1;
if ($t19) { continue 1; }
break;
}
} while (false);
$s0 = 0;
return $s0;
} while (false);
F48::run(1701328913, 25);
throw new \RuntimeException('wasm trap: unreachable');
}
}
