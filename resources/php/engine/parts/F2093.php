<?php
namespace JoDeveloper\LaravelPdf\Generated\Engine;
final class F2093 {
public static function run($l0, $l1, $l2, $l3) {
global $__bloodpdfEngineTicks;
global $__bloodpdfEngineM, $__bloodpdfEngineN;
$l4 = 0;
$l5 = 0;
$l6 = 0;
do {
do {
$t0 = __loadI32($l0 + 84);
$l4 = $t0;
$t1 = !__ltu64($l4, $l2);
if ($t1) { break 1; }
$l5 = 1;
do {
$t2 = __loadI328U((((($l1 + (__mul32($l4, 3128))) & 0xFFFFFFFF) + 3095) & 0xFFFFFFFF));
$t3 = ($t2 === 1);
if ($t3) { break 1; }
$t4 = ($l3 > 15);
if ($t4) { break 3; }
$t5 = __loadI328U($l0 + 102);
$t6 = $t5;
if ($t6) { break 3; }
$l3 = ($l3 + 1) & 0xFFFFFFFF;
$t7 = __loadI64($l0 + 40);
$l6 = __add64($t7, 1);
$l4 = 4294967192;
while (true) {
if ((++$__bloodpdfEngineTicks & 8191) === 0) __deadline();
$l6 = __add64($l6, -1);
$t8 = ($l6 === 0);
if ($t8) { break 4; }
$l5 = 1;
$t9 = __loadI32($l0 + 32);
$l4 = ($l4 + 104) & 0xFFFFFFFF;
$t10 = F2093::run(($t9 + $l4) & 0xFFFFFFFF, $l1, $l2, $l3);
$t11 = (($t10 & 1) === 0);
if ($t11) { continue 1; }
break;
}
} while (false);
$s0 = $l5;
return $s0;
} while (false);
F48::run(461467819, 2);
throw new \RuntimeException('wasm trap: unreachable');
} while (false);
return 0;
}
}
