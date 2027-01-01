<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F612 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0.0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
$l7 = 0;
$l8 = 0;
$l9 = 0;
$l10 = 0;
$t0 = __loadF64($l0 + 24);
$t1 = F152::run(0.0, $t0);
$t2 = __loadF64($l0 + 8);
$l3 = $t1 + $t2;
do {
do {
$t3 = ($l2 > 15);
if ($t3) { break 1; }
do {
$t4 = __loadI328U($l0 + 102);
$l4 = $t4;
$t5 = ($l4 > 6);
if ($t5) { break 1; }
$t6 = ((1 << ($l4 & 31)) & 0xFFFFFFFF) & 74;
if ($t6) { break 2; }
} while (false);
$t7 = __loadI64($l1 + 264);
$l5 = $t7;
$t8 = __loadI32($l0 + 84);
$l4 = $t8;
$t9 = !__ltu64($l4, $l5);
if ($t9) { break 1; }
$t10 = __loadI32($l1 + 256);
$l6 = $t10;
$t11 = __loadI328U((((($l6 + (__mul32($l4, 3128))) & 0xFFFFFFFF) + 3038) & 0xFFFFFFFF));
$t12 = $t11;
if ($t12) { break 1; }
$l7 = ($l2 + 1) & 0xFFFFFFFF;
$t13 = __loadI64($l0 + 40);
$l8 = $t13;
$l9 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l2 = ((__mul32((($l9 & 0xFFFFFFFF)), 104)) + 84) & 0xFFFFFFFF;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t14 = ($l8 === $l9);
if ($t14) { break 3; }
$t15 = __loadI32($l0 + 32);
$l10 = $t15;
$t16 = __loadI32((($l10 + $l2) & 0xFFFFFFFF));
$l4 = $t16;
$t17 = !__ltu64($l4, $l5);
if ($t17) { break 4; }
$l9 = __add64($l9, 1);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
$t18 = __loadI328U((((($l6 + (__mul32($l4, 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t19 = (($t18 & 6) === 2);
if ($t19) { continue 1; }
break;
}
$t20 = F612::run(((($l10 + $l2) & 0xFFFFFFFF) + 4294967108) & 0xFFFFFFFF, $l1, $l7);
$t21 = F152::run($l3, $t20);
$l3 = $t21;
continue 1;
}
} while (false);
$s0 = $l3;
return $s0;
} while (false);
F48::run(1596254089, 60);
throw new \RuntimeException('wasm trap: unreachable');
}
}
