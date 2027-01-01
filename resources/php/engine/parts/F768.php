<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F768 {
public static function run($l0, $l1, $l2) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l3 = 0;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = ($l2 >= 256);
if ($t0) { break 1; }
$l3 = ($l2 + 1) & 0xFFFFFFFF;
$t1 = __loadI64($l0 + 40);
$l4 = $t1;
$l2 = 0;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$t2 = ($l4 === 0);
if ($t2) { break 2; }
do {
$t3 = __loadI64($l1 + 264);
$t4 = __loadI32($l0 + 32);
$l5 = ($t4 + $l2) & 0xFFFFFFFF;
$t5 = __loadI32((($l5 + 84) & 0xFFFFFFFF));
$l6 = $t5;
$t6 = !__ltu64($l6, $t3);
if ($t6) { break 1; }
do {
$t7 = __loadI32($l1 + 256);
$t8 = __loadI328U((((($t7 + (__mul32($l6, 3128))) & 0xFFFFFFFF) + 3036) & 0xFFFFFFFF));
$t9 = (($t8 & 6) === 2);
if ($t9) { break 1; }
$l6 = 1;
$t10 = __loadI328U((($l5 + 102) & 0xFFFFFFFF));
$t11 = ($t10 === 6);
if ($t11) { break 5; }
$t12 = F768::run($l5, $l1, $l3);
$t13 = $t12 & 1;
if ($t13) { break 5; }
} while (false);
$l4 = __add64($l4, -1);
$l2 = ($l2 + 104) & 0xFFFFFFFF;
continue 2;
} while (false);
break;
}
F48::run(1839466551, 12);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
$l6 = 0;
} while (false);
return $l6;
}
}
