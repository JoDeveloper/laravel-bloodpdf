<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F518 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = ($l3 >= 256);
if ($t0) { break 1; }
do {
do {
$t1 = __loadI328U($l0 + 102);
$t2 = ($t1 !== 1);
if ($t2) { break 1; }
$t3 = __loadF64($l0);
$t4 = __loadF64($l0 + 16);
$t5 = (((int)((($t3 + $t4) >= $l2))) === 0);
if ($t5) { break 1; }
$t6 = __loadI64($l1 + 2136);
$t7 = __loadI32($l0 + 88);
$l4 = $t7;
$t8 = !__ltu64($l4, $t6);
if ($t8) { break 2; }
$l5 = 1;
$t9 = __loadI32($l1 + 2128);
$l4 = ($t9 + (__mul32($l4, 96))) & 0xFFFFFFFF;
$t10 = __loadF64($l4 + 72);
$t11 = ($t10 > (0.0));
if ($t11) { break 4; }
$t12 = __loadF64($l4 + 40);
$t13 = ($t12 > (0.0));
if ($t13) { break 4; }
} while (false);
$l4 = ($l3 + 1) & 0xFFFFFFFF;
$t14 = __loadI64($l0 + 40);
$l6 = __add64($t14, 1);
$l3 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = __add64($l6, -1);
$t15 = ($l6 === 0);
if ($t15) { break 3; }
$l5 = 1;
$t16 = __loadI32($l0 + 32);
$l3 = ($l3 + 104) & 0xFFFFFFFF;
$t17 = F518::run(($t16 + $l3) & 0xFFFFFFFF, $l1, $l2, $l4);
$t18 = $t17 & 1;
if ($t18) { break 4; }
continue 1;
}
} while (false);
F48::run(1020181338, 24);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l5 = 0;
} while (false);
return $l5;
}
}
